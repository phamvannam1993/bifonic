<?php
$uri  = $_SERVER['REQUEST_URI'] ?? '/';
$path = trim(parse_url($uri, PHP_URL_PATH) ?? '/', '/');
?>
<header class="hero-menu">

  <div class="hero-menu__overlay">
    <div class="hero-menu__container">

      <div class="topbar">
        <!-- mobile left actions -->
        <div class="topbar__mobile-left">
          <button class="mobile-icon-btn" type="button" id="openSearch" aria-label="Mở tìm kiếm">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
              <path d="M15.75 15.7501L12.495 12.4951" stroke="white" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M8.25 14.25C11.5637 14.25 14.25 11.5637 14.25 8.25C14.25 4.93629 11.5637 2.25 8.25 2.25C4.93629 2.25 2.25 4.93629 2.25 8.25C2.25 11.5637 4.93629 14.25 8.25 14.25Z" stroke="white" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
        </div>

        <div class="brand">
          <a href="/" class="brand__link" aria-label="Moba Loops - Trang chủ">
            <img src="/assets/images/logo.png" alt="Moba Loops">
          </a>
        </div>

        <form class="search-form" action="/tim-kiem" method="get" role="search" id="searchForm">

          <div class="search-form__country" id="searchCountryDropdown">
            <button class="search-form__country-btn" type="button" id="searchCountryBtn" aria-label="Chọn quốc gia">
              <span id="searchCountryText">VN</span>
              <span class="search-form__country-arrow">▾</span>
            </button>

            <input type="hidden" id="searchCountryValue" value="VN2">
              <?php $regionList = [
                  [
                      'value' => 'WORLD',
                      'label' => 'Toàn thế giới',
                      'code'  => 'world',
                      'name'  => 'WORLD'
                  ],
                  [
                      'value' => 'NA1',
                      'label' => 'Bắc Mỹ',
                      'code'  => 'na1',
                      'name'  => 'NA'
                  ],
                  [
                      'value' => 'BR1',
                      'label' => 'Brazil',
                      'code'  => 'br1',
                      'name'  => 'BR'
                  ],
                  [
                      'value' => 'EUN1',
                      'label' => 'Bắc Âu & Đông Âu',
                      'code'  => 'eun1',
                      'name'  => 'EUNE'
                  ],
                  [
                      'value' => 'EUW1',
                      'label' => 'Tây Âu',
                      'code'  => 'euw1',
                      'name'  => 'EUW'
                  ],
                  [
                      'value' => 'JP1',
                      'label' => 'Nhật Bản',
                      'code'  => 'jp1',
                      'name'  => 'JP'
                  ],
                  [
                      'value'    => 'KR',
                      'label'    => 'Hàn Quốc',
                      'code'     => 'kr',
                      'name'     => 'KR',
                      'selected' => true
                  ],
                  [
                      'value' => 'LA1',
                      'label' => 'Bắc Mỹ Latinh',
                      'code'  => 'la1',
                      'name'  => 'LAN'
                  ],
                  [
                      'value' => 'LA2',
                      'label' => 'Nam Mỹ Latinh',
                      'code'  => 'la2',
                      'name'  => 'LAS'
                  ],
                  [
                      'value' => 'OC1',
                      'label' => 'Châu Đại Dương',
                      'code'  => 'oc1',
                      'name'  => 'OCE'
                  ],
                  [
                      'value' => 'PH2',
                      'label' => 'Philippines',
                      'code'  => 'ph2',
                      'name'  => 'PH'
                  ],
                  [
                      'value' => 'RU',
                      'label' => 'Nga',
                      'code'  => 'ru',
                      'name'  => 'RU'
                  ],
                  [
                      'value' => 'SG2',
                      'label' => 'Singapore',
                      'code'  => 'sg2',
                      'name'  => 'SG'
                  ],
                  [
                      'value' => 'TH2',
                      'label' => 'Thái Lan',
                      'code'  => 'th2',
                      'name'  => 'TH'
                  ],
                  [
                      'value' => 'TR1',
                      'label' => 'Thổ Nhĩ Kỳ',
                      'code'  => 'tr1',
                      'name'  => 'TR'
                  ],
                  [
                      'value' => 'TW2',
                      'label' => 'Đài Loan',
                      'code'  => 'tw2',
                      'name'  => 'TW'
                  ],
                  [
                      'value' => 'VN2',
                      'label' => 'Việt Nam',
                      'code'  => 'vn2',
                      'name'  => 'VN'
                  ]
              ];
            ?>
            <ul class="search-form__country-menu" id="searchCountryMenu">
              <?php foreach($regionList as $re) { ?>
                <li class="<?=$re['name'] == 'VN' ? 'is-active' : ''?>" data-value="<?=$re['value']?>" data-label="<?=$re['name']?>"><?=$re['label']?></li>
              <?php } ?>
            </ul>
          </div>

          <label for="site-search" class="sr-only">Tìm kiếm</label>

          <input
            type="search"
            id="site-search"
            name="q"
            placeholder="Tìm kiếm tên anh hùng, tướng hoặc summoner..."
            aria-label="Tìm kiếm tên anh hùng, tướng hoặc summoner"
            autocomplete="off"
          >

          <div class="search-suggest" id="site-search-suggest">

            <div class="search-suggest__section" id="build-search-section">
              <div class="search-suggest__head">
                <span>Build</span>
                <span><b id="site-search-count">0</b> tướng</span>
              </div>
              <div class="search-suggest__list" id="site-search-list"></div>
            </div>

            <div class="search-suggest__section" id="summoner-search-section">
              <div class="search-suggest__head">
                <span>Summoner Profile</span>
                <span><b id="site-summoner-count">0</b> người chơi</span>
              </div>
              <div class="search-suggest__list" id="site-summoner-list"></div>
            </div>

          </div>

        </form>

        <div class="header-cta">
          <a href="/download-app" class="btn-download" rel="noopener">Download App</a>
        </div>

        <div class="topbar__mobile-right">
          <button class="mobile-icon-btn mobile-menu-toggle" type="button" id="mobileMenuToggle" aria-label="Mở menu" aria-expanded="false" aria-controls="mobileMenuDrawer">
            <span></span>
            <span></span>
            <span></span>
          </button>
        </div>
      </div>

      <!-- desktop menu -->
    

    </div>
    
  </div>
    <nav class="main-menu" aria-label="Menu chính">
    <div class="container-menu">
        <ul class="main-menu__list">
          <li class="main-menu__item <?php echo ($path === '' ? 'is-active' : ''); ?>"><a href="/">Trang chủ</a></li>
          <li class="main-menu__item <?php echo ($path === 'champions' ? 'is-active' : ''); ?>"><a href="/champions">Champions</a></li>
          <li class="main-menu__item"><a href="/tier-list">Tier list</a></li>
          <li class="main-menu__item"><a href="#">ARAM: Hỗn Loạn</a></li>
          <li class="main-menu__item"><a href="#">ARAM</a></li>
          <li class="main-menu__item"><a href="#">Arena</a></li>
          <li class="main-menu__item"><a href="#">Guide</a></li>
        </ul>
    </div>
    </nav>

  <!-- mobile drawer -->
  <div class="mobile-menu-drawer" id="mobileMenuDrawer">
    <div class="mobile-menu-drawer__overlay" id="mobileMenuOverlay"></div>

    <div class="mobile-menu-drawer__panel">
      <div class="mobile-menu-drawer__head">
        <div class="mobile-menu-drawer__brand">
          <img src="/assets/images/logo.png" alt="Moba Loops">
        </div>
        <button class="mobile-menu-drawer__close" type="button" id="closeMobileMenu" aria-label="Đóng menu">×</button>
      </div>


      <div class="mobile-menu-group">
        
        <ul class="mobile-menu-list">
          <li class="is-active"><a href="/">Trang chủ</a></li>
          <li><a href="/champions">Champions</a></li>
          <li><a href="#">Tier list</a></li>
          <li><a href="#">ARAM: Hỗn Loạn</a></li>
          <li><a href="#">ARAM</a></li>
          <li><a href="#">Arena</a></li>
          <li><a href="#">Guide</a></li>
        </ul>
      </div>



      <div class="mobile-menu-drawer__cta">
        <a href="/download-app" class="btn-download" rel="noopener">Download App</a>
      </div>
    </div>
  </div>

  <div class="mobile-search-overlay" id="mobileSearchOverlay">
  <div class="mobile-search-box">
    <div class="mobile-search-head">
      <button type="button" class="mobile-search-close" id="closeMobileSearch" aria-label="Đóng tìm kiếm">×</button>

      <div class="mobile-search-title">Tìm kiếm</div>
    </div>

    <form class="mobile-search-panel" action="/tim-kiem" method="get" role="search">
      <div class="mobile-search-region" id="mobileSearchRegion">
        <button class="mobile-search-region__btn" type="button" id="mobileSearchRegionBtn">
          <span id="mobileSearchRegionText">VN</span>
          <span>▾</span>
        </button>

        <input type="hidden" id="mobileSearchRegionValue" value="VN2">

        <ul class="mobile-search-region__menu" id="mobileSearchRegionMenu">
          <?php foreach($regionList as $re) { ?>
            <li
              class="<?=$re['name'] == 'VN' ? 'is-active' : ''?>"
              data-value="<?=$re['value']?>"
              data-label="<?=$re['name']?>"
            >
              <?=$re['label']?>
            </li>
          <?php } ?>
        </ul>
      </div>

      <input
        type="search"
        id="mobile-site-search"
        name="q"
        placeholder="Nhập tên tướng, ví dụ: Yasuo, Ahri..."
        autocomplete="off"
        aria-label="Tìm kiếm tên anh hùng hoặc tướng"
      >
    </form>

    <div class="mobile-search-suggest" id="mobile-search-suggest">

      <div class="mobile-search-section" id="mobile-champion-section">
        <div class="mobile-search-suggest__head">
          <span>Build tướng</span>
          <span><b id="mobile-search-count">0</b> kết quả</span>
        </div>

        <div class="mobile-search-suggest__list" id="mobile-search-list"></div>
      </div>

      <div class="mobile-search-section" id="mobile-summoner-section">
        <div class="mobile-search-suggest__head">
          <span>Hồ sơ người chơi</span>
          <span><b id="mobile-summoner-count">0</b> người chơi</span>
        </div>

        <div class="mobile-search-suggest__list" id="mobile-summoner-list"></div>
      </div>

    </div>
   
  </div>
