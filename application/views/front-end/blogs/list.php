<!DOCTYPE html>
<html lang="vi">
<?php $this->load->view("includes/head"); ?>
<link rel="stylesheet" href="/assets/css/blog.css?v=<?=time()?>">
<body>
<?php $this->load->view('includes/header')?>
<main id="main-content">
  <section class="news">
  <div class="news-container">
    <header class="news-header">
      <h1>Tin tức & Chiến thuật</h1>
    </header>

    <div class="news-grid">
      <!-- LEFT CONTENT -->
      <main class="news-main">
        <!-- FEATURED -->
        <article class="news-feature">
          <a href="#" class="news-feature-img">
            <img src="/images/feature.svg" alt="Bổ sung chế độ chơi mới FC Online" loading="lazy">
          </a>

          <div class="news-feature-content">
            <p>
            Công bố giải đấu cyber cup 10.01 và 11.01 – săn loạt quà hiện vật độc quyền của cyber arena
            </p>
            <div class="meta">
              <time datetime="2026-01-12">12.01.2026</time>
              <span>Trần Tiểu Phương</span>
            </div>
          </div>
        </article>

        <!-- GRID NEWS -->
        <section class="news-highlight">
          <article class="card">
            <a href="#">
              <img src="/images/card1.svg" alt="FC Pro Festival 2025" loading="lazy">
            </a>
            <div class="content">
              <h3>Đồng hành cùng FC Pro Festival 2025</h3>
              <time datetime="2026-12-12"><img src="/images/icon_date.svg">12.12.2026</time>
            </div>
          </article>

          <article class="card">
            <a href="#">
              <img src="/images/card2.svg" alt="Học viện FC Online" loading="lazy">
            </a>
            <div class="content">
              <h3>Giải đáp mọi thắc mắc từ A đến Z</h3>
              <time datetime="2026-12-12"><img src="/images/icon_date.svg">12.12.2026</time>
            </div>
          </article>
        </section>

        <!-- LIST -->
        <section class="news-list">
          <article class="list-item">
            <a href="#">
              <img src="/images/thumb.svg" alt="Cập nhật mùa giải mới 2025" loading="lazy">
              <div>
                <h3>[Bản tin cập nhật] Roster Update: Mùa giải mới 2025</h3>
                <time datetime="2026-01-12"><img src="/images/icon_date.svg">12.01.2026</time>
                <p>FC Online cập nhật chỉ số cầu thủ, đội hình và meta mới nhất.</p>
              </div>
            </a>
          </article>
        </section>

        <section class="content-info" aria-labelledby="fco-about-title">
  <div class="content-container">

    <!-- PAGINATION (nếu cần SEO internal) -->
    <!-- <nav class="pagination" aria-label="Phân trang">
      <a href="#" class="page-prev" aria-label="Trang trước">
        <svg xmlns="http://www.w3.org/2000/svg" width="9" height="16" viewBox="0 0 9 16" fill="none">
          <path d="M7.875 14.875L0.875 7.875L7.875 0.875" stroke="white" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </a>
      <a href="#" class="page active">1</a>
      <a href="#" class="page">2</a>
      <a href="#" class="page">3</a>
      <span class="page dots">…</span>
      <a href="#" class="page">70</a>
      <a href="#" class="page-next" aria-label="Trang sau">
      <svg xmlns="http://www.w3.org/2000/svg" width="9" height="16" viewBox="0 0 9 16" fill="none">
      <path d="M0.875 14.875L7.875 7.875L0.875 0.875" stroke="white" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
      </a>
    </nav> -->

    <!-- TITLE -->
    <!-- <header class="content-header">
      <h2 id="fco-about-title">
        Về FCO Players – Hệ sinh thái dữ liệu FO4 hàng đầu
      </h2>
    </header> -->

    <!-- BOX -->
    <!-- <article class="content-box"> -->
      <!-- <p>
        FC Online sử dụng dữ liệu chính thức từ máy chủ FCO, kết hợp cùng các nguồn thống kê chuyên sâu
        được phân tích lại để đảm bảo độ chính xác cao. Mỗi chỉ số, mùa thẻ hay hình ảnh cầu thủ
        đều được đồng bộ trực tiếp từ hệ thống game, vì vậy người chơi có thể hoàn toàn tin tưởng
        rằng thông tin hiển thị trên Nghiện FC Online hoàn toàn chính xác.
      </p>

      <p>
        Ngoài ra, đội ngũ phát triển còn tiến hành kiểm tra chéo dữ liệu thủ công, đối chiếu với
        client game sau mỗi lần update để hạn chế sai sót. Điều này giúp Nghiện FC Online luôn
        được cộng đồng game thủ tin tưởng và là một trong những công cụ tra cứu FCO chuẩn xác nhất
        tại Việt Nam.
      </p> -->

      <!-- FAQ BLOCK -->
      <!-- <section class="faq">
        <h3>❓ Bao lâu dữ liệu cầu thủ và mùa thẻ được cập nhật?</h3>
        <p>
          Thông thường, dữ liệu được cập nhật ngay sau mỗi lần update định kỳ của FCO.
          Tốc độ cập nhật có thể chậm hơn vài giờ so với thời điểm game chính thức ra mắt mùa thẻ mới.
        </p>

        <ul>
          <li>Khi có mùa thẻ mới: hệ thống bổ sung cầu thủ, ảnh đại diện, chỉ số cơ bản.</li>
          <li>Khi có chỉnh sửa chỉ số: dữ liệu tự động đồng bộ và hiển thị phiên bản mới nhất.</li>
          <li>
            Khi cầu thủ giải nghệ hoặc không còn trong game: dữ liệu sẽ được đánh dấu rõ ràng
            để người dùng phân biệt.
          </li>
        </ul>

        <p>
          Nhờ đó, bạn luôn xem được dữ liệu mới nhất mà không cần lo lắng tham khảo thông tin đã lỗi thời.
        </p>
      </section>

      <section class="faq">
        <h3>❓ Tôi có thể xem chỉ số cầu thủ theo từng mùa FC Online không?</h3>
        <p>
          Bạn hoàn toàn có thể xem chỉ số cầu thủ theo từng mùa FCO trên website Nghiện FC Online.
          Hệ thống cho phép:
        </p>

        <ul>
          <li>Chọn từng mùa thẻ cụ thể.</li>
          <li>So sánh chỉ số cầu thủ giữa nhiều mùa để thấy sự khác biệt.</li>
          <li>
            Theo dõi biểu đồ chỉ số trực quan giúp dễ dàng quyết định
            chọn mùa nào cho phù hợp đội hình.
          </li>
        </ul>

        <p>
          Ví dụ: bạn có thể so sánh Cristiano Ronaldo mùa BTB và Ronaldo mùa TOTS
          để xác định lựa chọn tối ưu giữa sức mạnh, tốc độ và giá trị trên TTCN.
        </p>
      </section>

      <section class="faq">
        <h3>❓ FC Online hiển thị những thông tin nào?</h3>
        <p>
          Mỗi cầu thủ trong FC Online đều có một trang dữ liệu chi tiết với đầy đủ thông tin:
        </p>

        <ul>
          <li>Ảnh đại diện và mùa thẻ.</li>
          <li>Chỉ số tổng quát và chỉ số chi tiết (tốc độ, sút, chuyền, rê bóng, phòng thủ, thể lực).</li>
          <li>Chân thuận, kỹ thuật, phong cách chơi.</li>
          <li>Giá TTCN (thị trường chuyển nhượng FCO).</li>
          <li>Biểu đồ radar hoặc biểu đồ cột giúp hình dung điểm mạnh – yếu.</li>
        </ul>
      </section>
    </article> -->

  </div>
