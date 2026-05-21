<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view('includes/head')?>
<link rel="stylesheet" href="/assets/css/home.css?v=<?=time()?>">
<body>
  <?php $this->load->view('includes/header')?>
  <div class="section-bg"></div>
  <section class="hero-search">
  <div class="hero-search__overlay">
    <div class="hero-search__container">
      <div class="hero-search__inner">
        <div class="hero-search__logo">
          Moba Loops
        </div>
        <h1 class="h1-slogan">
            Hệ thống phân tích LMHT trực tuyến bản 26.9
        </h1>
        
        <form class="hero-search__form" action="/tim-kiem" method="get" role="search" id="heroSearchForm">
          <div class="hero-search__lang" data-hero-country-dropdown>
            <button class="hero-search__lang-btn" type="button" aria-label="Chọn quốc gia" data-hero-country-btn>
              <span class="hero-search__lang-text" id="heroCountryText">VN</span>
              <span class="hero-search__lang-arrow">
                <svg xmlns="http://www.w3.org/2000/svg" width="9" height="5" viewBox="0 0 9 5" fill="none">
                  <path d="M0.5 0.5L4.5 4.00037L8.5 0.5" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </span>
            </button>

            <input type="hidden" id="heroCountryValue" value="VN2">

            <ul class="hero-search__country-menu" id="heroCountryMenu">
              <?php foreach($regions as $region) { ?>
              <li data-value="<?=$region['code']?>" data-label="<?=$region['name']?>"><?=$region['label']?></li>
              <?php } ?>
            </ul>
          </div>

          <div class="hero-search__input-wrap">
            <label for="hero-search-input" class="sr-only">Tìm kiếm tướng hoặc summoner</label>

            <input
              id="hero-search-input"
              type="search"
              name="q"
              placeholder="Tìm kiếm tên anh hùng, tướng hoặc summoner..."
              autocomplete="off"
            >

            <button class="hero-search__submit" type="button" aria-label="Tìm kiếm">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M10.5 4a6.5 6.5 0 1 1 0 13a6.5 6.5 0 0 1 0-13Zm0-2a8.5 8.5 0 1 0 5.33 15.12l4.02 4.03 1.41-1.42-4.02-4.02A8.5 8.5 0 0 0 10.5 2Z"/>
              </svg>
            </button>

            <div class="hero-search__suggest" id="hero-search-suggest">

              <div class="hero-search__suggest-section" id="hero-build-search-section">
                <div class="hero-search__suggest-head">
                  <span>Build</span>
                  <span><b id="hero-search-count">0</b> tướng</span>
                </div>
                <div class="hero-search__suggest-list" id="hero-search-list"></div>
              </div>

              <div class="hero-search__suggest-section" id="hero-summoner-search-section">
                <div class="hero-search__suggest-head">
                  <span>Summoner Profile</span>
                  <span><b id="hero-summoner-count">0</b> người chơi</span>
                </div>
                <div class="hero-search__suggest-list" id="hero-summoner-list"></div>
              </div>

            </div>
          </div>
        </form>
        <div class="hero-search__suggest-box" id="hero-search-suggest" style="display: none;">
          <div class="hero-search__suggest-head">
            <span>Hướng dẫn build</span>
            <span id="hero-search-count">0</span>
          </div>

          <div class="hero-search__suggest-list" id="hero-search-list">
            <!-- JS render dữ liệu ở đây -->
          </div>

          <div class="hero-search__suggest-foot">
            Profiles: 2 characters required
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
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

function get_champion_name($championId, $champion_names = [])
{
    return isset($champion_names[$championId]) ? $champion_names[$championId] : 'Champion #'.$championId;
}

function get_champion_image($championId, $champion_names = [])
{
// Bước 1: Lấy tên tướng từ ID bằng hàm đã có ở dòng 108
$champName = get_champion_name($championId, $champion_names);

// Bước 2: Kiểm tra nếu lấy được tên thực (không phải "Champion #...")
if (strpos($champName, 'Champion #') === false) {
// Chuyển tên thành định dạng file (ví dụ: "Lee Sin" -> "LeeSin")
$fileName = str_replace([' ', "'", '.'], '', $champName);
return '/assets/images/champions_card/' . $fileName . '_0.jpg';
}

// Bước 3: Nếu không thấy tên trong mảng, dùng ID làm dự phòng
return '/assets/images/champions_card/' . $championId . '.jpg';
}
?>

