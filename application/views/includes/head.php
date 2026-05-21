<head
    <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-NVSGR9KM');</script>
<!-- End Google Tag Manager -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= (isset($title) && $title != '') ? $title : '' ?></title>
    <meta name="description" content="<?= (isset($description) && $description != '') ? $description : '' ?>">
    <meta name="csrf-token" content="VyBllmNgYXG10yJYpUvF6E2gPjUfaN0Rf2tWEJcX">
    <meta property="og:title" content="<?= (isset($title) && $title != '') ? $title : '' ?>">
    <meta property="og:description" content="<?= (isset($description) && $description != '') ? $description : '' ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="FCO Player">
    <link rel="icon" type="image/x-icon" href="/assets/images/favicon.png?v=<?=time()?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Georgian:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta property="og:image:secure_url" content="<?= (isset($meta_image) ? $meta_image.'?=v'.time() :  base_url('assets/images/fcoplayers-trang-chu.jpg?=v'.time())) ?>">
    <meta property="og:image" content="<?= (isset($meta_image) ? $meta_image.'?=v'.time() :  base_url('assets/images/fcoplayers-trang-chu.jpg?=v'.time())) ?>">
<?php 
    // Kiểm tra xem URL hiện tại có chứa chữ "author" hay không
    $is_author_page = (strpos($_SERVER['REQUEST_URI'], 'author') !== false);

    if ($is_author_page) { ?>
        <meta name="robots" content="noindex, nofollow" />
    <?php } elseif (isset($index) && $index == 1) { ?>
        <meta name="robots" content="index,follow">
    <?php } else { ?>
        <meta name="robots" content="noodp,noindex,nofollow" />
    <?php } ?>
    <link rel="canonical" href="<?php echo htmlspecialchars((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'], ENT_QUOTES, 'UTF-8'); ?>" />
    <?= isset($schema) ? $schema : '' ?>
    <link href="https://fonts.googleapis.com/css?family=Roboto+Condensed:300,400,500,700|Roboto:300,400,500,700" rel="stylesheet">
    <script src="/assets/js/jquery-3.3.1.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&family=Noto+Sans+Georgian:wght@100..900&display=swap" rel="stylesheet">
</head>