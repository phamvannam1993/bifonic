<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:image" content="https://cdn.fcoplayers.com/assets/images/fcoplayers-trang-chu.jpg?v=12342">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
    <link
            rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
    />
    <?php if(isset($schemas)) { ?>
        <?= $schemas['breadcrumb']?>
        <?= $schemas['item_list']?>
        <?= $schemas['product']?>
    <?php } ?>
    <?= isset($schema) ? $schema : '' ?>
    <meta name="ahrefs-site-verification" content="db4960bdb408f09f5e149f151b589fa19448b0fe19d8ebb9b9573f93d0d02153">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <?php if(isset($page_css)): ?>
        <link rel="stylesheet" href="<?= $page_css ?>?v=<?= time() ?>" />
    <?php endif; ?>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="/assets/css/animate.css">
    <link rel="stylesheet" href="/assets/css/hover-image.css">
    <link rel="stylesheet" href="/assets/css/app1.css?v=4.6">
    <link rel="stylesheet" href="/assets/css/app3.css?v=4.6">
    <link rel="stylesheet" href="/assets/css/app2.css?v=4.6">
    <link rel="stylesheet" href="/assets/css/custom.css?v=<?=time()?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://db.onlinewebfonts.com/c/a811129a4dc27d6a1de33448fdea280a?family=Future+Bugler+Upright+W00+Bold" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?php $this->load->view("includes/head_v2"); ?>
    <link rel="stylesheet" href="/assets/css/detail_v2.css?v=<?=time()?>">
    <link rel="stylesheet" href="/assets/css/build.css?v=<?=time()?>">
    <link rel="stylesheet" href="/assets/css/build_top.css?v=<?=time()?>">
</head>
<?php $this->load->view("includes/header_v2"); ?>
<style>
.salary-current > b, .salary-max {
    font-family: "Fjalla One", "Kanit", "Tahoma", sans-serif!important;
}
.header .search-btn {
    top: 15px!important;
}
    body {
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    .footer { 
        width: 100%;
    }
    .box-doi-hinh li {
        list-style: none;
    }
    section#formation {
        position: relative !important;
    }
    .breadcrumb { 
        background: unset;
    }
    .btn-show-save-team label:hover {
        background: blue;
        color: #fff;
    }
    
    .header .container {
        max-width: 1250px;
    }
    #levellist {
        margin-top:3px;
    }
    .header .search-btn  {
        right: 14px;
        top: 16px;
    }
