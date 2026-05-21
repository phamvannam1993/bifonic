<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view('includes/head')?>
<body>
<!-- Header -->
<link rel="stylesheet" href="/assets/css/detail_content.css?v=<?=time()?>">
<?php $this->load->view('includes/header')?>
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
                                <h1 class="title" itemprop="name">
                                  <?= $title ?>
                                </h1>
                            </div>
                            <div class="post-meta">
                              <span class="post-date"><time datetime="<?= date('Y-m-d', strtotime($author['created_at'])) ?>"><?= replace_date($author['created_at'])  ?></time></span>
                            </div>
                        
                            <div class="article-box" itemprop="description">
                                <?= $author['content'] ?>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
</body>
<?php $this->load->view("includes/footer"); ?>
</html>
