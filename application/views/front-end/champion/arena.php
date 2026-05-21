<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view('includes/head') ?>
<link rel="stylesheet" href="/assets/css/champoin_detail.css?v=<?= time() ?>">
<link rel="stylesheet" href="/assets/css/arena.css?v=<?= time() ?>">

<?php
$arenaHeader   = $buildData['header'] ?? [];
$arenaStats    = $buildData['stats'] ?? [];
$arenaItems    = $buildData['items'] ?? [];
$arenaAugments = $buildData['augments'] ?? [];

$basicSkillOrder = $skillOrders;

$itemDataPath = 'assets/json/items-simple.json';

$itemMetaMap = [];

if (is_file($itemDataPath)) {
    $itemJson = json_decode(file_get_contents($itemDataPath), true);
    $itemMetaMap = $itemJson['data'] ?? [];
}

$augmentDataPath = FCPATH . 'assets/json/augments.json';

$augmentMetaMap = [];

if (is_file($augmentDataPath)) {
    $augmentJson = json_decode(file_get_contents($augmentDataPath), true);

    if (is_array($augmentJson)) {
        foreach ($augmentJson as $key => $augment) {
            if (!is_array($augment)) {
                continue;
            }

            $id = isset($augment['id']) ? (string) $augment['id'] : (string) $key;

            if ($id !== '') {
                $augmentMetaMap[$id] = $augment;
            }

            if (!empty($augment['name']) && is_string($augment['name'])) {
                $augmentMetaMap[strtolower($augment['name'])] = $augment;
            }

            if (!empty($augment['displayName']) && is_string($augment['displayName'])) {
                $augmentMetaMap[strtolower($augment['displayName'])] = $augment;
            }
        }
    }
}

$name = $arenaHeader['champion_alt'] ?? $arenaHeader['name'] ?? $champ_name ?? 'Champion';
$cleanName = preg_replace('/[^A-Za-z0-9]/', '', $name);
$fileName = $cleanName . '_0.jpg';

$tierAlt     = $arenaHeader['tier_alt'] ?? '';
$tierText    = trim(str_replace('Tier', '', $tierAlt));
$patch       = $arenaStats['Patch'] ?? '';
$avgPlace    = $arenaStats['Avg. Place'] ?? '';
$firstPlace  = $arenaStats['1st Place'] ?? '';
$top4        = $arenaStats['Top 4'] ?? '';
$pickRate    = $arenaStats['Pick Rate'] ?? '';
$appearances = $arenaStats['Apperances'] ?? '';

$dataTier = ['', 'S', 'A', 'B', 'C', 'D'];

$prismatics    = $arenaItems['Prismatics'] ?? [];
$startingBoots = $arenaItems['Starting & Boots'] ?? [];
$commonItems   = $arenaItems['Common Items'] ?? [];

