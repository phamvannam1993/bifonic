<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view('includes/head')?>
<link rel="stylesheet" href="/assets/css/champoin_list.css?v=<?=time()?>">
<style>
.space {
   margin-left:10px
}
</style>
<?php

if (!empty($champions)) {
    usort($champions, function ($a, $b) {
        $rankA = isset($a['playRank']) ? (int)$a['playRank'] : PHP_INT_MAX;
        $rankB = isset($b['playRank']) ? (int)$b['playRank'] : PHP_INT_MAX;

        if ($rankA === $rankB) {
            $scoreA = isset($a['tierRankScore']) ? (float)$a['tierRankScore'] : 0;
            $scoreB = isset($b['tierRankScore']) ? (float)$b['tierRankScore'] : 0;
            return $scoreB <=> $scoreA;
        }

        return $rankA <=> $rankB;
    });
}

function get_position_label($position)
{
    $map = [
        'TOP'     => 'Top',
        'JUNGLE'  => 'Jug',
        'MIDDLE'  => 'Mid',
        'BOTTOM'  => 'Bot',
        'UTILITY' => 'Sp',
    ];

    return isset($map[$position]) ? $map[$position] : $position;
}

function unique_champions_for_all($items)
{
    $unique = [];
    $seen = [];

    foreach ($items as $item) {
        if (empty($item['championId'])) {
            continue;
        }

        $championId = $item['championId'];

        // nếu chưa có thì lấy luôn
        if (!isset($seen[$championId])) {
            $seen[$championId] = true;
            $unique[] = $item;
            continue;
        }

        // nếu đã có, ưu tiên giữ bản có tierRankScore cao hơn
        foreach ($unique as $key => $oldItem) {
            if ((int)$oldItem['championId'] === (int)$championId) {
                $oldScore = isset($oldItem['tierRankScore']) ? (float)$oldItem['tierRankScore'] : 0;
                $newScore = isset($item['tierRankScore']) ? (float)$item['tierRankScore'] : 0;

                if ($newScore > $oldScore) {
                    $unique[$key] = $item;
                }
                break;
            }
        }
    }

    return array_values($unique);
}

function get_position_icon($position)
{
    $map = [
        'TOP'     => '/assets/images/icon_top.svg',
        'JUNGLE'  => '/assets/images/icon_jug.svg',
        'MIDDLE'  => '/assets/images/icon_mid.svg',
        'BOTTOM'  => '/assets/images/icon_bot.svg',
        'UTILITY' => '/assets/images/icon_sp.svg',
    ];

    return isset($map[$position]) ? $map[$position] : '';
}

function get_tier_letter($tierRank)
{
  if ($tierRank == 1) return 'S';
  if ($tierRank == 2) return 'A';
  if ($tierRank == 3) return 'B';
  if ($tierRank == 4) return 'C';
    return 'D';
}

function get_tier_class($tierRank)
{
    if ($tierRank == 1) return 's';
    if ($tierRank == 2) return 'a';
    if ($tierRank == 3) return 'b';
    if ($tierRank == 4) return 'c';
    return 'd';
}

function get_win_rate($wins, $plays)
{
    if (empty($plays)) return 0;
    return round(($wins / $plays) * 100, 2);
}

function get_ban_rate($bans, $games)
{
    if (empty($games)) return 0;
    return round(($bans / $games) * 100, 2);
}

function get_pick_rate($plays, $totalGames = 0)
{
    if (empty($totalGames)) return 0;
    return round(($plays / $totalGames) * 100, 2);
}

function get_champion_name($championId, $champion_names = [])
{
    return isset($champion_names[$championId]) ? $champion_names[$championId] : 'Champion #'.$championId;
}

function get_champion_image($championId, $champion_names = [])
{
// Lấy tên tướng từ ID bằng hàm ở dòng 120
$name = get_champion_name($championId, $champion_names);

// Kiểm tra nếu lấy được tên thực (không phải dạng 'Champion #...')
if (strpos($name, 'Champion #') === false) {
// Biến đổi tên tướng thành tên file: Xóa khoảng trắng, dấu nháy, dấu chấm
// Ví dụ: "Dr. Mundo" -> "DrMundo", "Lee Sin" -> "LeeSin"
$fileName = str_replace([' ', "'", '.'], '', $name);
return '/assets/images/champions/' . $fileName . '_0.jpg';
}

// Nếu không tìm thấy tên, dùng ID làm phương án dự phòng
return '/assets/images/champions/' . $championId . '.png';
}

