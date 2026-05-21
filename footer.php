<div class="main_ft" style="margin-top: 30px;">

    <div class="m-auto max-w-screen-wrapper" style=" padding: 0;display:block">
         <?php $textlinks = textlinks();
        echo $textlinks['content']; ?>
    </div>
    <footer style="padding: 0 20px;" class="flex flex-col gap-8 m-auto max-w-screen-wrapper">
        <div class="flex-col flex  justify-between gap-6 md:flex-row md:items-center md:gap-0 ">
            <a class="flex items-center gap-2" href="/">
                <img src="/images/logo.png" width="150px" alt="">
            </a>
            <ul class="order-last flex flex-wrap items-center gap-4 md:order-none md:flex-nowrap">
                <li class=" text-sm font-medium text-gray-50 hover:text-gray-60"><a href="/about-us">Về chúng tôi</a>
                </li>
                <li class=" text-sm font-medium text-gray-50 hover:text-gray-60"><a
                        href="/author/cao-thi-minh-ngoc.html">Cao Thị Minh Ngọc</a></li>
                <li class=" text-sm font-medium text-gray-50 hover:text-gray-60"><a href="/term-of-service">Term of
                        Service</a></li>
                <li class=" text-sm font-medium text-gray-50 hover:text-gray-60"><a href="/privacy-policy">Privacy
                        Policy</a></li>
                <li class=" text-sm font-medium text-gray-50 hover:text-gray-60"><a href="/contact-us">Contact Us</a>
                </li>
            </ul>
        </div>
        <div class="flex items-center gap-2">
            <span class=" text-sm font-semibold text-gray-30">CONNECT WITH US:</span>
            <div class="flex items-center gap-4">
                <a target="_blank"
                    class="flex aspect-square w-7 items-center justify-center rounded-sm bg-gray-65 dark:bg-gray-80"
                    href="#">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor"
                        viewBox="0 0 576 512" class="h-4 w-4 fill-light">
                        <path
                            d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305m-317.51 213.508V175.185l142.739 81.205z">
                        </path>
                    </svg>
                </a>
                <a target="_blank"
                    class="flex aspect-square w-7 items-center justify-center rounded-sm bg-gray-65 dark:bg-gray-80"
                    href="#">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor"
                        viewBox="0 0 512 512" class="h-4 w-4 fill-light">
                        <path
                            d="M512 256C512 114.6 397.4 0 256 0S0 114.6 0 256c0 120 82.7 220.8 194.2 248.5V334.2h-52.8V256h52.8v-33.7c0-87.1 39.4-127.5 125-127.5 16.2 0 44.2 3.2 55.7 6.4V172c-6-.6-16.5-1-29.6-1-42 0-58.2 15.9-58.2 57.2V256h83.6l-14.4 78.2H287v175.9C413.8 494.8 512 386.9 512 256">
                        </path>
                    </svg>
                </a>
            </div>
        </div>
        <div class="space-y-6">
            <span class=" text-sm font-medium text-gray-60">Copyright © 2024 Lmssplus. All rights reserved</span>
            <ul class="flex flex-col gap-3">
                <li class=" text-sm font-medium text-gray-60"><a href="https://t.me/linkseoviptop" target="_blank"
                        rel="noopener noreferrer">Hỏi đáp: @Zendo</a></li>
                <li class=" text-sm font-medium text-gray-60">Lmssplus một dự án đưc triển khai nhằm hỗ tr cộng đồng
                    Games League of Legends. Chúng tôi muốn phát triển dự án nhằm mong muốn đợc phục vụ cng đồng game
                    thủ Việt Nam với một mục tiêu cho player có thể tra cứu Lịch sử trận đấu chuẩn xác nhất nhưng không
                    cần phải s dụng các nền tảng của Global.</li>
                <li class=" text-sm font-medium text-gray-60">Các quảng cáo ở trên Lmssplus cung cấp bi nền tảng khác,
                    nhng quảng cáo này xuất hin mong các bạn cẩn trọng. Chúng tôi không chịu trch nhiệm nào đối với cc
                    quảng cáo.</li>
            </ul>
        </div>
        <div class="box_lh" style="margin: auto;text-align: center;">
            <p>Hỗ trợ QC: <a href="https://t.me/lmss_plusp"> @lmss_plusp</a></p>
        </div>
        <div class="mt-5 flex flex-row flex-wrap gap-3 text-transparent"></div>
    </footer>
</div>
<div class="banner_site ">