$uniqueArenaItems = function ($items, $type = 'item') {
    if (empty($items) || !is_array($items)) {
        return [];
    }

    $seen = [];
    $result = [];

    foreach ($items as $item) {
        if (!is_array($item)) {
            continue;
        }

        $keyParts = [];

        foreach (['id', 'item_id', 'itemId', 'augment_id', 'augmentId', 'key', 'name', 'displayName', 'title', 'image'] as $field) {
            if (!empty($item[$field]) && !is_array($item[$field])) {
                $keyParts[] = strtolower(trim((string) $item[$field]));
            }
        }

        $uniqueKey = implode('|', $keyParts);

        if ($uniqueKey === '') {
            $uniqueKey = md5(json_encode($item, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        }

        $uniqueKey = $type . ':' . $uniqueKey;

        if (isset($seen[$uniqueKey])) {
            continue;
        }

        $seen[$uniqueKey] = true;
        $result[] = $item;
    }

    return $result;
};

$prismatics    = $uniqueArenaItems($prismatics, 'prismatic');
$startingBoots = $uniqueArenaItems($startingBoots, 'starting_boots');
$commonItems   = $uniqueArenaItems($commonItems, 'common_item');
$arenaAugments = $uniqueArenaItems($arenaAugments, 'augment');

$getArenaItemId = function ($item) {
    if (!empty($item['id'])) {
        return (string) $item['id'];
    }

    if (!empty($item['item_id'])) {
        return (string) $item['item_id'];
    }

    if (!empty($item['itemId'])) {
        return (string) $item['itemId'];
    }

    if (!empty($item['key'])) {
        return (string) $item['key'];
    }

    if (!empty($item['image'])) {
        preg_match('/(?:^|\/)(\d+)\.(png|jpg|jpeg|webp)(?:\?|$)/i', $item['image'], $matches);

        if (!empty($matches[1])) {
            return (string) $matches[1];
        }
    }

    return '';
};

$getArenaAugmentId = function ($item) {
    if (!empty($item['id']) && !is_array($item['id'])) {
        return (string) $item['id'];
    }

    if (!empty($item['augment_id']) && !is_array($item['augment_id'])) {
        return (string) $item['augment_id'];
    }

    if (!empty($item['augmentId']) && !is_array($item['augmentId'])) {
        return (string) $item['augmentId'];
    }

    if (!empty($item['key']) && !is_array($item['key'])) {
        return (string) $item['key'];
    }

    if (!empty($item['image']) && !is_array($item['image'])) {
        preg_match('/(?:^|\/)(\d+)\.(png|jpg|jpeg|webp)(?:\?|$)/i', $item['image'], $matches);

        if (!empty($matches[1])) {
            return (string) $matches[1];
        }
    }

    return '';
};

$cleanLolDescription = function ($html) {
    $html = (string) $html;

    $replaceTags = [
        'mainText', 'stats', 'attention',
        'passive', 'active', 'unique',
        'physicalDamage', 'magicDamage', 'trueDamage',
        'healing', 'health', 'shield', 'energy',
        'scaleBonus', 'scaleHealth', 'scaleMana', 'scaleAD', 'scaleAP',
        'scaleArmor', 'scaleMR', 'scaleLethality', 'scaleLevel',
        'attackSpeed', 'speed', 'status',
        'keyword', 'keywordMajor', 'keywordStealth',
        'OnHit', 'spellName', 'abilityName',
        'rules', 'flavorText', 'rarityGeneric',
        'prismatic', 'gold', 'crit', 'lifeSteal', 'stealth'
    ];

    foreach ($replaceTags as $tag) {
        $html = preg_replace('/<' . $tag . '([^>]*)>/i', '<span class="lol-tag lol-tag--' . strtolower($tag) . '">', $html);
        $html = preg_replace('/<\/' . $tag . '>/i', '</span>', $html);
    }

    $html = preg_replace('/<font[^>]*>/i', '<span class="lol-tag">', $html);
    $html = preg_replace('/<\/font>/i', '</span>', $html);
    $html = preg_replace('/<li>/i', '<br>• ', $html);

    return $html;
};

$tierBadgeMeta = function ($tierAltValue) {
    $tierNumber = (int) trim(str_replace('Tier', '', (string) $tierAltValue));
    $classMap = [
        1 => 's',
        2 => 'a',
        3 => 'b',
        4 => 'c',
        5 => 'd',
    ];
    $textMap = [
        1 => 'S',
        2 => 'A',
        3 => 'B',
        4 => 'C',
        5 => 'D',
    ];

    return [
        'class' => $classMap[$tierNumber] ?? 'd',
        'text'  => $textMap[$tierNumber] ?? 'D',
    ];
};

$safeString = function ($value, $default = '') {
    if (is_string($value) || is_numeric($value)) {
        return (string) $value;
    }

    return $default;
};

$getArenaAugmentMeta = function ($item) use ($augmentMetaMap, $getArenaAugmentId, $safeString) {
    $possibleKeys = [];

    $augmentId = $getArenaAugmentId($item);

    if ($augmentId !== '') {
        $possibleKeys[] = $augmentId;
    }

    foreach (['id', 'augment_id', 'augmentId', 'key', 'name', 'displayName', 'title'] as $field) {
        $value = $safeString($item[$field] ?? '', '');

        if ($value !== '') {
            $possibleKeys[] = $value;
            $possibleKeys[] = strtolower($value);
        }
    }

    if (!empty($item['image']) && is_string($item['image'])) {
        $imageName = pathinfo(parse_url($item['image'], PHP_URL_PATH), PATHINFO_FILENAME);

        if ($imageName) {
            $possibleKeys[] = $imageName;
            $possibleKeys[] = strtolower($imageName);

            $cleanImageName = preg_replace('/_(small|large)$/i', '', $imageName);
            $possibleKeys[] = $cleanImageName;
            $possibleKeys[] = strtolower($cleanImageName);
        }
    }

    foreach ($possibleKeys as $key) {
        if (isset($augmentMetaMap[$key])) {
            return $augmentMetaMap[$key];
        }
    }

    return [];
};

$renderArenaAugmentCard = function ($item) use ($getArenaAugmentMeta, $cleanLolDescription, $safeString) {
    $meta = $getArenaAugmentMeta($item);

    $name = $safeString($meta['displayName'] ?? '', '');

    if ($name === '') {
        $name = $safeString($meta['name'] ?? '', '');
    }

    if ($name === '') {
        $name = $safeString($item['displayName'] ?? '', '');
    }

    if ($name === '') {
        $name = $safeString($item['name'] ?? '', '');
    }

    $image = $safeString($item['image'] ?? '', '');

    if ($image === '') {
        $iconSmall = $safeString($meta['iconSmall'] ?? '', '');
        $iconLarge = $safeString($meta['iconLarge'] ?? '', '');

        if ($iconSmall !== '') {
            $image = '/assets/images/augments/' . $iconSmall;
        } elseif ($iconLarge !== '') {
            $image = '/assets/images/augments/' . $iconLarge;
        }
    }

    $pickrate = $safeString($item['pickrate'] ?? '', '');
    $tier = $safeString($item['tier'] ?? '', '');

    $descriptionRaw = $safeString($meta['tooltip'] ?? '', '');

    if ($descriptionRaw === '') {
        $descriptionRaw = $safeString($meta['description'] ?? '', '');
    }

    if ($descriptionRaw === '') {
        $descriptionRaw = $safeString($item['tooltip'] ?? '', '');
    }

    if ($descriptionRaw === '') {
        $descriptionRaw = $safeString($item['description'] ?? '', '');
    }

    $description = $descriptionRaw !== '' ? $cleanLolDescription($descriptionRaw) : '';

    $tooltipTitle = $name;
    $tooltipDesc = $description ?: 'Chưa có mô tả.';

    $tooltipStats = array_values(array_filter([
        $pickrate ? 'Tỷ lệ chọn: ' . $pickrate : null,
        $tier ? 'Xếp hạng: ' . $tier : null,
    ]));
?>
    <div class="mini-card arena-tooltip-wrap"
         data-title="<?= htmlspecialchars($tooltipTitle, ENT_QUOTES, 'UTF-8') ?>"
         data-desc="<?= htmlspecialchars($tooltipDesc, ENT_QUOTES, 'UTF-8') ?>"
         data-stats='<?= htmlspecialchars(json_encode($tooltipStats, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8') ?>'>

        <div class="mini-card__thumb-wrap">
            <img
                src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
                class="mini-card__thumb"
                loading="lazy"
            >
        </div>

        <div class="mini-card__name"><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></div>
        <div class="arena-tooltip"></div>
    </div>
<?php
};

$renderArenaCard = function ($item, $isMini = false) use ($tierBadgeMeta, $itemMetaMap, $getArenaItemId, $cleanLolDescription) {
    $itemId = $getArenaItemId($item);
    $meta = $itemMetaMap[$itemId] ?? [];

    $name = $meta['name'] ?? $item['name'] ?? '';
    $image = $item['image'] ?? '';
    $pickrate = $item['pickrate'] ?? '';
    $tier = $item['tier'] ?? '';
    $badge = $tierBadgeMeta($tier);

    $description = $cleanLolDescription($meta['description'] ?? '');
    $goldTotal = $meta['gold']['total'] ?? '';

    $tooltipTitle = $name;
    $tooltipDesc = $description ?: 'Chưa có mô tả.';
    $tooltipStats = array_values(array_filter([
        $pickrate ? 'Tỷ lệ chọn: ' . $pickrate : null,
        $tier ? 'Xếp hạng: ' . $tier : null,
        $goldTotal !== '' ? 'Giá: ' . $goldTotal . ' vàng' : null,
    ]));

    if ($isMini):
?>
    <div class="mini-card arena-tooltip-wrap"
         data-title="<?= htmlspecialchars($tooltipTitle, ENT_QUOTES, 'UTF-8') ?>"
         data-desc="<?= htmlspecialchars($tooltipDesc, ENT_QUOTES, 'UTF-8') ?>"
         data-stats='<?= htmlspecialchars(json_encode($tooltipStats, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8') ?>'>
        <div class="mini-card__thumb-wrap">
            <img src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" class="mini-card__thumb" loading="lazy">
            <img src="/assets/images/icon_<?= htmlspecialchars($badge['class'], ENT_QUOTES, 'UTF-8') ?>.svg" class="icon-tier" alt="">
        </div>
        <div class="mini-card__name"><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></div>
        <div class="arena-tooltip"></div>
    </div>
<?php
    else:
?>
    <div class="card arena-tooltip-wrap"
         data-title="<?= htmlspecialchars($tooltipTitle, ENT_QUOTES, 'UTF-8') ?>"
         data-desc="<?= htmlspecialchars($tooltipDesc, ENT_QUOTES, 'UTF-8') ?>"
         data-stats='<?= htmlspecialchars(json_encode($tooltipStats, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8') ?>'>
        <div class="thumb-wrap">
            <img class="thumb" src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
            <img src="/assets/images/icon_<?= htmlspecialchars($badge['class'], ENT_QUOTES, 'UTF-8') ?>.svg" class="icon-tier" alt="">
        </div>
        <div class="card-name"><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></div>
        <div class="arena-tooltip"></div>
    </div>