</style>
<body>

      <div id="app">
         <div id="the-layout" class="layout-fo4db-compare hasquery bg-layout">

         <main class="main-container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <ol>
                <li><a href="/">Trang chủ</a><span class="breadcrumb-icon" aria-hidden="true"></span></li>
                <?php if($page > 1) { ?>
                <li><a href="/squad-builder">...</a><span class="breadcrumb-icon" aria-hidden="true"></span></li>
                <li aria-current="page" class="current"><span>Đội hình vừa tạo (Trang <?=$page?>)</span></li>
                <?php } else { ?>
                    <li aria-current="page" class="current"><span>Cân lương FC Online</span></li>
                <?php } ?>
                </ol>
            </nav>
            <div id="mainlayout" class="container">
                <section class="box-build-person" aria-labelledby="page-title">
                    <h1 id="page-title" class="mb-2 py-2 color-white title">CÂN LƯƠNG CẦU THỦ FC ONLINE VIỆT NAM</h1>
                    <section id="formation" aria-label="Công cụ xây dựng đội hình">
                        <div>
                        <div class="row">
                            <div class="box-doi-hinh">
                                <div class="stats-box">
                                    <div class="stat-item border-first">
                                        <span class="stat-label">TỐC ĐỘ</span>
                                        <span class="stat-value toc_do">00</span>
                                    </div>

                                    <div class="stat-item">
                                        <span class="stat-label">SÚT</span>
                                        <span class="stat-value sut">00</span>
                                    </div>

                                    <div class="stat-item">
                                        <span class="stat-label">CHUYỀN</span>
                                        <span class="stat-value chuyen">00</span>
                                    </div>

                                    <div class="stat-item">
                                        <span class="stat-label">RÊ BÓNG</span>
                                        <span class="stat-value re_bong">00</span>
                                    </div>

                                    <div class="stat-item">
                                        <span class="stat-label">PHÒNG THỦ</span>
                                        <span class="stat-value phong_thu">00</span>
                                    </div>

                                    <div class="stat-item border-last">
                                        <span class="stat-label">THỂ LỰC</span>
                                        <span class="stat-value the_luc">00</span>
                                    </div>

                                    <div class="position-box border-first">
                                        <span class="pos-label">POSITION POINTS</span>
                                        <span class="pos-value position_point">
                                            <b class="">0</b><b class="">0</b><b class="">0</b><b class="">0</b>
                                        </span>
                                    </div>

                                    <div class="salary-box border-last">
                                        <span class="salary-label">LƯƠNG</span>
                                        <span class="salary-value">
                                            <span class="salary-current luong">
                                            <b class="">0</b><b class="">0</b><b class="">0</b>
                                            </span>/<span class="salary-max">295</span>
                                        </span>
                                    </div>
                                </div>
                                <div class="formationpopwrap" style="display: inline-block; vertical-align: middle;">
                                    <input type="checkbox" name="formationpop" id="formationpop" checked>
                                    <div id="formationslist">
                                        <ul class="formationswrap">
                                            <li>
                                                <p>3<b>Hậu vệ</b></p>
                                                <?php
                                                $formations = [
                                                    "3-4-3",
                                                    "3-4-1-2",
                                                    "3-2-3-2",
                                                    "3-2-2-1-2",
                                                    "3-1-2-1-3",
                                                    "3-1-4-2",
                                                ];
                                            ?>
                                                <?php foreach($formations as $val): 
                                                    $parts = explode('-', $val);
                                                ?>
                                                    <label class="noselect focheckbox foradio">
                                                        <input type="radio" name="fo4formation" value="<?= $val ?>">
                                                        <b>
                                                            <?php foreach($parts as $p): ?>
                                                                <i><?= $p ?></i>
                                                            <?php endforeach; ?>
                                                        </b>
                                                    </label>
                                                <?php endforeach; ?>
                                            </li>
                                            <li>
                                                <p class="noselect">4<b>Hậu vệ</b></p>
                                                <?php
                                                    $formation4s = [
                                                        "4-5-1",
                                                        "4-4-2",
                                                        "4-4-1-1",
                                                        "4-3-3",
                                                        "4-3-2-1",
                                                        "4-3-1-2",
                                                        "4-3-1-2-F",
                                                        "4-2-4",
                                                        "4-2-3-1",
                                                        "4-2-2-2",
                                                        "4-2-2-2-A",
                                                        "4-2-2-1-1",
                                                        "4-2-1-3",
                                                        "4-1-4-1",
                                                        "4-1-3-2",
                                                        "4-1-2-3",
                                                        "4-1-2-1-2",
                                                        "4-1-2-1-2-C"
                                                    ];
                                                ?>
                                            <?php foreach($formation4s as $val): 
                                                    $parts = explode('-', $val);
                                                ?>
                                                    <label class="noselect focheckbox foradio">
                                                        <input type="radio" name="fo4formation" value="<?= $val ?>">
                                                        <b>
                                                            <?php foreach($parts as $p): ?>
                                                                <i><?= $p ?></i>
                                                            <?php endforeach; ?>
                                                        </b>
                                                    </label>
                                                <?php endforeach; ?>
                                            </li>
                                            <li>
                                                <p class="noselect">5<b>Hậu vệ</b></p>
                                                <?php
                                                    $formation5s = [
                                                        "5-4-1",
                                                        "5-3-2",
                                                        "5-2-3",
                                                        "5-2-1-2",
                                                        "5-1-2-1-1"
                                                    ];
                                                ?>
                                                <?php foreach($formation5s as $val): 
                                                    $parts = explode('-', $val);
                                                ?>
                                                    <label class="noselect focheckbox foradio">
                                                        <input type="radio" name="fo4formation" value="<?= $val ?>">
                                                        <b>
                                                            <?php foreach($parts as $p): ?>
                                                                <i><?= $p ?></i>
                                                            <?php endforeach; ?>
                                                        </b>
                                                    </label>
                                                <?php endforeach; ?>
                                            </li>
                                        </ul>
                                    </div>
                                <label class="noselect popformationcheck" for="formationpop" style="display: inline-block;"><span></span><b>4-1-2-1-2</b></label>
                                
                                <div class="box-top-head">
                                    
                                    <div class="btn-show-save-team">
                                        <label class="noselect" onclick="openPlayerPriceModal()">Tính BP</label>
                                    </div>
                                    <div class="reset">
                                        <label style="background:#5ac0e0!important" class="noselect" onclick="openSaveTeamModal()">Save</label>
                                    </div> 
                                    <div class="reset">
                                        <label class="noselect" onclick="openModal()">Clear</label>
                                    </div> 
                                    <div class="btn-show-guid">
                                        <label class="noselect" onclick="openGuideModal()">?</label>
                                    </div>    
                                </div> 
                            </div>
                                <div class="levelpopwrap">
                                    <div id="levellist">
                                        <div class="wrap">
                                            <label class="noselect" for="fo4playerlevel1"><input type="radio" name="fo4playerlevel" id="fo4playerlevel1" value="1" checked=""><span>Lv.<b>1</b></span></label>
                                            <label class="noselect" for="fo4playerlevel2"><input type="radio" name="fo4playerlevel" id="fo4playerlevel2" value="2"><span>Lv.<b>2</b></span></label>
                                            <label class="noselect" for="fo4playerlevel3"><input type="radio" name="fo4playerlevel" id="fo4playerlevel3" value="3"><span>Lv.<b>3</b></span></label>
                                            <label class="noselect" for="fo4playerlevel4"><input type="radio" name="fo4playerlevel" id="fo4playerlevel4" value="4"><span>Lv.<b>4</b></span></label>
                                            <label class="noselect" for="fo4playerlevel5"><input type="radio" name="fo4playerlevel" id="fo4playerlevel5" value="5"><span>Lv.<b>5</b></span></label>
                                        </div>
                                    </div>
                                    <label class="noselect fo4playerlevelpopcheck" for="fo4playerlevelpop"><span>Lv.</span><b>1</b></label>
                                </div>     
                                <div class="bonuspopwrap">
                                    <div id="bonuslist">
                                        <div class="wrap">
                                            <label class="noselect" for="fo4playerbonus0">
                                                <input type="radio" name="fo4playerbonus" id="fo4playerbonus0" value="0" checked=""><span>Bonus.<b>0</b></span>
                                            </label>
                                            <label class="noselect" for="fo4playerbonus1"><input type="radio" name="fo4playerbonus" id="fo4playerbonus1" value="1"><span>Bonus.<b>1</b></span></label>
                                            <label class="noselect" for="fo4playerbonus2"><input type="radio" name="fo4playerbonus" id="fo4playerbonus2" value="2"><span>Bonus.<b>2</b></span></label>
                                            <label class="noselect" for="fo4playerbonus3"><input type="radio" name="fo4playerbonus" id="fo4playerbonus3" value="3"><span>Bonus.<b>3</b></span></label>
                                            <label class="noselect" for="fo4playerbonus4"><input type="radio" name="fo4playerbonus" id="fo4playerbonus4" value="4"><span>Bonus.<b>4</b></span></label>
                                            <label class="noselect" for="fo4playerbonus5"><input type="radio" name="fo4playerbonus" id="fo4playerbonus5" value="5"><span>Bonus.<b>5</b></span></label>
                                            <label class="noselect" for="fo4playerbonus6"><input type="radio" name="fo4playerbonus" id="fo4playerbonus6" value="6"><span>Bonus.<b>6</b></span></label>
                                            <label class="noselect" for="fo4playerbonus7"><input type="radio" name="fo4playerbonus" id="fo4playerbonus7" value="7"><span>Bonus.<b>7</b></span></label>
                                            <label class="noselect" for="fo4playerbonus8"><input type="radio" name="fo4playerbonus" id="fo4playerbonus8" value="8"><span>Bonus.<b>8</b></span></label>
                                            <label class="noselect" for="fo4playerbonus9"><input type="radio" name="fo4playerbonus" id="fo4playerbonus9" value="9"><span>Bonus.<b>9</b></span></label>
                                            <label class="noselect" for="fo4playerbonus10"><input type="radio" name="fo4playerbonus" id="fo4playerbonus10" value="10"><span>Bonus.<b>10</b></span></label>
                                        </div>
                                    </div>
                                    <label class="noselect fo4playerbonuspopcheck" for="fo4playerbonuspop"><span class="">Bonus.</span><b>0</b></label>
                                </div>              
                                <ol form="4-1-2-1-2" class="formation mb-2 show-list-person" id="team" role="region" aria-label="Đội hình chính">
                                    <img src="/images/bg_build.svg" alt="Sân bóng đá" class="stadium" />
                                    <li pos="1" class="p-card item-card formation-player card-1">
                                        <div class="player-thumb box-default">
                                            <img src="/assets/images/default.png?v=6" alt="Vị trí thủ môn" class="card-bg" />
                                            <div class="fom-pos">
                                                <div class="name">GK</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                                <span class="btnfo-add-replace addplayer" title="+Add FO4 Player" aria-label="Thêm thủ môn" onclick="showModal(0)"></span>
                                                <!-- <button type="button" onclick="showModal(0)" class="text-warning btn-add-player" aria-label="Thêm thủ môn"><i class="fa fa-plus fa-3x" aria-hidden="true"></i></button> -->
                                            </div>
                                        </div>
                                    </li>

                                    <li pos="2" class="p-card item-card formation-player card-2">
                                        <div class="player-thumb box-default">
                                            <img src="/assets/images/default.png?v=6" alt="Vị trí hậu vệ trái" class="card-bg" />
                                            <div class="fom-pos"> 
                                                <div class="name">LB</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                                <span class="btnfo-add-replace addplayer" title="+Add FO4 Player" aria-label="Thêm thủ môn" onclick="showModal(1)"></span>
                                            </div>
                                        </div>
                                    </li>

                                    <li pos="3" class="p-card item-card formation-player card-3">
                                        <div class="player-thumb box-default">
                                            <img src="/assets/images/default.png?v=6" alt="Vị trí trung vệ trái" class="card-bg" />
                                            <div class="fom-pos">
                                                <div class="name">LCB</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                                <span class="btnfo-add-replace addplayer" title="+Add FO4 Player" onclick="showModal(2)"></span>
                                            </div>
                                        </div>
                                    </li>

                                    <li pos="4" class="p-card item-card formation-player card-4">
                                        <div class="player-thumb box-default">
                                            <img src="/assets/images/default.png?v=6" alt="Vị trí trung vệ phải" class="card-bg" />
                                            <div class="fom-pos">
                                                <div class="name">RCB</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                                <span class="btnfo-add-replace addplayer" title="+Add FO4 Player" onclick="showModal(3)"></span>
                                            </div>
                                        </div>
                                    </li>

                                    <li pos="5" class="p-card item-card formation-player card-5">
                                        <div class="player-thumb box-default">
                                            <img src="/assets/images/default.png?v=6" alt="Vị trí hậu vệ phải" class="card-bg" />
                                            <div class="fom-pos">
                                                <div class="name">RB</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                            <span class="btnfo-add-replace addplayer" title="+Add FO4 Player" onclick="showModal(4)"></span>
                                            </div>
                                        </div>
                                    </li>

                                    <li pos="6" class="p-card item-card formation-player card-6">
                                        <div class="player-thumb box-default">
                                            <img src="/assets/images/default.png?v=6" alt="Vị trí tiền vệ trung tâm trái" class="card-bg" />
                                            <div class="fom-pos">
                                                <div class="name">LCM</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                                <span class="btnfo-add-replace addplayer" title="+Add FO4 Player" onclick="showModal(5)"></span>
                                            </div>
                                        </div>
                                    </li>

                                    <li pos="7" class="p-card item-card formation-player card-7">
                                        <div class="player-thumb box-default">
                                            <img src="/assets/images/default.png?v=6" alt="Vị trí tiền vệ trung tâm" class="card-bg" />
                                            <div class="fom-pos">
                                                <div class="name">CM</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                            <span class="btnfo-add-replace addplayer" title="+Add FO4 Player" onclick="showModal(6)"></span>
                                            </div>
                                        </div>
                                    </li>

                                    <li pos="8" class="p-card item-card formation-player card-8">
                                        <div class="player-thumb box-default">
                                            <img src="/assets/images/default.png?v=6" alt="Vị trí tiền vệ trung tâm phải" class="card-bg" />
                                            <div class="fom-pos">
                                                <div class="name">RCM</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                            <span class="btnfo-add-replace addplayer" title="+Add FO4 Player" onclick="showModal(7)"></span>
                                            </div>
                                        </div>
                                    </li>

                                    <li pos="9" class="p-card item-card formation-player card-9">
                                        <div class="player-thumb box-default">
                                            <img src="/assets/images/default.png?v=6" alt="Vị trí cánh trái" class="card-bg" />
                                            <div class="fom-pos">
                                                <div class="name">LW</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                                <span class="btnfo-add-replace addplayer" title="+Add FO4 Player" onclick="showModal(8)"></span>
                                            </div>
                                        </div>
                                    </li>

                                    <li pos="10" class="p-card item-card formation-player card-10">
                                        <div class="player-thumb box-default">
                                            <img src="/assets/images/default.png?v=6" alt="Vị trí tiền đạo" class="card-bg" />
                                            <div class="fom-pos">
                                                <div class="name">ST</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                                <span class="btnfo-add-replace addplayer" title="+Add FO4 Player" onclick="showModal(9)"></span>
                                            </div>
                                        </div>
                                    </li>

                                    <li pos="11" class="p-card item-card formation-player card-11">
                                        <div class="player-thumb box-default">
                                            <img src="/assets/images/default.png?v=6" alt="Vị trí cánh phải" class="card-bg" />
                                            <div class="fom-pos">
                                                <div class="name">RW</div>
                                            </div>
                                            <div class="position-absolute top-50 start-50 translate-middle">
                                                <span class="btnfo-add-replace addplayer" title="+Add FO4 Player" onclick="showModal(10)"></span>
                                            </div>
                                        </div>
                                    </li>
                                </ol>
                                <section class="p-1 p-md-2 border-info position-relative show-list-person-du-bi" role="region" aria-label="Danh sách cầu thủ dự bị">
                                    <div class="row">
                                    <div class="col-lg-1 col-md-1"></div>
                                    <div class="col-lg-12 list-cau-thu-du-bi">
                                        <div class="row">
                                            <div index="sub-1" class="col-custom col-md-custom mb-4 item-card" pos="12">
                                                <div class="p-card formation-player card-12" draggable="true">
                                                    <div class="player-thumb empty">
                                                        <img src="/assets/images/default.png?v=6" alt="Vị trí cầu thủ dự bị 1" class="card-bg"> 
                                                        <div class="fom-pos">
                                                            <div class="name">EMPTY</div>
                                                        </div>
                                                        <div class="position-absolute top-50 start-50 translate-middle">
                                                        <span class="btnfo-add-replace addplayer" title="+Add FO4 Player" onclick="showModal(11)"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div index="sub-2" class="col-custom col-md-custom mb-4 item-card" pos="13">
                                                <div class="p-card formation-player card-13">
                                                <div class="player-thumb empty">
                                                    <img src="/assets/images/default.png?v=6" alt="Vị trí cầu thủ dự bị 2" class="card-bg"> 
                                                    <div class="fom-pos">
                                                        <div class="name">EMPTY</div>
                                                    </div>
                                                    <div class="position-absolute top-50 start-50 translate-middle">
                                                        <span class="btnfo-add-replace addplayer" title="+Add FO4 Player" onclick="showModal(12)"></span>
                                                    </div>
                                                </div>
                                                </div>
                                            </div>
                                            <div index="sub-3" class="col-custom col-md-custom mb-4 item-card" pos="14">
                                                <div class="p-card formation-player card-14" draggable="true">
                                                <div class="player-thumb empty">
                                                    <img src="/assets/images/default.png?v=6" alt="Vị trí cầu thủ dự bị 3" class="card-bg"> 
                                                    <div class="fom-pos">
                                                        <div class="name">EMPTY</div>
                                                    </div>
                                                    <div class="position-absolute top-50 start-50 translate-middle">
                                                     <span class="btnfo-add-replace addplayer" title="+Add FO4 Player" onclick="showModal(13)"></span>
                                                    </div>
                                                </div>
                                                </div>
                                            </div>
                                            <div index="sub-4" class="col-custom col-md-custom mb-4 item-card" pos="15">
                                                <div class="p-card formation-player card-15" draggable="true">
                                                <div class="player-thumb empty">
                                                    <img src="/assets/images/default.png?v=6" alt="Vị trí cầu thủ dự bị 4" class="card-bg"> 
                                                    <div class="fom-pos">
                                                        <div class="name">EMPTY</div>
                                                    </div>
                                                    <div class="position-absolute top-50 start-50 translate-middle">
                                                     <span class="btnfo-add-replace addplayer" title="+Add FO4 Player" onclick="showModal(14)"></span>
                                                    </div>
                                                </div>
                                                </div>
                                            </div>
                                            <div index="sub-5" class="col-custom col-md-custom mb-4 item-card" pos="16">
                                                <div class="p-card formation-player card-16" draggable="true">
                                                <div class="player-thumb empty">
                                                    <img src="/assets/images/default.png?v=6" alt="Vị trí cầu thủ dự bị 5" class="card-bg"> 
                                                    <div class="fom-pos">
                                                        <div class="name">EMPTY</div>
                                                    </div>
                                                    <div class="position-absolute top-50 start-50 translate-middle">
                                                     <span class="btnfo-add-replace addplayer" title="+Add FO4 Player" onclick="showModal(15)"></span>
                                                    </div>
                                                </div>
                                                </div>
                                            </div>
                                            <div index="sub-6" class="col-custom col-md-custom mb-4 item-card" pos="17">
                                                <div class="p-card formation-player card-17" draggable="true">
                                                    <div class="player-thumb empty" draggable="true">
                                                        <img src="/assets/images/default.png?v=6" alt="Vị trí cầu thủ dự bị 6" class="card-bg"> 
                                                        <div class="fom-pos">
                                                        <div class="name">EMPTY</div>
                                                    </div>
                                                        <div class="position-absolute top-50 start-50 translate-middle">
                                                            <span class="btnfo-add-replace addplayer" title="+Add FO4 Player" onclick="showModal(16)"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div index="sub-7" class="col-custom col-md-custom mb-4 item-card" pos="18">
                                                <div class="p-card formation-player card-18" draggable="true">
                                                <div class="player-thumb empty">
                                                    <img src="/assets/images/default.png?v=6" alt="Vị trí cầu thủ dự bị 7" class="card-bg"> 
                                                    <div class="fom-pos">
                                                        <div class="name">EMPTY</div>
                                                    </div>
                                                    <div class="position-absolute top-50 start-50 translate-middle">
                                                        <span class="btnfo-add-replace addplayer" title="+Add FO4 Player" onclick="showModal(17)"></span>
                                                    </div>
                                                </div>
                                                </div>
                                            </div>
                                            <!----><!----><!----><!----><!----><!----><!----><!----><!----><!---->
                                        </div>
                                    </div>
                                    </div>
                                </section>
                            </div>
                            <aside class="col-lg-3 table-list-team" role="complementary" aria-label="Bảng thống kê đội hình">
                                <div class="adsbgdark" style="text-align: center;">
                                <table class="table table-fifaaddict-dark hidden">
                                    <tbody>
                                        <?php for($i = 0; $i < 28; $i++) {?>
                                        <tr id="lp-<?=$i?>">
                                            <td class="pos"></td>
                                            <td class="name"></td>
                                            <td class="fp"></td>
                                            <td class="ovr"></td>
                                            <td class="grade"></td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                                <p class="title-team table-fifaaddict-dark">Mini Team Color</p>
                                <div class="stat-grid table-fifaaddict-dark" style="border-bottom: 2px solid #3B9CFF;">
                                
                                </div>

                                </div>
                                <div class="bg-triped mb-2 show-list-team">
                                    <table class="table table-fifaaddict-dark">
                                        <thead>
                                            <tr>
                                                <th class="pos"><b>POS</b></th>
                                                <th class="name"><b>Tên</b></th>
                                                <th class="fp"><b>Lương</b></th>
                                                <th class="ovr"><b>OVR</b></th>
                                                <th class="grade"><b>grade</b></th>
                                            </tr>
                                        </thead>
                                        <tbody class="gen-data"  style="border-bottom: 2px solid #3B9CFF;">
                                            <?php for($i = 0; $i < 11; $i++) {?>
                                                <tr>
                                                    <td class="pos"></td>
                                                    <td class="name"></td>
                                                    <td class="fp"></td>
                                                    <td class="ovr"></td>
                                                    <td class="grade"></td>
                                                </tr>
                                           <?php } ?>
                                            <tr  style="display:none">
                                                <td colspan="5" class="devidesub">substitute</td>
                                            </tr>
                                            <?php for($i = 0; $i < 8; $i++) {?>
                                            <tr  style="display:none">
                                                <td class="pos"></td>
                                                <td class="name"></td>
                                                <td class="fp"></td>
                                                <td class="ovr"></td>
                                                <td class="grade"></td>
                                            </tr>
                                           <?php } ?>
                                        </tbody>
                                    </table>

                                </div>
                            </aside>
                        </div>
                    
                        <?php $this->load->view('front-end/person/modal_thay_cau_thu');?>
                        <div id="playerRelation" tabindex="-1" role="dialog" aria-hidden="true" class="modal fade">
                            <div role="document" class="modal-dialog modal-lg">
                                <!---->
                            </div>
                        </div>
                        </div>
                    </section>
                    <?php $this->load->view('front-end/person/modal_search');?>
                </section>
            </div>
            </div>
            <?php $this->load->view("front-end/person/box_list_squad"); ?>
         </main>

         </div>
      </div>
      <?php $this->load->view("front-end/person/modal_detail_team"); ?>
      <aside id="grade-tooltip" class="grade-tooltip" role="dialog" aria-labelledby="grade-tooltip-title" aria-hidden="true">
            <header class="tooltip-header">
                <span id="grade-tooltip-title" class="sr-only">Cấp độ</span>
                <span aria-hidden="true">Cấp độ</span>
                <button class="tooltip-close" aria-label="Đóng">&times;</button>
            </header>
            <div class="tooltip-grid" role="menu">
                <button class="grade g1" role="menuitem" aria-label="Cấp độ 1">+1</button>
                <button class="grade g2" role="menuitem" aria-label="Cấp độ 2">+2</button>
                <button class="grade g3" role="menuitem" aria-label="Cấp độ 3">+3</button>
                <button class="grade g4" role="menuitem" aria-label="Cấp độ 4">+4</button>
                <button class="grade g5" role="menuitem" aria-label="Cấp độ 5">+5</button>
                <button class="grade g6" role="menuitem" aria-label="Cấp độ 6">+6</button>
                <button class="grade g7" role="menuitem" aria-label="Cấp độ 7">+7</button>
                <button class="grade g8" role="menuitem" aria-label="Cấp độ 8">+8</button>
                <button class="grade g9" role="menuitem" aria-label="Cấp độ 9">+9</button>
                <button class="grade g10" role="menuitem" aria-label="Cấp độ 10">+10</button>
                <button class="grade g11" role="menuitem" aria-label="Cấp độ 11">+11</button>
                <button class="grade g12" role="menuitem" aria-label="Cấp độ 12">+12</button>
                <button class="grade g13" role="menuitem" aria-label="Cấp độ 13">+13</button>
            </div>
            <!-- <div class="tooltip-arrow" aria-hidden="true"></div> -->

        </aside>
      <script src="/assets/js/jquery-3.3.1.min.js"></script>
      <script src="/assets/js/bootstrap.min.js?v=v4.6.2"></script>
      <?php $this->load->view("includes/footer_v2"); ?>
   </body>
   <?php $this->load->view("front-end/person/modal_create_squa"); ?>
   <?php $this->load->view("front-end/person/modal_guide"); ?>
   <div id="tooltip-box" class="tooltip-box"></div>
   <style>
        @media (min-width: 1200px) {
            .km-modal {
                right: 0% !important;
            }
            .footer-container { 
                max-width: 1260px;
            }
        }
   </style>
</html>

<script>
    var cardId = 0;
    var level = 1;
    var keyCache = 'data_persons';
    var keyCachePos = 'positions';
    var keyCacheLevel = 'level_all';
    var keyCacheBonus = 'bonus';
    var keyCacheCLB = 'clubs';
    $(".dropdown-toggle").click(function() {
        $(".dropdown-menu-full").toggleClass("show")
    })
    $(".player-lever .btn-show-dropdown").click(function() {
        $(".dropdown-menu-right").toggleClass("show")
    })

    $(".btn-level").click(function() {
        level = parseInt($(this).attr('data-id'))
        $(".dropdown-menu-right").toggleClass("show")
        $(".btn-show-dropdown").text('LV.'+level)
        $(".btn-show-dropdown").attr('data-id', level)
        updateTotalPos()
        updateClass()
    })
    $(".btn-block").click(function() {
        $(".btn-block").removeClass("active")
        $(this).addClass("active")
        var text = $(this).text();
        $(".show-list-person").attr('form', text)
        $(".text-team").text('Đội hình '+text)
        $(".dropdown-menu-full").removeClass("show")
    })

    function showModal(index) {
        cardId = index + 1
        $('#playerModal').addClass('show');
        search()
    }
    $("#foformsearch-reset").click(function() {
        $(".pos-item").removeClass('active')
        $(".badgedss").removeClass('active')
        $("#fosPlayerName2").val('')
        search()
    })
    $(".btn-submit").click(function() {
        search()
    })
    $("#fosPlayerName2").change(function() {
        search()
    })
    $(".pos-item, .box-class img").click(function() {
        const isActive = $(this).hasClass("active");
        $(this).closest('.filter-group').find(".pos-item, .box-class img").removeClass("active");
        if (!isActive) {
            $(this).addClass("active");
        } else {
            $(this).removeClass("active");
        }
        search();
    })
      // Đóng modal
    $('.close-btn, .close-btn svg').on('click', function (e) {
        if (e.target !== this) return; // Chỉ đóng khi click ra ngoài hoặc nút X
        $('#playerModal').removeClass('show');
        $('#playerModal').fadeOut(200);
    });

    // ESC để đóng
    $(document).on('keyup', function (e) {
        if (e.key === "Escape") {
            $('#playerModal').removeClass('show');
            $('#playerModal').fadeOut(200);
        }
    });

    $(".btn-close").click(function() {
        $(".modal-search, .modal_thay_cau_thu").hide()
    })

    function search() {
        var data = new FormData();
        var q = $("#fosPlayerName2").val()
        var pos = [];
        var classIds = [];
        $(".pos-item.active").each(function() {
            pos.push($(this).attr('data-id'))
        })
        $(".box-class .active").each(function() {
            classIds.push($(this).attr('data-id'))
        })
        data.append("q", q);
        data.append("pos_ids", pos);
        data.append("class_ids", classIds);
        data.append("cardId", cardId);
        data.append("is_buid_team", true);
        $.ajax({
            url: '/api/ajax/search',
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "html",
            data: data,
            success: function(response) {
                $("#player-list").html(response)
                const playerThumbs = document.querySelectorAll('.p-card .player-thumb');
                const groupedData = [];
                playerThumbs.forEach(div => {
                    const personId = parseInt(div.getAttribute('data-id'), 10); 
                    if(personId) {
                        $(".box-add-person-"+personId).remove()
                        $(".box-add-person-hidden-"+personId).show()
                    }
                })
                updateValue()
            }
        });
    }
    search()
    var positions = ['gk', 'lb', 'lcb', 'rcb', 'rb', 'lcm', 'cm', 'rcm', 'lw', 'st', 'rw'];
    function getPosBy(data, cardId) {

        const alias = { 
            lcm: 'cm', rcm: 'cm',
            cam: 'cm', cdm: 'cm',
            lam: 'lw', ram: 'rw',
            ldm: 'cm', rdm: 'cm',
            lcb: 'cb', rcb: 'cb',
            sw: 'cb',
            lwb: 'lb', rwb: 'rb',
            cf: 'st',
            lf: 'lw', rf: 'rw',
            ls: 'st', rs: 'st',
            can: 'cam'
        };

        const groups = {
            fw: ['st', 'cf', 'lw', 'rw', 'lf', 'rf', 'ls', 'rs'],
            mf: ['cam', 'cm', 'cdm', 'lm', 'rm', 'lcm', 'rcm', 'lam', 'ram', 'can', 'ldm', 'rdm'],
            df: ['lb', 'lwb', 'cb', 'lcb', 'rcb', 'rb', 'rwb', 'sw'],
            gk: ['gk']
        };

        const pos = positions[cardId - 1]?.toLowerCase();
        if (!pos) return null;

        let key = null;

        // 1. check trực tiếp
        if (data[pos] !== undefined) {
            key = pos;
        }
        // 2. check alias
        else if (alias[pos] && data[alias[pos]] !== undefined) {
            key = alias[pos];
        }
        // 3. tìm trong group
        else {
            for (const list of Object.values(groups)) {
                if (list.includes(pos)) {
                    key = list.find(p => data[p] !== undefined);
                    if (key) break;
                }
            }
        }

        if (!key) return null;

        const value = data[key];

        // xác định group
        let group = null;
        for (const [g, list] of Object.entries(groups)) {
            if (list.includes(key)) {
                group = g;
                break;
            }
        }

        return { pos: pos.toUpperCase(), value, group };
    }

    function addPerson(personId) {
        var data = new FormData();
        var textP = $(".card-"+cardId).find('.fom-pos .name').text()
        data.append("cart_id", cardId);
        data.append("person_id", personId);
        $.ajax({
            url: '/api/person/search',
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            dataType: "html",
            data: data,
            success: function(response) {
                var data = JSON.parse(response)
                var person = data.person
                if(person) {
                    genData(person, cardId)
                    $('#playerModal').removeClass('show');
                    $('#playerModal').fadeOut(200);
                    updateTotalPos()
                    updateClass()
                }
            },
            error: function(xhr) {
                alert('Thất bại');
            }
        });
    }

    let draggedElement = null;

        document.querySelectorAll('.formation-player').forEach(player => {
            player.addEventListener('dragstart', (e) => {
                draggedElement = e.target;
                e.target.style.opacity = '0.5';
            });

            player.addEventListener('dragend', (e) => {
                e.target.style.opacity = '1';
            });

            player.addEventListener('dragover', (e) => {
                e.preventDefault(); 
                e.target.classList.add('drag-over');
            });

            player.addEventListener('dragleave', (e) => {
                e.target.classList.remove('drag-over');
            });

            player.addEventListener('drop', (e) => {
                e.preventDefault();
                e.target.classList.remove('drag-over');

                if (draggedElement !== e.target) {
                    let parent = draggedElement.parentNode;
                    let next = e.target.nextElementSibling; // Sử dụng nextElementSibling để tránh lỗi
                    let closestPlayer = draggedElement.closest(',formation-player');
                    console.log(closestPlayer.innerText)
                    closestPlayer = next.closest(',formation-player');
                    console.log(closestPlayer.getAttribute("pos"))
                    // if (next === draggedElement) {
                    //     parent.insertBefore(draggedElement, e.target); // Nếu kéo xuống ngay sau nó
                    // } else {
                    //     parent.insertBefore(draggedElement, next); // Hoán đổi đúng vị trí
                    // }
                }
            });
        });

        function deletePerson(index) {
            var name = $(".card-"+index).find('.name').text()
            var classIcon = 'text-primary'
            var dataDanger = ['LS', 'RS', 'ST', 'LF', 'RF', 'LW', 'RW']
            var dataSuccess = ['LCM', 'CAM', 'RCM', 'LM', 'RM']
            if(dataDanger.includes(name)) {
                classIcon = 'text-danger';
            }
            if(dataSuccess.includes(name)) {
                classIcon = 'text-success';
            }
            if(name == 'GK') {
                classIcon = 'text-warning';
            }
            var html = `
                <div class="player-thumb box-default">
                    <img src="/assets/images/default.png?v=6" class="card-bg">
                    <div class="fom-pos">
                        <div class="name">`+name+`</div>
                    </div>
                    <div class="position-absolute top-50 start-50 translate-middle">
                        <span class="btnfo-add-replace addplayer" title="+Add FO4 Player" onclick="showModal(`+(index-1)+`)"></span>
                    </div>
                </div>
                    `
            if(index > 11) {
                html = `
                        <div class="player-thumb empty">
                            <img src="/assets/images/default.png?v=6" alt="Vị trí cầu thủ dự bị `+index+`" class="card-bg"> 
                            <div class="fom-pos">
                                <div class="name">EMPTY</div>
                            </div>
                            <div class="position-absolute top-50 start-50 translate-middle">
                                <span class="btnfo-add-replace addplayer" title="+Add FO4 Player" onclick="showModal(`+(index-1)+`)"></span>
                            </div>
                        </div>
                    `
            }
          
            $(".card-"+index).html(html)
            updateTotalPos()
            updateClass()
            addDataPerson(null, index, true)
        }

        function getLevelValue(level) {
            const levelMap = {
                1: 0,
                2: 1,
                3: 2,
                4: 4,
                5: 6,
                6: 8,
                7: 11,
                8: 15,
                9: 17,
                10: 19,
                11: 21,
                12: 24,
                13: 27
            };
            return levelMap[level] ?? 0; // nếu không có thì trả về null
        }

        function updateTotalPos() {
            var total_person = 0;
            var total_pay = 0
            var total_height = 0
            var count_height = 0
            var toc_do = 0
            var sut = 0
            var chuyen_bong = 0
            var re_bong = 0
            var phong_thu = 0
            var the_chat = 0
            var total_toc_do = 0;
            var total_sut = 0;
            var total_chuyen_bong = 0;
            var total_re_bong = 0;
            var total_phong_thu = 0;
            var total_the_chat = 0;
            var total_pos = 0

            $(".show-list-person .p-card").each(function() {
                var toc_do_v = $(this).find('.player-thumb').attr('data-toc-do');
                var sut_v  = $(this).find('.player-thumb').attr('data-sut');
                var chuyen_bong_v = $(this).find('.player-thumb').attr('data-chuyen');
                var re_bong_v = $(this).find('.player-thumb').attr('data-re-bong');
                var phong_thu_v = $(this).find('.player-thumb').attr('data-phong-thu');
                var the_chat_v = $(this).find('.player-thumb').attr('data-the-chat');
                var pos_val  = $(this).find('.fo-numb').text();
                var level = $(this).find('.player-thumb').find('.fo-level .badgedgrade').attr('data-lv')
                var level_all = $('.fo4playerlevelpopcheck b').text()
                var bonus_all = $('.fo4playerbonuspopcheck b').text()
                if(bonus_all > 0) {
                    level_all = parseInt(level_all) + parseInt(bonus_all)
                }
                var total_count = getLevelValue(level)
                if(pos_val && parseInt(pos_val) > 0) {  
                    total_pos = parseInt(pos_val) + total_pos
                }
               
                if(toc_do_v && parseInt(toc_do_v) > 0) {  
                    toc_do = parseInt(toc_do_v) + toc_do
                    total_toc_do = total_toc_do + 1
                    if(total_count > 0) {
                        toc_do = toc_do + total_count;
                    }
                    if(level_all > 1) {
                        toc_do = parseInt(toc_do) + parseInt(level_all) - 1
                    }
                    
                }

                if(sut_v && parseInt(sut_v) > 0) {  
                    sut = parseInt(sut_v) + sut
                    total_sut = total_sut + 1
                    if(total_count > 0) {
                        sut = sut + total_count;
                    }
                    if(level_all > 1) {
                        sut = parseInt(sut) + parseInt(level_all) - 1
                    }
                }

                if(chuyen_bong_v && parseInt(chuyen_bong_v) > 0) {  
                    chuyen_bong = parseInt(chuyen_bong_v) + chuyen_bong
                    total_chuyen_bong = total_chuyen_bong + 1
                    if(total_count > 0) {
                        chuyen_bong = chuyen_bong + total_count;
                    }
                    if(level_all > 1) {
                        chuyen_bong = parseInt(chuyen_bong) + parseInt(level_all) - 1
                    }
                }

                if(re_bong_v && parseInt(re_bong_v) > 0) {  
                    re_bong = parseInt(re_bong_v) + re_bong
                    total_re_bong = total_re_bong + 1
                    if(total_count > 0) {
                        re_bong = re_bong+ total_count;
                    }
                    if(level_all > 1) {
                        re_bong = parseInt(re_bong) + parseInt(level_all) - 1
                    }
                }

                if(phong_thu_v && parseInt(phong_thu_v) > 0) {  
                    phong_thu = parseInt(phong_thu_v) + phong_thu
                    total_phong_thu = total_phong_thu + 1
                    if(total_count > 0) {
                        phong_thu = phong_thu+ total_count;
                    }
                    if(level_all > 1) {
                        phong_thu = parseInt(phong_thu) + parseInt(level_all) - 1
                    }
                }

                if(the_chat_v && parseInt(the_chat_v) > 0) {  
                    the_chat = parseInt(the_chat_v) + the_chat
                    total_the_chat = total_the_chat + 1
                    if(total_count > 0) {
                        the_chat = the_chat+ total_count;
                    }
                    if(level_all > 1) {
                        the_chat = parseInt(the_chat) + parseInt(level_all) - 1
                    }
                }

                var id = $(this).find('.player-thumb').attr('data-id');
                if(id && parseInt(id) > 0) { 
                    total_person = total_person + 1
                }
                var pay = $(this).find('.player-thumb').attr('data-pay');
                if(pay && parseInt(pay) > 0) { 
                    total_pay = total_pay + parseInt(pay)
                }
                var height = $(this).find('.player-thumb').attr('data-height');
                if(height && parseInt(height) > 0) { 
                    total_height = total_height + parseInt(height)
                    count_height = count_height + 1
                }
                var valP =  $(this).find('.player-thumb').find('.fo-numb').attr('data-base')
                $(this).find('.player-thumb').find('.fo-numb').text(valP)
                if(total_count > 0) {
                    valP = parseInt(valP) + parseInt(total_count)
                } 
                if(level_all > 1) {
                    valP = parseInt(valP) + parseInt(level_all) - 1
                }
                $(this).find('.player-thumb').find('.fo-numb').text(valP)
            })
           
            var total_max = 150;
            var color = ''
            addClass(0, '.toc_do')
            addClass(0, '.sut')
            addClass(0, '.chuyen')
            addClass(0, '.re_bong')
            addClass(0, '.phong_thu')
            addClass(0, '.the_luc')
            if(toc_do > 0) {
                toc_do = (toc_do/total_toc_do).toFixed(0)
                addClass(toc_do, '.toc_do')
                $(".toc_do").text(toc_do)
            }
            if(sut > 0) {
                sut = (sut/total_sut).toFixed(0)
                addClass(sut, '.sut')
                $(".sut").text(sut)
            }
            if(chuyen_bong > 0) {
                chuyen_bong = (chuyen_bong/total_chuyen_bong).toFixed(0)
                addClass(chuyen_bong, '.chuyen')
                $(".chuyen").text(chuyen_bong)
            }
            if(re_bong > 0) {
                re_bong = (re_bong/total_re_bong).toFixed(0)
                addClass(re_bong, '.re_bong')
                $(".re_bong").text(re_bong)
            }
            if(phong_thu > 0) {
                phong_thu = (phong_thu/total_phong_thu).toFixed(0)
                addClass(phong_thu, '.phong_thu')
                $(".phong_thu").text(phong_thu)
            }
            if(the_chat > 0) {
                the_chat = (the_chat/total_the_chat).toFixed(0)
                addClass(the_chat, '.the_luc')
                $(".the_luc").text(the_chat)
            }

            var height_tb = count_height > 0 ? parseInt(total_height/count_height) : 0
            $('.height-tb').text(height_tb)

            $('.total-person').text(total_person)

            updateDigitSpan('.position_point', total_pos)
            updateDigitSpan('.salary-current.luong', total_pay)
            teamColor() 
        }
        
        function teamColor() {
            const resultMap = {};
            const personNames = [];
            const levels = [];
            const countryIds = [];
            const countryList = [];
            $(".show-list-person .p-card").each(function () {
                let clb_infos = $(this).find('.player-thumb').attr('data-club');
                let person_name = $(this).find('.player-thumb').attr('data-person-name');
                let countryId = $(this).find('.player-thumb').attr('data-c-id');
                let level =  $(this).find('.badgedgrade').attr('data-lv');
                if(person_name) {
                    personNames.push(person_name)
                }
                if(countryId) {
                    countryIds.push(countryId)
                    countryList.push({id:countryId, person_name:person_name})
                }
                if(level) {
                    levels.push(level)
                }
                if (!clb_infos) return;
                try {
                    clb_infos = clb_infos.replace(/&quot;/g, '"');
                    clb_infos = JSON.parse(clb_infos);
                } catch (e) {
                    console.error("JSON parse error:", clb_infos);
                    return;
                }

                // 3️⃣ Set để loại trùng CLB trong 1 cầu thủ
                const playerClubs = new Set();

                for (let i = 0; i < clb_infos.length; i++) {
                    if (clb_infos[i].clb) {
                        playerClubs.add(clb_infos[i].clb);
                    }
                }

                // 4️⃣ Gom vào tổng
                playerClubs.forEach(clbName => {
                    if (!resultMap[clbName]) {
                        resultMap[clbName] = {
                            name: clbName,
                            total: 0,
                            person_names:[],
                        };
                    }
                    resultMap[clbName].person_names.push(person_name)
                    resultMap[clbName].total += 1;
                });

            });
            const result = Object.values(resultMap);
            callApiListTeamColor(result, personNames, levels, countryIds, countryList)
        }

        function callApiListTeamColor(result, personNames, levels, countryIds, countryList) {
            if (!result || result.length === 0) {
                console.warn("Danh sách clubs rỗng");
                return;
            }

            const data = new FormData();
            data.append("clubs", JSON.stringify(result));
            data.append("personNames", JSON.stringify(personNames));
            data.append("levels", JSON.stringify(levels));
            data.append("countryIds", JSON.stringify(countryIds));
            data.append("countryList", JSON.stringify(countryList));
            $.ajax({
                url: "/api/team-color/list",
                type: "POST",
                data: data,
                cache: false,
                contentType: false,
                processData: false,
                success: function (response) {
                  $(".stat-grid").html(response)
                },
                error: function (xhr, status, error) {
                    console.error("API error:", {
                        status: status,
                        error: error,
                        response: xhr.responseText
                    });
                }
            });
        }

        
        function updateDigitSpan(selector, newValue, duration = 600) {
            const $parent = $(selector);
            const $digits = $parent.find('b');

            // Lấy giá trị hiện tại từ các <b>
            let currentStr = "";
            $digits.each(function () {
                currentStr += $(this).text();
            });

            let currentValue = parseInt(currentStr);
            if (isNaN(currentValue)) currentValue = 0;

            // Animate từng số
            animateNumber2(currentValue, newValue, duration, function (number) {
                let numStr = number.toString();
                numStr = numStr.padStart($digits.length, '0'); // Giữ đúng số chữ số

                $digits.each(function (i) {
                    $(this).text(numStr[i]);
                });
            });

            // Nếu cần đổi màu của .luong (giữ logic cũ)
            if ($parent.hasClass("luong")) {
                if (newValue > 295) {
                    $parent.addClass('text-danger');
                } else {
                    $parent.removeClass('text-danger');
                }
            }
        }


        // Tạo bảng màu 1 lần
        var foAttrColors = (function () {
            let data = [];
            let total = 50;

            for (let i = 0; i <= 11; i++) {
                if (i > 1) total += 10;
                data.push({ total, color: "foattrcolor" + i });
            }
            return data;
        })();

        function animateNumber2(start, end, duration, callback) {
            const startTime = performance.now();

            function frame(now) {
                const progress = Math.min((now - startTime) / duration, 1);
                const current = Math.floor(start + (end - start) * progress);

                callback(current);

                if (progress < 1) {
                    requestAnimationFrame(frame);
                }
            }

            requestAnimationFrame(frame);
        }
        // Hiệu ứng tăng số
        function animateNumber($el, start, end, duration = 1000) {
            const startTime = performance.now();

            function frame(now) {
                const progress = Math.min((now - startTime) / duration, 1);
                const current = Math.floor(start + (end - start) * progress);
                $el.text(current < 10 ? "0" + current : current);

                if (progress < 1) {
                    requestAnimationFrame(frame);
                }
            }
            requestAnimationFrame(frame);
        }

        function addClass(value, className) {
            const $el = $(className);

            value = parseInt(value);
            value = value === 0 ? 0 : value;

            // Lấy giá trị hiện tại trên màn hình
            let currentValue = parseInt($el.text());
            if (isNaN(currentValue)) currentValue = 0;

            // Chạy animation tăng số
            animateNumber($el, currentValue, value, 600);

            // Xóa màu cũ
            for (let i = 0; i <= 11; i++) {
                $el.removeClass("foattrcolor" + i);
            }

            // Thêm màu mới
            for (let i = 0; i < foAttrColors.length; i++) {
                if (value <= foAttrColors[i].total) {
                    $el.addClass(foAttrColors[i].color);
                    break;
                }
            }
        }

 
var cardLevel = 0;
var person_id = 0
$(document).on('click', '.box-item', function (e) {
    e.preventDefault();
    person_id = 0
    cardLevel = $(this).closest('.item-card').attr('pos')
    // Vị trí phần tử được click
    const btn = $(this);
    const offset = btn.offset();
    
    // Hiển thị tooltip tại vị trí đó
    const tooltip = $('#grade-tooltip');
    tooltip.css({
        top: offset.top + btn.outerHeight() + 8,
        left: offset.left - tooltip.outerWidth()/2 + btn.outerWidth()/2
    }).fadeIn(150);
    
    tooltip.attr('data-level', btn.text().trim()); // Lưu level hiện tại
});

$(document).on('click', '.box-item-lv', function (e) {
    e.preventDefault();
    person_id = $(this).attr('data-id')
    // Vị trí phần tử được click
    const btn = $(this);
    const offset = btn.offset();
    
    // Hiển thị tooltip tại vị trí đó
    const tooltip = $('#grade-tooltip');
    tooltip.css({
        top: offset.top + btn.outerHeight() + 8,
        left: offset.left - tooltip.outerWidth()/2 + btn.outerWidth()/2
    }).fadeIn(150);
    
    tooltip.attr('data-level', btn.text().trim()); // Lưu level hiện tại
});

$(document).on('click', '.tooltip-close', function () {
  $('#grade-tooltip').fadeOut(150);
});

$(document).on('click', '.grade-tooltip .grade', function () {
  const level = $('#grade-tooltip').attr('data-level');
  const grade = $(this).text();
  const num = parseInt(grade.replace('+', ''), 10);

  if(person_id > 0) {
    for(var i = 0; i <= 13; i++) {
        $(".box-person-"+person_id).find('.fo-level').removeClass('grade'+i)
        $(".box-person-"+person_id).find('.badgedgrade').removeClass('grade'+i)
    }
    $(".box-person-"+person_id).find('.fo-level').addClass('lv-'+num)
    $(".box-person-"+person_id).find('.badgedgrade').addClass('grade'+num)
    $(".box-person-"+person_id).find('.badgedgrade').attr('data-lv',num)
    updateDataCache(person_id, num)
  
  } else {
    var personId =  $(".card-"+cardLevel).find('.player-thumb').attr('data-id')
    for(var i = 0; i <= 13; i++) {
        $(".card-"+cardLevel).find('.fo-level').removeClass('lv-'+i)
        $(".card-"+cardLevel).find('.badgedgrade').removeClass('grade'+i)
    }
    $(".card-"+cardLevel).find('.fo-level').addClass('lv-'+num)
    $(".card-"+cardLevel).find('.badgedgrade').addClass('grade'+num)
    $(".card-"+cardLevel).find('.badgedgrade').attr('data-lv',num)
    updateDataCache(personId, num)
  }

  updateTotalPos()
  $('#grade-tooltip').fadeOut(150);
  updateClass()
});
function updateClass() {
    generateTeamFullData('.show-list-person', '.show-list-person-du-bi', '.gen-data');
}

function generateTeamFullData(mainSelector, subSelector, tbodySelector) {
    const level_all = parseInt($('.fo4playerlevelpopcheck b').text()) || 0

    // Lấy dữ liệu cầu thủ
    function getPlayerData(selector) {
        const data = [];
        $(selector + ' .p-card .player-thumb').each(function () {
            const $div = $(this);
            data.push({
                card: $div.data('card') || '',
                pos: $div.data('pos') || '',
                name: $div.data('name') || '',
                pay: $div.data('pay') || '',
                ovr: parseInt($div.data('ovr')) || 0,
                lv: parseInt($div.find('.box-item img').attr('data-lv')) || 0,
                person_id: $div.data('id') || Math.floor(Math.random() * 1000),
                link: $div.data('link') || '#',
                grade: $div.data('grade') || 1
            });
        });
        return data;
    }

    const mainData = getPlayerData(mainSelector);
    const subData = getPlayerData(subSelector);

    let html = '';

    function renderPlayer(item) {
        let ovr = item.ovr + item.lv;
        if (level_all > 0) ovr += level_all - 1;

        return `
            <tr id="lp${item.person_id}" class="">
                <td class="pos"><b class="cardplayerval fontfacepos pos fo4posborderleft ${item.pos.toLowerCase()}">${item.pos}</b></td>
                <td class="name">
                    <a href="${item.link}" class="cardplayerval player-name" target="_blank">
                        <img class="badgedss y${item.person_id}" src="${item.card}" />${item.name}
                    </a>
                </td>
                <td class="fp"><b class="cardplayerval fpbg">${item.pay}</b></td>
                <td class="ovr"><b class="cardplayerval foattrcolor10">${ovr}</b></td>
                <td class="grade">
                    <label class="gradewrap">
                        <img class="cardplayerval badgedgrade grade${item.lv} box-item-lv" data-id="`+item.person_id+`" src="/assets/images/blank30x24.png?v=1" />
                    </label>
                </td>
            </tr>
        `;
    }

    // Đội chính
    mainData.forEach(item => { 
        if(item.ovr) {
            html += renderPlayer(item); 
        } else {
            html += `
                <tr>
                    <td class="pos"></td>
                    <td class="name"></td>
                    <td class="fp"></td>
                    <td class="ovr"></td>
                    <td class="grade"></td>
                </tr>
            `
        }
    });

    // Dòng phân cách substitute nếu có dự bị
    // if (subData.length > 0) html += `<tr><td colspan="5" class="devidesub">substitute</td></tr>`;

    // Đội dự bị
    // subData.forEach(item => { 
    //     if(item.ovr) {
    //         html += renderPlayer(item); 
    //     } else {
    //         html += `
    //             <tr>
    //                 <td class="pos"></td>
    //                 <td class="name"></td>
    //                 <td class="fp"></td>
    //                 <td class="ovr"></td>
    //                 <td class="grade"></td>
    //             </tr>
    //         `
    //     }
    // });

    // Tạo các dòng trống để đủ 18 hàng
    const totalRows = mainData.length + subData.length + 1; // +1 cho dòng substitute
    const blankRows = 18 - totalRows;
    for (let i = 0; i < blankRows; i++) {
        html += `
            <tr id="lp${totalRows + i + 1}">
                <td class="pos"></td>
                <td class="name"></td>
                <td class="fp"></td>
                <td class="ovr"></td>
                <td class="grade"></td>
            </tr>
        `;
    }

    $(tbodySelector).html(html);
}


const tooltip = document.getElementById('grade-tooltip');

document.addEventListener('click', function (e) {
  const trigger = e.target.closest('.box-item'); // kiểm tra có click vào nút .box-item không
  const trigger2 = e.target.closest('.box-item-lv'); // kiểm tra có click vào nút .box-item không
  if (trigger || trigger2) {
 
    e.stopPropagation();
    // Hiện tooltip
    tooltip.style.display = 'block';
    tooltip.setAttribute('aria-hidden', 'false');

    // Đặt tooltip gần nút được click (tuỳ chọn)
    if(trigger2) {
        const rect = trigger2.getBoundingClientRect();
        tooltip.style.top = rect.bottom + window.scrollY + 'px';
        tooltip.style.left = rect.left + window.scrollX - 150 + 'px';
        return; // dừng lại, không chạy đoạn ẩn bên dưới
    }
    const rect = trigger.getBoundingClientRect();
    tooltip.style.top = rect.bottom + window.scrollY + 'px';
    tooltip.style.left = rect.left + window.scrollX - 150 + 'px';
    return; // dừng lại, không chạy đoạn ẩn bên dưới
  }

  // Nếu click ra ngoài tooltip => ẩn tooltip
  if (tooltip.style.display === 'block' && !tooltip.contains(e.target)) {
    tooltip.style.display = 'none';
    tooltip.setAttribute('aria-hidden', 'true');
  }
});
$(".focheckbox input").click(function() {
   var val = $(this).attr('value')
   $("#team").attr('form', val)
   $(".popformationcheck b").text(val)
   var team = getTeamBy(val)
   positions = team
   var posArr = {pos:val,data:positions}
   setCache(keyCachePos, JSON.stringify(posArr), 3600);
   var index = 0;
   $(".show-list-person li").each(function() {
        var pos_name = team[index];
        $(this).find('.fom-pos .name').text(pos_name)
        index ++
   })
   $('.focheckbox').removeClass('active');
   $(this).closest('.focheckbox').addClass('active');
   $("#formationslist").css('max-height', '0px')
   loadData()
})
$(".popformationcheck").click(function() {
    let box = $("#formationslist");
    box.css('max-height', box.css('max-height') === '1000px' ? '0' : '1000px');
    $(this).toggleClass("active");
})
$(document).click(function(e) {
    if (!$(e.target).closest('.formationpopwrap').length) {
        let box = $("#formationslist");
        box.css('max-height','0');
        $('.popformationcheck').removeClass("active");
    }
});

$(".levelpopwrap input").click(function() {
   var val = $(this).attr('value')
   $('.fo4playerlevelpopcheck b').text(val);
   $(this).closest('.focheckbox').addClass('active');
   $(".fo4playerlevelpopcheck").removeClass("active");
   $("#levellist").css('max-height', '0px')
   setCache(keyCacheBonus, val, 3600);  
   updateTotalPos()
   updateClass()
})

$(".bonuspopwrap input").click(function() {
   var val = $(this).attr('value')
   $('.fo4playerbonuspopcheck b').text(val);
   $(this).closest('.focheckbox').addClass('active');
   $(".fo4playerbonuspopcheck").removeClass("active");
   $("#bonuslist").css('max-height', '0px')
   setCache(keyCacheBonus, val, 3600);  
   updateTotalPos()
   updateClass()
})

$(".fo4playerlevelpopcheck").click(function() {
    let box = $("#levellist");
    box.css('max-height', box.css('max-height') === '1000px' ? '0' : '1000px');
    $(this).toggleClass("active");
})
$(".fo4playerbonuspopcheck").click(function() {
    let box = $("#bonuslist");
    box.css('max-height', box.css('max-height') === '1000px' ? '0' : '1000px');
    $(this).toggleClass("active");
})
$(document).click(function(e) {
    if (!$(e.target).closest('.levelpopwrap').length) {
        let box = $("#levellist");
        box.css('max-height','0');
        $('.fo4playerlevelpopcheck').removeClass("active");
    }
    if (!$(e.target).closest('.bonuspopwrap').length) {
        let box = $("#bonuslist");
        box.css('max-height','0');
        $('.fo4playerbonuspopcheck').removeClass("active");
    }
}); 

function getTeamBy(team = '3-4-3') {
    var list = listTeam()
    for(var i = 0; i < list.length; i++) {
        if(list[i].name == team) {
            return list[i].data;
        }
    }
    return ''
}

function listPos() {
    return [
        ['fw', 'ss', 'cf', 'rf', 'lf', 'lw', 'rw', 'st', 'ls', 'rs'],
        ['mf', 'cam', 'rm', 'lm', 'cdm', 'rdm', 'ldm', 'cm', 'rcm', 'lcm'],
        ['df', 'cb', 'rcb', 'lcb', 'sw', 'rb', 'lb', 'rwb', 'lwb'],
        ['gk']
    ];
}

function listTeam() {
    return [
        {
            name:'3-4-3',
            data:['GK', 'LCB', 'CB', 'RCB', 'LM','LCM', 'RCM', 'RM', 'LF', 'ST', 'RF']
        },
        {
            name:'3-4-1-2',
            data:['GK', 'LCB', 'CB', 'RCB', 'LM','LCM', 'RCM', 'RM', 'CAM', 'LS', 'RS']
        },
        {
            name:'3-2-3-2',
            data:['GK', 'LCB', 'CB', 'RCB', 'LDM','RDM', 'LM', 'CM', 'RM', 'LS', 'RS']
        },
        {
            name:'3-2-2-1-2',
            data:['GK', 'LCB', 'CB', 'RCB', 'LDM','RDM', 'LM', 'RM', 'CAM', 'LS', 'RS']
        },
        {
            name:'3-1-2-1-3',
            data:['GK', 'LCB', 'CB', 'RCB', 'CDM','LM', 'RM', 'CAM', 'LW', 'ST', 'RW']
        },
        {
            name:'3-1-4-2',
            data:['GK', 'LCB', 'CB', 'RCB', 'CDM','LM', 'LCM', 'RCM', 'RM', 'LS', 'RS']
        },
        {
            name:'4-5-1',
            data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'LM', 'LCM', 'CM', 'RCM', 'RM', 'ST']
        },
        {
            name:'4-4-1-1',
            data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'LM', 'LCM', 'RCM', 'RM', 'CAM', 'ST']
        },
        {
            name:'4-3-3',
            data:['GK', 'LB', 'LCB', 'RCB', 'RB',  'LCM', 'CM', 'RCM', 'LW', 'ST', 'RW']
        },
        {
            name:'4-3-2-1',
            data:['GK', 'LB', 'LCB', 'RCB', 'RB',  'LM', 'CM', 'RM', 'LF', 'RF', 'ST']
        },
        {
            name:'4-3-1-2',
            data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'LCM', 'CM', 'RCM', 'CAM', 'LS', 'RS']
        },
        {
            name:'4-2-4',
            data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'LCM', 'RCM', 'LW', 'LS', 'RS', 'RW']
        },
        {
            name:'4-2-3-1',
            data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'LDM', 'RDM', 'LM', 'CAM', 'RM', 'ST']
        },
        {
            name:'4-2-2-2',
            data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'LDM', 'RDM', 'LAM', 'RAM', 'LS', 'RS']
        },
        {
            name:'4-2-2-2-A',
            data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'LDM', 'RDM', 'LM', 'RM', 'LS', 'RS']
        },
        {
            name:'4-2-2-1-1',
            data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'LDM', 'RDM', 'LM', 'RM', 'CAM', 'ST']
        },
        {
            name:'4-2-1-3',
            data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'LDM', 'RDM', 'CM', 'LW', 'ST', 'RW']
        },
        {
            name:'4-2-1-3-A',
            data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'LCM', 'RCM', 'CAM', 'LW', 'ST', 'RW']
        },
        {
            name:'4-1-4-1',
            data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'CDM', 'LM', 'LCM', 'RCM', 'RM', 'ST']
        },
        {
            name:'4-1-3-2',
            data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'CDM', 'LM', 'CM', 'RM', 'LS', 'RS']
        },
        {
            name:'4-1-2-3',
            data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'CDM', 'LCM', 'RCM', 'LW', 'ST', 'RW']
        },
        {
            name:'4-1-2-1-2',
            data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'CDM', 'LM', 'RM', 'CAM', 'LS', 'RS']
        },
        {
            name:'4-1-2-1-2-C',
            data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'CDM', 'LCM', 'RCM', 'CAM', 'LS', 'RS']
        },
        {
            name:'5-4-1',
            data:['GK', 'LWB', 'LCB', 'CB', 'RCB', 'RWB', 'LM', 'LCM', 'RCM', 'RM', 'ST']
        },
        {
            name:'4-4-2',
            data:['GK', 'LB', 'LCB', 'RCB', 'RB', 'LM', 'LCM', 'RCM', 'RM', 'LS', 'RS']
        },
        {
            name:'5-3-2',
            data:['GK', 'LWB', 'LCB', 'CB', 'RCB', 'RWB', 'LCM', 'CM', 'RCM', 'LS', 'RS']
        },
        {
            name:'5-2-3',
            data:['GK', 'LWB', 'LCB', 'CB', 'RCB', 'RWB', 'LCM', 'RCM', 'LW', 'ST', 'RW']
        },
        {
            name:'5-2-1-2',
            data:['GK', 'LWB', 'LCB', 'CB', 'RCB', 'RWB', 'LCM', 'RCM', 'CAM', 'LS', 'RS']
        },
        {
            name:'5-1-2-1-1',
            data:['GK', 'LWB', 'LCB', 'CB', 'RCB', 'RWB', 'CDM', 'LM', 'RM', 'CAM', 'ST']
        },
    ];
}
function updateDataCache(person_id, level) {
    var dataPerson = getCache(keyCache);
    if(dataPerson) {
        data = JSON.parse(dataPerson);
        for (let i = 0; i < 18; i++) {
            if(data[i].person.person_id == person_id) {
                data[i].level = level;
            }
        }
        setCache(keyCache, JSON.stringify(data), 3600);
    }
}