<section class="meta-tier-box">
    <div class="meta-tier-box__header">
        <div class="meta-tier-box__heading">
            <h2 class="meta-tier-box__title">Live Meta Tiers</h2>
            <p class="meta-tier-box__desc">
                Xếp hạng sức mạnh các vị tướng trong LOL được cập nhật theo dữ liệu của máy chủ Riots, giúp người chơi biết được vị tướng nào đang mạnh nhất ở từng vị trí. Đồng thời cho mọi game thủ có được đầy đủ thông tin các chỉ số, trang bị, bảng ngọc, phép bổ trợ giúp bạn chiến thắng mọi trận đấu.
            </p>
        </div>
    </div>
   
    <?php
      $selectedRank = !empty($ranks) ? $ranks[0] : null;

      if (!empty($ranks)) {
          foreach ($ranks as $rank) {
              if (!empty($rank['selected'])) {
                  $selectedRank = $rank;
                  break;
              }
          }
      }

      $selectedRegion = !empty($regions) ? $regions[0] : null;

      if (!empty($regions)) {
          foreach ($regions as $region) {
              if (!empty($region['selected'])) {
                  $selectedRegion = $region;
                  break;
              }
          }
      }
      ?>

      <div class="meta-toolbar">
          <!-- Search -->
          <form class="meta-toolbar__search" action="javascript:void(0);" method="get">
            <input
                type="text"
                name="q"
                id="metaChampionSearch"
                placeholder="Search Champions"
                aria-label="Search Champions"
                autocomplete="off"
            >
        </form>

          <!-- Role filter -->
          <div class="meta-tier-filter" id="metaTierFilter">
              <button class="meta-tier-filter__btn is-active" type="button" data-tab="ALL">
                  <img class="image-role-all" src="/assets/images/role-all.svg" alt="All">
              </button>

              <button class="meta-tier-filter__btn" type="button" data-tab="TOP">
                  <span class="meta-tier-filter__icon">
                      <img src="/assets/images/icon_top.svg" alt="Top">
                  </span>
              </button>

              <button class="meta-tier-filter__btn" type="button" data-tab="JUNGLE">
                  <span class="meta-tier-filter__icon">
                      <img src="/assets/images/icon_jug.svg" alt="Jungle">
                  </span>
              </button>

              <button class="meta-tier-filter__btn" type="button" data-tab="MIDDLE">
                  <span class="meta-tier-filter__icon">
                      <img src="/assets/images/icon_mid.svg" alt="Middle">
                  </span>
              </button>

              <button class="meta-tier-filter__btn" type="button" data-tab="BOTTOM">
                  <span class="meta-tier-filter__icon">
                      <img src="/assets/images/icon_bot.svg" alt="Bottom">
                  </span>
              </button>

              <button class="meta-tier-filter__btn" type="button" data-tab="UTILITY">
                  <span class="meta-tier-filter__icon">
                      <img src="/assets/images/icon_sp.svg" alt="Support">
                  </span>
              </button>
          </div>

          <!-- Rank custom select -->
          <?php if (!empty($selectedRank)): ?>
              <div class="meta-toolbar__dropdown meta-toolbar__dropdown-rank" data-dropdown>
                  <button class="meta-toolbar__dropdown-btn" type="button" data-dropdown-btn>
                      <span class="meta-toolbar__dropdown-current">
                          <img
                              src="<?= htmlspecialchars($selectedRank['icon'], ENT_QUOTES, 'UTF-8') ?>"
                              alt="<?= htmlspecialchars($selectedRank['name'], ENT_QUOTES, 'UTF-8') ?>"
                          >
                          <span><?= htmlspecialchars($selectedRank['value'], ENT_QUOTES, 'UTF-8') ?></span>
                      </span>
                      <span class="meta-toolbar__dropdown-arrow">▾</span>
                  </button>

                  <input
                      type="hidden"
                      name="tier"
                      id="tierSelect"
                      value="<?= htmlspecialchars($selectedRank['value'], ENT_QUOTES, 'UTF-8') ?>"
                  >

                  <ul class="meta-toolbar__dropdown-menu">
                      <?php foreach ($ranks as $rank): ?>
                          <li
                              class="<?= !empty($rank['selected']) ? 'is-selected' : '' ?>"
                              data-value="<?= htmlspecialchars($rank['value'], ENT_QUOTES, 'UTF-8') ?>"
                              data-icon="<?= htmlspecialchars($rank['icon'], ENT_QUOTES, 'UTF-8') ?>"
                              data-label="<?= htmlspecialchars($rank['value'], ENT_QUOTES, 'UTF-8') ?>"
                          >
                              <img
                                  src="<?= htmlspecialchars($rank['icon'], ENT_QUOTES, 'UTF-8') ?>"
                                  alt="<?= htmlspecialchars($rank['name'], ENT_QUOTES, 'UTF-8') ?>"
                              >
                              <span><?= htmlspecialchars($rank['value'], ENT_QUOTES, 'UTF-8') ?></span>
                          </li>
                      <?php endforeach; ?>
                  </ul>
              </div>
          <?php endif; ?>

          <!-- Region custom select -->
          <?php if (!empty($selectedRegion)): ?>
              <div class="meta-toolbar__dropdown meta-toolbar__dropdown-region" data-dropdown>
                  <?php
                  $selectedRegionIcon = '/assets/images/region-icons/' . $selectedRegion['code'] . '.svg';
                  ?>

                  <button class="meta-toolbar__dropdown-btn" type="button" data-dropdown-btn>
                      <span class="meta-toolbar__dropdown-current">
                          <img
                              src="<?= htmlspecialchars($selectedRegionIcon, ENT_QUOTES, 'UTF-8') ?>"
                              alt="<?= htmlspecialchars($selectedRegion['name'], ENT_QUOTES, 'UTF-8') ?>"
                          >
                          <span><?= htmlspecialchars($selectedRegion['name'], ENT_QUOTES, 'UTF-8') ?></span>
                      </span>
                      <span class="meta-toolbar__dropdown-arrow">▾</span>
                  </button>

                  <input
                      type="hidden"
                      name="region"
                      id="regionSelect"
                      value="<?= htmlspecialchars($selectedRegion['value'], ENT_QUOTES, 'UTF-8') ?>"
                  >

                  <ul class="meta-toolbar__dropdown-menu">
                      <?php foreach ($regions as $region): ?>
                          <?php
                          $regionIcon = '/assets/images/region-icons/' . $region['code'] . '.svg';
                          ?>

                          <li
                              class="<?= !empty($region['selected']) ? 'is-selected' : '' ?>"
                              data-value="<?= htmlspecialchars($region['value'], ENT_QUOTES, 'UTF-8') ?>"
                              data-icon="<?= htmlspecialchars($regionIcon, ENT_QUOTES, 'UTF-8') ?>"
                              data-label="<?= htmlspecialchars($region['name'], ENT_QUOTES, 'UTF-8') ?>"
                          >
                              <img
                                  src="<?= htmlspecialchars($regionIcon, ENT_QUOTES, 'UTF-8') ?>"
                                  alt="<?= htmlspecialchars($region['name'], ENT_QUOTES, 'UTF-8') ?>"
                              >
                              <span><?= htmlspecialchars($region['name'], ENT_QUOTES, 'UTF-8') ?></span>
                          </li>
                      <?php endforeach; ?>
                  </ul>
              </div>
          <?php endif; ?>
      </div>

    <div class="meta-tier-grid" id="metaTierGrid">
      <?php
        if (!empty($champions) && is_array($champions)) {
            usort($champions, function ($a, $b) {
                $tierA = isset($a['tierRank']) ? (float)$a['tierRank'] : 0;
                $tierB = isset($b['tierRank']) ? (float)$b['tierRank'] : 0;

                return $tierA <=> $tierB; // giảm dần
            });
        }
      ?>
        <?php if (!empty($champions)) : ?>
            <?php foreach ($champions as $index => $item) : ?>
                <?php
                    $championId   = $item['championId'];
                    $position     = $item['position'];
                    $plays        = isset($item['plays']) ? (int)$item['plays'] : 0;
                    $wins         = isset($item['wins']) ? (int)$item['wins'] : 0;

                    $banRate = ($response['championTier']['games'] > 0)
                    ? number_format(($item['banStat']['bans'] / $response['championTier']['games']) * 100, 1) . '%'
                    : '0.0%';


                    $tierScore    = isset($item['tierRankScore']) ? (float)$item['tierRankScore'] : 0;

                    $champName    = get_champion_name($championId, $champion_names);
                    $champSlug    = get_champion_name($championId, $champion_slug);
                    $champImage = get_champion_image($item['championId'], $champion_names);
                    $positionText = get_position_label($position);
                    $positionIcon = get_position_icon($position);
                    
                    $winRate      = get_win_rate($wins, $plays);

                    $tierLetter   = get_tier_letter($item['tierRank']);
                    $tierClass    = get_tier_class($item['tierRank']);
                ?>

                  <article class="champ-card"
                    data-index="<?php echo (int)$index; ?>"
                    data-position="<?php echo html_escape($position); ?>"
                    data-tier="<?php echo html_escape($tierLetter); ?>"
                    data-name="<?php echo html_escape(strtolower($champName)); ?>">
                    <a href="<?php echo '/champions/'.$champSlug.'/build'; ?>" class="champ-card__link">
                        <div class="champ-card__thumb">
                            <img src="<?php echo $champImage; ?>" alt="<?php echo html_escape($champName); ?>" />
                        </div>

                        <div class="champ-card__body">
                          <div class="champ-card__roles">
                              <span class="champ-card__role">
                                  <img src="<?php echo $positionIcon; ?>" alt="<?php echo html_escape($positionText); ?>">
                              </span>
                              <h3 class="champ-card__name"><?php echo html_escape($champName); ?></h3>
                          </div>

                        

                            <div class="champ-card__stats">
                                <div class="champ-card__stat">
                                    <span class="champ-card__label champ-card__label--red">Thắng</span>
                                    <span class="champ-card__value champ-card__value--red"><?php echo $winRate; ?>%</span>
                                </div>
                                <div class="champ-card__stat">
                                    <span class="champ-card__label">Ban</span>
                                    <span class="champ-card__value"><?php echo $banRate; ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="champ-card__tier champ-card__tier--<?php echo $tierClass; ?>">
                            <img src="/assets/images/icon_<?php echo $tierClass; ?>.svg">
                        </div>
                    </a>
                </article>
            <?php endforeach; ?>
        <?php else : ?>
            <p>Không có dữ liệu tướng.</p>
        <?php endif; ?>
    </div>