<?php
    endif;
};

$renderArenaPanel = function ($title, $items) use ($renderArenaCard) {
    if (empty($items)) return;
?>
    <section class="panel">
        <h2 class="panel-tit"><?= htmlspecialchars($title) ?></h2>
        <div class="panel-divider"></div>
        <div class="card-grid">
            <?php foreach ($items as $item): ?>
                <?php $renderArenaCard($item, false); ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php
};
?>

<style>

.section-bg::before {
    background: 
        linear-gradient(to top, #141519 0%, transparent 26%), 
        linear-gradient(to right, #141519 9%, transparent 103%), 
        linear-gradient(to left, #141519 9%, transparent 87%),url('/assets/images/champion_splash/<?= htmlspecialchars($fileName) ?>') no-repeat center;
}

</style>

<body>
<?php $this->load->view('includes/header') ?>
<div class="section-bg"></div>

<section class="champion-hero" aria-labelledby="champion-title">
    <div class="champion-hero__overlay"></div>

    <div class="container champion-hero-container">
    <header class="champion-hero__header">
        <div class="champion-hero__thumb-wrap">
            <?php if (!empty($buildData['header']['tier_alt'])): ?>
                <?php
                    $tierText = trim(str_replace('Tier', '', $buildData['header']['tier_alt'] ?? ''));
                ?>
            <span class="champion-hero__tier" aria-label="<?= htmlspecialchars($buildData['header']['tier_alt']) ?>">
                <?=$dataTier[$tierText]?>
            </span>
            <?php endif; ?>

            <?php if (!empty($buildData['header']['champion_image'])): ?>
            <img
                class="champion-hero__thumb"
                src="<?= htmlspecialchars($buildData['header']['champion_image']) ?>"
                alt="<?= htmlspecialchars($buildData['header']['champion_alt'] ?? $buildData['header']['champion_name'] ?? 'Champion image') ?>"
                width="160"
                height="160"
                loading="eager"
            />
            <?php endif; ?>
        </div>

        <div class="champion-hero__content">
            <?php if (!empty($des_header)): ?>
            <p class="champion-hero__eyebrow">
              <h1><?=$title_h1?></h1>
            </p>
            <?php endif; ?>
            <div class="box-show-icon-skill">
            <?php foreach ($basicSkillOrder as $index => $skill): ?>
              <div class="skill-order-box__sequence-item">
              <?php if (!empty($skill['icon'])): ?>

                    <img
                      src="<?= htmlspecialchars($skill['icon']) ?>"
                      alt="<?= htmlspecialchars($skill['name'] ?? $skill['key'] ?? 'Skill') ?>"
                      width="72"
                      height="72"
                      loading="lazy"
                    >
                  <?php endif; ?>
                  <span class="skill-order-box__sequence-key">
                    <?= htmlspecialchars(strtoupper($skill['key'] ?? '')) ?>
                  </span>
              </div>
              <?php endforeach; ?>
              </div>
            <?php if (!empty($des_header2)): ?>
            <p class="champion-hero__desc">
                <?= htmlspecialchars($des_header2) ?>
            </p>
            <?php endif; ?>
        </div>
        </header>

        <?php $this->load->view('front-end/champion/nav') ?>
    </div>
</section>

<section class="champion-stats" aria-label="Chỉ số tổng quan arena">
    <div class="container">
        <div class="champion-stats__grid">
            <article class="stat-card">
                <h2 class="stat-card__label">Hạng</h2>
                <div class="stat-card__value stat-card__value--tier">
                    <?php if (!empty($tierAlt)): ?>
                        <img
                            src="/assets/images/icon_<?= strtolower($dataTier[(int)$tierText] ?? 'd') ?>.svg"
                            alt="<?= htmlspecialchars($tierAlt) ?>"
                            width="36"
                            height="36"
                            class="tier-icon"
                            loading="eager"
                        >
                    <?php endif; ?>
                </div>
            </article>

            <article class="stat-card">
                <h2 class="stat-card__label">Vị trí trung bình</h2>
                <p class="stat-card__value"><?= htmlspecialchars($avgPlace) ?></p>
            </article>

            <article class="stat-card">
                <h2 class="stat-card__label">Top 1</h2>
                <p class="stat-card__value"><?= htmlspecialchars($firstPlace) ?></p>
            </article>

            <article class="stat-card">
                <h2 class="stat-card__label">Top 4</h2>
                <p class="stat-card__value"><?= htmlspecialchars($top4) ?></p>
            </article>

            <article class="stat-card">
                <h2 class="stat-card__label">Tỷ lệ chọn</h2>
                <p class="stat-card__value"><?= htmlspecialchars($pickRate) ?></p>
            </article>

            <article class="stat-card">
                <h2 class="stat-card__label">Số lần xuất hiện</h2>
                <p class="stat-card__value"><?= htmlspecialchars($appearances) ?></p>
            </article>
        </div>
    </div>
</section>

<div class="page-wrap">
    <div class="main-layout">
        <div class="column">
            <?php $renderArenaPanel('Prismatics', $prismatics); ?>
            <?php $renderArenaPanel('Khởi đầu & Giày', $startingBoots); ?>
        </div>

        <div class="column">
            <?php $renderArenaPanel('Trang bị phổ biến', $commonItems); ?>
        </div>
    </div>

    <?php if (!empty($arenaAugments)): ?>
        <section class="wide-panel">
            <h2 class="wide-panel__title">Augments</h2>
            <div class="wide-panel__divider"></div>

            <div class="wide-panel__grid">
            <?php foreach ($arenaAugments as $item): ?>
                <?php $renderArenaAugmentCard($item); ?>
            <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>

<?php $this->load->view('includes/footer') ?>

<script>
function escapeHtml(value) {
    return String(value || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function createArenaTooltipContent(title = '', desc = '', stats = []) {
    return `
        <div class="tooltip-header">
            <h4 class="tooltip-title">${escapeHtml(title)}</h4>
        </div>

        ${desc ? `<div class="tooltip-desc">${desc}</div>` : ''}

        ${
            Array.isArray(stats) && stats.length
                ? `<div class="tooltip-stats">
                    ${stats.map(stat => `<span class="tooltip-stat">${escapeHtml(stat)}</span>`).join('')}
                   </div>`
                : ''
        }
    `;
}

function initArenaTooltips() {
    const wraps = document.querySelectorAll('.arena-tooltip-wrap');

    wraps.forEach(wrap => {
        const tooltipBox = wrap.querySelector('.arena-tooltip');
        if (!tooltipBox) return;

        const title = wrap.dataset.title || '';
        const desc = wrap.dataset.desc || '';
        let stats = [];

        try {
            stats = JSON.parse(wrap.dataset.stats || '[]');
        } catch (e) {
            stats = [];
        }

        tooltipBox.innerHTML = createArenaTooltipContent(title, desc, stats);
    });

    const isMobile = window.matchMedia('(max-width: 768px)');

    function closeAllArenaTooltips() {
        document.querySelectorAll('.arena-tooltip-wrap.is-open').forEach(el => el.classList.remove('is-open'));
        document.body.classList.remove('tooltip-mobile-open');
    }

    wraps.forEach(wrap => {
        wrap.addEventListener('click', function (e) {
            if (!isMobile.matches) return;

            e.preventDefault();
            e.stopPropagation();

            const isOpen = wrap.classList.contains('is-open');
            closeAllArenaTooltips();

            if (!isOpen) {
                wrap.classList.add('is-open');
                document.body.classList.add('tooltip-mobile-open');
            }
        });
    });

    document.addEventListener('click', function () {
        if (!isMobile.matches) return;
        closeAllArenaTooltips();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeAllArenaTooltips();
        }
    });
}

document.addEventListener('DOMContentLoaded', initArenaTooltips);
</script>
</body>
</html>