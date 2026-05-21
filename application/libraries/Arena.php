<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Arena
{
    public function __construct()
    {
    }

    public function get($champName)
    {
        $url = 'https://blitz.gg/lol/champions/' . $champName . '/arena';
        $html = file_get_contents($url);
    
        libxml_use_internal_errors(true);
    
        $dom = new DOMDocument();
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
        $xpath = new DOMXPath($dom);
    
        $result = [
            'header' => [],
            'stats' => [],
            'items' => [],
            'augments' => [],
            'counter_champions_left' => [],
            'counter_champions_right' => [],
            'starting_boots' => [],
            'wide_items' => []
        ];
    
        // =========================
        // STATS
        // =========================
        $stats = $xpath->query('//div[contains(@class, "stat")]');
        foreach ($stats as $stat) {
            $labelNode = $xpath->query('.//span[contains(@class, "stat-label")]', $stat)->item(0);
            if (!$labelNode) {
                continue;
            }
    
            $label = trim($labelNode->textContent);
            $valueNode = $xpath->query('.//span[contains(@class, "stat-value")]', $stat)->item(0);
    
            if ($valueNode) {
                $value = trim($valueNode->textContent);
            } else {
                $imgNode = $xpath->query('.//img', $stat)->item(0);
                $value = $imgNode ? trim($imgNode->getAttribute('alt')) : null;
            }
    
            $result['stats'][$label] = $value;
        }
    
        // =========================
        // ITEMS: Prismatics / Starting & Boots / Common Items
        // =========================
        $sections = $xpath->query('//section[contains(@class, "items")]/*');
    
        foreach ($sections as $section) {
            $titleNode = $xpath->query('.//span[contains(@class, "section-title")]', $section)->item(0);
            if (!$titleNode) {
                continue;
            }
    
            $sectionTitle = trim($titleNode->textContent);
            $result['items'][$sectionTitle] = [];
    
            $items = $xpath->query('.//div[contains(@class, "item")]', $section);
    
            foreach ($items as $item) {
                $name = $this->getText($xpath, $item, './/span[contains(@class, "name")]');
                if (!$name) {
                    continue;
                }
    
                $pickrateRaw = $this->getText($xpath, $item, './/span[contains(@class, "pickrate")]');
                preg_match('/[\d.]+%/', $pickrateRaw ?? '', $matches);
                $pickrate = $matches[0] ?? null;
    
                // item thường dùng item-img, augment dùng augment-img
                $image = $this->getAttr($xpath, $item, './/img[contains(@class, "item-img")]', 'src');
                if (!$image) {
                    $image = $this->getAttr($xpath, $item, './/img[contains(@class, "augment-img")]', 'src');
                }
    
                $tier = $this->getAttr($xpath, $item, './/img[contains(@class, "tier-icon")]', 'alt');
    
                $result['items'][$sectionTitle][] = [
                    'name' => $name,
                    'pickrate' => $pickrate,
                    'image' => $image,
                    'tier' => $tier,
                    'tooltip' => [
                        'title' => $name,
                        'desc' => $pickrate ? 'Tỷ lệ chọn: ' . $pickrate : 'Chưa có dữ liệu',
                        'stats' => array_values(array_filter([
                            $tier ? 'Xếp hạng: ' . $tier : null,
                        ])),
                    ]
                ];
            }
        }
    
        // =========================
        // AUGMENTS
        // =========================
        $sectionTitle = $this->getText($xpath, $dom, '//span[@id="augments"]');
    
        if ($sectionTitle) {
            $items = $xpath->query('//section[.//span[@id="augments"]]//div[contains(@class, "item")]');
    
            foreach ($items as $item) {
                $name = $this->getText($xpath, $item, './/span[contains(@class, "name")]');
                if (!$name) {
                    continue;
                }
    
                $pickrateRaw = $this->getText($xpath, $item, './/span[contains(@class, "pickrate")]');
                preg_match('/[\d.]+%/', $pickrateRaw ?? '', $matches);
                $pickrate = $matches[0] ?? null;
    
                $image = $this->getAttr($xpath, $item, './/img[contains(@class, "augment-img")]', 'src');
                $tier = $this->getAttr($xpath, $item, './/img[contains(@class, "tier-icon")]', 'alt');
    
                $result['augments'][] = [
                    'name' => $name,
                    'pickrate' => $pickrate,
                    'image' => $image,
                    'tier' => $tier,
                    'tooltip' => [
                        'title' => $name,
                        'desc' => $pickrate ? 'Tỷ lệ chọn: ' . $pickrate : 'Chưa có dữ liệu',
                        'stats' => array_values(array_filter([
                            $tier ? 'Xếp hạng: ' . $tier : null,
                        ])),
                    ]
                ];
            }
        }
    
        // =========================
        // HEADER
        // =========================
        $headerNode = $xpath->query('//header[contains(@class, "page-header")]')->item(0);
    
        if ($headerNode) {
            $titleText = $this->getText($xpath, $headerNode, './/h1[contains(@class, "title")]');
            $caption = $this->getText($xpath, $headerNode, './/span[contains(@class, "title-caption")]');
            $subtitle = $this->getText($xpath, $headerNode, './/span[contains(@class, "subtitle")]');
            $championImage = $this->getAttr($xpath, $headerNode, './/img[contains(@class, "champ-img")]', 'src');
            $championAlt = $this->getAttr($xpath, $headerNode, './/img[contains(@class, "champ-img")]', 'alt');
            $tier = $this->getAttr($xpath, $headerNode, './/div[contains(@class, "tier-icon")]//img[contains(@class, "tier-icon")]', 'alt');
    
            if ($titleText && $caption) {
                $titleText = trim(str_replace($caption, '', $titleText));
            }
    
            $result['header'] = [
                'name' => $titleText ?: $championAlt,
                'champion_alt' => $championAlt,
                'title_caption' => $caption,
                'subtitle' => $subtitle,
                'champion_image' => $championImage,
                'tier_alt' => $tier
            ];
        }
    
        return $result;
    }

    function getText(DOMXPath $xpath, DOMNode $contextNode, string $query): ?string
    {
        $node = $xpath->query($query, $contextNode)->item(0);
        return $node ? trim($node->textContent) : null;
    }

    function getAttr(DOMXPath $xpath, DOMNode $contextNode, string $query, string $attr): ?string
    {
        $node = $xpath->query($query, $contextNode)->item(0);
        return $node ? trim($node->getAttribute($attr)) : null;
    }
}