</div>
</header>

<style>
:root {
  --bg-dark: rgba(10, 15, 23, 0.92);
  --bg-nav: rgba(13, 18, 27, 0.88);
  --bg-search: rgba(255, 255, 255, 0.08);
  --text-main: #ffffff;
  --text-muted: rgba(255, 255, 255, 0.78);
  --border-soft: rgba(255, 255, 255, 0.08);
  --accent: #ff2e4d;
  --container: 1280px;
  --radius: 6px;
  --transition: 0.25s ease;
}
.container-menu {
  margin-left: auto;
    margin-right: auto;
    padding-right: 15px;
    max-width: 1200px;
}
*,
*::before,
*::after {
  box-sizing: border-box;
}

body {
  margin: 0;
  background: #0f1115;
  color: #fff;
  font-family: Arial, Helvetica, sans-serif;
}

img {
  max-width: 100%;
  display: block;
}

a {
  color: inherit;
  text-decoration: none;
}

button,
input {
  font: inherit;
}

.sr-only {
  position: absolute;
  width: 1px;
  height: 1px;
  padding: 0;
  margin: -1px;
  overflow: hidden;
  clip-path: inset(50%);
  white-space: nowrap;
  border: 0;
}

.hero-menu {
  position: relative;
  width: 100%;
  z-index: 999999999999;
  /* background: url("images/bg-header.jpg") center center / cover no-repeat; */
}