</section>

<section class="champion-focus">
  <div class="champion-focus__topline"></div>

  <div class="champion-focus__stats">
    <div class="champion-focus__stat">
      <div class="champion-focus__stat-icon">
        <img src="/assets/images/icon-users.svg" alt="">
      </div>
      <div class="champion-focus__stat-text">10.000</div>
    </div>

    <div class="champion-focus__stat">
      <div class="champion-focus__stat-icon">
        <img src="/assets/images/icon-feature.svg" alt="">
      </div>
      <div class="champion-focus__stat-text">Nhiều tính năng</div>
    </div>

    <div class="champion-focus__stat">
      <div class="champion-focus__stat-icon">
        <img src="/assets/images/icon-benefit.svg" alt="">
      </div>
      <div class="champion-focus__stat-text">Nhận được lợi thế</div>
    </div>
  </div>

  <div class="champion-focus__header">
    <div class="champion-focus__heading">
      <h2 class="champion-focus__title">Tiêu điểm tướng</h2>
      <p class="champion-focus__desc">
        Cập nhật mới nhất về danh sách tướng mới được nhà phát triển Riot Game từ đầu năm 2026.
        Các bản cập nhật Riot Game tập trung nhiều vào việc cân bằng sức mạnh, thay đổi kỹ năng,
        và phát triển trang phục cho nhiều vị tướng...
      </p>
    </div>


  </div>

  <!-- <div class="meta-tier-filter">
    <button class="meta-tier-filter__btn is-active" type="button">Tất cả</button>
    <button class="meta-tier-filter__btn" type="button">
      <span class="meta-tier-filter__icon"><img src="/assets/images/icon_top.svg"></span>
      Top
    </button>
    <button class="meta-tier-filter__btn" type="button">
      <span class="meta-tier-filter__icon"><img src="/assets/images/icon_jug.svg"></span>
      Jug
    </button>
    <button class="meta-tier-filter__btn" type="button">
      <span class="meta-tier-filter__icon"><img src="/assets/images/icon_mid.svg"></span>
      Mid
    </button>
    <button class="meta-tier-filter__btn" type="button">
      <span class="meta-tier-filter__icon"><img src="/assets/images/icon_bot.svg"></span>
      Bot
    </button>
    <button class="meta-tier-filter__btn" type="button">
      <span class="meta-tier-filter__icon"><img src="/assets/images/icon_sp.svg"></span>
      Sp
    </button>
  </div> -->