</section>

      </main>

      <!-- SIDEBAR -->
      <aside class="sidebar-news" aria-label="Tin tức thịnh hành">
        <!-- BANNER -->
        <div class="sidebar-banner">
          <img 
            src="/images/banner-top.svg" 
            alt="Top thịnh hành FC Online Esports" 
            loading="lazy"
          >
        </div>

        <!-- TRENDING -->
        <section class="sidebar-section">
          <h2 class="sidebar-title">Top thịnh hành</h2>

          <ul class="trending-list">
            <li class="trending-item">
              <article>
                <a href="#">
                  <img 
                    src="/images/thumb-1.svg" 
                    alt="Cập nhật mùa giải mới 2025 FC Online" 
                    loading="lazy"
                  >
                  <div class="trending-content">
                    <h3>[Bản tin cập nhật] Roster Update: Cập nhật mùa giải mới 2025</h3>
                    <time datetime="2026-12-12">12.12.2026</time>
                    <p>
                      FC Online còn được người chơi thường sử dụng tên gọi cũ là Fifa Online 4, mọi chi tiết nhỏ từ chỉ số cầu thủ.
                    </p>
                  </div>
                </a>
              </article>
            </li>

            <li class="trending-item">
              <article>
                <a href="#">
                  <img 
                    src="/images/thumb-2.svg" 
                    alt="Roster Update FC Online" 
                    loading="lazy"
                  >
                  <div class="trending-content">
                    <h3>[Bản tin cập nhật] Roster Update: Cập nhật mùa giải mới 2025</h3>
                    <time datetime="2026-12-12">12.12.2026</time>
                    <p>
                      FC Online cập nhật meta, chỉ số cầu thủ và cân bằng đội hình.
                    </p>
                  </div>
                </a>
              </article>
            </li>

            <li class="trending-item">
              <article>
                <a href="#">
                  <img 
                    src="/images/thumb-3.svg" 
                    alt="FC Online Esports Update" 
                    loading="lazy"
                  >
                  <div class="trending-content">
                    <h3>[Bản tin cập nhật] Roster Update: Cập nhật mùa giải mới 2025</h3>
                    <time datetime="2026-12-12">12.12.2026</time>
                    <p>
                      Thay đổi chỉ số cầu thủ và meta thi đấu mới nhất.
                    </p>
                  </div>
                </a>
              </article>
            </li>
          </ul>
        </section>

        <!-- SUBSCRIBE -->
        <section class="sidebar-section subscribe">
          <h2 class="sidebar-title">Đăng ký nhận tin</h2>

          <form action="#" method="post">
            <label for="email" class="sr-only">Email của bạn</label>
            <input 
              type="email" 
              id="email" 
              name="email" 
              placeholder="Nhập mail của bạn..." 
              required
            >
            <button type="submit">
              Nhận meta mới nhất qua email
            </button>
          </form>
        </section>
      </aside>

    </div>
  </div>
</section>

</main>
</body>
<?php $this->load->view("includes/footer"); ?>
</html>