.hero-menu__overlay {
  width: 100%;
  background: #191D20;
}

.hero-menu__container {
  /* scale: 0.9; */
  max-width: 1200px;
  margin: 0 auto;
  position: relative;
  z-index: 2;
}

.topbar {
  min-height: 50px;
  display: grid;
  grid-template-columns: 220px minmax(280px, 420px) 1fr;
  align-items: center;
  gap: 24px;
  padding: 0px 0;
}

.brand {
  min-width: 0;
  align-self: self-end;

}
.brand img {
      max-width: 90%;
}
.brand__link {
display: inline-flex;
    align-items: self-end;

    
}

.search-form {
  position: relative;
  width: 100%;
}

.search-form input[type="search"] {
  width: 100%;
  height: 35px;
  padding: 0 10px 0 18px;
  border: 1px solid #191D20;
  border-radius: 4px;
  background: #272A2F;
  color: #fff;
  outline: none;
  font-family: Quicksand, Arial, sans-serif;
  font-size: 14px;
  font-weight: 500;
}

.search-form input[type="search"]::placeholder {
  color: #7E7E7E;
}

.search-form__button {
position: absolute;
    top: 48%;
    right: 12px;
    transform: translateY(-40%);
    border: 0;
    background: transparent;
    padding: 0;
    cursor: pointer;
}

.header-cta {
  display: flex;
  justify-content: flex-end;
}

.btn-download {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 144px;
  height: 35px;
  padding: 0 24px;
  border-radius: 4px;
  background: #EF233C;
  color: #FFF;
  font-family: Quicksand, Arial, sans-serif;
  font-size: 14px;
  font-weight: 500;
  transition: transform .25s ease, opacity .25s ease;
}

.btn-download:hover {
  opacity: 0.92;
  transform: translateY(-1px);
}

/* menu desktop */
.main-menu,
.sub-menu {
  position: relative;
  background: #191D20;
}

.main-menu::before {
  top: 0;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
}

.main-menu::after {
  bottom: 0;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}

.sub-menu::after {
  content: "";
  position: absolute;
  left: 50%;
  bottom: 0;
  width: 100vw;
  transform: translateX(-50%);
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  pointer-events: none;
}

.main-menu__list,
.sub-menu__list {
display: flex;
    margin: 0; 
    padding: 0;
    list-style: none;
}

.main-menu__list {
  min-height: 35px;
  gap: 38px;

}

.sub-menu__list {
  min-height: 50px;
  gap: 86px;
  background: rgba(14, 21, 31, 0.56);
}

.main-menu__item a,
.sub-menu__item a {
  position: relative;
  display: inline-flex;
  align-items: center;
  white-space: nowrap;
  transition: color .25s ease;
}

.main-menu__item a {
  min-height: 35px;
  color: #fff;
  font-family: Quicksand, Arial, sans-serif;
  font-size: 13px;
  font-weight: 700;
  text-transform: uppercase;
}

.sub-menu__item a {
  min-height: 50px;
  color: rgba(255, 255, 255, 0.92);
  font-size: 13px;
  font-weight: 500;
  text-transform: uppercase;
}

.main-menu__item a:hover,
.sub-menu__item a:hover,
.main-menu__item.is-active a,
.sub-menu__item.is-active a {
  color: #ff3355;
}

.main-menu__item.is-active a::after,
.sub-menu__item.is-active a::after {
  content: "";
  position: absolute;
  left: 0;
  bottom: 0;
  width: 100%;
  height: 2px;
  background: #ff3355;
}

/* mobile buttons */
.topbar__mobile-left,
.topbar__mobile-right {
  display: none;
}

.mobile-icon-btn {
  width: 35px;
  height: 35px;
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 10px;
  background: #1a1c21;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  padding: 0;
}

.mobile-menu-toggle {
  position: relative;
  flex-direction: column;
  gap: 5px;
}

.mobile-menu-toggle span {
    display: block;
    width: 15px;
    height: 1px;
    background: #fff;
    border-radius: 999px;
}

/* mobile drawer */
.mobile-menu-drawer {
  position: fixed;
  inset: 0;
  z-index: 9999;
  visibility: hidden;
  opacity: 0;
  pointer-events: none;
  transition: .3s ease;
}

.mobile-menu-drawer.is-open {
  visibility: visible;
  opacity: 1;
  pointer-events: auto;
  z-index:9999999999999999999999999999999999999;
}

.mobile-menu-drawer__overlay {
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,0.55);
}

.mobile-menu-drawer__panel {
  position: absolute;
  font-family:"Quicksand";
  text-transform:uppercase;
  top: 0;
  right: 0;
  width: min(88vw, 360px);
  height: 100%;
  background: #191D20;
  padding: 20px 18px 24px;
  transform: translateX(100%);
  transition: transform .3s ease;
  overflow-y: auto;
  box-shadow: -8px 0 30px rgba(0,0,0,0.35);
}