</div>
<style>
    .box_textlink {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin: 15px 0;
    }

    .title_textlink {
        color: #15113600;
        line-height: normal;
    }

    li.item_content_link a {
        color: #15113600;
        font-size: 14px;
        line-height: normal;
    }

    li.item_content_link {
        color: #15113600;
        line-height: normal;
        font-size: 14px;
    }

    .banner_site {
        position: fixed;
        width: 100%;
        bottom: 0;
        z-index: 1;
    }

    .img_banner {
        width: calc(50% - 3px);
    }

    .list_banner {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
    }

    .close_banner {
        position: absolute;
        left: calc(50% - 8px);
        top: -15px;
        background: #ccc;
        width: 15px;
        cursor: pointer;
    }

    .banner_top {
        margin-top: 20px;
        margin-bottom: -40px;
    }

    .banner_top .img_banner {
        display: block;
        /* width: 100%; */
        /* padding: 0 15px; */
    }

    .banner_top .img_banner img {
        width: 100%;
        height: auto;
    }


    .list_banner_top {
        position: relative;
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 6px;
    }

    .list_banner_top .close_banner {
        bottom: -15px;
        top: unset;
    }

    .img_banner img {
        width: 100%;
        height: auto;
    }

    @media only screen and (max-width: 580px) {
        .img_banner {
            width: 100%;
        }

        .banner_top {
            margin-top: 7px;
            margin-bottom: -10px;
        }

        .banner_top .img_banner {
            padding: 0;
        }

        .list_banner_top {
            flex-direction: column;
            gap: 5px;
        }
    }
</style>
<!-- <div class="container get_code"
    style="color: #fff!important;background-color:hsl(var(--home-background));text-align: center;padding: 10px;">
    <p style="font-size: 19px;">Click vào nút Lấy Code bên dưới vui lòng đi <b style=" color: red; " id="time">60</b>s
        ể lấy Code</p>

    <button class="btn btn-red" id="btnNhanCode"
        style="padding: 10px 2rem; background-color: red; color: #FFFFFF;border: none; font-weight: bold;">LY
        CODE</button>
    <button class="btn_copy"
        style="display:none;  padding: 10px 5px;background-color: red;color: #FFFFFF;border: none;font-weight: bold;"
        onclick="copyCode()">Copy</button>
    <br>
    <p class="fw-bold codegame"></p>
</div> -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<script>
    var code = '';
    $("#btnNhanCode").click(function() {
        $('#btnNhanCode').html("Đang lấy Code....");
        var time = 59;
        var countdown;

        function startCountdown() {
            if (!countdown) {
                countdown = setInterval(function() {
                    if (time >= 0) {
                        $('#time').html(time);
                        time--;
                    } else {
                        clearInterval(countdown);
                        countdown = null;
                        $('#btnNhanCode').html(code).css({
                            'pointer-events': 'none'
                        });
                        $('.btn_copy').show();
                    }
                }, 1000);
            }
        }

        function stopCountdown() {
            clearInterval(countdown);
            countdown = null;
        }
        startCountdown();
        document.addEventListener("visibilitychange", function() {
            if (document.hidden) {
                stopCountdown();
            } else {
                startCountdown();
            }
        });

    });
    // $.ajax({
    //     url: "https://marketingtrips.vn/api/get_code",
    //     type: "POST",
    //     data: {
    //         url: '<?= full_path() ?>',
    //     },
    //     dataType: "json",
    //     success: function(response) {
    //         if (response.code) {
    //             code = 'wfwgOC';
    //         } else {
    //             $('.get_code').hide();
    //         }
    //     },
    //     error: function(xhr, status, error) {
    //         console.error("Lỗi:", error);
    //     }
    // });

    function copyCode() {
        var textToCopy = $("#btnNhanCode").text();
        var textarea = $("<textarea>");
        $("body").append(textarea);
        textarea.val(textToCopy).select();
        document.execCommand("copy");
        textarea.remove();
        alert("Đã sao chép: " + textToCopy);
    }
</script>
<!-- <div class="overlay" id="myOverlay">
    <div class="popup">
      <button class="close-btn" id="closePopup">&times;</button>
      <a href="https://154.82.109.167/1826363.html" target="_blank" rel="nofolow">
      <img src="/images/site/400x300.jpg" alt="Hình minh họa 400x400" /></a>
    </div>
  </div> -->
 <style>
    * { box-sizing: border-box; }
    html,body { height: 100%; margin: 0; font-family: Arial, sans-serif; }

    /* Overlay (nền xám mờ full width/height) */
    .overlay {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.55);
      display: flex; /* Hiện luôn */
      align-items: center;
      justify-content: center;
      z-index: 1000;
      padding: 20px;
      animation: fadeIn .18s ease-out;
    }

    /* Hộp popup */
    .popup {
      position: relative;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
      max-width: 95%;
      max-height: 95%;
      display: flex;
      align-items: center;
      justify-content: center;
      /* padding: 18px; */
    }

    .popup img {
      /* width: 400px;
      height: 400px; */
      object-fit: cover;
      display: block;
      border-radius: 8px;
    }

    @media (max-width: 440px) {
      .popup img {
        width: calc(100vw - 80px);
        height: auto;
        max-height: calc(100vh - 160px);
      }
    }

    .close-btn {
      position: absolute;
      top: 0px;
      right: 0px;
      background: rgba(0,0,0,0.7);
      color: #fff;
      border: none;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 18px;
    }

    @keyframes fadeIn { from { opacity: 0 } to { opacity: 1 } }
  </style>
 <script>
    $(function() {
      var $overlay = $('#myOverlay');
      var $close = $('#closePopup');

      function closePopup() {
        $overlay.hide();
      }

      $close.on('click', closePopup);
      $overlay.on('click', function(e) {
        if (e.target === this) closePopup();
      });
      $(document).on('keyup', function(e) {
        if (e.key === "Escape" || e.keyCode === 27) closePopup();
      });
    });
  </script>