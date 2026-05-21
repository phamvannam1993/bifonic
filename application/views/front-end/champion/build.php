<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view('includes/head')?>
<link rel="stylesheet" href="/assets/css/champoin_detail.css?v=<?=time()?>">
<body>
   <?php $this->load->view('includes/header')?>
   <div class="section-bg"></div>
   <?php
    $stats = $buildData['champion_stats'] ?? [];

    $tierText = trim(str_replace('Tier', '', $stats['tier_alt'] ?? ''));
    $winRate = $stats['win_rate'] ?? '';
    $winRateChange = $stats['win_rate_change'] ?? '';
    $pickRate = $stats['pick_rate'] ?? '';
    $banRate = $stats['ban_rate'] ?? '';
    $matches = $stats['matches'] ?? '';
    $dataTier = ['', 'S', 'A', 'B', 'C', 'D'];

    $skillOrder = $buildData['skill_order'] ?? [];

    $skills = $skillOrder['max_order'] ?? [];
    $skillStats = $skillOrder['stats'] ?? [];
    $skillLevels = $skillOrder['levels'] ?? [];

/**
 * Map level => skill key
 * ví dụ:
 * [
 *   1 => 'E',
 *   2 => 'Q',
 *   3 => 'W',
 *   6 => 'R'
 * ]
 */
$levelMap = [];
foreach ($skillLevels as $row) {
    if (!empty($row['level']) && !empty($row['upgrade'])) {
        $levelMap[(int)$row['level']] = strtoupper(trim($row['upgrade']));
    }
}

/**
 * Chuẩn hóa danh sách skill để luôn có Q/W/E/R nếu xuất hiện trong levels
 */
$skillMap = [];
foreach ($skills as $skill) {
    $key = strtoupper(trim($skill['key'] ?? ''));
    if ($key !== '') {
        $skillMap[$key] = [
            'key' => $key,
            'name' => $skill['name'] ?? $key,
            'icon' => $skill['icon'] ?? '',
        ];
    }
}

/**
 * Nếu levels có R nhưng max_order chưa có R thì thêm R vào
 */
foreach (['Q', 'W', 'E', 'R'] as $skillKey) {
    if (in_array($skillKey, $levelMap, true) && !isset($skillMap[$skillKey])) {
        $skillMap[$skillKey] = [
            'key' => $skillKey,
            'name' => $skillKey,
            'icon' => '',
        ];
    }
}

/**
 * Sắp xếp thứ tự hiển thị skill cố định: Q, W, E, R
 * hoặc nếu bạn muốn giữ thứ tự gốc rồi thêm R cuối thì có thể đổi logic này
 */
$orderedSkills = [];
foreach (['Q', 'W', 'E', 'R'] as $skillKey) {
    if (isset($skillMap[$skillKey])) {
        $orderedSkills[] = $skillMap[$skillKey];
    }
}

/**
 * Tạo map skill key => các level được nâng
 * ví dụ:
 * [
 *   'Q' => [2,4,5,7,9],
 *   'W' => [3,14,15,17,18],
 *   'E' => [1,8,10,12,13],
 *   'R' => [6,11,16]
 * ]
 */
$skillLevelRows = [];
foreach ($orderedSkills as $skill) {
    $key = strtoupper($skill['key'] ?? '');
    if ($key !== '') {
        $skillLevelRows[$key] = [];
    }
}

for ($i = 1; $i <= 18; $i++) {
    if (!empty($levelMap[$i])) {
        $skillKey = $levelMap[$i];
        if (!isset($skillLevelRows[$skillKey])) {
            $skillLevelRows[$skillKey] = [];
        }
        $skillLevelRows[$skillKey][] = $i;
    }
}

/**
 * Chuỗi max order bên trái
 * Hiển thị tất cả skill đang có, gồm cả R
 */
$basicSkillOrder = $orderedSkills;
if(empty($basicSkillOrder)) {
  $basicSkillOrder = $skillOrders;
}
?>

   <section class="champion-hero" aria-labelledby="champion-title">
  <div class="champion-hero__overlay"></div>
  <?php
// Lấy tên champion
$name = $buildData['header']['champion_alt'] ?? $buildData['header']['champion_name'] ?? 'Champion';

// Sử dụng regex để chỉ giữ lại chữ cái (a-z, A-Z) và số (0-9)
$cleanName = preg_replace('/[^A-Za-z0-9]/', '', $name);

