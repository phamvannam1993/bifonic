<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rune_html_parser
{
    protected $CI;
    protected $dom;
    protected $xpath;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->helper('rune');
    }

    public function parse($html)
    {
        libxml_use_internal_errors(true);

        $this->dom = new DOMDocument();
        $this->dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
        $this->xpath = new DOMXPath($this->dom);

        $sections = $this->findNodesByClass('div', 'recommended-build_runes');
        $results = array();
        $seen = array();

        foreach ($sections as $section) {
            $build = $this->parseBuildSection($section);
            $signature = build_signature($build);

            if (!isset($seen[$signature])) {
                $seen[$signature] = true;
                $results[] = $build;
            }
        }

        return $results;
    }

    protected function parseBuildSection(DOMElement $section)
    {
        $sectionTitle = null;
        $sectionSubtitle = null;
        $winRate = null;
        $matches = null;
        $champion = null;

        $mainHeaderNode = $this->findFirstChildByClass($section, 'main-header');
        if ($mainHeaderNode) {
            $spans = $mainHeaderNode->getElementsByTagName('span');
            if ($spans->length > 0) {
                $sectionTitle = clean_text($spans->item(0)->textContent);
            }

            $subtitleNode = $this->findDescendantByClass($mainHeaderNode, 'content-section_blurb');
            if ($subtitleNode) {
                $sectionSubtitle = clean_text($subtitleNode->textContent);
            }
        }

        $winRateNode = $this->findDescendantByClass($section, 'win-rate');
        if ($winRateNode) {
            $winRate = parse_percent_value($winRateNode->textContent);
        }

        $matchesNode = $this->findDescendantByClass($section, 'matches');
        if ($matchesNode) {
            $matches = parse_int_value($matchesNode->textContent);
        }

        if ($sectionSubtitle) {
            $champion = trim(str_replace('Top Build', '', $sectionSubtitle));
        }

        $desktopContainer = $this->findDesktopRuneContainer($section);

        $primaryTree = array();
        $secondaryTree = array();
        $statShards = array();

        if ($desktopContainer) {
            $primaryTreeNode = $this->findDescendantByClass($desktopContainer, 'primary-tree');
            $secondaryWrapperNode = $this->findDescendantByClass($desktopContainer, 'secondary-tree');
            $statTreeNode = $this->findDescendantByClass($desktopContainer, 'stat-shards-container');

            if ($primaryTreeNode) {
                $primaryTree = $this->parseTree($primaryTreeNode, 'primary');
            }

            if ($secondaryWrapperNode) {
                $actualSecondaryTree = $this->findDescendantByClass($secondaryWrapperNode, 'rune-tree');
                if ($actualSecondaryTree) {
                    $secondaryTree = $this->parseTree($actualSecondaryTree, 'secondary');
                }
            }

            if ($statTreeNode) {
                $statShards = $this->parseStatShards($statTreeNode);
            }
        }

        return array(
            'champion' => $champion,
            'section_title' => $sectionTitle,
            'section_subtitle' => $sectionSubtitle,
            'win_rate' => $winRate,
            'matches' => $matches,
            'build_type' => 'recommended-build_runes',
            'primary_tree' => $primaryTree,
            'secondary_tree' => $secondaryTree,
            'stat_shards' => $statShards
        );
    }

    protected function parseTree(DOMElement $treeNode, $role)
    {
        $headerNode = $this->findDescendantByClass($treeNode, 'rune-tree_header');
        $treeName = null;
        $treeIcon = null;

        if ($headerNode) {
            $pointerNode = $this->findDescendantByClass($headerNode, 'pointer');
            if ($pointerNode) {
                $treeName = clean_text($pointerNode->textContent);
            }

            $imgs = $headerNode->getElementsByTagName('img');
            if ($imgs->length > 0) {
                $treeIcon = $imgs->item(0)->getAttribute('src');
            }
        }

        $rows = array();
        $rowIndex = 0;

        foreach ($treeNode->childNodes as $child) {
            if ($child instanceof DOMElement && $this->hasClass($child, 'perk-row')) {
                $perksNode = $this->findDescendantByClass($child, 'perks');
                if (!$perksNode) {
                    continue;
                }

                $options = array();
                $selected = null;

                foreach ($perksNode->childNodes as $perkChild) {
                    if (!($perkChild instanceof DOMElement)) {
                        continue;
                    }

                    if (!$this->hasClass($perkChild, 'perk') && !$this->hasClass($perkChild, 'shard')) {
                        continue;
                    }

                    $item = $this->parsePerkItem($perkChild);
                    $options[] = $item;

                    if (!empty($item['active'])) {
                        $selected = $item;
                    }
                }

                $rowType = 'row_' . ($rowIndex + 1);
                if ($this->hasClass($child, 'keystone-row')) {
                    $rowType = 'keystone';
                } else {
                    $rowIndex++;
                }

                $rows[] = array(
                    'type' => $rowType,
                    'selected' => $selected,
                    'options' => $options
                );
            }
        }

        return array(
            'role' => $role,
            'name' => $treeName,
            'icon' => $treeIcon,
            'rows' => $rows
        );
    }

    protected function parseStatShards(DOMElement $statTreeNode)
    {
        $slots = array();
        $slotOrder = 0;

        foreach ($statTreeNode->childNodes as $child) {
            if (!($child instanceof DOMElement) || !$this->hasClass($child, 'perk-row')) {
                continue;
            }

            $perksNode = $this->findDescendantByClass($child, 'perks');
            if (!$perksNode) {
                continue;
            }

            $options = array();
            $selected = null;

            foreach ($perksNode->childNodes as $perkChild) {
                if (!($perkChild instanceof DOMElement) || !$this->hasClass($perkChild, 'shard')) {
                    continue;
                }

                $item = $this->parsePerkItem($perkChild);
                $options[] = $item;

                if (!empty($item['active'])) {
                    $selected = $item;
                }
            }

            $slotOrder++;

            $slots[] = array(
                'slot' => $slotOrder,
                'selected' => $selected,
                'options' => $options
            );
        }

        return $slots;
    }

    protected function parsePerkItem(DOMElement $node)
    {
        $img = $node->getElementsByTagName('img')->length > 0 ? $node->getElementsByTagName('img')->item(0) : null;

        $alt = $img ? $img->getAttribute('alt') : '';
        $src = $img ? $img->getAttribute('src') : '';
        $active = $this->hasClass($node, 'perk-active') || $this->hasClass($node, 'shard-active');

        return array(
            'name' => extract_name_from_alt($alt),
            'icon' => $src,
            'active' => $active
        );
    }

    protected function findDesktopRuneContainer(DOMElement $section)
    {
        $all = $section->getElementsByTagName('div');

        foreach ($all as $node) {
            $class = $node->getAttribute('class');
            if (
                strpos($class, 'rune-trees-container') !== false &&
                strpos($class, 'TABLET__DESKTOP_LARGE') !== false
            ) {
                return $node;
            }
        }

        return null;
    }

    protected function findNodesByClass($tag, $className)
    {
        $query = sprintf(
            '//%s[contains(concat(" ", normalize-space(@class), " "), " %s ")]',
            $tag,
            $className
        );
        return $this->xpath->query($query);
    }

    protected function findFirstChildByClass(DOMElement $parent, $className)
    {
        foreach ($parent->childNodes as $child) {
            if ($child instanceof DOMElement && $this->hasClass($child, $className)) {
                return $child;
            }
        }
        return null;
    }

    protected function findDescendantByClass(DOMElement $parent, $className)
    {
        $xpath = new DOMXPath($this->dom);
        $query = './/*[contains(concat(" ", normalize-space(@class), " "), " ' . $className . ' ")]';
        $nodes = $xpath->query($query, $parent);
        return ($nodes->length > 0) ? $nodes->item(0) : null;
    }

    protected function hasClass(DOMElement $node, $className)
    {
        $classAttr = $node->getAttribute('class');
        $classes = preg_split('/\s+/', trim($classAttr));
        return in_array($className, $classes);
    }
}