<div class="champion-focus__grid">
    <article class="focus-card">
        <a href="/champions/lee-sin/build" class="focus-card__link">
            <div class="focus-card__thumb">
                <img src="/assets/images/champions_card/LeeSin_0.jpg" alt="Lee Sin">
                <div class="focus-card__name-overlay"><span>Lee Sin</span></div>
            </div>
            <div class="focus-card__footer">
                <div class="focus-card__badge"><img src="/assets/images/mastery.png" alt=""></div>
                <div class="focus-card__metric">
                    <span class="focus-card__metric-icon"><img src="/assets/images/icon_coin.svg" alt=""></span>
                    <span>0</span>
                </div>
            </div>
        </a>
    </article>

    <article class="focus-card">
        <a href="/champions/zed/build" class="focus-card__link">
            <div class="focus-card__thumb">
                <img src="/assets/images/champions_card/Zed_0.jpg" alt="Zed">
                <div class="focus-card__name-overlay"><span>Zed</span></div>
            </div>
            <div class="focus-card__footer">
                <div class="focus-card__badge focus-card__badge--dim"><img src="/assets/images/mastery.png" alt=""></div>
                <div class="focus-card__metric">
                    <span class="focus-card__metric-icon"><img src="/assets/images/icon_coin.svg" alt=""></span>
                    <span>0</span>
                </div>
            </div>
        </a>
    </article>

    <article class="focus-card">
        <a href="/champions/sett/build" class="focus-card__link">
            <div class="focus-card__thumb">
                <img src="/assets/images/champions_card/Sett_0.jpg" alt="Sett">
                <div class="focus-card__name-overlay"><span>Sett</span></div>
            </div>
            <div class="focus-card__footer">
                <div class="focus-card__badge focus-card__badge--dim"><img src="/assets/images/mastery.png" alt=""></div>
                <div class="focus-card__metric">
                    <span class="focus-card__metric-icon"><img src="/assets/images/icon_coin.svg" alt=""></span>
                    <span>0</span>
                </div>
            </div>
        </a>
    </article>

    <article class="focus-card">
        <a href="/champions/hecarim/build" class="focus-card__link">
            <div class="focus-card__thumb">
                <img src="/assets/images/champions_card/Hecarim_0.jpg" alt="Hecarim">
                <div class="focus-card__name-overlay"><span>Hecarim</span></div>
            </div>
            <div class="focus-card__footer">
                <div class="focus-card__badge focus-card__badge--dim"><img src="/assets/images/mastery.png" alt=""></div>
                <div class="focus-card__metric">
                    <span class="focus-card__metric-icon"><img src="/assets/images/icon_coin.svg" alt=""></span>
                    <span>0</span>
                </div>
            </div>
        </a>
    </article>

    <article class="focus-card">
        <a href="/champions/darius/build" class="focus-card__link">
            <div class="focus-card__thumb">
                <img src="/assets/images/champions_card/Darius_0.jpg" alt="Darius">
                <div class="focus-card__name-overlay"><span>Darius</span></div>
            </div>
            <div class="focus-card__footer">
                <div class="focus-card__badge"><img src="/assets/images/mastery.png" alt=""></div>
                <div class="focus-card__metric">
                    <span class="focus-card__metric-icon"><img src="/assets/images/icon_coin.svg" alt=""></span>
                    <span>0</span>
                </div>
            </div>
        </a>
    </article>

    <article class="focus-card">
        <a href="/champions/mordekaiser/build" class="focus-card__link">
            <div class="focus-card__thumb">
                <img src="/assets/images/champions_card/Mordekaiser_0.jpg" alt="Mordekaiser">
                <div class="focus-card__name-overlay"><span>Mordekaiser</span></div>
            </div>
            <div class="focus-card__footer">
                <div class="focus-card__badge focus-card__badge--dim"><img src="/assets/images/mastery.png" alt=""></div>
                <div class="focus-card__metric">
                    <span class="focus-card__metric-icon"><img src="/assets/images/icon_coin.svg" alt=""></span>
                    <span>0</span>
                </div>
            </div>
        </a>
    </article>

    <article class="focus-card">
        <a href="/champions/yasuo/build" class="focus-card__link">
            <div class="focus-card__thumb">
                <img src="/assets/images/champions_card/Yasuo_0.jpg" alt="Yasuo">
                <div class="focus-card__name-overlay"><span>Yasuo</span></div>
            </div>
            <div class="focus-card__footer">
                <div class="focus-card__badge"><img src="/assets/images/mastery.png" alt=""></div>
                <div class="focus-card__metric">
                    <span class="focus-card__metric-icon"><img src="/assets/images/icon_coin.svg" alt=""></span>
                    <span>0</span>
                </div>
            </div>
        </a>
    </article>

    <article class="focus-card">
        <a href="/champions/yone/build" class="focus-card__link">
            <div class="focus-card__thumb">
                <img src="/assets/images/champions_card/Yone_0.jpg" alt="Yone">
                <div class="focus-card__name-overlay"><span>Yone</span></div>
            </div>
            <div class="focus-card__footer">
                <div class="focus-card__badge focus-card__badge--dim"><img src="/assets/images/mastery.png" alt=""></div>
                <div class="focus-card__metric">
                    <span class="focus-card__metric-icon"><img src="/assets/images/icon_coin.svg" alt=""></span>
                    <span>0</span>
                </div>
            </div>
        </a>
    </article>

    <article class="focus-card">
        <a href="/champions/aatrox/build" class="focus-card__link">
            <div class="focus-card__thumb">
                <img src="/assets/images/champions_card/Aatrox_0.jpg" alt="Aatrox">
                <div class="focus-card__name-overlay"><span>Aatrox</span></div>
            </div>
            <div class="focus-card__footer">
                <div class="focus-card__badge"><img src="/assets/images/mastery.png" alt=""></div>
                <div class="focus-card__metric">
                    <span class="focus-card__metric-icon"><img src="/assets/images/icon_coin.svg" alt=""></span>
                    <span>0</span>
                </div>
            </div>
        </a>
    </article>

    <article class="focus-card">
        <a href="/champions/ahri/build" class="focus-card__link">
            <div class="focus-card__thumb">
                <img src="/assets/images/champions_card/Ahri_0.jpg" alt="Ahri">
                <div class="focus-card__name-overlay"><span>Ahri</span></div>
            </div>
            <div class="focus-card__footer">
                <div class="focus-card__badge focus-card__badge--dim"><img src="/assets/images/mastery.png" alt=""></div>
                <div class="focus-card__metric">
                    <span class="focus-card__metric-icon"><img src="/assets/images/icon_coin.svg" alt=""></span>
                    <span>0</span>
                </div>
            </div>
        </a>
    </article>

    <article class="focus-card">
        <a href="/champions/jinx/build" class="focus-card__link">
            <div class="focus-card__thumb">
                <img src="/assets/images/champions_card/Jinx_0.jpg" alt="Jinx">
                <div class="focus-card__name-overlay"><span>Jinx</span></div>
            </div>
            <div class="focus-card__footer">
                <div class="focus-card__badge"><img src="/assets/images/mastery.png" alt=""></div>
                <div class="focus-card__metric">
                    <span class="focus-card__metric-icon"><img src="/assets/images/icon_coin.svg" alt=""></span>
                    <span>0</span>
                </div>
            </div>
        </a>
    </article>

    <article class="focus-card">
        <a href="/champions/thresh/build" class="focus-card__link">
            <div class="focus-card__thumb">
                <img src="/assets/images/champions_card/Thresh_0.jpg" alt="Thresh">
                <div class="focus-card__name-overlay"><span>Thresh</span></div>
            </div>
            <div class="focus-card__footer">
                <div class="focus-card__badge focus-card__badge--dim"><img src="/assets/images/mastery.png" alt=""></div>
                <div class="focus-card__metric">
                    <span class="focus-card__metric-icon"><img src="/assets/images/icon_coin.svg" alt=""></span>
                    <span>0</span>
                </div>
            </div>
        </a>
    </article>