// Tạo đường dẫn ảnh
$fileName = $cleanName . '_0.jpg';
?>
<style>
    .section-bg::before { 
      background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),url('/assets/images/champion_splash/<?= htmlspecialchars($fileName) ?>') no-repeat center;
-webkit-mask-image:
linear-gradient(to right, transparent 0%, black 40%, black 60%, transparent 100%),
linear-gradient(to bottom, black 85%, transparent 100%);background-size:cover; /* Thay 60% thành 85% */
    mask-image: linear-gradient(to left, transparent 9%, black 67%, black -59%, transparent 100%), linear-gradient(to
    bottom, black 85%, transparent 100%);

-webkit-mask-composite: source-in;
mask-composite: intersect;
    }
</style>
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

    <div class="champion-toolbar">
      <div class="champion-toolbar__roles" aria-label="Chọn vai trò">
        <button type="button" class="role-btn <?=$request['role'] == 'TOP' ? 'is-active' : ''?>" data-role="TOP" aria-label="Đường trên" data-url="/champions/<?=$champ_slug?>/build/top">
          <img src="/assets/images/icon_top.svg" alt="" width="24" height="24" />
        </button>

        <button type="button" class="role-btn <?=$request['role'] == 'JUNGLE' ? 'is-active' : ''?>" data-role="JUNGLE" aria-label="Đi rừng" data-url="/champions/<?=$champ_slug?>/build/jungle">
          <img src="/assets/images/icon_jug.svg" alt="" width="24" height="24" />
        </button>

        <button type="button" class="role-btn <?=$request['role'] == 'MID' ? 'is-active' : ''?>" data-role="MID" aria-label="Đường giữa" data-url="/champions/<?=$champ_slug?>/build/mid">
          <img src="/assets/images/icon_mid.svg" alt="" width="24" height="24" />
        </button>

        <button type="button" class="role-btn <?=$request['role'] == 'BOT' ? 'is-active' : ''?>" data-role="BOT" aria-label="Đường dưới" data-url="/champions/<?=$champ_slug?>/build/bot">
          <img src="/assets/images/icon_bot.svg" alt="" width="24" height="24" />
        </button>

        <button type="button" class="role-btn <?=$request['role'] == 'SUPPORT' ? 'is-active' : ''?>" data-role="SUPPORT" aria-label="Hỗ trợ" data-url="/champions/<?=$champ_slug?>/build/support">
          <img src="/assets/images/icon_sp.svg" alt="" width="24" height="24" />
        </button>
      </div>

      <form class="champion-toolbar__filters" action="<?=$pos_url?>" method="get" id="championFilterForm">
        <div class="select-wrap">
          <select name="tier" aria-label="Chọn bậc xếp hạng" id="tierSelect"> 
            <?php foreach($ranks as $rank) { ?>
              <option value="<?=$rank['value']?>" <?=isset($request['tier']) && $request['tier'] == $rank['value'] ? 'selected' : ''?>><?=$rank['value']?></option>
            <?php } ?>
          </select>
        </div>
        <div class="select-wrap">
          <select name="region" aria-label="Chọn khu vực máy chủ" id="regionSelect">
          <?php foreach($regions as $region) { ?>
            <option value="<?=$region['value']?>" <?=isset($request['region']) && $request['region'] == $region['value'] ? 'selected' : ''?> ><?=$region['value']?></option>
            <?php } ?>
          </select>
        </div>

        <div class="search-wrap">
          <label class="sr-only" for="matchup-search">Tìm tướng đối đầu</label>
          <input
            id="matchup-search"
            type="search"
            value="<?=$request['matchup']?>"
            name="matchup"
            placeholder="Tướng đối đầu..."
          />
          <button type="submit" aria-label="Tìm kiếm">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
              <path d="M15.75 15.7501L12.495 12.4951" stroke="white" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M8.25 14.25C11.5637 14.25 14.25 11.5637 14.25 8.25C14.25 4.93629 11.5637 2.25 8.25 2.25C4.93629 2.25 2.25 4.93629 2.25 8.25C2.25 11.5637 4.93629 14.25 8.25 14.25Z" stroke="white" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </button>
        </div>
      </form>
    </div>
  </div>