.mobile-menu-drawer.is-open .mobile-menu-drawer__panel {
  transform: translateX(0);
}

.mobile-menu-drawer__head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 20px;
}

.mobile-menu-drawer__brand img {
  max-width: 150px;
}

.mobile-menu-drawer__close {
  width: 33px;
  height: 33px;
  border: 0;
  border-radius: 8px;
  background: rgba(255,255,255,0.08);
  color: #fff;
  font-size: 28px;
  line-height: 1;
  cursor: pointer;
}

.mobile-search-form {
  display: flex;
  gap: 8px;
  margin-bottom: 24px;
}

.mobile-search-form input {
  flex: 1;
  min-width: 0;
  height: 35px;
  border: 1px solid #191D20;
  border-radius: 4px;
  background: #272A2F;
  color: #fff;
  padding: 0 14px;
}

.mobile-search-form button {
  height: 35px;
  padding: 0 16px;
  border: 0;
  border-radius: 4px;
  background: #EF233C;
  color: #fff;
  cursor: pointer;
}

.mobile-menu-group + .mobile-menu-group {
  margin-top: 24px;
}

.mobile-menu-group__title {
  font-size: 12px;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  color: rgba(255,255,255,0.55);
  margin-bottom: 10px;
}

.mobile-menu-list {
  list-style: none;
  margin: 0;
  padding: 0;
  border-top: 1px solid rgba(255,255,255,0.08);
}

.mobile-menu-list li {
  border-bottom: 1px solid rgba(255,255,255,0.08);
}

.mobile-menu-list li a {
  display: block;
  padding: 11px 0;
  font-size: 15px;
  font-weight: 600;
  color: #fff;
}

.mobile-menu-list li.is-active a {
  color: #ff3355;
}

.mobile-menu-drawer__cta {
  margin-top: 24px;
}

.mobile-menu-drawer__cta .btn-download {
  width: 100%;
}

/* responsive */
@media (max-width: 1200px) {
  .main-menu__list,
  .sub-menu__list {
    overflow-x: auto;
    scrollbar-width: none;
  }

  .main-menu__list::-webkit-scrollbar,
  .sub-menu__list::-webkit-scrollbar {
    display: none;
  }
}

.hero-menu .search-suggest {
  display: none;
  position: absolute;
  top: calc(100% + 8px);
  left: 0;
  width: 100%;
  max-height: 280px;
  overflow-y: auto;
  background: #27323a;
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 6px;
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
  z-index: 99999;

  scrollbar-width: thin;
  scrollbar-color: #66737d #151b20;
}

/* Chrome, Edge, Safari */
.hero-menu .search-suggest::-webkit-scrollbar {
  width: 6px !important;
  height: 6px !important;
}

.hero-menu .search-suggest::-webkit-scrollbar-track {
  background: #151b20 !important;
  border-radius: 10px !important;
}

.hero-menu .search-suggest::-webkit-scrollbar-thumb {
  background-color: #66737d !important;
  border-radius: 10px !important;
  border: 1px solid #151b20 !important;
}

.hero-menu .search-suggest::-webkit-scrollbar-thumb:hover {
  background-color: #87939c !important;
}

.hero-menu .search-suggest__head {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px 14px;
  background: #20272e;
  color: rgba(255, 255, 255, 0.72);
  font-family: Quicksand, Arial, sans-serif;
  font-size: 13px;
  font-weight: 600;
}

.hero-menu .search-suggest__list {
  padding: 0;
}

.hero-menu .search-suggest__item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 5px 14px;
  color: #fff;
  transition: background 0.2s ease;
}

.hero-menu .search-suggest__item:nth-child(even) {
  background: rgba(255, 255, 255, 0.04);
}

.hero-menu .search-suggest__item:hover {
  background: rgba(239, 35, 60, 0.18);
}

.hero-menu .search-suggest__item img {
  width: 30px;
  height: 30px;
  object-fit: contain;
  flex-shrink: 0;
}

.hero-menu .search-suggest__item span {
  color: #fff;
  font-family: Quicksand, Arial, sans-serif;
  font-size: 16px;
  font-weight: 700;
}

.hero-menu .search-suggest__empty {
  padding: 16px 14px;
  color: rgba(255, 255, 255, 0.72);
  font-family: Quicksand, Arial, sans-serif;
  font-size: 14px;
}

.hero-menu .search-suggest {
  max-height: 420px;
}

.hero-menu .search-suggest__section + .search-suggest__section {
  border-top: 1px solid rgba(255, 255, 255, 0.08);
}

.hero-menu .search-suggest__item--summoner {
  justify-content: space-between;
}

.hero-menu .search-suggest__user {
  display: flex;
  align-items: center;
  min-width: 0;
  gap: 8px;
}

