<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Champion
{
    public function __construct()
    {
    }

    public function get($params = [])
    {
        $tierId = isset($params['tierId']) ? $params['tierId'] : 3;
        $tier   = isset($params['tier']) ? $params['tier'] : 'kr';

        $url = 'https://lol.dakgg.io/api/v1/champion-stats/tiers/'.$tier.'/420440?patch=1608&tierId='.$tierId;

        $res = file_get_contents($url);
        return json_decode($res, true);
    }

    public function getV2($params = [])
    {
        $response = $this->callChampionStatsGraphql([
            'queue'  => 'HOWLING_ABYSS_ARAM',
            'region' => 'WORLD'
        ]);
    
        $columns = $response['data']['executeDatabricksQuery']['payload']['manifest']['schema']['columns'] ?? [];
        $rows    = $response['data']['executeDatabricksQuery']['payload']['result']['dataArray'] ?? [];
    
        if (empty($columns) || empty($rows)) {
            return [];
        }
    
        // map tên cột => vị trí
        $columnMap = [];
        foreach ($columns as $col) {
            if (isset($col['name'], $col['position'])) {
                $columnMap[$col['name']] = $col['position'];
            }
        }
    
        $normalizeRole = function (?string $role): ?string {
            if (!$role) {
                return null;
            }
    
            $map = [
                'TOP'     => 'Top',
                'JUNGLE'  => 'Jungle',
                'MIDDLE'  => 'Mid',
                'MID'     => 'Mid',
                'BOTTOM'  => 'ADC',
                'BOT'     => 'ADC',
                'UTILITY' => 'Support',
                'SUPPORT' => 'Support',
                'ALL'     => 'All',
            ];
    
            $role = strtoupper(trim($role));
            return $map[$role] ?? $role;
        };
    
        $formatPercent = function ($value, int $decimals = 1): ?string {
            if ($value === null || $value === '') {
                return null;
            }
    
            return number_format(((float)$value) * 100, $decimals) . '%';
        };
    
        $formatNumber = function ($value): ?string {
            if ($value === null || $value === '') {
                return null;
            }
    
            return number_format((float)$value, 0, '.', ',');
        };
    
        $calcPatchWrChange = function ($currentWinRate, $previousPatchStats): ?string {
            if ($currentWinRate === null || $currentWinRate === '' || empty($previousPatchStats)) {
                return null;
            }
    
            if (is_string($previousPatchStats)) {
                $decoded = json_decode($previousPatchStats, true);
                $previousPatchStats = is_array($decoded) ? $decoded : [];
            }
    
            if (!is_array($previousPatchStats)) {
                return null;
            }
    
            $prev = $previousPatchStats['win_rate'] ?? null;
            if ($prev === null || $prev === '') {
                return null;
            }
    
            $diff = ((float)$currentWinRate - (float)$prev) * 100;
            $sign = $diff > 0 ? '+' : '';
    
            return $sign . number_format($diff, 1) . '%';
        };
    
        $getValue = function (array $row, string $columnName) use ($columnMap) {
            if (!isset($columnMap[$columnName])) {
                return null;
            }
    
            $index = $columnMap[$columnName];
            return $row[$index] ?? null;
        };
    
        // sort theo win_rate giảm dần
        usort($rows, function ($a, $b) use ($getValue) {
            $winRateA = (float)($getValue($a, 'win_rate') ?? 0);
            $winRateB = (float)($getValue($b, 'win_rate') ?? 0);
    
            return $winRateB <=> $winRateA;
        });
    
        $data = [];
    
        foreach ($rows as $index => $row) {
            $championId         = $getValue($row, 'champion_id');
            $roleRaw            = $getValue($row, 'individual_position');
            $tier               = $getValue($row, 'champion_role_tier');
            $winRate            = $getValue($row, 'win_rate');
            $pickRate           = $getValue($row, 'pick_rate');
            $banRate            = $getValue($row, 'champion_ban_rate');
            $games              = $getValue($row, 'games');
            $previousPatchStats = $getValue($row, 'previous_patch_stats');
        
            $item = [
                'rank'            => $index + 1,
                'champion_id'     => $championId !== null ? (int)$championId : null,
                'role'            => $normalizeRole($roleRaw),
                'role_icon'       => null,
                'name'            => null,
                'url'             => null,
                'image'           => null,
                'tier'            => $tier !== null && $tier !== '' ? 'Tier ' . $tier : null,
                'tier_icon'       => null,
                'win_rate' => number_format(((float)$winRate) * 100, 1) . '%',
                'patch_wr_change' => $calcPatchWrChange($winRate, $previousPatchStats),
                'ban_rate'        => $formatPercent($banRate),
                'pick_rate'       => $formatPercent($pickRate),
                'matches'         => $formatNumber($games),
            ];
        }
       
        return $data;
    }

    public function getV3($params = []) {
      

        $url = 'https://blitz.gg/lol/champions/overview?role=ALL';
        $res = file_get_contents($url);

        libxml_use_internal_errors(true);

        $dom = new DOMDocument();
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $res);
        $xpath = new DOMXPath($dom);

        $rows = $xpath->query("//tbody/tr[contains(@class,'data-row')]");
        $data = [];

        foreach ($rows as $row) {
            $cells = $xpath->query(".//td", $row);

            $rank = trim($xpath->evaluate("string(.//td[@data-sort-key='index']//div)", $row));
            $role = trim($xpath->evaluate("string(.//td[@data-sort-key='role']//img/@alt)", $row));
            $roleIcon = trim($xpath->evaluate("string(.//td[@data-sort-key='role']//img/@src)", $row));
            $name = trim($xpath->evaluate("string(.//td[@data-sort-key='name']//span[contains(@class,'champion-name')])", $row));
            $url = trim($xpath->evaluate("string(.//td[@data-sort-key='name']//a/@href)", $row));
            $image = trim($xpath->evaluate("string(.//td[@data-sort-key='name']//img/@src)", $row));
            $tier = trim($xpath->evaluate("string(.//td[@data-sort-key='tier']//img/@alt)", $row));
            $tierIcon = trim($xpath->evaluate("string(.//td[@data-sort-key='tier']//img/@src)", $row));
            $winRate = trim($xpath->evaluate("string(.//td[@data-sort-key='winrate']//div)", $row));
            $wrChange = trim($xpath->evaluate("string(.//td[@data-sort-key='wrChange']//span[contains(@class,'diff')])", $row));
            $banRate = trim($xpath->evaluate("string(.//td[@data-sort-key='banRate']//div)", $row));
            $pickRate = trim($xpath->evaluate("string(.//td[@data-sort-key='pickRate']//div)", $row));
            $matches = trim($xpath->evaluate("string(.//td[@data-sort-key='matches']//div)", $row));

            $data[] = [
                'rank' => (int)$rank,
                'role' => $role,
                'role_icon' => $roleIcon,
                'name' => $name,
                'url' => $url,
                'image' => $image,
                'tier' => $tier,
                'tier_icon' => $tierIcon,
                'win_rate' => $winRate,
                'patch_wr_change' => $wrChange,
                'ban_rate' => $banRate,
                'pick_rate' => $pickRate,
                'matches' => $matches,
            ];
        }
        return $data;
    }

    public function buildDetail($params = []) {
        $champion =  $params['champion'];
        $base = 'https://blitz.gg/lol/champions/' . urlencode($champion) . '/build';
        $query = http_build_query([
            'role'   => $params['role'] ?? 'SUPPORT',
            'tier'   => $params['tier'] ?? 'EMERALD+',
            'matchup'   => $params['matchup'] ?? '',
            'region' => $params['region'] ?? 'WORLD'
        ]);
        $url = $base . '?' . $query;;
        return $this->getDetail($url);
    }

    public function urfDetail($params = []) {
        $champion =  $params['champion'];
        $base = 'https://blitz.gg/lol/champions/' . urlencode($champion) . '/urf';
        $query = http_build_query([
            'region' => $params['region'] ?? 'WORLD'
        ]);
        $url = $base . '?' . $query;;
        return $this->getDetail($url);
    }

    public function aramDetail($params = []) {
        $champion =  $params['champion'];
        $base = 'https://blitz.gg/lol/champions/' . urlencode($champion) . '/aram';
        $query = http_build_query([
            'region' => $params['region'] ?? 'WORLD'
        ]);
        $url = $base . '?' . $query;;
        return $this->getDetail($url);
    }

    public function getDetail($url) {
        $html = file_get_contents($url);
        libxml_use_internal_errors(true);

        $dom = new DOMDocument();
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
        $xpath = new DOMXPath($dom);

        /**
         * Lấy text an toàn
         */
        function xText(DOMXPath $xpath, DOMNode $context, string $query): string {
            return trim($xpath->evaluate("string($query)", $context));
        }

        /**
         * Lấy attr an toàn
         */
        function xAttr(DOMXPath $xpath, DOMNode $context, string $query): string {
            return trim($xpath->evaluate("string($query)", $context));
        }

        /**
         * Parse ID từ URL ảnh rune/item/spell
         * vd: https://.../8214.webp => 8214
         */
        function getIdFromImage(string $url): ?int {
            if (preg_match('/\/(\d+)\.webp$/', $url, $m)) {
                return $m[1];
            }
            return null;
        }

        /**
         * Parse ID summoner spell
         * vd: /summoner-spells/4.webp => 4
         */
        function getSpellIdFromUrl(string $url): ?int {
            if (preg_match('/\/(\d+)\.webp$/', $url, $m)) {
                return $m[1];
            }
            return null;
        }

        $data = [
            'patch' => null,
            'rune_pages' => [],
            'selected_runes' => [
                'primary_tree' => [],
                'secondary_tree' => [],
                'shards' => [],
            ],
            'summoner_spells' => [],
            'items' => [
                'starting_items' => [],
                'build_order' => [],
                'completed_items' => [],
                'situational_items' => [],
            ],
            'skill_order' => [
                'max_order' => [],
                'stats' => [],
                'levels' => [],
            ],
        ];

        /**
         * Root box
         */
        $rootNode = $xpath->query("//div[contains(@class,'selected-build')]")->item(0);

        if ($rootNode) {
        /**
         * 1. Patch
         */
        $data['patch'] = xText($xpath, $rootNode, ".//span[contains(@class,'build-patch')]");

        /**
         * 2. Rune pages (các nút bên trên)
         */
        $runePageButtons = $xpath->query(".//div[contains(@class,'rune-page-buttons')]//button[contains(@class,'rune-page-button')]", $rootNode);

        foreach ($runePageButtons as $btn) {
            $primaryImg = xAttr($xpath, $btn, ".//div[contains(@class,'runes')]/img[1]/@src");
            $secondaryImg = xAttr($xpath, $btn, ".//div[contains(@class,'secondary')]//img/@src");
            $winRate = xText($xpath, $btn, ".//span[contains(@class,'winrate')]");
            $gamesText = xText($xpath, $btn, ".//span[contains(@class,'games')]");
            $number = (int) str_replace(',', '', preg_replace('/[^\d,]/', '', $gamesText));

            $class = $btn->attributes->getNamedItem('class')->nodeValue ?? '';

            $isActive = strpos($class, 'active') !== false;
    
            $data['rune_pages'][] = [
                'primary_rune_id' => getIdFromImage($primaryImg),
                'primary_rune_img' => $primaryImg,
                'secondary_tree_id' => getIdFromImage($secondaryImg),
                'secondary_tree_img' => $secondaryImg,
                'win_rate' => $winRate,
                'games' => $number,
                'active' => $isActive,
            ];
        }

        /**
         * 3. Selected runes
         * - primary tree
         * - secondary tree
         * - shards
         */
        $runeTrees = $xpath->query(".//div[contains(@class,'rune-tree')]", $rootNode);

        if ($runeTrees->length >= 1) {
            $primaryTree = $runeTrees->item(0);

            $activeTreeOption = $xpath->query(".//div[contains(@class,'tree-options')]//div[contains(@class,'tree-option') and contains(@class,'active')][1]", $primaryTree)->item(0);
            if ($activeTreeOption) {
                $treeIcon = xAttr($xpath, $activeTreeOption, ".//img/@src");
                $treeName = xAttr($xpath, $activeTreeOption, ".//img/@alt");

                $data['selected_runes']['primary_tree'] = [
                    'id' => getIdFromImage($treeIcon),
                    'name' => $treeName,
                    'icon' => $treeIcon,
                    'keystone' => [],
                    'slots' => [],
                ];
            }

            $rows = $xpath->query(".//div[contains(@class,'tree-row') and not(contains(@class,'shard-row'))]", $primaryTree);

            foreach ($rows as $rowIndex => $row) {
                $activeRune = $xpath->query(".//img[contains(@class,'active')]", $row)->item(0);
                if (!$activeRune) {
                    continue;
                }

                $src = $activeRune->getAttribute('src');
                $alt = $activeRune->getAttribute('alt');
                $id = $activeRune->getAttribute('data-rune-id');

                $rune = [
                    'id' => $id !== '' ? $id : getIdFromImage($src),
                    'name' => $alt,
                    'icon' => $src,
                ];

                if ($rowIndex === 0) {
                    $data['selected_runes']['primary_tree']['keystone'] = $rune;
                } else {
                    $data['selected_runes']['primary_tree']['slots'][] = $rune;
                }
            }
        }

        if ($runeTrees->length >= 2) {
            $secondaryTree = $runeTrees->item(1);

            $activeTreeOption = $xpath->query(".//div[contains(@class,'tree-options')]//div[contains(@class,'tree-option') and contains(@class,'active')][1]", $secondaryTree)->item(0);
            if ($activeTreeOption) {
                $treeIcon = xAttr($xpath, $activeTreeOption, ".//img/@src");
                $treeName = xAttr($xpath, $activeTreeOption, ".//img/@alt");

                $data['selected_runes']['secondary_tree'] = [
                    'id' => getIdFromImage($treeIcon),
                    'name' => $treeName,
                    'icon' => $treeIcon,
                    'slots' => [],
                ];
            }

            $rows = $xpath->query(".//div[contains(@class,'tree-row') and not(contains(@class,'shard-row'))]", $secondaryTree);

            foreach ($rows as $row) {
                $activeRune = $xpath->query(".//img[contains(@class,'active')]", $row)->item(0);
                if (!$activeRune) {
                    continue;
                }

                $src = $activeRune->getAttribute('src');
                $alt = $activeRune->getAttribute('alt');
                $id = $activeRune->getAttribute('data-rune-id');

                $data['selected_runes']['secondary_tree']['slots'][] = [
                    'id' => $id !== '' ? $id : getIdFromImage($src),
                    'name' => $alt,
                    'icon' => $src,
                ];
            }

            $shardRows = $xpath->query(".//div[contains(@class,'shard-row')]", $secondaryTree);

            foreach ($shardRows as $row) {
                $activeShard = $xpath->query(".//img[contains(@class,'active')]", $row)->item(0);
                if (!$activeShard) {
                    continue;
                }

                $src = $activeShard->getAttribute('src');
                $alt = $activeShard->getAttribute('alt');
                $id = $activeShard->getAttribute('data-rune-id');

                $data['selected_runes']['shards'][] = [
                    'id' => $id !== '' ? $id : getIdFromImage($src),
                    'name' => $alt,
                    'icon' => $src,
                ];
            }
        }

        /**
         * 4. Summoner Spells
         */
        $spellButtons = $xpath->query(".//div[contains(@class,'summoner-spells')]//button[contains(@class,'summoner-spell-button')]", $rootNode);

        foreach ($spellButtons as $btn) {
            $imgs = $xpath->query(".//div[contains(@class,'imgs')]//img", $btn);
            $spells = [];

            foreach ($imgs as $img) {
                $src = $img->getAttribute('src');
                $spells[] = [
                    'id' => getSpellIdFromUrl($src),
                    'icon' => $src,
                ];
            }

            $winRate = xText($xpath, $btn, ".//span[contains(@class,'winrate')]");
            $gamesText = xText($xpath, $btn, ".//span[contains(@class,'games')]");
            $number = (int) str_replace(',', '', preg_replace('/[^\d,]/', '', $gamesText));

            $class = $btn->attributes->getNamedItem('class')->nodeValue ?? '';
            $isActive = strpos($class, 'active') !== false;

            $data['summoner_spells'][] = [
                'spells' => $spells,
                'win_rate' => $winRate,
                'games' => $number,
                'active' => $isActive,
            ];
        }

        /**
         * 5. Items
         */
        $itemGroups = $xpath->query(".//div[contains(@class,'items-group')]", $rootNode);

        foreach ($itemGroups as $group) {
            $title = strtolower(xText($xpath, $group, ".//span[contains(@class,'items-group--title')]"));

            $key = null;
            if (strpos($title, 'starting items') !== false) {
                $key = 'starting_items';
            } elseif (strpos($title, 'build order') !== false) {
                $key = 'build_order';
            } elseif (strpos($title, 'completed items') !== false) {
                $key = 'completed_items';
            } elseif (strpos($title, 'situational items') !== false) {
                $key = 'situational_items';
            }

            if (!$key) {
                continue;
            }

            $imgs = $xpath->query(".//div[contains(@class,'items-list')]//img[contains(@class,'item-img')]", $group);

            foreach ($imgs as $img) {
                $src = $img->getAttribute('src');
                $alt = $img->getAttribute('alt');

                $data['items'][$key][] = [
                    'id' => getIdFromImage($src),
                    'name' => $alt,
                    'icon' => $src,
                ];
            }
        }

        /**
         * 6. Skill Order
         */
        $skillContainer = $xpath->query(".//div[contains(@class,'skill-order-container')]", $rootNode)->item(0);

        if ($skillContainer) {
            $wr = xText($xpath, $skillContainer, ".//div[contains(@class,'skill-order-stats')]//span[contains(@class,'wr-tag')]");
            $gamesText = xText($xpath, $skillContainer, ".//div[contains(@class,'skill-order-stats')]//p");
            preg_match('/(\d+)/i', $gamesText, $gm);

            $data['skill_order']['stats'] = [
                'win_rate' => $wr,
                'games' => isset($gm[1]) ? $gm[1] : 0,
            ];

            $maxAbilities = $xpath->query(".//div[contains(@class,'skill-max-order')]//div[contains(@class,'skill-max-ability')]", $skillContainer);
            foreach ($maxAbilities as $ability) {
                $img = xAttr($xpath, $ability, ".//img/@src");
                $name = xAttr($xpath, $ability, ".//img/@alt");
                $key = strtoupper(trim(xText($xpath, $ability, ".//span[contains(@class,'ability-key')]")));

                $data['skill_order']['max_order'][] = [
                    'key' => $key,
                    'name' => $name,
                    'icon' => $img,
                ];
            }

            /**
             * Grid level 1 -> 18
             * Mỗi level có 4 cột Q/W/E/R
             */
            $grid = $xpath->query(".//div[contains(@class,'skill-order-grid')]", $skillContainer)->item(0);

            if ($grid) {
                /**
                 * Lấy icon từ header grid: Passive, Q, W, E, R
                 */
                $gridHeaderIcons = [];
                $headerNodes = $xpath->query("./div[position() <= 5]", $grid);

                $headerKeys = ['P', 'Q', 'W', 'E', 'R'];
                foreach ($headerNodes as $index => $headerNode) {
                    $img = xAttr($xpath, $headerNode, ".//img/@src");
                    $name = xAttr($xpath, $headerNode, ".//img/@alt");

                    if (isset($headerKeys[$index]) && $img) {
                        $gridHeaderIcons[$headerKeys[$index]] = [
                            'key' => $headerKeys[$index],
                            'name' => $name ?: $headerKeys[$index],
                            'icon' => $img,
                        ];
                    }
                }

                $children = [];
                foreach ($grid->childNodes as $child) {
                    if ($child->nodeType === XML_ELEMENT_NODE && $child->nodeName === 'div') {
                        $children[] = $child;
                    }
                }

                // Bỏ 5 ô header đầu tiên
                $children = array_slice($children, 5);

                // Mỗi level là 5 ô: level + Q + W + E + R
                for ($i = 0; $i + 4 < count($children); $i += 5) {
                    $levelNode = $children[$i];
                    $qNode = $children[$i + 1];
                    $wNode = $children[$i + 2];
                    $eNode = $children[$i + 3];
                    $rNode = $children[$i + 4];

                    $level = trim($levelNode->textContent);
                    $qText = strtoupper(trim($qNode->textContent));
                    $wText = strtoupper(trim($wNode->textContent));
                    $eText = strtoupper(trim($eNode->textContent));
                    $rText = strtoupper(trim($rNode->textContent));

                    $picked = null;
                    if ($qText === 'Q') {
                        $picked = 'Q';
                    } elseif ($wText === 'W') {
                        $picked = 'W';
                    } elseif ($eText === 'E') {
                        $picked = 'E';
                    } elseif ($rText === 'R') {
                        $picked = 'R';
                    }

                    if ($level !== '') {
                        $data['skill_order']['levels'][] = [
                            'level' => (int)$level,
                            'upgrade' => $picked,
                        ];
                    }
                }

                /**
                 * Đồng bộ icon/name từ grid header vào max_order
                 * để không bị thiếu icon R
                 */
                $existingSkillMap = [];
                if (!empty($data['skill_order']['max_order'])) {
                    foreach ($data['skill_order']['max_order'] as $skill) {
                        $key = strtoupper(trim($skill['key'] ?? ''));
                        if ($key !== '') {
                            $existingSkillMap[$key] = $skill;
                        }
                    }
                }

                foreach (['Q', 'W', 'E', 'R'] as $skillKey) {
                    if (!isset($existingSkillMap[$skillKey]) && !empty($gridHeaderIcons[$skillKey])) {
                        $existingSkillMap[$skillKey] = $gridHeaderIcons[$skillKey];
                    } elseif (
                        isset($existingSkillMap[$skillKey]) &&
                        empty($existingSkillMap[$skillKey]['icon']) &&
                        !empty($gridHeaderIcons[$skillKey]['icon'])
                    ) {
                        $existingSkillMap[$skillKey]['icon'] = $gridHeaderIcons[$skillKey]['icon'];
                    }

                    if (
                        isset($existingSkillMap[$skillKey]) &&
                        empty($existingSkillMap[$skillKey]['name']) &&
                        !empty($gridHeaderIcons[$skillKey]['name'])
                    ) {
                        $existingSkillMap[$skillKey]['name'] = $gridHeaderIcons[$skillKey]['name'];
                    }
                }

                $data['skill_order']['max_order'] = array_values($existingSkillMap);
            }
        }
    }
    
        function getNodeText($xpath, $query) {
            $node = $xpath->query($query)->item(0);
            return $node ? trim(preg_replace('/\s+/', ' ', $node->textContent)) : '';
        }
        
        function getNodeAttr($xpath, $query, $attr) {
            $node = $xpath->query($query)->item(0);
            return ($node && $node->attributes->getNamedItem($attr))
                ? trim($node->getAttribute($attr))
                : '';
        }
        
        $data['header'] = [
            'champion_name' => getNodeText($xpath, '//h1[contains(@class,"title")]//text()[normalize-space()][1]/parent::*'),
            'champion_image' => getNodeAttr($xpath, '(//img[contains(@class,"champ-img")])[1]', 'src'),
            'champion_alt' => getNodeAttr($xpath, '(//img[contains(@class,"champ-img")])[1]', 'alt'),
            'tier_icon' => getNodeAttr($xpath, '(//div[contains(@class,"tier-icon")]//img)[1]', 'src'),
            'tier_alt' => getNodeAttr($xpath, '(//div[contains(@class,"tier-icon")]//img)[1]', 'alt'),
            'title_caption' => getNodeText($xpath, '(//span[contains(@class,"title-caption")])[1]'),
            'subtitle' => getNodeText($xpath, '(//div[contains(@class,"subtitle-container")]//span[last()])[1]'),
            'share_button_exists' => $xpath->query('//button[contains(@class,"share-button")]')->length > 0,
            'share_button_id' => getNodeAttr($xpath, '(//div[contains(@class,"tooltip-trigger")])[1]', 'id'),
            'border_color_style' => getNodeAttr($xpath, '(//div[contains(@class,"image-frame")])[1]', 'style'),
        ];

        $data['similar_champions'] = [
            'title' => getNodeText($xpath, '(//section[contains(@class,"similar-champions-container")]//header//*[contains(@class,"title")])[1]'),
            'subtitle' => getNodeText($xpath, '(//section[contains(@class,"similar-champions-container")]//header//*[contains(@class,"subtitle")])[1]'),
            'items' => []
        ];
        
        $championNodes = $xpath->query('//section[contains(@class,"similar-champions-container")]//a[contains(@class,"champion")]');
        
        foreach ($championNodes as $node) {
            $imgNode = $xpath->query('.//img[contains(@class,"champ-img")]', $node)->item(0);
            $nameNode = $xpath->query('.//*[contains(@class,"name")]', $node)->item(0);
        
            $data['similar_champions']['items'][] = [
                'name' => $nameNode ? trim(preg_replace('/\s+/', ' ', $nameNode->textContent)) : '',
                'image' => $imgNode ? trim($imgNode->getAttribute('src')) : '',
                'alt' => $imgNode ? trim($imgNode->getAttribute('alt')) : '',
                'href' => trim($node->getAttribute('href')),
            ];
        }
        

        function cleanText($text) {
            return trim(preg_replace('/\s+/', ' ', $text));
        }
        
        $data['champion_stats'] = [
            'tier_icon' => '',
            'tier_alt' => '',
            'tier_text' => '',
            'win_rate' => '',
            'win_rate_change' => '',
            'win_rate_change_direction' => '',
            'pick_rate' => '',
            'ban_rate' => '',
            'matches' => '',
        ];
        
        $statNodes = $xpath->query('//div[contains(@class,"champion-stats")]//div[contains(@class,"stat")]');
        
        foreach ($statNodes as $statNode) {
            $labelNode = $xpath->query('.//span[contains(@class,"stat-label")]', $statNode)->item(0);
            $valueNode = $xpath->query('.//*[contains(@class,"stat-value")]', $statNode)->item(0);
            $imgNode   = $xpath->query('.//img[contains(@class,"tier-icon")]', $statNode)->item(0);
        
            $label = $labelNode ? cleanText($labelNode->textContent) : '';
        
            switch (strtolower($label)) {
                case 'tier':
                    $data['champion_stats']['tier_icon'] = $imgNode ? trim($imgNode->getAttribute('src')) : '';
                    $data['champion_stats']['tier_alt'] = $imgNode ? trim($imgNode->getAttribute('alt')) : '';
                    $data['champion_stats']['tier_text'] = trim(str_replace('Tier', '', $data['champion_stats']['tier_alt']));
                    break;
        
                case 'win rate':
                    $data['champion_stats']['win_rate'] = $valueNode ? cleanText($valueNode->textContent) : '';
                    break;
        
                case 'win rate change':
                    $data['champion_stats']['win_rate_change'] = $valueNode ? cleanText($valueNode->textContent) : '';
                    $classAttr = $valueNode ? $valueNode->getAttribute('class') : '';
                    if (strpos($classAttr, 'down') !== false) {
                        $data['champion_stats']['win_rate_change_direction'] = 'down';
                    } elseif (strpos($classAttr, 'up') !== false) {
                        $data['champion_stats']['win_rate_change_direction'] = 'up';
                    } else {
                        $data['champion_stats']['win_rate_change_direction'] = 'neutral';
                    }
                    break;
        
                case 'pick rate':
                    $data['champion_stats']['pick_rate'] = $valueNode ? cleanText($valueNode->textContent) : '';
                    break;
        
                case 'ban rate':
                    $data['champion_stats']['ban_rate'] = $valueNode ? cleanText($valueNode->textContent) : '';
                    break;
        
                case 'matches':
                    $data['champion_stats']['matches'] = $valueNode ? cleanText($valueNode->textContent) : '';
                    break;
            }
        }

        /**
         * 3.2 Dùng service để bổ sung dữ liệu cho các tab còn lại
         * - KHÔNG phá code cũ
         * - Chỉ merge thêm selected_runes vào rune_pages
         */
        $CI =& get_instance();
        $CI->load->library('BlitzBuildParserService');

        try {
            // load meta rune (bắt buộc để build tree)
            $CI->blitzbuildparserservice->loadRunesSimpleFromFile(
                'assets/json/runes-vi.json'
            );

            // parse toàn bộ HTML
            $serviceData = $CI->blitzbuildparserservice->parse($html);
            
            // nếu service có rune_pages
            if (!empty($serviceData['rune_pages'])) {

                foreach ($data['rune_pages'] as $index => $page) {

                    // 1. Nếu service có selected_runes riêng cho tab
                    if (!empty($serviceData['rune_pages'][$index]['selected_runes'])) {
                        $data['rune_pages'][$index]['selected_runes'] =
                            $serviceData['rune_pages'][$index]['selected_runes'];
                    }
                    // 2. fallback về selected_runes đã parse từ DOM (code cũ)
                    else {
                        $data['rune_pages'][$index]['selected_runes'] =
                            $data['selected_runes'];
                    }
                }
            }
            // nếu service fail thì fallback toàn bộ về DOM
            else {
                foreach ($data['rune_pages'] as $index => $page) {
                    $data['rune_pages'][$index]['selected_runes'] =
                        $data['selected_runes'];
                }
            }

        } catch (Exception $e) {
            // fallback an toàn
            foreach ($data['rune_pages'] as $index => $page) {
                $data['rune_pages'][$index]['selected_runes'] =
                    $data['selected_runes'];
            }

            $data['build_debug']['service_error'] = $e->getMessage();
        }

        return $data;
    }

    function callChampionStatsGraphql($params = array(), $timeout = 60)
    {
        $baseUrl = 'https://datalake.v2.iesdev.com/graphql';

        $graphqlQuery = <<<'GQL'
    query ChampionsStats($queue:String! $tier:String $role:String $championId:String $region:String){
    executeDatabricksQuery(
        game:LEAGUE
        queryName:"prod_champion_postmatch_stats"
        params:[
        {name:"queue_id",value:$queue}
        {name:"tier",value:$tier}
        {name:"individual_position",value:$role}
        {name:"champion_id",value:$championId}
        {name:"region",value:$region}
        ]
    ){
        metadata{
        byteSize
        lastModified
        statement
        parameters
        }
        payload
    }
    }
    GQL;

        $variables = array(
            'queue'      => isset($params['queue']) ? $params['queue'] : 'HOWLING_ABYSS_ARAM',
            'tier'       => isset($params['tier']) ? $params['tier'] : null,
            'role'       => isset($params['role']) ? $params['role'] : null,
            'championId' => isset($params['championId']) ? $params['championId'] : null,
            'region'     => isset($params['region']) ? $params['region'] : 'WORLD',
        );

        $url = $baseUrl . '?' . http_build_query(array(
            'query' => $graphqlQuery,
            'variables' => json_encode($variables, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        ));

        $headers = array(
            'accept: */*',
            'accept-language: en-US,en;q=0.9,vi;q=0.8',
            'origin: https://blitz.gg',
            'priority: u=1, i',
            'referer: https://blitz.gg/',
            'sec-ch-ua: "Google Chrome";v="147", "Not.A/Brand";v="8", "Chromium";v="147"',
            'sec-ch-ua-mobile: ?0',
            'sec-ch-ua-platform: "macOS"',
            'sec-fetch-dest: empty',
            'sec-fetch-mode: cors',
            'sec-fetch-site: cross-site',
            'user-agent: Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36'
        );

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => $headers,
        ));

        $response = curl_exec($curl);
        $error = curl_error($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        curl_close($curl);

        return json_decode($response, true);
    }
}