</section>
<script>
const form = document.getElementById('championFilterForm');
    const roleInput = document.getElementById('roleInput');
    const roleButtons = document.querySelectorAll('.role-btn');
    const tierSelect = document.getElementById('tierSelect');
    const regionSelect = document.getElementById('regionSelect');


    function setActiveRoleButton(roleValue) {
      roleButtons.forEach((button) => {
        const isActive = button.dataset.role === roleValue;
        button.classList.toggle('is-active', isActive);
        button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
      });
    }

    // Click role => set hidden input + submit form
    roleButtons.forEach((button) => {
      button.addEventListener('click', function () {
        var url = $(this).attr('data-url')
        location.href = url
      });
    });

    // Đổi tier => submit form
    if (tierSelect) {
      tierSelect.addEventListener('change', function () {
        form.submit();
      });
    }

    // Đổi region => submit form
    if (regionSelect) {
      regionSelect.addEventListener('change', function () {
        form.submit();
      });
    }
</script>
<section class="champion-stats" aria-label="Chỉ số tổng quan" style="<?=!empty($stats['tier_icon']) ? '' : 'display:none'?>">
  <div class="container">
    <div class="champion-stats__grid">
      <article class="stat-card">
        <h2 class="stat-card__label">Hạng</h2>
        <div class="stat-card__value stat-card__value--tier">
          <?php if (!empty($stats['tier_icon'])): ?>
            <img
              src="/assets/images/icon_<?=strtolower($dataTier[$tierText])?>.svg"
              alt="<?= htmlspecialchars($stats['tier_alt'] ?? 'Tier') ?>"
              width="36"
              height="36"
              class="tier-icon"
              loading="eager"
            >
          <?php elseif (!empty($tierText)): ?>
            <span class="tier-badge"><?= htmlspecialchars($tierText) ?></span>
          <?php endif; ?>
        </div>
      </article>

      <article class="stat-card">
        <h2 class="stat-card__label">Tỷ lệ thắng</h2>
        <p class="stat-card__value"><?= htmlspecialchars($winRate) ?></p>
      </article>

      <article class="stat-card">
        <h2 class="stat-card__label">Thay đổi TLT</h2>
        <p class="stat-card__value"><?= htmlspecialchars($winRateChange) ?></p>
      </article>

      <article class="stat-card">
        <h2 class="stat-card__label">Tỷ lệ chọn</h2>
        <p class="stat-card__value"><?= htmlspecialchars($pickRate) ?></p>
      </article>

      <article class="stat-card">
        <h2 class="stat-card__label">Tỷ lệ cấm</h2>
        <p class="stat-card__value"><?= htmlspecialchars($banRate) ?></p>
      </article>

      <article class="stat-card">
        <h2 class="stat-card__label">Số trận</h2>
        <p class="stat-card__value"><?= htmlspecialchars($matches) ?></p>
      </article>
    </div>
  </div>
</section>
<section class="build-overview build-overview-container" aria-label="Ngọc bổ trợ, phép bổ trợ và trang bị" style="<?=!empty($buildData['rune_pages']) ? '' : 'display:none'?>">
  <div class="container">
    <div class="build-overview__inner"  >
      <!-- Left -->
      <section class="runes-panel" aria-labelledby="champion-runes-title">
        <div class="panel-heading">
          <div>
            <h2 id="champion-runes-title" class="panel-title">
              Ngọc bổ trợ
            </h2>
            <p class="panel-subtitle" id="runes-summary"></p>
          </div>

          <div class="rune-builds" id="rune-builds"></div>
        </div>

        <div class="runes-layout">
          <!-- Primary tree -->
          <section class="rune-tree" aria-labelledby="primary-rune-tree-title">
            <div class="rune-tree__header rune-tree__header--gold">
              <img id="primary-tree-icon" src="" alt="" width="42" height="42">
              <h3 id="primary-rune-tree-title"></h3>
            </div>

            <div class="rune-tree__body" id="primary-tree-body"></div>
          </section>

          <!-- Secondary tree -->
          <section class="rune-tree" aria-labelledby="secondary-rune-tree-title">
            <div class="rune-tree__header rune-tree__header--green">
              <img id="secondary-tree-icon" src="" alt="" width="42" height="42">
              <h3 id="secondary-rune-tree-title"></h3>
            </div>

            <div class="rune-tree__body" id="secondary-tree-body"></div>
          </section>
        </div>
      </section>

      <!-- Right -->
      <aside class="build-side" aria-label="Phép bổ trợ và trang bị">
        <section class="side-block" aria-labelledby="spells-title">
          <h2 id="spells-title" class="side-block__title">Phép bổ trợ</h2>
          <div class="spell-list" id="spell-list"></div>
        </section>

        <section class="side-block" aria-labelledby="items-title">
          <h2 id="items-title" class="side-block__title">Trang bị</h2>

          <div class="item-group">
            <h3 class="item-group__title">Trang bị khởi đầu</h3>
            <div class="item-list" id="starting-items"></div>
          </div>

          <div class="item-group">
            <h3 class="item-group__title">Trang bị trấn phái</h3>
            <div class="item-list" id="completed-items"></div>
          </div>

          <div class="item-group">
            <h3 class="item-group__title">Trang bị tình huống</h3>
            <div class="item-list" id="situational-items"></div>
          </div>
        </section>
      </aside>
    </div>
  </div>
