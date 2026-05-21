<!doctype html>
<html lang="vi" class="pink-theme">
<?php $this->load->view("includes/header"); ?>

<body class="home">
   <div id="fb-root"></div>
   <div class="wrapper home-page">
      <?php $this->load->view("includes/menu"); ?>
      <div class="container mt-3 text-center">
         <div id="boxGenerator">
            <div id="SymbolTextGenerator" class="mt-3">
               <div class="container shadow">
                  <h1 class="h5 text-left"><?= isset($title) ? $title : "" ?></h1>
                  <p class="text-left"><?= isset($description) ? $description : "" ?></p>
                  <input type="text" id="text_letters" class="form-control form-control-lg search mb-3" placeholder="↪Nhập tên⤵ của Bạn ↔ ở đây↩" value="<?= $name ? $name : 'mobifonts'; ?>">
                  <input type="hidden" id="text_letters_hide" value="">
                  <div class="row text-center">
                     <div class="col-12 col-md-4 mb-3 input-group">
                        <input id="text_first" disabled type="text" class="form-control form-control-lg" text="Kí tự trái" placeholder="Kí tự trái (Không bắt buộc)">
                        <svg title="Chọn kí tự bên trái" class="symbolBox svg-inline--fa fa-chevron-down" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="chevron-down" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg="">
                           <path fill="currentColor" d="M224 416c-8.188 0-16.38-3.125-22.62-9.375l-192-192c-12.5-12.5-12.5-32.75 0-45.25s32.75-12.5 45.25 0L224 338.8l169.4-169.4c12.5-12.5 32.75-12.5 45.25 0s12.5 32.75 0 45.25l-192 192C240.4 412.9 232.2 416 224 416z"></path>
                        </svg>
                     </div>
                     <div class="col-12 col-md-4 mb-3 input-group">
                        <input id="text_space" disabled type="text" name="" class="form-control form-control-lg" text="Kí tự giữa" placeholder="Kí tự cách (Không bắt buộc)">
                        <svg title="Kí tự giữa" class="symbolBox svg-inline--fa fa-chevron-down" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="chevron-down" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg="">
                           <path fill="currentColor" d="M224 416c-8.188 0-16.38-3.125-22.62-9.375l-192-192c-12.5-12.5-12.5-32.75 0-45.25s32.75-12.5 45.25 0L224 338.8l169.4-169.4c12.5-12.5 32.75-12.5 45.25 0s12.5 32.75 0 45.25l-192 192C240.4 412.9 232.2 416 224 416z"></path>
                        </svg>
                     </div>
                     <div class="col-12 col-md-4 mb-3 input-group">
                        <input id="text_last" disabled type="text" name="" class="form-control form-control-lg" text="Kí tự phải" placeholder="Kí tự phải (Không bắt buộc)">
                        <svg title="Kí tự phải" class="symbolBox svg-inline--fa fa-chevron-down" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="chevron-down" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg="">
                           <path fill="currentColor" d="M224 416c-8.188 0-16.38-3.125-22.62-9.375l-192-192c-12.5-12.5-12.5-32.75 0-45.25s32.75-12.5 45.25 0L224 338.8l169.4-169.4c12.5-12.5 32.75-12.5 45.25 0s12.5 32.75 0 45.25l-192 192C240.4 412.9 232.2 416 224 416z"></path>
                        </svg>
                     </div>
                  </div>
                  <button type="button" class="btn btn-primary btn-rounded btn-lg btn-block my-3 btnGenerator" onclick="generateAnotherRandomVariants(this, 'generate_random');">Tạo tên kí tự</button>
                  <p class="box-guide">Hướng dẫn tạo tên bằng cách <strong class="hue_text_color">nhập tên của bạn</strong> & Chọn kí tự bên trái, bên phải, dấu cách tùy ý. Sau đó nhấn <strong class="hue_text_color">tạo tên kí tự</strong>.</p>
               </div>
            </div>
         </div>
         <div class="generator_area mb-4 scrollbar-inner shadow  border-blue mt30">
            <h4 class="text-left color-blue fz20 bold" style="margin: 10px 20px;">Kết quả tìm kiếm</h4>
            <?php $this->load->view("includes/result_char"); ?>
         </div>
         <input type="hidden" value="<?=isset($google) ? $google : '' ?>" name="google">

         <?php $this->load->view("includes/char_top"); ?>
         <?php $this->load->view("includes/content_page"); ?>
         <?php $this->load->view("includes/char_create"); ?>
         <div id="some_random_variants" class="vt_df_bg" style="display: none;">

         </div>

      </div>

      <style>
         .box_content {
            max-width: 750px;
            margin: auto;
            width: -webkit-fill-available;
            padding: 15px;
            box-sizing: unset;
         }

         .content_page {
            margin: auto;
            margin-top: 40px;
            color: #000;
            border: 1px solid #000;
            border-radius: 4px;
            /* padding: 16px; */
            position: relative;
            cursor: pointer;
            margin-bottom: 16px;
            max-width: 728px;
         }

         .box_content h2,
         .box_content h2 span,
         .box_content h2 p {
            font-weight: 700 !IMPORTANT;
            font-size: 24px !important;
            line-height: 32px !important;
            color: #000 !important;
            text-align: left !important;
            margin: 12px 0 !important;
         }

         .box_content h3 span,
         .box_content h3 {
            font-size: 23px !important;
            line-height: 32px !important;
            font-weight: 600 !important;
            margin-bottom: 12px !important;
            color: #000 !important;
            text-align: left !important;
         }

         .box_content h4 span,
         .box_content h4 p,
         .box_content h4 {
            font-size: 18px !important;
            line-height: 30px !important;
            font-weight: 500 !important;
            margin-bottom: 12px !important;
            color: #000 !important;
            text-align: left !important;
         }

         .box_content h5,
         .box_content h6,
         .box_content h5 span,
         .box_content h6 span,
         .box_content h5 p,
         .box_content h6 p {
            font-weight: 500 !important;
            color: #000 !important;
            text-align: left !important;
         }

         .box_content th,
         .box_content td {
            border: none !important;
            border-bottom: 1px solid #000 !important;
            border-left: 1px solid #000 !important;
            text-align: center !important;
            padding: 10px;
         }

         .box_content div {
            overflow: auto;
         }

         .box_content table {
            width: 100% !important;
            border-spacing: 0px !important;
            border: 1px solid #000 !important;
            border-bottom: none !important;
            border-color: black !important;
         }

         .box_content th:first-child,
         .box_content td:first-child {
            border-left: none !important;
         }

         .box_content table p,
         .box_content table span {
            margin-bottom: 0 !important;
            font-size: 17px !important;
            line-height: 1.5 !important;
         }

         .box_content table th p {
            text-align: center !important;
            font-weight: 700;
         }

         .box_content a {
            font-weight: bold;
            font-size: 17px;
            color: #009cff;
         }

         .box_content p,
         .box_content span {
            margin-bottom: 10px !important;
            font-size: 16px !important;
            line-height: 1.5 !important;
            text-align: justify !important;
            white-space: unset !important;
            word-wrap: break-word;
         }

         .box_content a p,
         .box_content a span {
            color: unset !important;
         }

         .box_content ul {
            padding: 0 !important;
            padding-left: 30px !important;
            list-style: disc;
         }

         .box_content ul li {
            line-height: 1.5 !important;
            white-space: unset !important;
            margin: 0 0 10px 0 !important;
         }

         .box_content img {
            width: 100%;
            height: auto;
         }

         figcaption {
            font-size: 16px;
            text-align: center;
            font-style: italic;
            background: #ccc;
            line-height: 28px;
         }

         figure {
            margin: auto;
            width: 100%;
            margin-bottom: 10pt;
         }

         .title_h1 {
            line-height: 1.3;
            color: #000;
            font-size: 27px;
            font-weight: 700;
            margin: 0;
            margin-bottom: 10pt;
         }

         .box_author {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 18px;
            flex-wrap: wrap;
         }

         .box_date {
            display: flex;
            align-items: center;
         }
      </style>
      <script src="/assets/js/jquery-3.3.1.min.js"></script>
   </div>
   <!--- end content --->
   <button onclick="topFunction()" id="btnToTop" title="Lên đầu trang">↑</button>
   <?php $this->load->view("includes/footer"); ?>
   <script>
      // $(".btnGenerator").trigger("click");
   </script>
</body>

</html>
<!--Cached using Nginx-Helper on 2024-10-01 20:49:56. Date Time Zone in Asia - Ho_Chi_Minh.-->