function addDataPerson(person, cardId, is_delete = false) {
    var dataPerson = getCache(keyCache);
    let data = [];

    // Khởi tạo nếu chưa có cache
    if (!dataPerson) {
        for (let i = 0; i < 18; i++) {
            data[i] = { person: "", level: 1, positions:positions };
        }
    } else {
        data = JSON.parse(dataPerson);
    }

    // Đảm bảo phần tử tồn tại
    if (!data[cardId]) {
        data[cardId] = { person: "", level: 1 };
    }

    // Xử lý logic
    if (is_delete) {
        data[cardId].person = "";
        data[cardId].level = 1;
    } else {
        if(person) {
            data[cardId].person = person;
        }
    }

    // Save
    setCache(keyCache, JSON.stringify(data), 3600);
}

function loadData() {
    var dataPerson = getCache(keyCache);
    var pos = getCache(keyCachePos);
    var lvCache = getCache(keyCacheLevel) ?? 1;
    var bonusCache = getCache(keyCacheBonus) ?? 0;
    $('.fo4playerlevelpopcheck b').text(lvCache);
    $('.fo4playerbonuspopcheck b').text(bonusCache);
    if(pos) {
        positions = JSON.parse(pos);
        $("#team").attr('form', positions.pos)
        $(".popformationcheck b").text(positions.pos)
        var team = getTeamBy(positions.pos)
        positions = positions.data
        var index = 0;
        $(".show-list-person li").each(function() {
            var pos_name = team[index];
            $(this).find('.fom-pos .name').text(pos_name)
            index ++
        })
        $('.focheckbox').removeClass('active');
        $(this).closest('.focheckbox').addClass('active');
        $("#formationslist").css('max-height', '0px')
    }

    if(dataPerson) {
        data = JSON.parse(dataPerson);
        for(var i = 0; i < data.length; i++) {
            if(data[i].person) {
                var level = data[i].level ?? 1
                genData(data[i].person, i, level) 
            } else {
                deletePerson(i) 
            }
        }
    }
}
loadData()
   async function genData(person, cardId, level = 1) {
        var tournament = person.tournament
        var country = person.country
        var position = person.position
        var pos_all = JSON.parse(person.pos_all)
        var position_users = JSON.parse(person.positions)
        var valueP = 0
        var group = ''
        var total_positions = {
            df:0,
            fw:0,
            mf:0,
        }
        var textP = ''
        if(cardId <= 11) {
            var posVal = getPosBy(pos_all, cardId)
            if(posVal) {
                valueP = posVal.value + 3
                group = posVal.group
                var total_positions =  {
                    df:group == 'df' ? valueP : 0,
                    fw:group == 'fw' ? valueP : 0,
                    mf:group == 'mf' ? valueP : 0,
                }
                textP = positions[cardId-1].toUpperCase()
            }
        } else {
            if(position_users.length > 0) {
                const slug = position_users?.[0]?.slug;

                textP = slug?.toUpperCase() || "";

                valueP = slug
                ? Number(position?.[slug] || 0) + 3
                : '';

                if(valueP == 3) {
                    valueP = ''
                }
            } else {
                const slug = position_users?.slug;

                textP = slug?.toUpperCase() || "";

                valueP = slug
                ? Number(position?.[slug] || 0) + 3
                : '';
            }
            if(valueP == 3) {
                valueP = ''
            }
        }

        var stats = person.stats
        var button = `
            <div class="fom-change justify-content-between">
                <button type="button" class="btn btn-sm btn-outline-info" onclick="changePerson(`+cardId+`, `+person.person_id+`)"><i class="fa fa-exchange-alt"></i></button> 
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="deletePerson(`+cardId+`)"><i class="fa fa-times"></i></button>
            </div>
        `
        if(cardId  <= 11) {
            button = `
            <div class="fom-change">
                <div class="fom-change-left"><button type="button" class="btn btn-sm btn-warning" onclick="changePerson(`+cardId+`, `+person.person_id+`)"><i class="fa fa-cog"></i></button></div>
                <div class="fom-change-right"><button type="button" class="btn btn-sm btn-danger btn-delete" onclick="deletePerson(`+cardId+`)"><i class="fa fa-times"></i></button></div>
            </div>
            `
        }
        button = `
        <div class="cardplayerval panel panel-right">
            <p><a class="btnfo viewprofile" href="/players/`+person.slug+`-mua-`+tournament.slug+`" target="_blank" title="View Profile `+person.short_name+`"></a></p>
            <p><a class="btnfo btnfo-add-replace player-replace" title="+Change FO4 Player `+person.short_name+`" onclick="changePerson(`+cardId+`, `+person.person_id+`)"></a></p>
        </div>
        <div class="cardplayerval panel panel-left"><p class="btnfo player-remove" title="- Remove `+person.short_name+`" onclick="deletePerson(`+cardId+`)"></p></div>`;

        var html = ` 
        <article class="player-thumb box-detail-person focard box-person-`+person.person_id+` cl-`+person.class_id+`"  data-fw="`+total_positions.fw+`" data-lv="`+person.lv+`"  data-ovr="`+person.ovr+`" data-card="https://cdn.fcoplayers.com/assets/images/tournaments/`+person.class_id+`.png?v=1" data-class-id="`+person.class_id+`"  data-class-name="`+tournament.name+`" data-club='${person.clb_infos}' data-toc-do="`+stats.toc_do+`" data-sut="`+stats.sut+`" data-chuyen="`+stats.chuyen_bong+`" data-re-bong="`+stats.re_bong+`" data-phong-thu="`+stats.phong_thu+`" data-the-chat="`+stats.the_chat+`"  data-mf="`+total_positions.mf+`"  data-pos="`+textP+`" data-df="`+total_positions.df+`" data-id="`+person.person_id+`" data-pay="`+person.pay+`" data-height="`+person.height+`" data-name="`+person.short_name+`" data-person-name="`+person.person_name+`" data-c-id="`+person.nation_id+`" data-box-id="`+cardId+`">
            <img src="https://cdn.fcoplayers.com`+tournament.card+`" class="card-bg"> 
            <img src="https://cdn.fcoplayers.com/assets/images/persons/`+person.image_url+`" class="p-thumb"> 
            <div class="fom-pos">
                <div class="val fo-numb h5 mb-0" data-base="`+valueP+`">`+valueP+`</div>
                <div class="name">`+textP+`</div>
                <img src="https://cdn.fcoplayers.com/assets/images/country/`+person.nation_id+`.png" class="img-fluid">
            </div>
            <img src="`+tournament.card_big+`" class="img-fluid position-absolute icon hidden"> 
            <div class="dropdown form-level fo-level lv-`+level+`">
                <a href="javascript:void(0)" class="text-white text-center d-block box-item">
                    <img class="cardplayerval badgedgrade grade`+level+`" src="/assets/images/blank30x24.png?v=1" data-lv="`+level+`">
                </a> 
            </div>
            <div class="fom-pay">
                <div class="fom-name"><img src="https://cdn.fcoplayers.com/assets/images/tournaments/`+person.class_id+`.png?v=1">
                    `+person.short_name+`
                </div>
                <div class="icon-pay position-relative d-flex justify-content-center align-items-center">
                    <img src="/assets/images/ico_pay.png"> 
                    <div class="position-absolute">`+person.pay+`</div>
                </div>
            </div>
            <!----> 
                `+button+`
            </article>
        `
        $(".card-"+cardId).html(html)
        addDataPerson(person, cardId)
    }

