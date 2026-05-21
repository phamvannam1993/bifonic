<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BlitzBuildParserService
{
    protected $CI;
    protected $runeMeta = array();
    protected $treeMeta = array();

    public function __construct($params = array())
    {
        $this->CI =& get_instance();

        if (isset($params['runesSimple']) && is_array($params['runesSimple'])) {
            if (isset($params['runesSimple']['runes'])) {
                $this->runeMeta = $params['runesSimple']['runes'];
            }

            if (isset($params['runesSimple']['trees'])) {
                $this->treeMeta = $params['runesSimple']['trees'];
            }
        }

        libxml_use_internal_errors(true);
    }

    public function setRunesSimple(array $runesSimple)
    {
        $this->runeMeta = isset($runesSimple['runes']) ? $runesSimple['runes'] : array();
        $this->treeMeta = isset($runesSimple['trees']) ? $runesSimple['trees'] : array();
    }

    public function loadRunesSimpleFromFile($filePath)
    {
        if (!file_exists($filePath)) {
            throw new Exception("Không tìm thấy file runes-simple.json: " . $filePath);
        }

        $content = file_get_contents($filePath);
        if ($content === false) {
            throw new Exception("Không đọc được file runes-simple.json");
        }

        $json = json_decode($content, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("JSON runes-simple.json lỗi: " . json_last_error_msg());
        }

        $this->setRunesSimple($json);
    }

    public function parse($html)
    {
        $tabHeaders = $this->parseTabHeaders($html);

        $activeData = $this->extractActiveRunesFromDom($html);

        $runePages = array();

        foreach ($tabHeaders as $tab) {
            $pageSelectedRunes = $this->buildSelectedRunesForPage($tab, $activeData);

            $runePages[] = array(
                'active' => !empty($tab['active']),
                'win_rate' => $tab['winrate_text'],
                'games' => (int)$tab['games'],
                'primary_rune_id' => $tab['primary_rune_id'],
                'primary_rune_img' => $tab['primary_icon'],
                'secondary_tree_id' => $tab['secondary_tree_id'],
                'secondary_tree_img' => $tab['secondary_icon'],
                'selected_runes' => $pageSelectedRunes
            );
        }

        $hasActive = false;
        foreach ($runePages as $page) {
            if (!empty($page['active'])) {
                $hasActive = true;
                break;
            }
        }

        if (!$hasActive && isset($runePages[0])) {
            $runePages[0]['active'] = true;
        }

        $defaultSelectedRunes = array(
            'primary_tree' => array(),
            'secondary_tree' => array(),
            'shards' => array(),
        );

        foreach ($runePages as $page) {
            if (!empty($page['active']) && !empty($page['selected_runes'])) {
                $defaultSelectedRunes = $page['selected_runes'];
                break;
            }
        }

        if (empty($defaultSelectedRunes['primary_tree']) && isset($runePages[0]['selected_runes'])) {
            $defaultSelectedRunes = $runePages[0]['selected_runes'];
        }

        return array(
            'rune_pages' => $runePages,
            'selected_runes' => $defaultSelectedRunes,
            'summoner_spells' => array(),
            'items' => array(
                'starting_items' => array(),
                'completed_items' => array(),
                'situational_items' => array(),
            ),
            'debug' => array(
                'tab_count' => count($tabHeaders),
                'active_dom_build_raw' => $activeData,
            )
        );
    }

    protected function buildSelectedRunesForPage(array $tab, array $activeData)
    {
        $primaryRuneId = isset($tab['primary_rune_id']) ? (int)$tab['primary_rune_id'] : 0;
        $secondaryTreeId = isset($tab['secondary_tree_id']) ? (int)$tab['secondary_tree_id'] : 0;

        $primaryTreeId = 0;
        $primaryRuneKey = (string)$primaryRuneId;

        if ($primaryRuneId && isset($this->runeMeta[$primaryRuneKey]['tree'])) {
            $primaryTreeId = (int)$this->runeMeta[$primaryRuneKey]['tree'];
        }

        $primarySelectedIds = $this->getSelectedRuneIdsForTree($primaryTreeId, $activeData['rune_ids']);
        $secondarySelectedIds = $this->getSelectedRuneIdsForTree($secondaryTreeId, $activeData['rune_ids']);

        // ép keystone của primary tab theo icon header
        if ($primaryRuneId) {
            $primarySelectedIds[] = $primaryRuneId;
            $primarySelectedIds = array_values(array_unique($primarySelectedIds));
        }

        return array(
            'primary_tree' => $this->buildTreeOptionsWithSelected($primaryTreeId, $primarySelectedIds, $primaryRuneId),
            'secondary_tree' => $this->buildTreeOptionsWithSelected($secondaryTreeId, $secondarySelectedIds, null),
            'shards' => $this->buildShardsData(isset($activeData['shards']) ? $activeData['shards'] : array())
        );
    }

    protected function getSelectedRuneIdsForTree($treeId, array $selectedRuneIds)
    {
        $result = array();

        foreach ($selectedRuneIds as $runeId) {
            $key = (string)$runeId;

            if (
                isset($this->runeMeta[$key]) &&
                isset($this->runeMeta[$key]['tree']) &&
                (int)$this->runeMeta[$key]['tree'] === (int)$treeId
            ) {
                $result[] = (int)$runeId;
            }
        }

        return array_values(array_unique($result));
    }
    
    protected function buildTreeOptionsWithSelected($treeId, array $selectedRuneIds, $forcedKeystoneId = null)
    {
        $treeKey = (string)$treeId;

        if (!isset($this->treeMeta[$treeKey])) {
            return array(
                'id' => $treeId,
                'name' => '',
                'icon' => '',
                'keystone' => null,
                'keystone_options' => array(),
                'slots' => array()
            );
        }

        $tree = $this->treeMeta[$treeKey];
        $rows = isset($tree['rows']) ? $tree['rows'] : array();

        $result = array(
            'id' => (int)$tree['id'],
            'name' => isset($tree['name']) ? $tree['name'] : '',
            'icon' => "https://blitz-cdn.blitz.gg/runes/all/" . $tree['id'] . ".webp",
            'keystone' => null,
            'keystone_options' => array(),
            'slots' => array()
        );

        foreach ($rows as $rowIndex => $rowRuneIds) {
            $options = array();
            $selected = null;

            foreach ($rowRuneIds as $runeId) {
                $key = (string)$runeId;
                if (!isset($this->runeMeta[$key])) {
                    continue;
                }

                $isSelected = in_array((int)$runeId, $selectedRuneIds, true);

                if ((int)$rowIndex === 0 && $forcedKeystoneId !== null) {
                    $isSelected = ((int)$runeId === (int)$forcedKeystoneId);
                }

                $item = array(
                    'id' => (int)$this->runeMeta[$key]['id'],
                    'key' => isset($this->runeMeta[$key]['key']) ? $this->runeMeta[$key]['key'] : '',
                    'name' => isset($this->runeMeta[$key]['name']) ? $this->runeMeta[$key]['name'] : '',
                    'icon' => "https://blitz-cdn.blitz.gg/runes/all/" . $runeId . ".webp",
                    'selected' => $isSelected,
                );

                if ($item['selected']) {
                    $selected = $item;
                }

                $options[] = $item;
            }

            // nếu không có selected thì chọn option đầu để frontend không bị undefined
            if ($selected === null && !empty($options)) {
                $options[0]['selected'] = true;
                $selected = $options[0];
            }

            if ((int)$rowIndex === 0) {
                $result['keystone_options'] = $options;
                $result['keystone'] = $selected;
            } else {
                $result['slots'][] = $options;
            }
        }

        return $result;
    }

    protected function parseTabHeaders($html)
    {
        $xpath = $this->createXPath($html);

        $tabs = array();
        $tabNodes = $xpath->query("//button[contains(@class,'rune-page-button')]");

        foreach ($tabNodes as $i => $tab) {
            $imgs = $xpath->query(".//div[contains(@class,'runes')]//img", $tab);

            $primaryIcon = $imgs->length > 0 ? $this->nodeAttr($imgs->item(0), 'src') : '';
            $secondaryIcon = $imgs->length > 1 ? $this->nodeAttr($imgs->item(1), 'src') : '';

            $winrateNode = $xpath->query(".//*[contains(@class,'wr-tag')]", $tab)->item(0);
            $gamesNode = $xpath->query(".//*[contains(@class,'games')]", $tab)->item(0);

            $gamesText = $this->nodeText($gamesNode);
            preg_match('/(\d+)/', $gamesText, $m);

            $tabs[] = array(
                'tab_index' => $i,
                'primary_icon' => $primaryIcon,
                'secondary_icon' => $secondaryIcon,
                'primary_rune_id' => $this->extractIdFromWebp($primaryIcon),
                'secondary_tree_id' => $this->extractIdFromWebp($secondaryIcon),
                'winrate_text' => $this->nodeText($winrateNode),
                'games' => isset($m[1]) ? (int)$m[1] : 0,
                'games_text' => $gamesText,
                'active' => $this->containsText($this->nodeAttr($tab, 'class'), 'active'),
            );
        }

        return $tabs;
    }

    protected function extractActiveRunesFromDom($html)
    {
        $xpath = $this->createXPath($html);

        $result = array(
            'primary_tree' => null,
            'secondary_tree' => null,
            'rune_ids' => array(),
            'shards' => array()
        );

        $container = $xpath->query("//div[contains(@class,'rune-trees-container')]")->item(0);
        if (!$container) {
            return $result;
        }

        $primaryTreeImg = $xpath->query(
            ".//div[contains(@class,'rune-tree') and contains(@class,'primary-tree')]//div[contains(@class,'tree-option') and contains(@class,'active')]//img",
            $container
        )->item(0);

        if ($primaryTreeImg) {
            $treeId = $this->extractIdFromWebp($this->nodeAttr($primaryTreeImg, 'src'));
            if ($treeId !== null) {
                $result['primary_tree'] = $treeId;
            }
        }

        $secondaryTreeImg = $xpath->query(
            ".//div[contains(@class,'rune-tree') and contains(@class,'secondary-tree')]//div[contains(@class,'tree-option') and contains(@class,'active')]//img",
            $container
        )->item(0);

        if ($secondaryTreeImg) {
            $treeId = $this->extractIdFromWebp($this->nodeAttr($secondaryTreeImg, 'src'));
            if ($treeId !== null) {
                $result['secondary_tree'] = $treeId;
            }
        }

        $primaryActiveRunes = $xpath->query(
            ".//div[contains(@class,'rune-tree') and contains(@class,'primary-tree')]//div[contains(@class,'tree-row') and not(contains(@class,'shard-row'))]//img[contains(@class,'rune-img') and contains(@class,'active')]",
            $container
        );

        foreach ($primaryActiveRunes as $img) {
            $id = $this->nodeAttr($img, 'data-rune-id');
            if ($id !== '') {
                $result['rune_ids'][] = (int)$id;
            }
        }

        $secondaryActiveRunes = $xpath->query(
            ".//div[contains(@class,'rune-tree') and contains(@class,'secondary-tree')]//div[contains(@class,'tree-row') and not(contains(@class,'shard-row'))]//img[contains(@class,'rune-img') and contains(@class,'active')]",
            $container
        );

        foreach ($secondaryActiveRunes as $img) {
            $id = $this->nodeAttr($img, 'data-rune-id');
            if ($id !== '') {
                $result['rune_ids'][] = (int)$id;
            }
        }

        $activeShards = $xpath->query(
            ".//div[contains(@class,'tree-row') and contains(@class,'shard-row')]//img[contains(@class,'rune-img') and contains(@class,'active')]",
            $container
        );

        foreach ($activeShards as $img) {
            $id = $this->nodeAttr($img, 'data-rune-id');
            if ($id !== '') {
                $result['shards'][] = (int)$id;
            }
        }

        $result['rune_ids'] = array_values(array_unique($result['rune_ids']));
        $result['shards'] = array_values(array_unique($result['shards']));

        return $result;
    }

    protected function buildSelectedRunesFromDom(array $activeData)
    {
        return array(
            'primary_tree' => $this->buildTreeOptions($activeData['primary_tree'], $activeData['rune_ids']),
            'secondary_tree' => $this->buildTreeOptions($activeData['secondary_tree'], $activeData['rune_ids']),
            'shards' => $this->buildShardsData($activeData['shards'])
        );
    }

    protected function buildTreeOptions($treeId, array $selectedRuneIds)
    {
        $treeKey = (string)$treeId;

        if (!isset($this->treeMeta[$treeKey])) {
            return array(
                'id' => $treeId,
                'name' => '',
                'icon' => '',
                'keystone' => null,
                'keystone_options' => array(),
                'slots' => array()
            );
        }

        $tree = $this->treeMeta[$treeKey];
        $rows = isset($tree['rows']) ? $tree['rows'] : array();

        $result = array(
            'id' => (int)$tree['id'],
            'name' => isset($tree['name']) ? $tree['name'] : '',
            'icon' => "https://blitz-cdn.blitz.gg/runes/all/" . $tree['id'] . ".webp",
            'keystone' => null,
            'keystone_options' => array(),
            'slots' => array()
        );

        foreach ($rows as $rowIndex => $rowRuneIds) {
            $options = array();
            $selected = null;

            foreach ($rowRuneIds as $runeId) {
                $key = (string)$runeId;
                if (!isset($this->runeMeta[$key])) {
                    continue;
                }

                $item = array(
                    'id' => (int)$this->runeMeta[$key]['id'],
                    'key' => isset($this->runeMeta[$key]['key']) ? $this->runeMeta[$key]['key'] : '',
                    'name' => isset($this->runeMeta[$key]['name']) ? $this->runeMeta[$key]['name'] : '',
                    'icon' => "https://blitz-cdn.blitz.gg/runes/all/" . $runeId . ".webp",
                    'selected' => in_array((int)$runeId, $selectedRuneIds, true),
                );

                if ($item['selected']) {
                    $selected = $item;
                }

                $options[] = $item;
            }

            if ((int)$rowIndex === 0) {
                $result['keystone_options'] = $options;
                $result['keystone'] = $selected ? $selected : (isset($options[0]) ? $options[0] : null);
            } else {
                $result['slots'][] = $options;
            }
        }

        return $result;
    }

    protected function buildShardsData(array $selectedShardIds)
    {
        $allShardRows = array(
            array(
                array('id' => 5008, 'name' => 'Adaptive Force', 'icon' => 'https://blitz-cdn.blitz.gg/runes/all/5008.webp'),
                array('id' => 5005, 'name' => 'Attack Speed', 'icon' => 'https://blitz-cdn.blitz.gg/runes/all/5005.webp'),
                array('id' => 5007, 'name' => 'Ability Haste', 'icon' => 'https://blitz-cdn.blitz.gg/runes/all/5007.webp'),
            ),
            array(
                array('id' => 5008, 'name' => 'Adaptive Force', 'icon' => 'https://blitz-cdn.blitz.gg/runes/all/5008.webp'),
                array('id' => 5010, 'name' => 'Move Speed', 'icon' => 'https://blitz-cdn.blitz.gg/runes/all/5010.webp'),
                array('id' => 5001, 'name' => 'Health', 'icon' => 'https://blitz-cdn.blitz.gg/runes/all/5001.webp'),
            ),
            array(
                array('id' => 5011, 'name' => 'Tenacity', 'icon' => 'https://blitz-cdn.blitz.gg/runes/all/5011.webp'),
                array('id' => 5013, 'name' => 'Scaling Health', 'icon' => 'https://blitz-cdn.blitz.gg/runes/all/5013.webp'),
                array('id' => 5001, 'name' => 'Health', 'icon' => 'https://blitz-cdn.blitz.gg/runes/all/5001.webp'),
            )
        );

        $result = array();

        foreach ($allShardRows as $rowIndex => $rowOptions) {
            foreach ($rowOptions as &$item) {
                $item['selected'] = isset($selectedShardIds[$rowIndex])
                    && ((int)$selectedShardIds[$rowIndex] === (int)$item['id']);
            }
            unset($item);
            $result[] = $rowOptions;
        }

        return $result;
    }

    protected function createXPath($html)
    {
        $dom = new DOMDocument();
        $dom->loadHTML($html);
        return new DOMXPath($dom);
    }

    protected function containsText($haystack, $needle)
    {
        if ($needle === '') return false;
        return strpos((string)$haystack, (string)$needle) !== false;
    }

    protected function nodeText($node)
    {
        return $node ? $this->cleanText($node->textContent) : '';
    }

    protected function nodeAttr($node, $name)
    {
        if (!$node || !$node->attributes) return '';
        $attr = $node->attributes->getNamedItem($name);
        return $attr ? trim($attr->nodeValue) : '';
    }

    protected function cleanText($text)
    {
        if ($text === null) return '';
        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    protected function extractIdFromWebp($value)
    {
        if (preg_match('/(\d+)\.webp/i', (string)$value, $m)) {
            return (int)$m[1];
        }
        return null;
    }
}
