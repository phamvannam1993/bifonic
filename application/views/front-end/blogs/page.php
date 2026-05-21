<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view('includes/head')?>
<body>
<!-- Header -->
<link rel="stylesheet" href="/assets/css/detail_content.css?v=<?=time()?>">
<?php $this->load->view('includes/header')?>
<div class="mobaloops-container">
<main id="main-content">
<!-- Breadcrumb -->
    <div id="app">
        <div id="the-layout" class="layout-fo4db-compare hasquery bg-layout">
            <div class="mainwidth main-container">
                <div id="mainlayout" class="row">
                    <div class="col">
                        <article class="card" style="margin-top: 100px;">
                            <div class="hero">
                                <!-- Thay src bằng đường dẫn của bạn -->
                                <img src="/assets/images/bg_content.jpg?v=<?=time()?>" alt="hero image">
                            </div>

                            <div class="content">
                                <h1 class="title" itemprop="headline">
                                  <?= $pages['meta_title'] ?>
                                </h1>
                             
                            </div>
                            <div class="post-meta">
                              <time class="post-date" datetime="<?= date('Y-m-d', strtotime($pages['updated_at'])) ?>" itemprop="datePublished"><?= replace_date($pages['updated_at'])  ?></time>
                            </div>
                        
                            <div class="article-box" itemprop="articleBody">
                                <?= $pages['content'] ?>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
</div>
</body>
<?php $this->load->view("includes/footer"); ?>
</html>