.hero-menu .search-suggest__user-name {
  max-width: 190px;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.hero-menu .search-suggest__user-tag {
  color: rgba(255, 255, 255, 0.52);
  font-family: Quicksand, Arial, sans-serif;
  font-size: 13px;
  font-weight: 600;
  flex-shrink: 0;
}

.hero-menu .search-suggest__rank {
  width: 28px !important;
  height: 28px !important;
  object-fit: contain;
  flex-shrink: 0;
}
.search-form {
  display: flex;
  align-items: center;
  position: relative;
  width: 100%;
}

.search-form__country {
  position: relative;
  flex-shrink: 0;
}

.search-form__country-btn {
  height: 35px;
  min-width: 58px;
  padding: 0 8px;
  border: 1px solid #191D20;
  border-right: 1px solid rgba(255,255,255,0.08);
  border-radius: 4px 0 0 4px;
  background: #202329;
  color: #fff;
  font-family: Quicksand, Arial, sans-serif;
  font-size: 13px;
  font-weight: 700;
  cursor: pointer;
}

.search-form__country-arrow {
  margin-left: 4px;
  font-size: 10px;
  opacity: .75;
}

.search-form__country-menu {
  display: none;
  position: absolute;
  top: calc(100% + 8px);
  left: 0;
  min-width: 180px;
  max-height: 260px;
  overflow-y: auto;
  z-index: 100000;
  margin: 0;
  padding: 6px 0;
  list-style: none;
  background: #20272e;
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 6px;
  box-shadow: 0 12px 28px rgba(0,0,0,0.35);
}

.search-form__country.is-open .search-form__country-menu {
  display: block;
}

.search-form__country-menu li {
  padding: 9px 13px;
  color: #fff;
  font-family: Quicksand, Arial, sans-serif;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
}

.search-form__country-menu li:hover,
.search-form__country-menu li.is-active {
  background: rgba(239, 35, 60, 0.22);
}

.search-form input[type="search"] {
  border-radius: 0 4px 4px 0;
}

@media (max-width: 991px) {
  .hero-menu__container {
    width: 100%;
    max-width: 100%;
    padding: 0 16px;
  }

  .topbar {
    min-height: 64px;
    display: grid;
    grid-template-columns: 40px 1fr 40px;
    align-items: center;
    gap: 10px;
    padding: 10px 0;
  }

  .topbar__mobile-left,
  .topbar__mobile-right {
    display: flex;
    align-items: center;
  }

  .topbar__mobile-left {
    justify-content: flex-start;
  }

  .topbar__mobile-right {
    justify-content: flex-end;
  }

  .brand {
    display: flex;
    justify-content: center;
    align-items: center;
    min-width: 0;
    align-self: center;
  }

  .brand__link {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    margin: 0;
  }

  .brand__link img,
  .brand img {
    width: auto;
    max-width: 190px;
    max-height: 34px;
    object-fit: contain;
  }

  .mobile-icon-btn {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    background: #202329;
  }

  .mobile-menu-toggle span {
    width: 18px;
    height: 2px;
  }

  .search-form,
  .header-cta,
  .main-menu,
  .sub-menu {
    display: none;
  }
}

@media (max-width: 575px) {
  .hero-menu__overlay {
    background: #15191d;
  }

  .hero-menu__container {
    width: 100%;
    padding: 0 14px;
  }

  .topbar {
    min-height: 58px;
    grid-template-columns: 38px 1fr 38px;
    gap: 8px;
    padding: 8px 0;
  }

  .brand__link img,
  .brand img {
    max-width: 165px;
    max-height: 30px;
  }

  .mobile-icon-btn {
    width: 36px;
    height: 36px;
    border-radius: 11px;
  }

  .mobile-icon-btn svg {
    width: 18px;
    height: 18px;
  }

  .mobile-menu-drawer__panel {
    width: min(86vw, 340px);
    padding: 18px 16px 24px;
  }
}
.mobile-search-overlay {
  position: fixed;
  inset: 0;
  z-index: 1000001;
  background: rgba(8, 10, 14, 0.82);
  backdrop-filter: blur(8px);
  opacity: 0;
  visibility: hidden;
  pointer-events: none;
  transition: 0.25s ease;
}

.mobile-search-overlay.is-open {
  opacity: 1;
  visibility: visible;
  pointer-events: auto;
}

.mobile-search-box {
  width: 100%;
  min-height: 100%;
  background: #15191d;
  padding: 16px;
  transform: translateY(-12px);
  transition: 0.25s ease;
}

.mobile-search-overlay.is-open .mobile-search-box {
  transform: translateY(0);
}

.mobile-search-head {
  display: grid;
  grid-template-columns: 40px 1fr 40px;
  align-items: center;
  margin-bottom: 16px;
}

.mobile-search-close {
  width: 38px;
  height: 38px;
  border: 0;
  border-radius: 12px;
  background: #202329;
  color: #fff;
  font-size: 28px;
  line-height: 1;
  cursor: pointer;
}

.mobile-search-title {
  text-align: center;
  color: #fff;
  font-family: Quicksand, Arial, sans-serif;
  font-size: 17px;
  font-weight: 800;
  text-transform: uppercase;
}

.mobile-search-panel {
  position: relative;
  margin-bottom: 14px;
}

.mobile-search-panel input {
  width: 100%;
  height: 46px;
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 14px;
  background: #22262c;
  color: #fff;
  padding: 0 16px;
  font-family: Quicksand, Arial, sans-serif;
  font-size: 15px;
  font-weight: 600;
  outline: none;
}

.mobile-search-panel input::placeholder {
  color: rgba(255,255,255,0.42);
}

.mobile-search-panel input:focus {
  border-color: rgba(239,35,60,0.7);
  box-shadow: 0 0 0 3px rgba(239,35,60,0.16);
}

.mobile-search-suggest {
  display: none;
  overflow: hidden;
  border-radius: 16px;
  background: #1b2026;
  border: 1px solid rgba(255,255,255,0.08);
}

.mobile-search-suggest.is-show {
  display: block;
}

.mobile-search-suggest__head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 13px 14px;
  background: #20262d;
  color: rgba(255,255,255,0.72);
  font-family: Quicksand, Arial, sans-serif;
  font-size: 13px;
  font-weight: 700;
}

.mobile-search-suggest__list {
  max-height: calc(100vh - 150px);
  overflow-y: auto;
}

.mobile-search-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 11px 14px;
  color: #fff;
  border-bottom: 1px solid rgba(255,255,255,0.06);
  transition: 0.2s ease;
}

