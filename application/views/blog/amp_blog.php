<!DOCTYPE html>
<html lang="vi" amp i-amphtml-layout i-amphtml-no-boilerplate transformed="self;v=1">

<head>
    <meta charset="UTF-8">
    <script async src="https://cdn.ampproject.org/v0.js"></script>
    <script async custom-element="amp-sidebar" src="https://cdn.ampproject.org/v0/amp-sidebar-0.1.js"></script>
    <script async custom-element="amp-fit-text" src="https://cdn.ampproject.org/v0/amp-fit-text-0.1.js"></script>
    <script async custom-element="amp-analytics" src="https://cdn.ampproject.org/v0/amp-analytics-0.1.js"></script>
    <script async custom-element="amp-form" src="https://cdn.ampproject.org/v0/amp-form-0.1.js"></script>
    <script async custom-element="amp-accordion" src="https://cdn.ampproject.org/v0/amp-accordion-0.1.js"></script>
    <script async custom-element="amp-video" src="https://cdn.ampproject.org/v0/amp-video-0.1.js"></script>
    <script async custom-element="amp-audio" src="https://cdn.ampproject.org/v0/amp-audio-0.1.js"></script>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <?php if (isset($index) && $index == 1) { ?>
        <meta name="robots" content="index,follow">
    <?php } else { ?>
        <meta name="robots" content="noindex,nofollow">
    <?php } ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Mobifonts.org" />
    <?php $title = str_replace('"', "'", $title);
    $description = str_replace('"', "'", $description); ?>
    <title><?= (isset($title)) ? $title : "" ?></title>
    <meta name="keywords" content="<?= (isset($meta_key)) ? $meta_key : "" ?>" />
    <meta name="description" content="<?= (isset($description)) ? $description : "" ?>" />
    <meta property="og:url" content="<?= (isset($canonical)) ? $canonical :  base_url() ?>">
    <meta property="og:title" content="<?= (isset($title)) ? $title : "" ?>" />
    <meta property="og:description" content="<?= (isset($description)) ? $description : "" ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:locale" content="vi_VN" />
    <meta property="og:image:secure_url" content="<?= (isset($meta_img) ? $meta_img : 'assets/images/logo.png') ?>" />
    <meta property="og:image" content="<?= (isset($meta_img) ? $meta_img : 'assets/images/logo.png') ?>" />
    <meta name="twitter:card" content="summary" />
    <meta name="twitter:description" content="<?= (isset($description)) ? $description : "" ?>" />
    <meta name="twitter:title" content="<?= (isset($title)) ? $title : "" ?>" />
    <link href="/assets/images/favicon.png" rel="shortcut icon" type="image/x-icon" />
    <link rel="canonical" href="<?= (isset($canonical)) ? $canonical : base_url() ?>" />
    <link rel="amphtml" href="<?= (isset($canonical_amp)) ? $canonical_amp : base_url() ?>" />
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap">
    <style amp-boilerplate>
        body {
            -webkit-animation: -amp-start 8s steps(1, end) 0s 1 normal both;
            -moz-animation: -amp-start 8s steps(1, end) 0s 1 normal both;
            -ms-animation: -amp-start 8s steps(1, end) 0s 1 normal both;
            animation: -amp-start 8s steps(1, end) 0s 1 normal both
        }

        @-webkit-keyframes -amp-start {
            from {
                visibility: hidden
            }

            to {
                visibility: visible
            }
        }

        @-moz-keyframes -amp-start {
            from {
                visibility: hidden
            }

            to {
                visibility: visible
            }
        }

        @-ms-keyframes -amp-start {
            from {
                visibility: hidden
            }

            to {
                visibility: visible
            }
        }

        @-o-keyframes -amp-start {
            from {
                visibility: hidden
            }

            to {
                visibility: visible
            }
        }

        @keyframes -amp-start {
            from {
                visibility: hidden
            }

            to {
                visibility: visible
            }
        }
    </style><noscript>
        <style amp-boilerplate>
            body {
                -webkit-animation: none;
                -moz-animation: none;
                -ms-animation: none;
                animation: none
            }
        </style>
    </noscript>
    <style amp-runtime i-amphtml-version="012308112021001">
    </style>
    <style amp-custom>
      html{font-family: sans-serif}.container{max-width:600px;margin:auto;}.navbar{display:none}.badge{border:1px solid #000}.table{border-collapse:collapse}.table td,.table th{background-color:#fff}.table-bordered td,.table-bordered th{border:1px solid #dee2e6}.table-dark{color:inherit}.table-dark tbody+tbody,.table-dark td,.table-dark th,.table-dark thead th{border-color:#dee2e6}.table.thead-dark th{color:inherit;border-color:#dee2e6}.container_widget_about{padding:20px 70px 0 70px}.breadcrumb{display:flex;margin-bottom:15px;padding:0;background:unset}.breadcrumb_cate{display:flex;align-items:center;margin-right:15px}.breadcrumb_home{display:flex;align-items:center;height:36px;position:relative;padding:0 20px;transition:.3s ease;background-color:#a9a9a9}.this_breadcrumb{color:#161616;font-size:13px;font-weight:600;font-stretch:normal;font-style:normal;letter-spacing:normal;text-align:left}.breadcrumb_home a{color:#f2761c}.breadcrumb_page{background-color:#d5d5d5}._4q7jo{display:flex;align-items:center;height:36px;position:relative;padding:0 20px;transition:.3s ease}.breadcrumb_page .this_breadcrumb{color:#161616}.breadcrumb_after,.breadcrumb_after:after{position:absolute;transition:.3s ease}.breadcrumb_after{height:36px;width:2px;right:-1px;top:0}.breadcrumb_after.breadcrumb_after_home:before{border-left-color:#a9a9a9}.breadcrumb_after:before{content:"";position:absolute;top:-1px;width:10px;height:1px;z-index:3;right:-9px;border-left:10px solid #d5d5d5;border-top:18px solid #fff0;border-bottom:18px solid #fff0;transition:.3s ease}.breadcrumb_after:after{content:"";top:0;width:12px;height:1px;z-index:2;right:-10px;border-top:18px solid #fff0;border-bottom:18px solid #fff0}.left_detail{display:inline-block}.right_detail{margin-bottom:10px;background:#FBFDFF;box-shadow:0 0 20px rgb(19 23 54 / .1);border-radius:8px;margin-top:10px}h3,.content_blog h3 span{font-size:23px;line-height:32px;font-weight:600;margin-bottom:12px;color:#000;text-align:left}h4,.content_blog h4 span,.content_blog h4 p{font-size:18px;line-height:30px;font-weight:500;margin-bottom:12px;color:#000;text-align:left}h5,h6,h5 span,h6 span,h5 p,h6 p{font-weight:500;color:#000;text-align:left}.title_h1{line-height:1.3;color:#000;font-size:27px;font-weight:700;margin:0}.box_author amp-img{width:20px}.box_author{display:flex;align-items:center;gap:8px;margin-bottom:5px}.text_author{font-weight:700;font-size:17px;color:#009cff}.date_blog{font-weight:400;font-size:13px;line-height:24px;color:#808EA1;margin-bottom:0;margin-top:4px}.blog_content{flex-direction:column;display:flex;max-width:600px;margin:auto;padding-top:20px}.content_blog p,.content_blog span{margin-bottom:10px;font-size:17px;line-height:1.5;text-align:justify;white-space:unset;color:#000}.content_blog a p,.content_blog a span{font-weight:700;color:unset}.content_blog ul{padding:0;padding-left:30px;list-style:disc}figcaption{font-size:16px;text-align:center;font-style:italic;background:#ccc;line-height:28px}.content_blog{font-size:17px;font-weight:400;line-height:20px}.mucluc_blog{background:#ebebeb;padding:10px 15px}.box_title_ml{display:flex;align-items:center;justify-content:space-between}.img_show_ml{margin-left:10px;rotate:90deg}.img_ml{width:16px;margin-right:5px;margin-top:-1px}.title_mucluc{margin-bottom:0;font-weight:700;font-size:16px;line-height:24px;text-transform:capitalize;color:#131736;text-align:center;display:flex;align-items:center}.list_mucluc li{padding:3px 0}.list_mucluc{margin-bottom:8px;padding:0}.list_mucluc ul{list-style:none;padding:0}.list_mucluc a{font-size:15px;line-height:24px;text-align:center;color:#131736}li .toc-ul{padding-left:15px}.toc-link-1{font-weight:600}.content_blog h2,.content_blog h2 span{font-weight:700 ;font-size:25px;line-height:32px;color:#000;text-align:left;margin:12px 0}figure{margin:auto;width:100%;margin-bottom:10pt}.content_blog div{margin:10pt 0}.content_blog amp-img{width:100%;height:auto}a.H3abc{padding-left:15px}a.H4abc{padding-left:25px}.content_blog ul li{line-height:1.5;white-space:unset;margin:0 0 10px 0;color:#000}.box_tag{margin:20px 0;display:flex;flex-wrap:wrap;gap:5px}.title_tag{line-height:1.5;display:flex;align-items:center;font-size:14px;color:#312e61;font-weight:600}.title_tag amp-img{width:20px;transform:rotate(90deg);margin-right:5px}.this_tag{width:fit-content;color:#000;font-size:12px;font-weight:500;border:1px #ddd solid;border-radius:30px;padding:6px 12px;line-height:unset}.sapo p,.sapo span{margin-bottom:10px;font-size:17px;line-height:1.5;text-align:justify;color:#000}.sapo a{color:#009cff;font-weight:700}.sapo a p,.sapo a span{font-weight:700;color:unset}.sapo a:hover{color:#ff9800;font-weight:700}.content_blog a{color:#009cff;font-weight:700}.content_blog a:hover{color:#ff9800;font-weight:700}table,th,td{border:1px solid #000}td,th{position:relative;padding:10px;vertical-align:middle}table{width:100%;text-align:center;border-collapse:collapse}.content_blog table p,.content_blog table span{margin-bottom:0;font-size:17px;line-height:1.5}.content_blog table th p{text-align:center;font-weight:700}.databox{margin-top:10px;border:1px solid #626575;border-radius:4px;padding:16px}.list_blog_same{display:flex;gap:25px;flex-direction:column}.blog_same{padding-bottom:40px;margin-top:30px}.img_blog_same{height:auto;width:100%}.this_handbook{display:flex;width:100%}.img_item{float:left;width:250px;min-height:150px}.img_blog_same{height:auto;width:100%}.data_handbook{width:calc(100% - 270px);padding-left:20px}.title_handbook{font-weight:600;color:#fff;font-size:20px;line-height:24px;font-family:Montserrat,sans-serif}.title_handbook:hover{color:#ffc600}.this_des_handbook{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;color:#000;margin-bottom:10px;margin-top:0px}.this_des_handbook p{text-align:left;color:#fff;line-height:22px;margin-top:0px;font-size:14px;font-weight:normal}.this_des_handbook span{font-size:14px;font-weight:normal;color:#fff}.date_post span{margin-bottom:5px}.title_handbook{margin-bottom:5px}.data_handbook{width:calc(100% - 270px);padding-left:20px}.name_cate{position:relative;margin-right:8px;color:#ffc600;text-transform:uppercase;font-size:12px;font-weight:600;font-family:Montserrat,sans-serif}.name_cate::after{content:"";background-color:#868686;height:3px;width:3px;border-radius:50%;position:absolute;top:6px;right:-10px}.date_post span{font-weight:500;font-size:12px;line-height:12px;margin-left:5px;color:#868686;font-family:Montserrat,sans-serif}.date_post {width:unset;margin:unset;border-radius:unset;height:unset}.date_post{margin-bottom:10px;margin-top:10px}@media only screen and (max-width:1024px){.container_widget_about{padding:20px}.box_author{gap:12px;flex-wrap:wrap;margin-top:10px}.date_blog{font-size:14px;line-height:16px}.blog_content{margin-top:30px}.right_detail{width:100%;position:unset;float:unset;margin-bottom:20px}.left_detail{width:100%;margin:0}.blog_same{margin-top:0;padding-bottom:20px}.title_handbook{font-size:16px;line-height:24px;margin-bottom:8px}.this_des_handbook{font-size:14px;line-height:20px;margin-bottom:0}.this_des_handbook p,.this_des_handbook span{margin:0;line-height:unset}.date_post span{font-size:14px;line-height:16px;margin-bottom:8px}}@media only screen and (max-width:768px){.main_content_blog{display:flex;flex-direction:column;padding-top:0}.blog_content{margin-top:0;width:100%}}@media only screen and (max-width:540px){.main_content_blog{display:flex;flex-direction:column;padding-top:0;margin-top:10px;width:100%}.blog_content{width:fit-content;margin-top:0;padding-top:0;padding:0 10px}.container_widget_about{padding:0;padding-bottom:20px;width:auto}.left_blog{width:100%}.box_author amp-img{width:20px}.date_blog{margin-top:0}.mucluc_blog{padding:16px}.title_mucluc{font-size:15px;line-height:24px}.list_mucluc li{padding:6px}.list_blog_same{flex-direction:column;gap:0}.this_handbook{justify-content:space-between;padding:16px 0;border-bottom:1px solid #e6e8e9}.img_item{width:50%;min-height:auto}.data_handbook{width:calc(50% - 10px);padding-left:0}.data_handbook{width:calc(50% - 10px);padding-left:0}.this_des_handbook p,.this_des_handbook span{margin:0;font-size:12px;line-height:15px}.title_handbook{margin-bottom:0;font-size:13px;line-height:15px;display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:3;overflow:hidden}.this_handbook{justify-content:space-between;padding:16px 0;border-bottom:1px solid #e6e8e9}.name_cate{display:none}.date_post span{font-size:12px;margin:0}.date_post{font-size:14px;line-height:1.5;margin:0}.main_content{padding:0 10px}}section#footer .container{border-top:2px solid #fff0;border-image:linear-gradient(0.25turn,#ffffff,#ff0080,#fff0);border-image-slice:1}.menu-foot{text-align:center}.menu-foot a,.social-icons ul li a{margin:10px;font-size:16px;line-height:1.8rem;text-decoration:none;color:#001e6f;font-weight:600}.logo-ft amp-img{width:160px;height:auto;display:block;margin-bottom:20px}#footer p{color:#000;font-size:16px;font-weight:500}.social-icons ul{list-style:none;padding:0;display:flex;justify-content:center;align-items:center}.social-icons ul li i{font-size:24px}#footer .slogan-ft{color:#001e6f}.fw-bold{font-weight:700}.social-icons ul li a{width:32px;height:32px;display:flex;justify-content:center;align-items:center;margin:6px;background:rgb(128 128 128 / .2);border-radius:12px}.social-icons ul li a svg{width:16px;height:16px;fill:#000;fill-rule:evenodd}.box_social{position:fixed;bottom:145px;z-index:99;border:none;outline:none;cursor:pointer;border-radius:5px;font-size:20px}ul.list_social{list-style:unset;display:block;padding:0;border-radius:0 10px 10px 0;overflow:hidden}ul.list_social li{list-style:unset}ul.list_social amp-img{width:50px}@media only screen and (max-width:768px){ul.list_social amp-img{width:40px}}ul.list-inline{display:flex;flex-wrap:wrap;gap:8px;padding: 0;}.list-inline-item{display:inline-block}.list-inline-item a{width:181px;color:#000;background:#fff;text-decoration: none;}.btn{display:inline-block;font-weight:400;color:#212529;text-align:center;vertical-align:middle;cursor:pointer;-webkit-user-select:none;-moz-user-select:none;-ms-user-select:none;user-select:none;background-color:#fff0;border:1px solid #fff0;padding:.375rem .75rem;font-size:1rem;line-height:1.5;border-radius:.25rem;transition:color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out}.btn-group-sm>.btn,.btn-sm{padding:.25rem .5rem;font-size:.875rem;line-height:1.5;border-radius:.2rem}.rounded{border-radius:.25rem}.shadow{box-shadow:0 .5rem 1rem rgb(0 0 0 / .15)}.btn-sm{font-size:14px}.menu-nav{overflow-x:scroll;white-space:nowrap}.col-auto{-ms-flex:0 0 auto;flex:0 0 auto;width:auto;max-width:100%}ul.list-inline{flex-wrap:nowrap}.content_blog img {width: 100%;height: auto;}a{text-decoration: none;}
    </style>
</head>

<body>
    <amp-analytics type="gtag" data-credentials="include">
        <script type="application/json">
            {
                "vars": {
                    "gtag_id": "G-NQSQEX6YT0",
                    "config": {
                        "G-NQSQEX6YT0": {
                            "groups": "default"
                        }
                    }
                },
                "triggers": {
                    "trackPageview": {
                        "on": "visible",
                        "request": "pageview"
                    }
                }
            }
        </script>
    </amp-analytics>
    <main class="__className_6736be">
        <div>
        <div class="menu-top shadow desktop">
   <div class="container topnav">
      <a href="/" title="Kí Tự Đặc Biệt">
         <amp-img src="/assets/images/kituhay-logo.png?ver=2024" alt="logo kituhay" class="header-logo" width="188" height="41">
      </a>
   </div>
</div>
<div class="container text-center">
   <div class="row">
      <div class="col mobile">
      </div>   <nav class="col-auto pt-3 menu-nav">
         <ul class="list-inline">
            <?php foreach($categories as $ca) { if($ca['id'] != 8 && $ca['id'] !=2 && $ca['id'] != 7 && $ca['id'] !=21 && $ca['id'] !=22 && $ca['id'] != 9 && $ca['id'] != 4 && $ca['id'] != 18 && $ca['id'] != 23 && $ca['id'] != 24 && $ca['id'] != 19 && $ca['id'] != 20){ ?>
            <li class="list-inline-item">
               <a href="/<?= $ca["slug"];?>" title="<?= $ca["title_name"];?>" class="shadow btn btn-sm rounded  <?= isset($category->id) && $ca["id"] == $category->id ? 'active' : "";?>">
                  <?= $ca["name"];?>
                 <?= $ca["svg"];?>
               </a>
            </li>
            <?php } } ?>
         </ul>
      </nav>
   </div>
</div>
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
                                    <a href="/" class="this_breadcrumb"><span class="_1Pu8x">Trang chủ ></span></a>
                                    <?php if (isset($breadcrumb_parent)) { ?>
                                        <a class="this_breadcrumb" href="/<?= $breadcrumb_parent['slug'] ?>">
                                            <span class="_1Pu8x"><?= $breadcrumb_parent['name'] ?> > &nbsp;</span>
                                        </a>
                                    <?php } ?>
                                    <a class="this_breadcrumb" href="/<?= $breadcrumb['slug'] ?>">
                                        <span class="_1Pu8x">&nbsp;<?= $breadcrumb['name'] ?></span>
                                    </a>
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
                                    <p style="margin: 0 " class="date_blog"><?= replace_date($blog['updated_at']) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="sapo">
                        <?= $blog['sapo'] ?>
                    </div>
                    <div class="right_detail">
                        <div class="mucluc_blog" id="mucluc_blog">
                            <div class="box_title_ml">
                                <p class="title_mucluc" id="title_mucluc"><amp-img width="16px" height="16px" class="img_ml" src="/assets/images/mucluc.png" alt="mục lục"></amp-img> Mục lục</p>
                                <amp-img src="/assets/images/arrow.svg" class="img_show_ml" alt="mục lục" width="16px" height="9px"></amp-img>
                            </div>
                            <ul class="list_mucluc" id="list_mucluc">

                            </ul>
                        </div>
                    </div>
                    <div class="left_detail">
                    <div class="content_blog" id="content_blog">
                                <?php $content = str_replace('<img', '<amp-img layout="intrinsic" ', $blog['content']);
                                $content = str_replace(['x=""', 'qu=""','bis_size="{"'], '', $content);
                                $content = str_replace(['x=""', 'qu=""'], '', $content);
                                function removeAttributes($html)
                                {
                                    $html = str_replace(['<font', '</font'], ['<span', '</span'], $html);
                                    $html = preg_replace('/(<[^>]+) style=".*?"/i', '$1', $html);
                                    $keepTags = ['tr', 'td', 'th', 'table', 'a'];
                                    $regex = '/<(\w+)(\s+[^>]*)?>/';
                                    $newHtml = preg_replace_callback($regex, function ($matches) use ($keepTags) {
                                        $tag = $matches[1];
                                        $attributes = isset($matches[2]) ? $matches[2] : '';

                                        if (!in_array(strtolower($tag), $keepTags)) {
                                            return "<$tag>";
                                        }
                                        return "<$tag$attributes>";
                                    }, $html);

                                    return $newHtml;
                                }
                                $content = removeAttributes($content);
                                echo $content; ?>
                            </div>
                    </div>
                </div>
              
            </div>
            <div class="bgfooter">
   <div class="container row m-auto p-0">
      <nav class="col-auto pt-3 menu-nav">
         <ul class="list-inline">
            <?php foreach ($categories as $ca) {
               if ($ca['id'] == 8 || $ca['id'] == 2 || $ca['id'] == 7 || $ca['id'] == 21 || $ca['id'] == 22 || $ca['id'] == 9 || $ca['id'] == 4 || $ca['id'] == 18 || $ca['id'] == 23 || $ca['id'] == 24 || $ca['id'] == 19 || $ca['id'] == 20) { ?>
                  <li class="list-inline-item">
                     <a href="/<?= $ca["slug"]; ?>" title="<?= $ca["title_name"]; ?>" class="shadow btn btn-sm rounded  <?= isset($category->id) && $ca["id"] == $category->id ? 'active' : ""; ?>">
                        <?= $ca["name"]; ?>
                        <?= $ca["svg"]; ?>
                     </a>
                  </li>
            <?php }
            } ?>
         </ul>
      </nav>
   </div>
   <section id="footer">
      <div class="container">
         <div class="row mt-4">
            <div class="col-12">
               <div class="logo-foot text-center mb-3">
                  <p class="h5  fw-bold slogan-ft">------ Những hạnh phúc bất tận ------</p>
               </div>
               <div class="menu-foot mb-2">
                  <a href="/about-us">About Us</a>
                  <a href="/contact-us">Contact</a>
                  <a href="/terms-of-service">Terms of Service</a>
                  <a href="/privacy-policy">Privacy Policy</a>
                  <a href="/faq">FAQ</a>
               </div>
               <center class="px-2">
                  <a class="logo-ft" href="/"><amp-img width="180" height="23" src="/assets/images/kituhay-logo.png?ver=2024" alt="logo-ft" data-lazy-src="/assets/images/kituhay-logo.png?ver=2024" data-ll-status="loaded" class="entered lazyloaded"><noscript><amp-img width="180" height="23" src="/assets/images/kituhay-logo.png?ver=2024" alt="logo-ft"></noscript></a>
                  <p class="mt-2"><em>Mobifonts hiện tại đang là một dự án được phát triển cho cộng đồng thích kí tự đặc biệt với phiên bản V1.2.41. Được sử dụng với mục đích tạo các name nhân vật Game bằng các kí hiệu như Quả táo, Khoảng trống, Game Online, Tiktok, Zalo, Facebook, Instagram.</em></p>
                  <p class="px-2"><strong>Email:</strong> mobifonts.org@gmail.com | <strong>Tel &amp; Zalo:</strong> 056 8.112.611</p>
                  <div class="social-icons">
                     <ul>
                        <li><a href="#" target="_blank" data-testid="riotbar:footer:social-facebook" class=" UMGQm8t1HQXDiMISgy7E-A== link-facebook link-social"><svg viewBox="0 0 15 15">
                                 <path d="M15 7.54A7.5 7.5 0 1 0 6.33 15V9.73h-1.9V7.54h1.9V5.91a2.65 2.65 0 0 1 2.83-3 12.09 12.09 0 0 1 1.68.14v1.86H9.9a1.09 1.09 0 0 0-1.23 1.18V7.5h2.08l-.33 2.19H8.67v5.27A7.54 7.54 0 0 0 15 7.54Z"></path>
                              </svg></a></li>
                        <li><a href="#" target="_blank" data-testid="riotbar:footer:social-instagram" class=" UMGQm8t1HQXDiMISgy7E-A== link-instagram link-social"><svg viewBox="0 0 13.26 13.3">
                                 <path d="M6.67 3.24a3.43 3.43 0 1 0 3.42 3.44 3.43 3.43 0 0 0-3.42-3.44Zm0 5.65a2.22 2.22 0 1 1 2.22-2.22 2.21 2.21 0 0 1-2.22 2.22Z" transform="translate(-.04 .05)" style="fill:#000;fill-rule:evenodd"></path>
                                 <path d="M11 3.08a.8.8 0 1 1-.8-.8.8.8 0 0 1 .8.8Z" transform="translate(-.04 .05)" style="fill:#000"></path>
                                 <path d="M6.67 0H3.92A5 5 0 0 0 2.3.31a3.31 3.31 0 0 0-1.18.77 3.31 3.31 0 0 0-.77 1.18A5.29 5.29 0 0 0 0 3.88v5.5A5.22 5.22 0 0 0 .35 11a3.35 3.35 0 0 0 .77 1.19 3.42 3.42 0 0 0 1.18.76 4.75 4.75 0 0 0 1.62.31h5.5a4.75 4.75 0 0 0 1.58-.32 3.15 3.15 0 0 0 1.18-.76A3.35 3.35 0 0 0 13 11a5 5 0 0 0 .31-1.61V3.88A5 5 0 0 0 13 2.26a3.46 3.46 0 0 0-2-2A5 5 0 0 0 9.37 0a26.88 26.88 0 0 1-2.7 0Zm0 1.2h2.69a3.78 3.78 0 0 1 1.24.23 2.21 2.21 0 0 1 1.27 1.27 3.67 3.67 0 0 1 .23 1.23v5.39a3.78 3.78 0 0 1-.23 1.24 2.21 2.21 0 0 1-1.27 1.27 3.77 3.77 0 0 1-1.24.22H4a3.77 3.77 0 0 1-1.24-.22 2.21 2.21 0 0 1-1.27-1.27 3.78 3.78 0 0 1-.23-1.24V3.93a3.67 3.67 0 0 1 .21-1.23 2.21 2.21 0 0 1 1.27-1.27A3.78 3.78 0 0 1 4 1.2c.68.01.89 0 2.67 0Z" transform="translate(-.04 .05)" style="fill:#000;fill-rule:evenodd"></path>
                              </svg></a></li>
                        <li><a href="#" target="_blank" data-testid="riotbar:footer:social-twitter" class=" UMGQm8t1HQXDiMISgy7E-A== link-twitter link-social"><svg viewBox="0 0 1200 1227">
                                 <path d="M714.163 519.284 1160.89 0h-105.86L667.137 450.887 357.328 0H0l468.492 681.821L0 1226.37h105.866l409.625-476.152 327.181 476.152H1200L714.137 519.284h.026ZM569.165 687.828l-47.468-67.894-377.686-540.24h162.604l304.797 435.991 47.468 67.894 396.2 566.721H892.476L569.165 687.854v-.026Z"></path>
                              </svg></a></li>
                        <li><a href="#" target="_blank" data-testid="riotbar:footer:social-youtube" class=" UMGQm8t1HQXDiMISgy7E-A== link-youtube link-social"><svg viewBox="0 0 16.67 11.67">
                                 <path d="M14.85.36a2.08 2.08 0 0 1 1.47 1.47 20.5 20.5 0 0 1 .34 4 22.19 22.19 0 0 1-.34 4 2.1 2.1 0 0 1-1.47 1.47 51.13 51.13 0 0 1-6.52.34 48.46 48.46 0 0 1-6.52-.36A2.07 2.07 0 0 1 .34 9.82a23.82 23.82 0 0 1 0-8A2.11 2.11 0 0 1 1.81.34a49.68 49.68 0 0 1 6.52-.35 48.31 48.31 0 0 1 6.52.37Zm-3.84 5.48-4.34 2.5v-5Z"></path>
                              </svg></a></li>
                     </ul>
                  </div>
               </center>
            </div>
         </div>
      </div>
   </section>
   
        </div>
    </main>
</body>

</html>