function setCache(key, data, ttl = 3600) { // ttl tính bằng giây
    const record = {
        value: data,
        expiry: Date.now() + ttl * 1000
    };
    localStorage.setItem(key, JSON.stringify(record));
}

function getCache(key) {
    const item = localStorage.getItem(key);
    if (!item) return null;

    const record = JSON.parse(item);
    if (record.expiry && record.expiry < Date.now()) {
        localStorage.removeItem(key);
        return null; // hết hạn
    }
    return record.value;
}

function openModal() {
    document.getElementById("confirmModal").classList.add("active");
  }

  function closeModal() {
    document.getElementById("confirmModal").classList.remove("active");
  }

  function confirmAction() {
    localStorage.setItem(keyCache, '');
    localStorage.setItem(keyCachePos, '');
    localStorage.setItem(keyCacheLevel, '');
    localStorage.setItem(keyCacheBonus, '');
    localStorage.setItem(keyCacheCLB, '');
    location.href = ''
  }


$(document).on('click', '.stat-box .detail', function () {
    var parent = $(this).closest('.stat-box')
    var name = $(parent).attr('data-name')
    var level = $(parent).attr('data-level')
    var persons = $(parent).attr('data-persons')
    var title = name
    if(level > 0) {
        title = title +' ' + level + ' Cấp'
    }
    var htmlPerson = ''; 
    var labelPerson = '';
    var totalPerson = 0
    if(persons) {
        persons = JSON.parse(persons)
        for(var i = 0; i < persons.length; i++) {
            htmlPerson += '<li>'+persons[i]+'</li>'
        }
        totalPerson = persons.length
        if(persons.length > 0) {
            labelPerson = 'Chi tiết cầu thủ (+'+persons.length+')';
        }
    }
    $('.section-title-person').html(labelPerson)
    $(".modal-overlay-team .player-list").html(htmlPerson)
    $(".modal-overlay-team h2").html(title)
    var htmlIndex = ''
    $(parent).find(".line-b").each(function() {
        var lable = $(this).attr('data-label')
        var value = $(this).attr('data-value')
        if(value) {
            htmlIndex += ' <li>'+lable+': <span>+'+value+'</span></li>'
        }
    })
    $('.list-index').html(htmlIndex)
    $('.modal-overlay-team').removeClass('hidden')
});
// Click ra ngoài modal (overlay) thì đóng
$(document).on('click', '.modal-overlay-team', function () {
    $(this).addClass('hidden')
})

// Click bên trong modal-content thì không đóng
$(document).on('click', '.modal-content', function (e) {
    e.stopPropagation()
})

// Nút close vẫn hoạt động
$(".close-btn").click(function() {
    $('.modal-overlay-team').addClass('hidden')
})

</script>