</section>
<script>
  const itemStaticData = <?= file_get_contents('assets/json/items-simple.json') ?>;
  const runeStaticData = <?= file_get_contents('assets/json/runes-vi.json') ?>;
  const spellStaticData = <?= file_get_contents('assets/json/spell.json') ?>;
  
  const buildData = <?= json_encode(
    $buildData,
    JSON_UNESCAPED_UNICODE |
    JSON_UNESCAPED_SLASHES |
    JSON_HEX_TAG |
    JSON_HEX_AMP |
    JSON_HEX_APOS |
    JSON_HEX_QUOT
  ) ?>;

  const spellNameMap = {
    4: "Flash",
    12: "Teleport",
    14: "Ignite"
  };

  let activeRuneIndex = 0;

  function formatGames(value) {
    return new Intl.NumberFormat("en-US").format(Number(value || 0));
  }

  function clearElement(el) {
    if (el) el.innerHTML = "";
  }

  function createImg({ src, alt, cls = "", width = 64, height = 64 }) {
    const img = document.createElement("img");
    img.src = src || "";
    img.alt = alt || "";
    img.width = width;
    img.height = height;
    if (cls) img.className = cls;
    img.loading = "lazy";
    return img;
  }

  function escapeHtml(str = "") {
    return String(str)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  }

  function stripGameMarkup(html = "") {
    return String(html)
      .replace(/<br\s*\/?>/gi, "\n")
      .replace(/<\/?(mainText|stats|attention|passive|active|healing|scaleMana|scaleAP|scaleAD|speed|status|magicDamage|physicalDamage|trueDamage|keyword|keywordMajor|keywordStealth|OnHit|rules|unique|flavorText|titleLeft|font|i|b|li|hr|lol-uikit-tooltipped-keyword|shield|health|gold|omnivamp|lifeSteal|attackSpeed|spellName|rarityLegendary|rarityGeneric|prismatic)[^>]*>/gi, "")
      .replace(/\n{3,}/g, "\n\n")
      .trim();
  }

  function getSelectedIndex(options = []) {
    const i = options.findIndex(item => item && item.selected);
    return i >= 0 ? i : 0;
  }

  function getRunePages() {
    return Array.isArray(buildData.rune_pages) ? buildData.rune_pages : [];
  }

  function getActivePage() {
    const pages = getRunePages();
    return pages[activeRuneIndex] || pages[0] || null;
  }

  function getActiveRunes() {
    return getActivePage()?.selected_runes || null;
  }

  function getItemId(item = {}) {
    return String(item.id || item.item_id || item.itemId || "").trim();
  }

  function getRuneId(rune = {}) {
    return Number(rune.id || rune.rune_id || rune.runeId || 0);
  }

  function getStaticItem(item = {}) {
    const id = getItemId(item);
    return itemStaticData?.data?.[id] || null;
  }

  function getStaticSpell(spell = {}) {
    const id = String(spell.id || "").trim();
    return spellStaticData?.data?.[id] || null;
  }

  function getStaticRune(rune = {}) {
    const id = getRuneId(rune);
    return runeStaticData?.runes?.[id] || null;
  }

  function createTooltipContent(data = {}) {
    const tooltip = document.createElement("div");
    tooltip.className =
      data.type === "rune"
        ? "rune-tooltip"
        : data.type === "spell"
        ? "spell-tooltip"
        : "item-tooltip";

    const statsHtml =
      Array.isArray(data.stats) && data.stats.length
        ? `
          <div class="tooltip-stats">
            ${data.stats
              .map(stat => `<span class="tooltip-stat">${escapeHtml(stat)}</span>`)
              .join("")}
          </div>
        `
        : "";

    tooltip.innerHTML = `
      <div class="tooltip-header">
        <img src="${escapeHtml(data.icon || "")}" alt="${escapeHtml(data.name || "")}">
        <h4 class="tooltip-title">${escapeHtml(data.name || "Không có tên")}</h4>
      </div>
      ${data.desc ? `<div class="tooltip-desc">${String(data.desc).replace(/\n/g, "<br>")}</div>` : ""}
      ${statsHtml}
    `;

    return tooltip;
  }

  function createHoverIcon({
    src,
    alt,
    cls = "",
    width = 58,
    height = 58,
    tooltipData = null,
    wrapClass = "item-tooltip-wrap"
  }) {
    const wrap = document.createElement("div");
    wrap.className = wrapClass;

    const img = createImg({ src, alt, cls, width, height });
    wrap.appendChild(img);

    if (tooltipData) {
      wrap.appendChild(createTooltipContent(tooltipData));
    }

    return wrap;
  }

  function createRuneRow(options, isKeystone = false) {
    const safeOptions = (options || []).filter(item => item && item.icon);
    if (!safeOptions.length) return null;

    const row = document.createElement("div");
    row.className = isKeystone ? "rune-row rune-row--keystone" : "rune-row";

    const dot = document.createElement("span");
    dot.className = "rune-row__dot";
    dot.setAttribute("aria-hidden", "true");

    const optionsWrap = document.createElement("div");
    optionsWrap.className = "rune-options";

    const selectedIndex = getSelectedIndex(safeOptions);

    safeOptions.forEach((item, index) => {
      const staticRune = getStaticRune(item);

      const runeNode = createHoverIcon({
        src: item.icon,
        alt: staticRune?.name || item.name || "",
        cls: index === selectedIndex ? "rune-icon is-selected" : "rune-icon",
        width: isKeystone ? 68 : 64,
        height: isKeystone ? 68 : 64,
        wrapClass: "rune-tooltip-wrap",
        tooltipData: {
          type: "rune",
          icon: item.icon,
          name: staticRune?.name || item.name || "",
          desc: stripGameMarkup(
            staticRune?.longDesc ||
            staticRune?.shortDesc ||
            item.longDesc ||
            item.description ||
            item.desc ||
            ""
          ) || "Chưa có mô tả cho ngọc này.",
          stats: [
            item.win_rate ? `WR: ${item.win_rate}` : "",
            item.pick_rate ? `PR: ${item.pick_rate}` : "",
            item.games ? `Matches: ${formatGames(item.games)}` : ""
          ].filter(Boolean)
        }
      });

      optionsWrap.appendChild(runeNode);
    });

    row.append(dot, optionsWrap);
    return row;
  }

  function createShardRow(options) {
    const safeOptions = (options || []).filter(item => item && item.icon);
    if (!safeOptions.length) return null;

    const row = document.createElement("div");
    row.className = "shards__row";

    const dot = document.createElement("span");
    dot.className = "rune-row__dot";
    dot.setAttribute("aria-hidden", "true");

    const wrap = document.createElement("div");
    wrap.className = "shards__options";

    const selectedIndex = getSelectedIndex(safeOptions);

    safeOptions.forEach((item, index) => {
      const staticRune = getStaticRune(item);

      const shardNode = createHoverIcon({
        src: item.icon,
        alt: staticRune?.name || item.name || "",
        cls: index === selectedIndex ? "shard-icon is-selected" : "shard-icon",
        width: 28,
        height: 28,
        wrapClass: "rune-tooltip-wrap",
        tooltipData: {
          type: "rune",
          icon: item.icon,
          name: staticRune?.name || item.name || "",
          desc: stripGameMarkup(
            staticRune?.longDesc ||
            staticRune?.shortDesc ||
            item.longDesc ||
            item.description ||
            item.desc ||
            ""
          ) || "Chưa có mô tả cho ngọc này.",
          stats: []
        }
      });

      wrap.appendChild(shardNode);
    });

    row.append(dot, wrap);
    return row;
  }

  function renderRunesSummary() {
    const summary = document.getElementById("runes-summary");
    const page = getActivePage();
    if (!summary) return;

    if (!page) {
      summary.textContent = "";
      return;
    }

    summary.textContent = `${page.win_rate || ""} WR (${formatGames(page.games || 0)} Trận)`;
  }

  function renderRuneBuilds() {
    const container = document.getElementById("rune-builds");
    if (!container) return;

    clearElement(container);

    (buildData.rune_pages || []).forEach((page, index) => {
      const card = document.createElement("article");
      card.className = index === activeRuneIndex
        ? "rune-build-card is-active"
        : "rune-build-card";

      card.style.cursor = "pointer";
      card.onclick = function () {
        activeRuneIndex = index;
        rerenderRunes();
      };

      const icons = document.createElement("div");
      icons.className = "rune-build-card__icons";

      icons.appendChild(createImg({
        src: page.primary_rune_img,
        alt: `Ngọc chính ${page.primary_rune_id || ""}`,
        width: 42,
        height: 42
      }));

      icons.appendChild(createImg({
        src: page.secondary_tree_img,
        alt: `Nhánh phụ ${page.secondary_tree_id || ""}`,
        width: 22,
        height: 22
      }));

      const meta = document.createElement("div");
      meta.className = "rune-build-card__meta";

      const rate = document.createElement("span");
      rate.className = "rune-build-card__rate";
      rate.textContent = page.win_rate || "";

      const games = document.createElement("span");
      games.className = "rune-build-card__games";
      games.textContent = `${formatGames(page.games || 0)} Trận`;

      meta.append(rate, games);
      card.append(icons, meta);
      container.appendChild(card);
    });
  }

  function renderPrimaryTree() {
    const runes = getActiveRunes();
    const primaryTree = runes?.primary_tree || {};

    const iconEl = document.getElementById("primary-tree-icon");
    const titleEl = document.getElementById("primary-rune-tree-title");
    const body = document.getElementById("primary-tree-body");

    if (!iconEl || !titleEl || !body) return;

    clearElement(body);

    iconEl.src = primaryTree.icon || "";
    iconEl.alt = primaryTree.name || "";
    titleEl.textContent = primaryTree.name || "";

    if (Array.isArray(primaryTree.keystone_options) && primaryTree.keystone_options.length) {
      const keystoneRow = createRuneRow(primaryTree.keystone_options, true);
      if (keystoneRow) body.appendChild(keystoneRow);
    }

    const divider = document.createElement("div");
    divider.className = "rune-divider";
    body.appendChild(divider);

    (primaryTree.slots || []).forEach((slotOptions) => {
      const row = createRuneRow(slotOptions, false);
      if (row) body.appendChild(row);
    });
  }

  function renderSecondaryTree() {
    const runes = getActiveRunes();
    const secondaryTree = runes?.secondary_tree || {};

    const iconEl = document.getElementById("secondary-tree-icon");
    const titleEl = document.getElementById("secondary-rune-tree-title");
    const body = document.getElementById("secondary-tree-body");

    if (!iconEl || !titleEl || !body) return;

    clearElement(body);

    iconEl.src = secondaryTree.icon || "";
    iconEl.alt = secondaryTree.name || "";
    titleEl.textContent = secondaryTree.name || "";

    (secondaryTree.slots || []).forEach((slotOptions) => {
      const row = createRuneRow(slotOptions, false);
      if (row) body.appendChild(row);
    });

    const divider = document.createElement("div");
    divider.className = "rune-divider";
    body.appendChild(divider);

    const shardsWrap = document.createElement("div");
    shardsWrap.className = "shards";

    (runes?.shards || []).forEach((shardOptions) => {
      const row = createShardRow(shardOptions);
      if (row) shardsWrap.appendChild(row);
    });

    body.appendChild(shardsWrap);
  }

  function rerenderRunes() {
    renderRunesSummary();
    renderRuneBuilds();
    renderPrimaryTree();
    renderSecondaryTree();
  }

  function renderSpells() {
    const spellList = document.getElementById("spell-list");
    if (!spellList) return;

    clearElement(spellList);

    (buildData.summoner_spells || []).forEach(set => {
      const card = document.createElement("article");
      card.className = "spell-card";

      const icons = document.createElement("div");
      icons.className = "spell-card__icons";

      (set.spells || []).forEach(spell => {
        const staticSpell = getStaticSpell(spell);

        icons.appendChild(createHoverIcon({
          src: spell.icon,
          alt: staticSpell?.name || spell.name || `Spell ${spell.id}`,
          width: 40,
          height: 40,
          cls: "spell-icon",
          wrapClass: "spell-tooltip-wrap",
          tooltipData: {
            type: "spell",
            icon: spell.icon,
            name: staticSpell?.name || spell.name || `Spell ${spell.id}`,
            desc: staticSpell?.description || spell.description || "Chưa có mô tả cho phép bổ trợ này.",
            stats: []
          }
        }));
      });

      const rate = document.createElement("div");
      rate.className = "spell-card__rate";
      rate.textContent = set.win_rate || "";

      const games = document.createElement("div");
      games.className = "spell-card__games";
      games.textContent = `${formatGames(set.games || 0)} Trận`;

      card.append(icons, rate, games);
      spellList.appendChild(card);
    });
  }

  function renderItems(containerId, items, activeIndex = -1) {
    const container = document.getElementById(containerId);
    if (!container) return;

    clearElement(container);

    (items || []).forEach((item, index) => {
      const staticItem = getStaticItem(item);

      const tooltipDesc = stripGameMarkup(
        staticItem?.description || item.description || item.desc || ""
      );

      const node = createHoverIcon({
        src: item.icon,
        alt: staticItem?.name || item.name || "",
        cls: index === activeIndex ? "item-icon is-active" : "item-icon",
        width: 58,
        height: 58,
        wrapClass: "item-tooltip-wrap",
        tooltipData: {
          type: "item",
          icon: item.icon,
          name: staticItem?.name || item.name || "Unknown Item",
          desc: tooltipDesc || "Chưa có mô tả cho trang bị này.",
          stats: [
            staticItem?.gold?.total ? `Giá: ${formatGames(staticItem.gold.total)} vàng` : "",
            item.win_rate ? `WR: ${item.win_rate}` : "",
            item.pick_rate ? `PR: ${item.pick_rate}` : "",
            item.games ? `Matches: ${formatGames(item.games)}` : ""
          ].filter(Boolean)
        }
      });

      container.appendChild(node);
    });
  }

  function initActiveRuneIndex() {
    const pages = getRunePages();
    const foundIndex = pages.findIndex(page => !!page.active);
    activeRuneIndex = foundIndex >= 0 ? foundIndex : 0;
  }

  function initBuildOverview() {
    initActiveRuneIndex();
    rerenderRunes();
    renderSpells();
    renderItems("starting-items", buildData.items?.starting_items || [], 1);
    renderItems("completed-items", buildData.items?.completed_items || []);
    renderItems("situational-items", buildData.items?.situational_items || []);
  }

  document.addEventListener("DOMContentLoaded", initBuildOverview);
  function initMobileTooltips() {
  const isMobile = window.matchMedia("(max-width: 768px)");

  function closeAllTooltips() {
    document.querySelectorAll(".item-tooltip-wrap.is-open, .rune-tooltip-wrap.is-open, .spell-tooltip-wrap.is-open")
      .forEach(el => el.classList.remove("is-open"));
    document.body.classList.remove("tooltip-mobile-open");
  }

  function bindTooltipClicks() {
    const wraps = document.querySelectorAll(".item-tooltip-wrap, .rune-tooltip-wrap, .spell-tooltip-wrap");

    wraps.forEach(wrap => {
      if (wrap.dataset.tooltipBound === "1") return;
      wrap.dataset.tooltipBound = "1";

      wrap.addEventListener("click", function (e) {
        if (!isMobile.matches) return;

        e.preventDefault();
        e.stopPropagation();

        const isOpen = wrap.classList.contains("is-open");
        closeAllTooltips();

        if (!isOpen) {
          wrap.classList.add("is-open");
          document.body.classList.add("tooltip-mobile-open");
        }
      });
    });
  }

  document.addEventListener("click", function () {
    if (!isMobile.matches) return;
    closeAllTooltips();
  });

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") closeAllTooltips();
  });

  bindTooltipClicks();

  const originalRerenderRunes = rerenderRunes;
  rerenderRunes = function () {
    originalRerenderRunes();
    bindTooltipClicks();
  };

  const originalRenderSpells = renderSpells;
  renderSpells = function () {
    originalRenderSpells();
    bindTooltipClicks();
  };

  const originalRenderItems = renderItems;
  renderItems = function (containerId, items, activeIndex = -1) {
    originalRenderItems(containerId, items, activeIndex);
    bindTooltipClicks();
  };
}