.mobile-search-item:hover {
  background: rgba(239, 35, 60, 0.16);
}

.mobile-search-item img {
  width: 42px;
  height: 42px;
  object-fit: contain;
  border-radius: 10px;
  background: rgba(255,255,255,0.06);
}

.mobile-search-item__name {
  display: block;
  font-family: Quicksand, Arial, sans-serif;
  font-size: 16px;
  font-weight: 800;
}

.mobile-search-empty {
  padding: 18px 14px;
  color: rgba(255,255,255,0.68);
  font-family: Quicksand, Arial, sans-serif;
  font-size: 14px;
  line-height: 1.5;
}

body.mobile-search-open {
  overflow: hidden;
}
.mobile-search-panel {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 14px;
}

.mobile-search-region {
  position: relative;
  flex-shrink: 0;
}

.mobile-search-region__btn {
  height: 46px;
  min-width: 68px;
  padding: 0 10px;
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 14px;
  background: #22262c;
  color: #fff;
  font-family: Quicksand, Arial, sans-serif;
  font-size: 15px;
  font-weight: 800;
  cursor: pointer;
}

.mobile-search-region__menu {
  display: none;
  position: absolute;
  top: calc(100% + 8px);
  left: 0;
  width: 210px;
  max-height: 260px;
  overflow-y: auto;
  z-index: 10;
  margin: 0;
  padding: 6px 0;
  list-style: none;
  background: #20272e;
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 12px;
  box-shadow: 0 14px 32px rgba(0,0,0,0.4);
}

.mobile-search-region.is-open .mobile-search-region__menu {
  display: block;
}

.mobile-search-region__menu li {
  padding: 10px 14px;
  color: #fff;
  font-family: Quicksand, Arial, sans-serif;
  font-size: 14px;
  font-weight: 700;
  cursor: pointer;
}

.mobile-search-region__menu li:hover,
.mobile-search-region__menu li.is-active {
  background: rgba(239, 35, 60, 0.22);
}

.mobile-search-panel input[type="search"] {
  flex: 1;
  min-width: 0;
}
.mobile-search-section + .mobile-search-section {
  border-top: 1px solid rgba(255,255,255,0.08);
}

.mobile-search-item--summoner {
  justify-content: space-between;
}

.mobile-search-user {
  display: flex;
  align-items: center;
  gap: 10px;
  min-width: 0;
}

.mobile-search-user__info {
  min-width: 0;
}

.mobile-search-user__name {
  display: block;
  max-width: 180px;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  font-family: Quicksand, Arial, sans-serif;
  font-size: 15px;
  font-weight: 800;
  color: #fff;
}

.mobile-search-user__tag {
  display: block;
  margin-top: 2px;
  font-family: Quicksand, Arial, sans-serif;
  font-size: 12px;
  font-weight: 700;
  color: rgba(255,255,255,0.52);
}

