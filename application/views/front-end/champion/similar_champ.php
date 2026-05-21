<?php if (!empty($buildData['similar_champions']['items'])): ?>
<section class="similar-matchups-box" aria-labelledby="similar-matchups-title">

  <div class="container">
    <div class="similar-matchups-box__inner">
      <header class="similar-matchups-box__header">
        <h2 id="similar-matchups-title" class="similar-matchups-box__title">
            NHỮNG TƯỚNG TƯƠNG TỰ
        </h2>
        <p class="champion-focus__desc">
          Những vị tướng có lối chơi tương tự như <?=$champ_name?> được Moba Loops cùng đội ngũ công nghệ cập nhật giúp cho các bạn có được thông tin về lối chơi, kỹ năng, bảng ngọc phù hợp.
        </p>
      </header>
      <div class="champion-focus__grid">
        <?php foreach ($buildData['similar_champions']['items'] as $item): ?>
                <?php
                    $name = $item['name'] ?? '';
                    $image = $item['image'] ?? '';
                    $alt = $item['alt'] ?? $name;
                    $href = '/champions/'.createSlug($name).'/build' ?? '#';
                    $fileName = str_replace([' ', "'", '.'], '', $alt);
                    $imageUrl = '/assets/images/champions_card/' . $fileName . '_0.jpg';
                ?>
                    <article class="focus-card">
                        <a href="<?=$href?>" class="focus-card__link">
                            <div class="focus-card__thumb">
                                <img src="<?=$imageUrl?>" alt="<?=$alt?>">
                                <div class="focus-card__name-overlay"><span><?=$alt?></span></div>
                            </div>
                            <div class="focus-card__footer">
                                <div class="focus-card__badge"><img src="/assets/images/mastery.png" alt=""></div>
                                <div class="focus-card__metric">
                                    <span class="focus-card__metric-icon"><img src="/assets/images/icon_coin.svg" alt=""></span>
                                    <span>0</span>
                                </div>
                            </div>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
    </div>
  </div>
</section>
<?php endif; ?>
<style>

.champion-focus__grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 18px 14px;
  }
  
  .focus-card__link {
    display: block;
    text-decoration: none;
    border: 1px solid rgb(50, 50, 50);
    background: rgba(12, 17, 27, 0.9);
    overflow: hidden;
    transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
  }
  
  .focus-card__link:hover {
    transform: translateY(-3px);
    border-color: rgba(255, 255, 255, 0.6);
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.28);
  }
  
  .focus-card__thumb {
    aspect-ratio: 1 / 1.25;
    background: #0b1018;
  }
  
  .focus-card__thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: 0% 0%;
  }
  
  .focus-card__footer {
    height: 30px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: stretch;
    background: rgba(16, 21, 30, 0.96);
    border-top: 1px solid rgba(173, 188, 215, 0.18);
  }
    /* Container ảnh */
    .focus-card__thumb {
      position: relative;
      overflow: hidden;
      background: #000;
      /* Nền đen để khi ảnh tối đi sẽ đẹp hơn */
    }
  
    .focus-card__thumb img {
      width: 100%;
      display: block;
      transition: filter 0.3s ease;
      /* Chuyển động tối ảnh mượt mà */
    }
  
    /* Khung chứa tên tướng nằm giữa ảnh */
    .focus-card__name-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
  
      display: flex;
      justify-content: center;
      align-items: center;
  
      opacity: 0;
      /* Mặc định ẩn tên */
      transition: opacity 0.3s ease;
      pointer-events: none;
      /* Để không cản trở việc click vào link */
      z-index: 2;
    }
  
    /* Style khung nền của tên tướng */
 .focus-card__name-overlay span {
   position: relative;
   /* Quan trọng: Để định vị phần nhọn dựa theo thẻ này */
   background: #191D20;
   /* Màu #191D20 của bạn */
   color: #fff;
   padding: 6px 16px;
   font-size: 14px;
   font-weight: 600;
   border-radius: 2px;

   letter-spacing: 1px;
 }

 /* Tạo phần nhọn nhô ra ở giữa bên dưới */
 /* Tam giác viền (lớp ngoài) */