</div>
</section>

<section class="latest-news">
  <div class="latest-news__head">
    <h2 class="latest-news__title">Tin tức mới nhất</h2>
    <a href="/tin-tuc" class="latest-news__more">Tất cả tin tức</a>
  </div>

  <div class="latest-news__grid">
    <article class="news-card">
      <a href="#" class="news-card__link">
        <div class="news-card__image">
          <img src="/assets/images/new_1.svg" alt="League of Legends Patch Notes Quick Breakdown 26.7: April Fool">
        </div>

        <div class="news-card__content">
          <h3 class="news-card__title">
            League of Legends Patch Notes Quick Breakdown 26.7: April Fool
          </h3>
          <p class="news-card__desc">
            A pretty small patch overall with First Stand underway to kick off the international esports calendar. The big addition
            this patch is the Shyvana rework! Here's the quick TLDR
          </p>
        </div>
      </a>
    </article>

    <article class="news-card">
      <a href="#" class="news-card__link">
        <div class="news-card__image">
          <img src="/assets/images/new_2.svg" alt="League of Legends Patch Notes Quick Breakdown 26.6: Shyvana is here!">
        </div>

        <div class="news-card__content">
          <h3 class="news-card__title">
            League of Legends Patch Notes Quick Breakdown 26.6: Shyvana is here!
          </h3>
          <p class="news-card__desc">
            A pretty small patch overall with First Stand underway to kick off the international esports calendar. The big addition
            this patch is the Shyvana rework! Here's the quick TLDR
          </p>
        </div>
      </a>
    </article>

    <article class="news-card">
      <a href="#" class="news-card__link">
        <div class="news-card__image">
          <img src="/assets/images/new_3.svg" alt="Voice Chat Coming to League of Legends!">
        </div>

        <div class="news-card__content">
          <h3 class="news-card__title">
            Voice Chat Coming to League of Legends!
          </h3>
          <p class="news-card__desc">
            A pretty small patch overall with First Stand underway to kick off the international esports calendar. The big addition
            this patch is the Shyvana rework! Here's the quick TLDR
          </p>
        </div>
      </a>
    </article>
  </div>
  