.mobile-search-rank {
  width: 34px !important;
  height: 34px !important;
  object-fit: contain;
  flex-shrink: 0;
  background: transparent !important;
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const input = document.getElementById('site-search');
  const suggestBox = document.getElementById('site-search-suggest');

  const championSection = document.getElementById('build-search-section');
  const championList = document.getElementById('site-search-list');
  const championCount = document.getElementById('site-search-count');

  const summonerSection = document.getElementById('summoner-search-section');
  const summonerList = document.getElementById('site-summoner-list');
  const summonerCount = document.getElementById('site-summoner-count');

  const searchForm = document.getElementById('searchForm');
  const countryDropdown = document.getElementById('searchCountryDropdown');
  const countryBtn = document.getElementById('searchCountryBtn');
  const countryText = document.getElementById('searchCountryText');
  const countryValue = document.getElementById('searchCountryValue');
  const countryItems = document.querySelectorAll('#searchCountryMenu li');

  let searchTimer = null;

  if (!input || !suggestBox || !championList || !championCount || !summonerList || !summonerCount || !searchForm) {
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
    const label = item.getAttribute('data-label') || 'VN';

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

  async function fetchAllSearch(keyword) {
    suggestBox.style.display = 'block';

    championList.innerHTML = `<div class="search-suggest__empty">Đang tìm tướng...</div>`;
    summonerList.innerHTML = `<div class="search-suggest__empty">Đang tìm người chơi...</div>`;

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
        throw new Error('Không thể gọi API tìm kiếm tướng');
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
        <div class="search-suggest__empty">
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
        <a href="/champions/${slug}/build" class="search-suggest__item search-suggest__item--champion">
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
        <div class="search-suggest__empty">
          Không tìm thấy summoner phù hợp.
        </div>
      `;
      return;
    }

    summonerList.innerHTML = summoners.map(function (summoner) {
      const name = summoner.riot_id_name || summoner.summoner_name || '';
      const tag = summoner.riot_id_tag_line || '';
      const platform = summoner.platform_id || 'VN2';
      const profileId = summoner.profile_id || '0';
      const tier = summoner.tier || '';

      const profileUrl = '/profile/'+encodeURIComponent(platform)+'/'+encodeURIComponent(name)+'/'+ encodeURIComponent(tag);

      const iconUrl = 'https://deeplol-ddragon-cdn.deeplol.gg/cdn/16.9.1/img/profileicon/'
        + encodeURIComponent(profileId)
        + '.png?version=16.9.1&q=75';

      const tierIcon = tier
        ? 'https://www.deeplol.gg/images/Emblem_' + encodeURIComponent(tier) + '.png'
        : '';

      return `
        <a href="${profileUrl}" class="search-suggest__item search-suggest__item--summoner">
          <div class="search-suggest__user">
            <img src="${escapeHtml(iconUrl)}" alt="${escapeHtml(name)}" loading="lazy" referrerpolicy="no-referrer">
            <span class="search-suggest__user-name">${escapeHtml(name)}</span>
            <span class="search-suggest__user-tag">#${escapeHtml(tag)}</span>
          </div>

          ${
            tierIcon
              ? `<img class="search-suggest__rank" src="${escapeHtml(tierIcon)}" alt="${escapeHtml(tier)}" loading="lazy" referrerpolicy="no-referrer">`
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
    if (!searchForm.contains(event.target)) {
      hideSuggestBox();
    }

    if (countryDropdown && !countryDropdown.contains(event.target)) {
      countryDropdown.classList.remove('is-open');
    }
  });

  input.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      hideSuggestBox();
      input.blur();
    }
  });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const mobileMenuToggle = document.getElementById('mobileMenuToggle');
  const mobileMenuDrawer = document.getElementById('mobileMenuDrawer');
  const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
  const closeMobileMenu = document.getElementById('closeMobileMenu');

  const openSearchBtn = document.getElementById('openSearch');
  const mobileSearchOverlay = document.getElementById('mobileSearchOverlay');
  const closeMobileSearch = document.getElementById('closeMobileSearch');
  const mobileSearchInput = document.getElementById('mobile-site-search');
  const mobileSearchSuggest = document.getElementById('mobile-search-suggest');
  const mobileSearchList = document.getElementById('mobile-search-list');
  const mobileSearchCount = document.getElementById('mobile-search-count');
  const mobileSummonerList = document.getElementById('mobile-summoner-list');
  const mobileSummonerCount = document.getElementById('mobile-summoner-count');

  const mobileSearchRegion = document.getElementById('mobileSearchRegion');
  const mobileSearchRegionBtn = document.getElementById('mobileSearchRegionBtn');
  const mobileSearchRegionText = document.getElementById('mobileSearchRegionText');
  const mobileSearchRegionValue = document.getElementById('mobileSearchRegionValue');
  const mobileSearchRegionItems = document.querySelectorAll('#mobileSearchRegionMenu li');

  let mobileSearchTimer = null;

  function escapeHtml(value) {
    return String(value)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function openMobileMenu() {
    if (!mobileMenuDrawer) return;

    mobileMenuDrawer.classList.add('is-open');
    document.body.classList.add('mobile-menu-open');

    if (mobileMenuToggle) {
      mobileMenuToggle.setAttribute('aria-expanded', 'true');
    }
  }

  function closeMobileDrawer() {
    if (!mobileMenuDrawer) return;

    mobileMenuDrawer.classList.remove('is-open');
    document.body.classList.remove('mobile-menu-open');

    if (mobileMenuToggle) {
      mobileMenuToggle.setAttribute('aria-expanded', 'false');
    }
  }

  function openMobileSearch() {
    if (!mobileSearchOverlay) return;

    closeMobileDrawer();

    mobileSearchOverlay.classList.add('is-open');
    document.body.classList.add('mobile-search-open');

    setTimeout(function () {
      if (mobileSearchInput) {
        mobileSearchInput.focus();
      }
    }, 250);
  }

  function closeMobileSearchBox() {
    if (!mobileSearchOverlay) return;

    mobileSearchOverlay.classList.remove('is-open');
    document.body.classList.remove('mobile-search-open');

    if (mobileSearchInput) {
      mobileSearchInput.value = '';
    }

    hideMobileSearchSuggest();
  }

  function hideMobileSearchSuggest() {
    if (mobileSearchSuggest) {
      mobileSearchSuggest.classList.remove('is-show');
    }

    if (mobileSearchList) {
      mobileSearchList.innerHTML = '';
    }

    if (mobileSearchCount) {
      mobileSearchCount.textContent = '0';
    }

    if (mobileSummonerList) {
      mobileSummonerList.innerHTML = '';
    }

    if (mobileSummonerCount) {
      mobileSummonerCount.textContent = '0';
    }
  }

  function parseMobileRiotId(keyword) {
    const parts = keyword.split('#');

    return {
      name: (parts[0] || '').trim(),
      tag: (parts[1] || '').trim()
    };
  }

  async function fetchMobileAllSearch(keyword) {
    if (!mobileSearchSuggest) return;

    mobileSearchSuggest.classList.add('is-show');

    if (mobileSearchList) {
      mobileSearchList.innerHTML = `<div class="mobile-search-empty">Đang tìm tướng...</div>`;
    }

    if (mobileSummonerList) {
      mobileSummonerList.innerHTML = `<div class="mobile-search-empty">Đang tìm người chơi...</div>`;
    }

    await Promise.all([
      fetchMobileChampions(keyword),
      fetchMobileSummoners(keyword)
    ]);
  }

  async function fetchMobileChampions(keyword) {
    try {
      const apiUrl = '/api/champions/search?q=' + encodeURIComponent(keyword);

      const response = await fetch(apiUrl, {
        method: 'GET',
        headers: {
          'Accept': 'application/json'
        }
      });

      if (!response.ok) {
        throw new Error('Không thể gọi API tìm kiếm tướng');
      }

      const result = await response.json();

      if (!result.status || !Array.isArray(result.data)) {
        renderMobileChampions([]);
        return;
      }

      renderMobileChampions(result.data);
    } catch (error) {
      console.error(error);
      renderMobileChampions([]);
    }
  }

  async function fetchMobileSummoners(keyword) {
    try {
      const parsed = parseMobileRiotId(keyword);
      const platform = mobileSearchRegionValue ? mobileSearchRegionValue.value : 'VN2';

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
        renderMobileSummoners([]);
        return;
      }

      renderMobileSummoners(result.summoners);
    } catch (error) {
      console.error(error);
      renderMobileSummoners([]);
    }
  }

  function renderMobileChampions(champions) {
    if (!mobileSearchList || !mobileSearchCount) return;

    mobileSearchCount.textContent = champions.length;

    if (champions.length === 0) {
      mobileSearchList.innerHTML = `
        <div class="mobile-search-empty">
          Không tìm thấy tướng phù hợp.
        </div>
      `;
      return;
    }

    mobileSearchList.innerHTML = champions.map(function (champion) {
      const championName =
        champion.name ||
        champion.champion_name ||
        champion.display_name ||
        champion.localized_name ||
        champion.title ||
        'Không rõ tên';

      const slug =
        champion.slug ||
        champion.alias ||
        champion.key ||
        champion.id ||
        championName;

      const image =
        champion.icon_url ||
        champion.image_url ||
        champion.avatar ||
        champion.square_image ||
        '/assets/images/default-champion.png';

      return `
        <a href="/champions/${encodeURIComponent(slug)}/build" class="mobile-search-item">
          <img src="${escapeHtml(image)}" alt="${escapeHtml(championName)}">
          <span class="mobile-search-item__name">${escapeHtml(championName)}</span>
        </a>
      `;
    }).join('');
  }

  function renderMobileSummoners(summoners) {
    if (!mobileSummonerList || !mobileSummonerCount) return;

    mobileSummonerCount.textContent = summoners.length;

    if (summoners.length === 0) {
      mobileSummonerList.innerHTML = `
        <div class="mobile-search-empty">
          Không tìm thấy summoner phù hợp ở khu vực đã chọn.
        </div>
      `;
      return;
    }

    mobileSummonerList.innerHTML = summoners.map(function (summoner) {
      const name = summoner.riot_id_name || summoner.summoner_name || '';
      const tag = summoner.riot_id_tag_line || '';
      const platform = summoner.platform_id || (mobileSearchRegionValue ? mobileSearchRegionValue.value : 'VN2');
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
        <a href="${profileUrl}" class="mobile-search-item mobile-search-item--summoner">
          <div class="mobile-search-user">
            <img src="${escapeHtml(iconUrl)}" alt="${escapeHtml(name)}" loading="lazy" referrerpolicy="no-referrer">

            <span class="mobile-search-user__info">
              <span class="mobile-search-user__name">${escapeHtml(name || 'Không rõ tên')}</span>
              <span class="mobile-search-user__tag">#${escapeHtml(tag)} · ${escapeHtml(platform)}</span>
            </span>
          </div>

          ${
            tierIcon
              ? `<img class="mobile-search-rank" src="${escapeHtml(tierIcon)}" alt="${escapeHtml(tier)}" loading="lazy" referrerpolicy="no-referrer">`
              : ''
          }
        </a>
      `;
    }).join('');
  }

  if (mobileMenuToggle) {
    mobileMenuToggle.addEventListener('click', function () {
      openMobileMenu();
    });
  }

  if (closeMobileMenu) {
    closeMobileMenu.addEventListener('click', function () {
      closeMobileDrawer();
    });
  }

  if (mobileMenuOverlay) {
    mobileMenuOverlay.addEventListener('click', function () {
      closeMobileDrawer();
    });
  }

  if (openSearchBtn) {
    openSearchBtn.addEventListener('click', function () {
      openMobileSearch();
    });
  }

  if (closeMobileSearch) {
    closeMobileSearch.addEventListener('click', function () {
      closeMobileSearchBox();
    });
  }

  if (mobileSearchOverlay) {
    mobileSearchOverlay.addEventListener('click', function (event) {
      if (event.target === mobileSearchOverlay) {
        closeMobileSearchBox();
      }
    });
  }

  if (mobileSearchInput) {
    mobileSearchInput.addEventListener('input', function () {
      const keyword = mobileSearchInput.value.trim();

      clearTimeout(mobileSearchTimer);

      if (keyword.length < 1) {
        hideMobileSearchSuggest();
        return;
      }

      mobileSearchTimer = setTimeout(function () {
        fetchMobileAllSearch(keyword);
      }, 250);
    });
  }

  if (mobileSearchRegionBtn && mobileSearchRegion) {
    mobileSearchRegionBtn.addEventListener('click', function (event) {
      event.stopPropagation();
      mobileSearchRegion.classList.toggle('is-open');
    });
  }

  mobileSearchRegionItems.forEach(function (item) {
    item.addEventListener('click', function (event) {
      event.stopPropagation();

      const value = item.getAttribute('data-value') || 'VN2';
      const label = item.getAttribute('data-label') || 'VN';

      if (mobileSearchRegionValue) {
        mobileSearchRegionValue.value = value;
      }

      if (mobileSearchRegionText) {
        mobileSearchRegionText.textContent = label;
      }

      mobileSearchRegionItems.forEach(function (el) {
        el.classList.remove('is-active');
      });

      item.classList.add('is-active');

      if (mobileSearchRegion) {
        mobileSearchRegion.classList.remove('is-open');
      }

      const keyword = mobileSearchInput ? mobileSearchInput.value.trim() : '';

      if (keyword.length >= 1) {
        fetchMobileAllSearch(keyword);
      }
    });
  });

  document.addEventListener('click', function (event) {
    if (mobileSearchRegion && !mobileSearchRegion.contains(event.target)) {
      mobileSearchRegion.classList.remove('is-open');
    }
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      closeMobileDrawer();
      closeMobileSearchBox();
    }
  });
});
</script>