$allChampions = !empty($champions) ? unique_champions_for_all($champions) : [];
?>

<body style="background: #0F212E;">
   <?php $this->load->view('includes/header')?>
   <section class="lol-tier-box" style="background-image:url('/assets/images/bg-champion-box.jpg');background-size: contain;
    background-position: top center;
    background-color: #0F1115;">
    <div class="lol-tier-box__overlay">
        <div class="lol-tier-box__inner">

            <div class="lol-tier-box__heading">
                <h2 class="lol-tier-box__tit#0F1115le">
                    Xếp hạng Champions hàng đầu tại Việt Nam - 
                    <span>Patch 26.9</span>
                </h2>
                <p class="lol-tier-box__desc">
                    Khám phá bảng xếp hạng tướng giúp cho bạn leo Rank hiệu quả nhất cùng với chỉ số, trang bị, lối chơi trong phiên
                    bản cập nhật mới nhất...!
                </p>
            </div>

            <div class="lol-tier-toolbar">
            <div class="lol-tier-tabs" id="lolTierTabs">
                <button class="lol-tier-tabs__item is-active" type="button" data-position="ALL"><img src="/assets/images/role-all.svg"></button>
                <button class="lol-tier-tabs__item" type="button" data-position="TOP"> <img src="/assets/images/icon_top.svg"></button>
                <button class="lol-tier-tabs__item" type="button" data-position="JUNGLE"> <img src="/assets/images/icon_jug.svg"></button>
                <button class="lol-tier-tabs__item" type="button" data-position="MIDDLE"> <img src="/assets/images/icon_mid.svg"></button>
                <button class="lol-tier-tabs__item" type="button" data-position="BOTTOM"> <img src="/assets/images/icon_bot.svg"></button>
                <button class="lol-tier-tabs__item" type="button"  data-position="UTILITY"> <img src="/assets/images/icon_sp.svg"></button>
            </div>
                <div class="lol-tier-toolbar__left">
                    <button class="lol-select-btn" type="button">
                        <span class="lol-select-btn__icon">🛡</span>
                        Bạc
                        <!-- <span class="lol-select-btn__arrow">⌄</span> -->
                    </button>

                    <button class="lol-select-btn" type="button">
                        <span class="lol-select-btn__icon">🌐</span>
                        NA
                        <!-- <span class="lol-select-btn__arrow">⌄</span> -->
                    </button>
                </div>

                <div class="lol-tier-search">
                    <input 
                        type="text" 
                        id="championSearchInput"
                        placeholder="Tìm kiếm tên tướng..." 
                        autocomplete="off"
                    />

                    <button type="button" id="championSearchButton" aria-label="Tìm kiếm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                            <path d="M15.7499 15.7501L12.4949 12.4951" stroke="white" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M8.25 14.25C11.5637 14.25 14.25 11.5637 14.25 8.25C14.25 4.93629 11.5637 2.25 8.25 2.25C4.93629 2.25 2.25 4.93629 2.25 8.25C2.25 11.5637 4.93629 14.25 8.25 14.25Z" stroke="white" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </div>


            

            <div class="lol-tier-table-wrap">
                <table class="lol-tier-table">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Tướng</th>
                            <th>Vị trí</th>
                            <th>Tier</th>
                            <th>Tỉ lệ thắng</th>
                            <th>Tỉ lệ chọn</th>
                            <th>Tỉ lệ cấm</th>
                        </tr>
                    </thead>
                    <tbody id="lolTierTableBody">
                        <?php
                            if (!empty($champions) && is_array($champions)) {
                                usort($champions, function ($a, $b) {
                                    $tierA = isset($a['tierRank']) ? (float)$a['tierRank'] : 0;
                                    $tierB = isset($b['tierRank']) ? (float)$b['tierRank'] : 0;

                                    return $tierA <=> $tierB; // giảm dần
                                });
                            }

                            if (!empty($allChampions) && is_array($allChampions)) {
                                usort($allChampions, function ($a, $b) {
                                    $tierA = isset($a['tierRank']) ? (float)$a['tierRank'] : 0;
                                    $tierB = isset($b['tierRank']) ? (float)$b['tierRank'] : 0;

                                    return $tierA <=> $tierB; // giảm dần
                                });
                            }
                        ?>
                        <?php if (!empty($champions)) : ?>
                            <?php $totalGames = !empty($total_games) ? (int)$total_games : 0; ?>

                            <!-- ROW DÙNG CHO TAB ALL -->
                            <?php foreach ($allChampions as $index => $item) : ?>
                                <?php
                                    $championId   = $item['championId'];
                                    $position     = $item['position'];
                                    $plays        = isset($item['plays']) ? (int)$item['plays'] : 0;
                                    $wins         = isset($item['wins']) ? (int)$item['wins'] : 0;
                                    $banGames     = isset($item['banStat']['games']) ? (int)$item['banStat']['games'] : 0;
                                    $bans         = isset($item['banStat']['bans']) ? (int)$item['banStat']['bans'] : 0;
                                    $tierRank    = isset($item['tierRank']) ? (float)$item['tierRank'] : 0;

                                    $champName    = get_champion_name($championId, $champion_names);
                                    $champSlug    = get_champion_name($championId, $champion_slug);
                                    $champImage = get_champion_image($item['championId'], $champion_names);
                                    $positionText = get_position_label($position);
                                    $positionIcon = get_position_icon($position);

                                    $winRate      = get_win_rate($wins, $plays);
                                    $pickRate     = get_pick_rate($plays, $totalGames);
                                    $banRate      = get_ban_rate($bans, $banGames);
                                    $tierLetter   = get_tier_letter($tierRank);
                                    $tierClass    = get_tier_class($tierRank);
                                ?>
                                <tr
                                    class="tier-row"
                                    data-mode="all"
                                    data-position="<?php echo html_escape($position); ?>"
                                    data-name="<?php echo strtolower(html_escape($champName)); ?>"
                                >
                                <td><?php echo $index + 1; ?></td>
                                    <td class="champ-cell">
                                        <a href="<?php echo '/champions/'.$champSlug.'/build'; ?>" class="champ-card__link">
                                            <img src="<?php echo $champImage; ?>" alt="<?php echo html_escape($champName); ?>">
                                            <span><?php echo html_escape($champName); ?></span>
                                        </a>
                                    </td>
                                    <td>
                                        <span class="position-icon-wrap" title="<?php echo html_escape($positionText); ?>">
                                            <img src="<?php echo $positionIcon; ?>" alt="<?php echo html_escape($positionText); ?>" class="position-icon">
                                        </span>
                                    </td>
                                    <td>
                                        <span class="tier-badge tier-badge--<?php echo $tierClass; ?>">
                                            <?php echo $tierLetter; ?>
                                        </span>
                                    </td>
                                    <td><?php echo number_format($winRate, 2); ?>%</td>
                                    <td><?php echo number_format($pickRate, 2); ?>%</td>
                                    <td><?php echo number_format($banRate/5, 2); ?>%</td>
                                </tr>
                            <?php endforeach; ?>

                            <!-- ROW DÙNG CHO TAB POSITION -->
                            <?php foreach ($champions as $index => $item) : ?>
                                <?php
                                    $championId   = $item['championId'];
                                    $position     = $item['position'];
                                    $plays        = isset($item['plays']) ? (int)$item['plays'] : 0;
                                    $wins         = isset($item['wins']) ? (int)$item['wins'] : 0;
                                    $banGames     = isset($item['banStat']['games']) ? (int)$item['banStat']['games'] : 0;
                                    $bans         = isset($item['banStat']['bans']) ? (int)$item['banStat']['bans'] : 0;
                                    $tierRank    = isset($item['tierRank']) ? (float)$item['tierRank'] : 0;

                                    $champName    = get_champion_name($championId, $champion_names);
                                    $champSlug    = get_champion_name($championId, $champion_slug);
                                    $champImage = get_champion_image($item['championId'], $champion_names);
                                    $positionText = get_position_label($position);
                                    $positionIcon = get_position_icon($position);

                                    $winRate      = get_win_rate($wins, $plays);
                                    $pickRate     = get_pick_rate($plays, $totalGames);
                                    $banRate      = get_ban_rate($bans, $banGames);
                                    $tierLetter   = get_tier_letter($tierRank);
                                    $tierClass    = get_tier_class($tierRank);
                                ?>
                                <tr
                                    class="tier-row"
                                    data-mode="position"
                                    data-position="<?php echo html_escape($position); ?>"
                                    data-name="<?php echo strtolower(html_escape($champName)); ?>"
                                    style="display:none;"
                                >
                                    <td><?php echo $index + 1; ?></td>
                                    <td class="champ-cell">
                                        <a href="<?php echo '/champions/'.$champSlug.'/build'; ?>" class="champ-card__link">
                                            <img src="<?php echo $champImage; ?>" alt="<?php echo html_escape($champName); ?>">
                                            <span><?php echo html_escape($champName); ?></span>
                                        </a>
                                    </td>
                                    <td>
                                        <span class="position-icon-wrap" title="<?php echo html_escape($positionText); ?>">
                                            <img src="<?php echo $positionIcon; ?>" alt="<?php echo html_escape($positionText); ?>" class="position-icon">
                                        </span>
                                    </td>
                                    <td>
                                        <span class="tier-badge tier-badge--<?php echo $tierClass; ?>">
                                            <?php echo $tierLetter; ?>
                                        </span>
                                    </td>
                                    <td><?php echo number_format($winRate, 2); ?>%</td>
                                    <td><?php echo number_format($pickRate, 2); ?>%</td>
                                    <td><?php echo number_format($banRate/5, 2); ?>%</td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="7" class="empty-data">Không có dữ liệu tướng.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('#lolTierTabs .lol-tier-tabs__item');
    const rows = document.querySelectorAll('#lolTierTableBody .tier-row');
    const searchInput = document.getElementById('championSearchInput');
    const searchButton = document.getElementById('championSearchButton');
    const tableBody = document.getElementById('lolTierTableBody');

    let currentPosition = 'ALL';
    let currentKeyword = '';

    function normalizeText(text) {
        return text
            .toLowerCase()
            .trim()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd')
            .replace(/Đ/g, 'D');
    }

    function removeOldEmptyRow() {
        const oldEmptyRow = document.getElementById('searchEmptyRow');

        if (oldEmptyRow) {
            oldEmptyRow.remove();
        }
    }

    function showEmptyRow() {
        removeOldEmptyRow();

        const emptyRow = document.createElement('tr');
        emptyRow.id = 'searchEmptyRow';
        emptyRow.innerHTML = '<td colspan="7" class="empty-data">Không tìm thấy tướng phù hợp.</td>';

        tableBody.appendChild(emptyRow);
    }

    function filterRows() {
        let visibleCount = 0;

        removeOldEmptyRow();

        rows.forEach(function(row) {
            const rowMode = row.getAttribute('data-mode');
            const rowPosition = row.getAttribute('data-position');
            const rowName = normalizeText(row.getAttribute('data-name') || '');

            const matchKeyword = rowName.indexOf(currentKeyword) !== -1;

            let show = false;

            if (currentPosition === 'ALL') {
                show = rowMode === 'all' && matchKeyword;
            } else {
                show = rowMode === 'position' && rowPosition === currentPosition && matchKeyword;
            }

            row.style.display = show ? '' : 'none';

            if (show) {
                visibleCount++;
            }
        });

        if (visibleCount === 0) {
            showEmptyRow();
        }
    }

    tabs.forEach(function(tab) {
        tab.addEventListener('click', function () {
            tabs.forEach(function(btn) {
                btn.classList.remove('is-active');
            });

            this.classList.add('is-active');
            currentPosition = this.getAttribute('data-position');

            filterRows();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            currentKeyword = normalizeText(this.value);
            filterRows();
        });

        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();

                currentKeyword = normalizeText(this.value);
                filterRows();
            }
        });
    }

    if (searchButton && searchInput) {
        searchButton.addEventListener('click', function () {
            currentKeyword = normalizeText(searchInput.value);
            filterRows();
            searchInput.focus();
        });
    }

    filterRows();
});
</script>
    <?php $this->load->view('includes/footer')?>
</html>