.focus-card__name-overlay span::after {
  content: '';
  position: absolute;
  bottom: -6px;
  /* Điều chỉnh độ dài phần nhọn */
  left: 50%;
  margin-left: -6px;
  /* Căn giữa */

  /* Vẽ hình tam giác bằng border */
  border-left: 6px solid transparent;
  border-right: 6px solid transparent;
  border-top: 6px solid #191D20;
  /* Màu trùng với background của span */
}

 /* Tam giác nền (lớp trong để che viền) */
 .focus-card__name-overlay span::before {
   content: '';
   position: absolute;
   /* Sửa dòng này: luôn nhỏ hơn bottom của ::after 1px */
   bottom: -6px;
   left: 50%;
   margin-left: -5px;
   border-left: 5px solid transparent;
   border-right: 5px solid transparent;
   border-top: 5px solid rgba(25, 29, 32, 0.85);
   z-index: 1;
 }
  
    /* HIỆU ỨNG KHI DI CHUỘT VÀO CARD */
  
    /* 1. Chỉ làm tối ảnh, KHÔNG làm mờ (blur) */
    .focus-card:hover .focus-card__thumb img {
      filter: brightness(0.4);
    }
  
    /* 2. Hiện khung tên tướng */
    .focus-card:hover .focus-card__name-overlay {
      opacity: 1;
    }
  .focus-card__badge {
    display: flex;
    place-content: center;
    background: linear-gradient(to bottom,
                #6b5a34 0%,
                /* Vàng đồng sáng */
                #3e351d 50%,
                /* Vàng nâu */
                #1a170e 100%
                /* Gần như đen ở đáy */
            );
    
        /* VIỀN MẢNH bao quanh khối */
        border: 1px solid rgba(255, 255, 255, 0.1);
    
        /* HIỆU ỨNG ĐỔ BÓNG NỘI BỘ (tạo cảm giác lõm xuống hoặc nổi lên) */
        box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.2);
    
        position: relative;
        cursor: pointer;
  }
  
  .focus-card__badge img {
    height: 27px;
      object-fit: fill;
      width:100%;
      filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.35));
  }
  
  .focus-card__badge--dim img {
    /* opacity: 0.24;
    filter: grayscale(100%); */
  }
  
  .focus-card__metric {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    color: #b7862f;
    font-size: 14px;
    font-weight: 600;
    border-left: 1px solid rgba(173, 188, 215, 0.12);
  }
  
  .focus-card__metric-icon {
    width: 16px;
    height: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  
  .focus-card__metric-icon img {
    width: 16px;
    height: 16px;
    object-fit: contain;
  }
  
  /* responsive */
  @media (max-width: 1200px) {
    .champion-focus__grid {
      grid-template-columns: repeat(5, 1fr);
    }
  }
  
  @media (max-width: 992px) {
    .champion-focus__stats {
      grid-template-columns: 1fr;
    }
  
    .champion-focus__stat {
      border-left: 0;
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      min-height: 130px;
    }
  
    .champion-focus__stat:first-child {
      border-top: 0;
    }
  
    .champion-focus__header {
      flex-direction: column;
      align-items: flex-start;
    }
  
    .champion-focus__grid {
      grid-template-columns: repeat(4, 1fr);
    }
  }
  
  @media (max-width: 768px) {
    .champion-focus {
      padding: 0 16px 40px;
    }
        .meta-tier-filter__btn-all {
            margin: 10px 0px !important;
        }
    .champion-focus__title {
      font-size: 24px;
    }
  
    .champion-focus__desc {
      font-size: 14px;
    }
  
    .champion-focus__stat-text {
      font-size: 18px;
    }
  
    .champion-focus__grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 16px 12px;
    }
  }
</style>