initMobileTooltips();

</script>



<?php if (!empty($orderedSkills)): ?>
<section class="skill-order-box" aria-labelledby="skill-order-title">
  <div class="container">
    <div class="skill-order-box__inner">
      <header class="skill-order-box__header">
        <h2 id="skill-order-title" class="skill-order-box__title">Kỹ năng tướng</h2>
      </header>

      <div class="skill-order-box__content">
        <!-- Left -->
        <div class="skill-order-box__left">
          <h3 class="skill-order-box__subheading">Thứ tự nâng kỹ năng tối đa</h3>

          <div class="skill-order-box__stats">
            <?php if (!empty($skillStats['win_rate'])): ?>
              <span class="skill-order-box__rate">
                <?= htmlspecialchars($skillStats['win_rate']) ?>
              </span>
            <?php endif; ?>

            <?php if (!empty($skillStats['games'])): ?>
              <span class="skill-order-box__games">
                <?= number_format((int)$skillStats['games']) ?> Trận
              </span>
            <?php endif; ?>
          </div>

          <?php if (!empty($basicSkillOrder)): ?>
            <div class="skill-order-box__sequence" aria-label="Thứ tự nâng kỹ năng">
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

                <?php if ($index < count($basicSkillOrder) - 1): ?>
                  <span class="skill-order-box__arrow">&gt;</span>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
                  
        <?php
          $championJsonPath =  'assets/json/champions-simple.json';

          $championJson = file_get_contents($championJsonPath);
          $championData = json_decode($championJson, true);

          $skillNameViMap = [];

          if (!empty($championData['data']) && is_array($championData['data'])) {
            foreach ($championData['data'] as $championKey => $champion) {
              if (!empty($champion['spells']) && is_array($champion['spells'])) {
                foreach ($champion['spells'] as $spell) {
                  if (!empty($spell['id']) && !empty($spell['name'])) {
                    $skillNameViMap[$spell['id']] = $spell['name'];
                  }
                }
              }
            }
          }
          ?>

          <div class="skill-order-box__right">
            <div class="skill-grid">
              <?php foreach ($orderedSkills as $skill): ?>
                <?php
                  $skillKey = strtoupper($skill['key'] ?? '');
                  $activeLevels = $skillLevelRows[$skillKey] ?? [];
                  $rowClass = 'is-' . strtolower($skillKey);

                  // Lấy spell id từ icon, ví dụ EzrealQ.webp => EzrealQ
                  $skillId = '';

                  if (!empty($skill['icon'])) {
                    $iconPath = parse_url($skill['icon'], PHP_URL_PATH);
                    $skillId = pathinfo($iconPath, PATHINFO_FILENAME);
                  }

                  // Nếu tìm thấy trong JSON thì dùng tên tiếng Việt
                  // Nếu không tìm thấy thì fallback về tên cũ
                  $skillNameVi = $skillNameViMap[$skillId] ?? ($skill['name'] ?? $skillKey);
                ?>

                <div class="skill-grid__row <?= htmlspecialchars($rowClass) ?>">
                  <div class="skill-grid__skill">
                    <?php if (!empty($skill['icon'])): ?>
                      <img
                        class="skill-grid__icon"
                        src="<?= htmlspecialchars($skill['icon']) ?>"
                        alt="<?= htmlspecialchars($skillNameVi) ?>"
                        width="44"
                        height="44"
                        loading="lazy"
                      >
                    <?php endif; ?>

                    <span class="skill-grid__name">
                      <?= htmlspecialchars($skillNameVi) ?>
                    </span>
                  </div>

                  <div class="skill-grid__levels">
                    <?php for ($level = 1; $level <= 18; $level++): ?>
                      <?php $isActive = in_array($level, $activeLevels, true); ?>
                      <span class="skill-grid__cell <?= $isActive ? 'is-active' : '' ?>">
                        <?= $isActive ? $level : '' ?>
                      </span>
                    <?php endfor; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>
<?php $this->load->view('front-end/champion/similar_champ')?>
    <?php $this->load->view('includes/footer')?>
</html>