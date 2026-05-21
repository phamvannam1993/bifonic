<!doctype html>
<html lang="vi" class="pink-theme">
<?php $this->load->view("includes/header"); ?>
<link rel="stylesheet" href="/assets/css/detail_blog.css">

<body>
    <div id="fb-root"></div>
    <div class="wrapper home-page">
        <?php $this->load->view("includes/menu"); ?>
        <div class="blog_content">
            <div class="main_content_blog">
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
                                <?php if (isset($breadcrumb_parent)) { ?>
                                    <a class="this_breadcrumb" href="/<?= $breadcrumb_parent['slug'] ?>">
                                        <span class="_1Pu8x"><?= $breadcrumb_parent['name'] ?> > &nbsp;</span>
                                    </a>
                                <?php } ?>
                                <a class="this_breadcrumb" href="/<?= $breadcrumb['slug'] ?>">
                                    <span class="_1Pu8x">&nbsp;<?= $breadcrumb['name'] ?> ></span>
                                </a>
                                <p class="this_breadcrumb">
                                    <span class="_1Pu8x">&nbsp;<?=$blog['title'] ?></span>
                                </p>
                                <div class="breadcrumb_after"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="databox">
                <h1 class="title_h1"><?= $blog['title'] ?></h1>
                <div class="box_data_blog">
                    <div class="left_blog">
                        <div class="box_author">
                            <div class="box_date">
                                <p style="margin: 0 !important;" class="date_blog"><?= replace_date($blog['updated_at']) ?></p>
                            </div>
                            -
                            <a href="/author/duong-tu-chi.html" class="text_author"> Dương Tú Chi</a>
                        </div>
                    </div>
                </div>
                <div class="sapo">
                    <?= $blog['sapo'] ?>
                </div>
                <div class="right_detail">
                    <div class="mucluc_blog" id="mucluc_blog">
                        <div class="box_title_ml">
                            <p class="title_mucluc" id="title_mucluc"><img class="img_ml" src="/assets/images/mucluc.png" alt="mục lục"> Mục lục</p>
                            <img src="/assets/images/arrow.svg" class="img_show_ml" alt="mục lục">
                        </div>
                        <ul class="list_mucluc" id="list_mucluc">

                        </ul>
                    </div>
                </div>
                <div class="left_detail">
                    <div class="content_blog content_blogs" id="content_blog">
                        <?= $blog['content'] ?>
                    </div>
                </div>
                <?php if ($blog['tag'] != '') { ?>
                    <div class="box_tag">
                        <p class="title_tag"><img src="/images/icon-chu-de.svg" alt="Chủ đề"> Chủ đề:</p>
                        <?php $tag = explode(',', $blog['tag']);
                        foreach ($tag as $key_tag => $val) {
                            $this_tag = tag(['id' => $val]);
                            echo '<a href="/chu-de/' . $this_tag[0]['alias'] . '.html" class="this_tag">' . $this_tag[0]['name'] . '</a>';
                        } ?>
                    </div>
                <?php } ?>
            </div>
            <?php if ($blog_same != null) { ?>
                <div class="blog_same">
                    <div class="title_same">CÓ THỂ BẠN QUAN TÂM</div>
                    <div class="list_blog_same">
                        <?php
                        foreach ($blog_same as $val) { ?>
                            <div class="this_handbook ">
                                <a class="img_item" href="/<?= $val['alias'] ?>">
                                    <img class="img_blog_same" src="/<?= $val['image'] ?>" alt="<?= $val['title'] ?>">
                                </a>
                                <div class="data_handbook">
                                    <a class="title_handbook" href="/<?= $val['alias'] ?>">
                                        <?= $val['title'] ?>
                                    </a>
                                    <p class="date_post">
                                        <a class="name_cate" href="/<?= $blog['alias_cate'] ?>">
                                            <?= $blog['name_cate'] ?>
                                        </a>
                                        <span>
                                            <?= date('d-m-Y', $val['created_at']) ?>
                                            <span>
                                    </p>
                                    <div class="this_des_handbook">
                                        <?= $val['sapo'] ?>
                                    </div>
                                </div>

                            </div>
                        <?php
                        } ?>
                    </div>
                </div>
            <?php } ?>
        </div>
        <script src="/assets/js/jquery-3.3.1.min.js"></script>
        <script src="/assets/js/jquery.toc.min.js"></script>
        <script src="/assets/js/detail_blog.js"></script>
    </div>
    <!--- end content --->
    <button onclick="topFunction()" id="btnToTop" title="Lên đầu trang">↑</button>
    <?php $this->load->view("includes/footer"); ?>
    <script>
        // $(".btnGenerator").trigger("click");
    </script>
</body>

</html>