</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const input = document.getElementById('hero-search-input');
  const suggestBox = document.getElementById('hero-search-suggest');

  const championList = document.getElementById('hero-search-list');
  const championCount = document.getElementById('hero-search-count');

  const summonerList = document.getElementById('hero-summoner-list');
  const summonerCount = document.getElementById('hero-summoner-count');

  const form = document.getElementById('heroSearchForm');

  const countryDropdown = document.querySelector('[data-hero-country-dropdown]');
  const countryBtn = document.querySelector('[data-hero-country-btn]');
  const countryText = document.getElementById('heroCountryText');
  const countryValue = document.getElementById('heroCountryValue');
  const countryItems = document.querySelectorAll('#heroCountryMenu li');

  let searchTimer = null;

  if (!input || !suggestBox || !championList || !championCount || !summonerList || !summonerCount || !form) {
    return;
  }

  if (countryBtn && countryDropdown) {
    countryBtn.addEventListener('click', function (event) {
      event.stopPropagation();
      countryDropdown.classList.toggle('is-open');
    });
  }

  countryItems.forEach(function (item) {
    item.addEventListener('click', function (event) {
      event.stopPropagation();

      const value = item.getAttribute('data-value') || 'VN2';
      const label = item.getAttribute('data-label') || 'Việt Nam';

      countryValue.value = value;
      countryText.textContent = label;

      countryItems.forEach(function (el) {
        el.classList.remove('is-active');
      });

      item.classList.add('is-active');
      countryDropdown.classList.remove('is-open');

      const keyword = input.value.trim();

      if (keyword.length >= 1) {
        fetchAllSearch(keyword);
      }
    });
  });

  input.addEventListener('input', function () {
    const keyword = input.value.trim();

    clearTimeout(searchTimer);

    if (keyword.length < 1) {
      hideSuggestBox();
      return;
    }

    searchTimer = setTimeout(function () {
      fetchAllSearch(keyword);
    }, 300);
  });

  input.addEventListener('keydown', function (event) {
    if (event.key === 'Enter') {
      event.preventDefault();
      return false;
    }

    if (event.key === 'Escape') {
      hideSuggestBox();
      input.blur();

      if (countryDropdown) {
        countryDropdown.classList.remove('is-open');
      }
    }
  });

  async function fetchAllSearch(keyword) {
    suggestBox.style.display = 'block';

    championList.innerHTML = `<div class="hero-search__suggest-empty">Đang tìm tướng...</div>`;
    summonerList.innerHTML = `<div class="hero-search__suggest-empty">Đang tìm người chơi...</div>`;

    await Promise.all([
      fetchChampions(keyword),
      fetchSummoners(keyword)
    ]);
  }

  async function fetchChampions(keyword) {
    try {
      const apiUrl = '/api/champions/search?q=' + encodeURIComponent(keyword);

      const response = await fetch(apiUrl, {
        method: 'GET',
        headers: {
          'Accept': 'application/json'
        }
      });

      if (!response.ok) {
        throw new Error('Không thể gọi API search champions');
      }

      const result = await response.json();

      if (!result.status || !Array.isArray(result.data)) {
        renderChampions([]);
        return;
      }

      renderChampions(result.data);
    } catch (error) {
      console.error(error);
      renderChampions([]);
    }
  }

  async function fetchSummoners(keyword) {
    try {
      const parsed = parseRiotId(keyword);
      const platform = countryValue ? countryValue.value : 'VN2';

      const apiUrl = '/api/summoners/search'
        + '?name=' + encodeURIComponent(parsed.name)
        + '&tag=' + encodeURIComponent(parsed.tag)
        + '&platform=' + encodeURIComponent(platform);

      const response = await fetch(apiUrl, {
        method: 'GET',
        headers: {
          'Accept': 'application/json'
        }
      });

      if (!response.ok) {
        throw new Error('Không thể gọi API tìm kiếm summoner');
      }

      const result = await response.json();

      if (!result.status || !Array.isArray(result.summoners)) {
        renderSummoners([]);
        return;
      }

      renderSummoners(result.summoners);
    } catch (error) {
      console.error(error);
      renderSummoners([]);
    }
  }

  function parseRiotId(keyword) {
    const parts = keyword.split('#');

    return {
      name: (parts[0] || '').trim(),
      tag: (parts[1] || '').trim()
    };
  }

  function renderChampions(champions) {
    championCount.textContent = champions.length;

    if (champions.length === 0) {
      championList.innerHTML = `
        <div class="hero-search__suggest-empty">
          Không tìm thấy tướng phù hợp.
        </div>
      `;
      return;
    }

    championList.innerHTML = champions.map(function (champion) {
      const name = escapeHtml(champion.name || '');
      const slug = escapeHtml(champion.slug || '');
      const image = champion.icon_url || champion.image_url || '/assets/images/default-champion.png';

      return `
        <a href="/champions/${slug}/build" class="hero-search__suggest-item hero-search__suggest-item--champion">
          <img src="${escapeHtml(image)}" alt="${name}">
          <span>${name}</span>
        </a>
      `;
    }).join('');
  }

  function renderSummoners(summoners) {
    summonerCount.textContent = summoners.length;

    if (summoners.length === 0) {
      summonerList.innerHTML = `
        <div class="hero-search__suggest-empty">
          Không tìm thấy summoner phù hợp.
        </div>
      `;
      return;
    }

    summonerList.innerHTML = summoners.map(function (summoner) {
      const name = summoner.riot_id_name || summoner.summoner_name || '';
      const tag = summoner.riot_id_tag_line || '';
      const platform = summoner.platform_id || (countryValue ? countryValue.value : 'VN2');
      const profileId = summoner.profile_id || '0';
      const tier = summoner.tier || '';

      const profileUrl = '/profile/'
        + encodeURIComponent(platform)
        + '/'
        + encodeURIComponent(name)
        + '/'
        + encodeURIComponent(tag);

      const iconUrl = 'https://deeplol-ddragon-cdn.deeplol.gg/cdn/16.9.1/img/profileicon/'
        + encodeURIComponent(profileId)
        + '.png?version=16.9.1&q=75';

      const tierIcon = tier
        ? 'https://www.deeplol.gg/images/Emblem_' + encodeURIComponent(tier) + '.png'
        : '';

      return `
        <a href="${profileUrl}" class="hero-search__suggest-item hero-search__suggest-item--summoner">
          <div class="hero-search__user">
            <img src="${escapeHtml(iconUrl)}" alt="${escapeHtml(name)}" loading="lazy" referrerpolicy="no-referrer">
            <span class="hero-search__user-name">${escapeHtml(name)}</span>
            <span class="hero-search__user-tag">#${escapeHtml(tag)}</span>
          </div>

          ${
            tierIcon
              ? `<img class="hero-search__rank" src="${escapeHtml(tierIcon)}" alt="${escapeHtml(tier)}" loading="lazy" referrerpolicy="no-referrer">`
              : ''
          }
        </a>
      `;
    }).join('');
  }

  function hideSuggestBox() {
    suggestBox.style.display = 'none';

    championCount.textContent = '0';
    summonerCount.textContent = '0';

    championList.innerHTML = '';
    summonerList.innerHTML = '';
  }

  function escapeHtml(value) {
    return String(value)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  document.addEventListener('click', function (event) {
    const heroSearch = document.querySelector('.hero-search');

    if (heroSearch && !heroSearch.contains(event.target)) {
      hideSuggestBox();
    }

    if (countryDropdown && !countryDropdown.contains(event.target)) {
      countryDropdown.classList.remove('is-open');
    }
  });

  form.addEventListener('submit', function (event) {
    event.preventDefault();
  });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const filterWrap = document.getElementById('metaTierFilter');
  const grid = document.getElementById('metaTierGrid');
  const searchInput = document.getElementById('metaChampionSearch');

  if (!filterWrap || !grid) {
    return;
  }

  const buttons = filterWrap.querySelectorAll('.meta-tier-filter__btn');
  const cards = Array.from(grid.querySelectorAll('.champ-card'));

  let currentTab = 'ALL';
  const ALL_LIMIT = 30;

  function normalizeText(value) {
    return String(value || '').toLowerCase().trim();
  }

  function applyMetaFilter() {
    const keyword = searchInput ? normalizeText(searchInput.value) : '';
    let visibleCount = 0;

    cards.forEach(function (card) {
      const position = card.getAttribute('data-position') || '';
      const name = normalizeText(card.getAttribute('data-name'));

      let shouldShow = false;

      /*
       * Nếu đang search:
       * - Tìm toàn bộ tướng
       * - Không phụ thuộc tab hiện tại
       * - Không giới hạn 30
       */
      if (keyword !== '') {
        shouldShow = name.includes(keyword);
      } else {
        /*
         * Nếu không search:
         * - ALL chỉ hiện 30
         * - Các role khác hiện full theo role
         */
        if (currentTab === 'ALL') {
          visibleCount++;
          shouldShow = visibleCount <= ALL_LIMIT;
        } else {
          shouldShow = position === currentTab;
        }
      }

      card.style.display = shouldShow ? '' : 'none';
    });
  }

  buttons.forEach(function (button) {
    button.addEventListener('click', function () {
      const tab = button.getAttribute('data-tab') || 'ALL';

      currentTab = tab;

      buttons.forEach(function (item) {
        item.classList.remove('is-active');
      });

      button.classList.add('is-active');

      applyMetaFilter();
    });
  });

  if (searchInput) {
    searchInput.addEventListener('input', function () {
      applyMetaFilter();
    });
  }

  applyMetaFilter();
});
</script>
<?php $this->load->view('includes/footer')?>
</html>