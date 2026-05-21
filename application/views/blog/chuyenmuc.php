<!doctype html>
<html lang="vi" class="pink-theme">
<?php $this->load->view("includes/header"); ?>
<link rel="stylesheet" href="/assets/css/chuyenmuc_blog.css">

<body>
    <div id="fb-root"></div>
    <div class="wrapper home-page">
        <?php $this->load->view("includes/menu"); ?>
        <h1 style="display: none;"><?= $title ?></h1>
        <div class="main_cate container " >
            <div class="body_width body_cate">
                <div class="breadcrumb">
                    <div class="breadcrumb_cate">
                        <div class="breadcrumb_home">
                            <a href="/" class="this_breadcrumb">
                                <svg class="sc-cJSrbW kFhJXo" xmlns="http://www.w3.org/2000/svg" width="17.1" height="16" viewBox="0 0 17.067 16">
                                    <path fill="rgb(247, 141, 3)" d="M8.533 0l8.533 8.533h-2.133V16h-4.266v-5.333H6.4V16H2.133V8.533H0z"></path>
                                </svg>
                            </a>
                            <div class="breadcrumb_after breadcrumb_after_home"></div>
                        </div>
                        <div class="breadcrumb_page">
                            <div class="_4q7jo">
                                <a href="#" class="this_breadcrumb"><span class="_1Pu8x">Chủ đề: <?= $name_page ?></span></a>
                                <div class="breadcrumb_after"></div>
                            </div>
                        </div>
                    </div> 
                </div>
                <div class=" medium-container">
                    <div class="block block-main block-category">
                        <div class="category_grid">
                            <?php foreach ($blogs as $key => $val) { ?>
                                <div class="card-horizontal">
                                    <a href="/<?= $val['alias'] ?>" class="card-horizontal__image thumb thumb-56 hover-image">
                                        <img src="/<?= $val['image'] ?>" alt="<?= $val['title'] ?>">
                                    </a>
                                    <div class="card-horizontal__content">
                                        <h3><a class="title" href="/<?= $val['alias'] ?>"><?= $val['title'] ?></a></h3>
                                        <div class="description"><?= $val['sapo'] ?></div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                        <?php if(count($blogs) == 12){ ?><div class="box_load"><p>Xem thêm ></p></div><?php } ?>
                    </div>
                </div>
            </div>
            <?php if (isset($content_cate) && $content_cate != null) { ?>
                <div class="block-intro block-item">
                    <div class="body_width">
                        <div class="home-content">
                            <div class="home-content-title">
                                <p><?= $meta_title ?></p>
                            </div>
                            <div class="home-content-intro single-content">
                                <?= $content_cate ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
        <input id="chuyen_muc" value="<?= isset($chuyenmuc) ? $chuyenmuc : '' ?>" hidden>
        <input id="name_page" value="cate" hidden>
        <script src="/assets/js/jquery-3.3.1.min.js"></script>
    </div>
    <!--- end content --->
    <button onclick="topFunction()" id="btnToTop" title="Lên đầu trang">↑</button>
    <?php $this->load->view("includes/footer"); ?>
    <script>
        // $(".btnGenerator").trigger("click");
    </script>
    <script src="/assets/js/chuyenmuc_blog.js"></script>
</body>

</html>