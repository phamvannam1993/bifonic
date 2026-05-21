<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     * 		http://example.com/index.php/welcome
     *	- or -
     * 		http://example.com/index.php/welcome/index
     *	- or -
     * Since this controller is set as the default controller in
     * config/routes.php, it's displayed at http://example.com/
     *
     * So any other public methods not prefixed with an underscore will
     * map to /index.php/welcome/<method_name>
     * @see https://codeigniter.com/userguide3/general/urls.html
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model(['MCategory', 'Madmin', 'MCharTop', 'MCharCreate', 'MChar', 'MChar2']);
        $this->load->helper(['url', 'func_helper', 'images']);
    }

    public function index()
    {
        $list = $this->MCategory->get([]);
        $page = $this->Madmin->get_by(["id" => 1], 'urls');
        $data['page'] = $page;
        $content = $page["content"];
        $tags = extractTagsFromContent($content);
        $data['tags'] = $tags;
        $data['title'] = isset($page['title']) ? $page['title'] : "Mobifonts - Kí tự đặc biệt cho Game theo phong cách của bạn";
        $data["keyword"] = isset($page['keyword']) ? $page['keyword'] : "";
        $data["charTop"] = $this->MCharTop->get([]);
        $data["charCreate"] = $this->MCharCreate->get([]);
        $data["description"] = isset($page['description']) ? $page['description'] : "Mobifonts là công cụ tạo ký tự đặc biệt cho game như Free Fire, Liên Quân, PUBG và mạng xã hội Facebook, TikTok, Instagram, giúp bạn tạo tên độc đáo, nổi bật và mang đậm phong cách riêng.";
        $data['categories'] = $list;
        $data['name'] = $this->input->get("name");
        $this->load->view('index', $data);
    }

    public function apiCreate()
    {
      $params = $this->input->post(); // lấy data từ form/post
      $text = $params['text_generator'];
      $result = [];
      $result['kaomojis'][0]['items'] = [
          ["type" => "Thịnh hành", "kaomoji" => "౨ৎ"],
          ["type" => "Thịnh hành", "kaomoji" => "ᶻ 𝗓 𐰁 .ᐟ"],
          ["type" => "Thịnh hành", "kaomoji" => "ᯓᡣ𐭩"],
          ["type" => "Ý tưởng 4", "kaomoji" => "𓇼 ⋆｡˚ 𓆝⋆｡˚ 𓇼"],
          ["type" => "Ý tưởng 5", "kaomoji" => "´꒳`"],
          ["type" => "Ý tưởng 6", "kaomoji" => "𓍯𓂃𓏧♡"],
          ["type" => "Ý tưởng 7", "kaomoji" => "🎀"],
          ["type" => "Ý tưởng 8", "kaomoji" => "જ⁀➴ ♡"],
          ["type" => "Ý tưởng 9", "kaomoji" => "모"],
          ["type" => "Ý tưởng 10", "kaomoji" => "ᥫᩣ"],
          ["type" => "Ý tưởng 11", "kaomoji" => "×͜×"],
          ["type" => "Ý tưởng 12", "kaomoji" => "𝜗𝜚"],
          ["type" => "Ý tưởng 13", "kaomoji" => "ྀིྀི໒꒱"],
          ["type" => "Ý tưởng 14", "kaomoji" => "ˇ"],
          ["type" => "Ý tưởng 15", "kaomoji" => "ϟ - ⚡︎ - ϟ"],
          ["type" => "Ý tưởng 16", "kaomoji" => "⸝ဗီူ⸜"],
          ["type" => "Ý tưởng 17", "kaomoji" => "ꔫ"],
          ["type" => "Ý tưởng 18", "kaomoji" => "♋︎"],
          ["type" => "Ý tưởng 19", "kaomoji" => "♌︎"],
          ["type" => "Ý tưởng 20", "kaomoji" => "⋅˚₊‧ ଳ⋆.࿔*:･"],
          ["type" => "Ý tưởng 21", "kaomoji" => "♐︎"],
          ["type" => "Ý tưởng 22", "kaomoji" => "♍︎"],
          ["type" => "Ý tưởng 23", "kaomoji" => "♉︎"],
          ["type" => "Ý tưởng 24", "kaomoji" => "♈︎"],
          ["type" => "Ý tưởng 25", "kaomoji" => "ʚရှီɞ"],
          ["type" => "Ý tưởng 26", "kaomoji" => "⋆˚࿔ 𝐧𝐚𝐦𝐞 𝜗𝜚˚⋆"],
          ["type" => "Ý tưởng 27", "kaomoji" => "ᶻ 𝗓 𐰁"],
          ["type" => "Ý tưởng 28", "kaomoji" => "꧁ᬊᬁᴀɴɢᴇʟᬊ᭄꧂"],
          ["type" => "Ý tưởng 29", "kaomoji" => "⋆౨ৎ˚⟡˖ ࣪"],
          ["type" => "Ý tưởng 30", "kaomoji" => "ᡣ𐭩"],
          ["type" => "Ý tưởng 31", "kaomoji" => "ᥫ᭡"],
          ["type" => "Ý tưởng 32", "kaomoji" => "˚⋆𐙚｡ 𖦹.ᡣ𐭩˚"],
          ["type" => "Ý tưởng 33", "kaomoji" => "୨ৎ"],
          ["type" => "Ý tưởng 34", "kaomoji" => "ᝰ.ᐟ"],
          ["type" => "Ý tưởng 35", "kaomoji" => "≽^• ˕ • ྀི≼"],
          ["type" => "Ý tưởng 36", "kaomoji" => "ᰔᩚ"],
          ["type" => "Ý tưởng 37", "kaomoji" => "ᰔ"],
          ["type" => "Ý tưởng 38", "kaomoji" => "‧₊˚🖇️✩ ₊˚🎧⊹♡"],
          ["type" => "Ý tưởng 39", "kaomoji" => "「 ✦ 𝐍𝐚𝐦𝐞 ✦ 」"],
          ["type" => "Ý tưởng 40", "kaomoji" => "╭∩╮( •̀_•́ )╭∩╮"],
          ["type" => "Ý tưởng 41", "kaomoji" => "𓇼 ⋆.˚ 𓆉 𓆝 𓆡⋆.˚ 𓇼"],
          ["type" => "Ý tưởng 42", "kaomoji" => "꧁𝔂𝓪𝓼𝓼 𝓺𝓾𝓮𝓮𝓷꧂"],
          ["type" => "Ý tưởng 43", "kaomoji" => "𐙚⋆°｡⋆♡"],
          ["type" => "Ý tưởng 44", "kaomoji" => "༘˚⋆𐙚｡⋆𖦹.✧˚"],
          ["type" => "Ý tưởng 45", "kaomoji" => "♡☠︎︎༒︎✞︎🕸𖤐"],
          ["type" => "Ý tưởng 46", "kaomoji" => "⋆𐙚₊˚⊹♡"],
          ["type" => "Ý tưởng 47", "kaomoji" => "≽^•⩊•^≼"],
          ["type" => "Ý tưởng 48", "kaomoji" => "⋆.˚🦋༘⋆"],
          ["type" => "Ý tưởng 49", "kaomoji" => "° ᡣ𐭩 . ° ."],
          ["type" => "Ý tưởng 50", "kaomoji" => "⚘.ᥫ᭡⋆˚✿˖°"],
          ["type" => "Ý tưởng 51", "kaomoji" => "˚˖𓍢ִ໋🌷͙֒✧˚.🎀༘⋆"],
          ["type" => "Ý tưởng 52", "kaomoji" => "（ ͜.人 ͜.）"],
          ["type" => "Ý tưởng 53", "kaomoji" => "▶︎ •၊၊||၊|။||||။‌‌‌‌‌၊|• 0:10"],
          ["type" => "Ý tưởng 54", "kaomoji" => ".⋆♱ 𝐄𝐑𝐄𝐍. ✮"],
          ["type" => "Ý tưởng 55", "kaomoji" => "°❀⋆.ೃ࿔*:･"],
          ["type" => "Ý tưởng 56", "kaomoji" => "☠︎︎༒︎✞︎🕸𖤐"],
          ["type" => "Ý tưởng 57", "kaomoji" => "ﮩ٨ـﮩﮩ٨ـ♡ﮩ٨ـﮩﮩ٨ـ"],
          ["type" => "Ý tưởng 58", "kaomoji" => "୧⍤⃝💐"],
          ["type" => "Ý tưởng 59", "kaomoji" => "💋ྀིྀི"],
          ["type" => "Ý tưởng 60", "kaomoji" => "ूाीू"],
          ["type" => "Ý tưởng 61", "kaomoji" => "♒︎"],
          ["type" => "Ý tưởng 62", "kaomoji" => "⛧°𓃵 ⋆༺⸸༻⋆ 𓃵°⛧"],
          ["type" => "Ý tưởng 63", "kaomoji" => "♏︎"],
          ["type" => "Ý tưởng 64", "kaomoji" => "╰‿╯"],
          ["type" => "Ý tưởng 65", "kaomoji" => "ᥫ᭡."],
          ["type" => "Ý tưởng 66", "kaomoji" => "𓀐𓂺 𓀐𓂸"],
          ["type" => "Ý tưởng 67", "kaomoji" => "^ྀི"],
          ["type" => "Ý tưởng 68", "kaomoji" => "ꪆৎ"],
          ["type" => "Ý tưởng 69", "kaomoji" => "🧸🎀"],
          ["type" => "Ý tưởng 70", "kaomoji" => "၄၃"],
          ["type" => "Ý tưởng 71", "kaomoji" => "𓇼 ⋆.˚ 𓆉 𓆝  𓆡⋆.˚ 𓇼"],
          ["type" => "Ý tưởng 72", "kaomoji" => "⋆˚𝜗𝜚˚⋆"],
          ["type" => "Ý tưởng 73", "kaomoji" => "˖°"],
          ["type" => "Ý tưởng 74", "kaomoji" => "╭∩╮ʕ•ᴥ•ʔ╭∩╮"],
          ["type" => "Ý tưởng 75", "kaomoji" => "₊˚⊹ ᰔ"],
          ["type" => "Ý tưởng 76", "kaomoji" => "╾━╤デ╦︻(•⤙•)"],
          ["type" => "Ý tưởng 77", "kaomoji" => "⋆˚࿔ 𝐌𝑬 𝜗𝜚˚⋆"],
          ["type" => "Ý tưởng 78", "kaomoji" => "୨୧"],
          ["type" => "Ý tưởng 79", "kaomoji" => "❖︵𝑐𝑟υѕн⁀ᶦᵈᵒᶫ"],
          ["type" => "Ý tưởng 80", "kaomoji" => "•⩊•"],
          ["type" => "Ý tưởng 81", "kaomoji" => "『CT』┊ ㊝TiD亗"],
          ["type" => "Ý tưởng 82", "kaomoji" => "♑︎"],
          ["type" => "Ý tưởng 83", "kaomoji" => "     "],
          ["type" => "Ý tưởng 84", "kaomoji" => "     ⋆𐙚₊˚⊹♡"],
          ["type" => "Ý tưởng 85", "kaomoji" => "꧁ঔৣ☬✞𝓓𝖔𝖓✞☬ঔৣ꧂"],
          ["type" => "Ý tưởng 86", "kaomoji" => "  *ੈ✩‧₊˚  "],
          ["type" => "Ý tưởng 87", "kaomoji" => "౨ৎ𝔄𝔩𝔭𝔥𝔞 𝔰𝔦𝔤𝔪𝔞౨ৎ"],
          ["type" => "Ý tưởng 88", "kaomoji" => "𓆩♡𓆪"],
          ["type" => "Ý tưởng 89", "kaomoji" => "༄𝕮𝖍𝖎𝖑𝖑࿐♪♫༄"],
          ["type" => "Ý tưởng 90", "kaomoji" => "𓇼 ⋆｡˚ 𓆝"],
          ["type" => "Ý tưởng 91", "kaomoji" => "«✮ 𝐧𝐚𝐦𝐞 ✮»"],
          ["type" => "Ý tưởng 92", "kaomoji" => "°ᡣ𐭩 . ° ."],
          ["type" => "Ý tưởng 93", "kaomoji" => "⪩. .⪨"],
          ["type" => "Ý tưởng 94", "kaomoji" => "⋆ ˚｡⋆୨୧˚"],
          ["type" => "Ý tưởng 95", "kaomoji" => "♕"],
          ["type" => "Ý tưởng 96", "kaomoji" => "𐙚"],
          ["type" => "Ý tưởng 97", "kaomoji" => "꒰ᐢ. .ᐢ꒱"],
          ["type" => "Ý tưởng 98", "kaomoji" => "ೀ"],
          ["type" => "Ý tưởng 99", "kaomoji" => "𐙚 ⋆˚｡⋆"],
          ["type" => "Ý tưởng 100", "kaomoji" => "♓︎"],
      ];
      $listStyle = $this->MChar->listStyle();
      $items = [];
      $index = 0;
      foreach($listStyle as $key => $data) {
        $char = $this->MChar->fancyText($text, $key);
        $index = $index + 1;
        $items[] = [
          'name' => 'Kiểu chữ '.$index,
          'symbol' => $char
        ];
      }
      for($i = 1 ; $i < 11; $i++) {
        $char = $this->MChar->fancy_birthday_emoticon($text);
        $items[] = [
          'name' => 'Biểu tượng cảm xúc sinh nhật '.$i,
          'symbol' => $char
        ];
      }

      for($i = 1 ; $i < 11; $i++) {
        $char = $this->MChar->fancy_sad($text);
        $items[] = [
          'name' => 'Biểu tượng buồn '.$i,
          'symbol' => $char
        ];
      }
      for($i = 1 ; $i < 11; $i++) {
        $char = $this->MChar->fancy_thankyou($text);
        $items[] = [
          'name' => 'Biểu tượng cảm ơn '.$i,
          'symbol' => $char
        ];
      }
      for($i = 1 ; $i < 100; $i++) {
        $char = $this->MChar->fancyText($text, 'randomFlourish');
        $items[] = [
          'name' => 'ký tự ngẫu nhiên '.$i,
          'symbol' => $char
        ];
      }
      $item2 = [];
      $listCoolNgau = $this->MChar2->listCoolNgau($text);
      foreach($listCoolNgau as $key => $listCool) {
        $item2[] = [
          'name' => 'Cool ngầu '.($key+1),
          'symbol' => mb_convert_encoding($listCool, 'UTF-8')
        ];
      }
      $item3 = [];
      $listCute = $this->MChar2->listCute($text);
      foreach($listCute as $key => $listCt) {
        $item3[] = [
          'name' => '🧡 Dễ thương '.($key+1),
          'symbol' => mb_convert_encoding($listCt, 'UTF-8')
        ];
      }

      $item4 = [];
      $listTren = $this->MChar2->listTren($text);
      foreach($listTren as $key => $item) {
        $item4[] = [
          'name' => '🔥 Trending '.($key+1),
          'symbol' => mb_convert_encoding($item, 'UTF-8')
        ];
      }
      
      $result['styles'][0]['items'] = $items;
      $result['styles'][1]['items'] = $item2;
      $result['styles'][2]['items'] = $item3;
      $result['styles'][3]['items'] = $item4;
      echo json_encode($result);
    }

    public function author($alias)
    {
        $author = $this->Madmin->get_by(['alias' => $alias], 'admin');
        if ($author == null) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        } else {
            $time = time();
            if ($_SERVER['REQUEST_URI'] != '/author/' . $author['alias'] . '.html') {
                redirect('/author/' . $author['alias'] . '.html', 'location', 301);
            }
            $list = $this->MCategory->get([]);
            $data['categories'] = $list;
            $data['author'] = $author;
            $data['list_js'] = [
                'jquery.toc.min.js',
            ];
            $data['list_css'] = [
                'author.css',
            ];
            $data['title'] = $author['title'];
            $data['description'] = $author['meta_des'];
            $data['meta_key'] = $author['name'];
            $data['meta_img'] = $author['image'];
            $data['index'] = 1;
            $data['canonical'] = full_path();
            if ($author['alias'] == 'duong-tu-chi') {
                $data['schema'] = '<script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "ProfilePage",
          "headline": "Dương Tú Chi CEO MobiFonts Việt Nam",
          "description": "Dương Tú Chi là CEO và người sáng lập dự án MobiFonts, nền tảng tạo tên trong game bằng ký tự đặc biệt. Bà là một nữ doanh nhân gốc Đà Lạt với nhiều năm kinh nghiệm làm việc tại các tập đoàn lớn ở trong và ngoài nước, thành công trên nhiều lĩnh vực. Bà tốt nghiệp Thạc sĩ Kỹ Thuật tại Đại học Bách Khoa Hà Nội.",
          "url": "https://mobifonts.org/author/duong-tu-chi.html",
          "mainEntity": {
            "@type": "Person",
            "email": "mobifonts.it.2030@gmail.com",
            "image": "https://mobifonts.org/assets/img_blog/images/duong-tu-chi-2.jpg",
            "jobTitle": "Giám đốc điều hành",
            "name": "Dương Tú Chi",
            "alumniOf": {
                  "@type": "EducationalOrganization",
            "@id": "kg:/m/027jq68",
            "url": "https://hust.edu.vn/",
                  "name": "Đại học Bách Khoa Hà Nội",
        "sameAs": "https://vi.wikipedia.org/wiki/%C4%90%E1%BA%A1i_h%E1%BB%8Dc_B%C3%A1ch_khoa_H%C3%A0_N%E1%BB%99i"
            },
            "birthPlace": {
              "@type": "Place",
              "name": "Đà Lạt"
            },
            "birthDate": "1983-08-10",
            "award": [
              "Sinh viên xuất sắc 4 năm liên tiếp tại Đại học Bách Khoa Hà Nội",
              "Nhân viên xuất sắc 3 năm liền tại CÔNG TY TMX SOFTWARE",
              "Nhà lãnh đạo trẻ tiềm năng tại TINH VÂN GROUP",
              "Diễn giả uy tín trong lĩnh vực công nghệ",
              "Ra mắt công cụ tạo ký tự đặc biệt Mobifonts giúp ích cho game thủ"
            ],
            "knowsAbout": [
          {
            "@type": "Thing", // Sử dụng loại Thing chung chung
            "name": "Công nghệ",
            "@id": "kg:/m/07c1v",
            "additionalType": "https://www.google.com/search?kgmid=/m/07c1v",
            "sameAs": ["https://vi.wikipedia.org/wiki/C%C3%B4ng_ngh%E1%BB%87", "https://www.wikidata.org/wiki/Q11016"]
        
          },
          {
            "@type": "Thing",
            "name": "Trò chơi",
            "@id": "kg:/m/03bt1gh",
            "sameAs": ["https://vi.wikipedia.org/wiki/Tr%C3%B2_ch%C6%A1i", "https://www.wikidata.org/wiki/Q11410"],
            "additionalType": "https://www.google.com/search?kgmid=/m/03bt1gh"
          },
          {
            "@type": "Thing",
            "name": "Phương tiện truyền thông mạng xã hội",
            "@id": "kg:/m/0fch0p",
            "sameAs": ["https://vi.wikipedia.org/wiki/Ph%C6%B0%C6%A1ng_ti%E1%BB%87n_truy%E1%BB%81n_th%C3%B4ng_m%E1%BA%A1ng_x%C3%A3_h%E1%BB%99i"]
        
          }],
            "worksFor": {
              "@type": "Organization",
              "name": "MobiFonts"
            },
            "gender": "Female",
            "nationality": "Vietnamese",
            "url": "https://mobifonts.org/author/duong-tu-chi.html#person",
            "sameAs": [
              "https://www.youtube.com/@duongtuchi",
              "https://www.reddit.com/user/No_Canary652/",
              "https://x.com/duongtuchi12",
              "https://www.pinterest.com/duongtuchi12/_profile/",
              "https://heylink.me/duongtuchi",
              "https://www.twitch.tv/duongtuchi",
              "https://www.tumblr.com/duongtuchi",
              "https://qiita.com/duongtuchi",
              "https://sites.google.com/view/duongtuchi/ceo-d%C6%B0%C6%A1ng-t%C3%BA-chi",
              "https://linktr.ee/duongtuchi",
              "https://pixabay.com/users/49451583/",
              "https://issuu.com/duongtuchi",
              "https://500px.com/p/duongtuchi",
              "https://www.blogger.com/profile/05772714403531152938",
              "https://gravatar.com/duongtuchi",
              "https://potofu.me/duongtuchi",
              "https://wakelet.com/@TuChiDuong17992",
              "https://rentry.co/2qb9dinb",
              "https://disqus.com/by/duongtuchi/about/",
              "https://band.us/@duongtuchi",
              "https://leetcode.com/u/duongtuchi/",
              "https://sketchfab.com/duongtuchi",
              "https://profile.hatena.ne.jp/duongtuchi/",
              "https://www.bitchute.com/channel/Yw85TKhhynFm"
            ],
            "subjectOf": [         "https://baodongnai.com.vn/doanh-nhan-doanh-nghiep/dich-vu/202503/duong-tu-chi-nguoi-phu-nu-dung-sau-thanh-cong-cua-mobifonts-viet-nam-bb452be/",
                "https://baohagiang.vn/thong-tin-quang-cao/202503/hanh-trinh-phat-trien-manh-me-cua-vi-ceo-duong-tu-chi-cc22afe/",
                "https://baothaibinh.com.vn/tin-tuc/206/221029/nhung-triet-ly-thanh-cong-cua-nu-doanh-nhan-thanh-dat-duong-tu-chi",
                "https://baoquangninh.vn/nu-ceo-duong-tu-chi-voi-tam-nhin-phat-trien-mobifonts-vuon-minh-den-the-gioi-3352467.html",
                "https://baocamau.vn/nhung-tieu-chi-giup-cho-duong-tu-chi-phat-trien-mobifonts-tu-khoi-nghiep-den-thanh-cong-a38288.html",
                "https://baothainguyen.vn/thong-tin-quang-cao/202504/nhung-triet-ly-lanh-dao-bang-su-can-bang-cua-nu-ceo-duong-tu-chi-9ac094d/"
            ]
          }
        }
        </script>
        ';
            }
            return $this->load->view('author', $data);
        }
    }
    public function detail_blog($alias)
    {
        $alias= str_replace([base_url()],'', full_path());
        $list = $this->MCategory->get([]);
        $data['categories'] = $list;
        $alias = trim($alias);
        $time = time();
        $blog = $this->Madmin->query_sql_row("SELECT blogs.*,categories.name as name_cate,categories.slug as alias_cate,categories.image as img_cate FROM blogs INNER JOIN categories ON categories.id = blogs.chuyenmuc WHERE blogs.type = 0 AND index_blog =1 AND time_post<= $time AND blogs.alias = '$alias' ");
        if (isset($blog) && $blog != null) { // blog
            if ($_SERVER['REQUEST_URI'] != "/$alias") {
                redirect("/$alias", 'location', 301);
            }
            if (!admin() && $blog['time_post'] > $time) {
                redirect('/');
            }
            $data['blog_same'] = $this->Madmin->query_sql("SELECT * FROM blogs WHERE chuyenmuc = {$blog['chuyenmuc']} AND time_post <= $time AND index_blog = 1 AND type = 0 AND id != {$blog['id']}  ORDER BY updated_at DESC LIMIT 6");
            $data['blog_new'] = $this->Madmin->query_sql("SELECT * FROM blogs WHERE  chuyenmuc != 2 AND id != {$blog['id']} AND time_post <= $time AND index_blog = 1 AND type = 0  ORDER BY id DESC LIMIT 5");
            $data['breadcrumb'] = $this->Madmin->query_sql_row("SELECT name,slug  FROM categories  WHERE id = {$blog['chuyenmuc']} ");
            if ($blog['chuyenmuc'] != $blog['cate_parent']) {
                $data['breadcrumb_parent'] = $this->Madmin->query_sql_row("SELECT name,slug  FROM categories  WHERE id = {$blog['cate_parent']} ");
            }
            $cate = $this->Madmin->query_sql_row("SELECT name,slug,parent FROM categories  WHERE id = {$blog['chuyenmuc']} ");
            $data['cate'] = $cate;
            if ($cate != null && $cate['parent'] > 0) {
                $cate_parent = $this->Madmin->query_sql_row("SELECT name,slug,parent FROM categories  WHERE id = {$cate['parent']} ");
                $data['cate_parent'] = $cate_parent;
                if ($cate != null && $cate_parent['parent'] > 0) {
                    $cate_parent_2 = $this->Madmin->query_sql_row("SELECT name,slug,parent  FROM categories  WHERE id = {$cate_parent['parent']} ");
                    $data['cate_parent_2'] = $cate_parent_2;
                }
            }
            $data['blog'] = $blog;
            $data['list_js'] = [
                'jquery.toc.min.js',
                'detail_blog.js',
            ];
            $data['list_css'] = [
                'detail_blog.css',
            ];
            $data['title'] = $blog['meta_title'];
            $data['description'] = $blog['meta_des'];
            $data['meta_key'] = $blog['meta_key'];
            $data['meta_img'] = $blog['image'];
            $data['index'] = 1;
            $data['canonical'] = full_path();
            $data['canonical_amp'] = str_replace(base_url(),base_url('amp/'),full_path());
            $data['time'] = date('Y-m-d', $blog['updated_at']);
            $i = 1;
            $schema_breadcrumb = '';
            if (isset($data['cate_parent_2']) && $data['cate_parent_2'] != null) {
                $schema_breadcrumb .= '
        {
            "@type": "ListItem",
            "position": ' . $i . ',
            "name": "' . htmlspecialchars($data['cate_parent_2']['name']) . '",
            "item": "' . base_url($data['cate_parent_2']['slug']) . '"
        },';
                $i++;
            }
            if (isset($data['cate_parent']) && $data['cate_parent'] != null) {
                $schema_breadcrumb .= '
        {
            "@type": "ListItem",
            "position": ' . $i . ',
            "name": "' . htmlspecialchars($data['cate_parent']['name']) . '",
            "item": "' . base_url($data['cate_parent']['slug']) . '"
        },';
                $i++;
            }
            $schema_breadcrumb .= '
            {
                "@type": "ListItem",
                "position": ' . $i . ',
                "name": "' . htmlspecialchars($data['cate']['name']) . '",
                "item": "' . base_url($data['cate']['slug']) . '"
            },';
            $i++;
            $schema_breadcrumb .= '
        {
            "@type": "ListItem",
            "position": ' . $i . ',
            "name": "' . htmlspecialchars($blog['meta_title']) . '",
            "item": "' .$data['canonical'] . '"
        }';
            $data['schema'] = '<script id="schema-unified_1-0" class="comp schema-unified mntl-schema-unified" type="application/ld+json">
  {
    "@context": "http://schema.org",
    "@type": [
      "Article"
    ],
    "headline": "' . $blog['meta_title'] . '",
    "datePublished": "' . date('Y-m-d\TH:i:s.vP', $blog['created_at']) . '",
    "dateModified": "' . date('Y-m-d\TH:i:s.vP', $blog['updated_at']) . '",
    "author": [
      {
        "@type": "Person",
        "name": "Dương Tú Chi",
        "url": "https://mobifonts.org/author/duong-tu-chi.html"
      }
    ],
    "description": "' . $blog['meta_des'] . '",
    "publisher": {
      "@type": "Organization",
      "name": "Mobifonts",
      "url": "https://mobifonts.org/",
      "logo": {
        "@type": "ImageObject",
        "url": "https://mobifonts.org/assets/images/kituhay-logo.png?ver=2024",
        "width": 996,
        "height": 128
      },
      "brand": "Mobifonts",
      "publishingPrinciples": "https://mobifonts.org/about-us",
      "sameAs": [
        "https://www.youtube.com/@mobifonts/about",
        "https://www.pinterest.com/mobifonts/",
        "https://www.reddit.com/user/mobifonts/",
        "https://www.blogger.com/profile/03419517774845664104",
        "https://gravatar.com/mobifonts",
        "https://www.tumblr.com/mobifonts",
        "https://linktr.ee/mobifonts.it.2030",
        "https://profile.hatena.ne.jp/mobifonts/",
        "https://disqus.com/by/mobifonts/about/",
        "https://500px.com/p/mobifonts?view=photos",
        "https://www.deviantart.com/mobifonts",
        "https://mobifonts.blogspot.com/2025/01/ki-tu-ac-biet-mobifonts.html",
        "https://www.twitch.tv/mobifonts/about",
        "https://hub.docker.com/u/mobifonts",
        "https://issuu.com/mobifonts",
        "https://www.openstreetmap.org/user/K%C3%AD%20t%E1%BB%BBy%20%C4%91%E1%BA%B7c%20bi%E1%BB%87t%20Mobifonts",
        "https://mobifonts.bandcamp.com/",
        "https://vimeo.com/mobifonts",
        "https://www.gta5-mods.com/users/mobifonts",
        "https://coolors.co/u/mobifonts",
        "https://www.mountainproject.com/user/201986620/ki-tu-dac-biet-mobifonts",
        "https://leetcode.com/u/mobifonts/",
        "https://www.bitchute.com/channel/WLTBEq0jR7eO",
        "https://bit.ly/m/mobifonts",
        "https://www.speedrun.com/users/mobifonts/about",
        "https://www.reverbnation.com/artist/mobifonts",
        "https://pixabay.com/es/users/48456663/",
        "https://www.designspiration.com/mobifonts/saves/",
        "https://www.checkli.com/mobifonts"
      ]
    },
   '.$blog['schema_citation'].($blog['schema_citation'] != ''?',':'').'
    "mainEntityOfPage": {
      "@type": [
        "WebPage"
      ],
      "@id": "' . $data['canonical'] . '",
      "breadcrumb": {
        "@type": "BreadcrumbList",
        "itemListElement": [
' . $schema_breadcrumb . '
      ]
    }
  }
 '.($blog['schema_faq'] != ''?',':'').$blog['schema_faq'].'
}
</script>';
            return $this->load->view('blog/detail_blog', $data);
        } else {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        }
    }
    public function amp_blog($alias)
    {
        $alias= str_replace([base_url('amp/')],'', full_path());
        $list = $this->MCategory->get([]);
        $data['categories'] = $list;
        $alias = trim($alias);
        $time = time();
        $blog = $this->Madmin->query_sql_row("SELECT blogs.*,categories.name as name_cate,categories.slug as alias_cate,categories.image as img_cate FROM blogs INNER JOIN categories ON categories.id = blogs.chuyenmuc WHERE blogs.type = 0 AND index_blog =1 AND time_post<= $time AND blogs.alias = '$alias' ");
        if (isset($blog) && $blog != null) { // blog
            if ($_SERVER['REQUEST_URI'] != "/amp/$alias") {
                redirect("/amp/$alias", 'location', 301);
            }
            if (!admin() && $blog['time_post'] > $time) {
                redirect('/');
            }
            $data['blog_same'] = $this->Madmin->query_sql("SELECT * FROM blogs WHERE chuyenmuc = {$blog['chuyenmuc']} AND time_post <= $time AND index_blog = 1 AND type = 0 AND id != {$blog['id']}  ORDER BY updated_at DESC LIMIT 6");
            $data['blog_new'] = $this->Madmin->query_sql("SELECT * FROM blogs WHERE  chuyenmuc != 2 AND id != {$blog['id']} AND time_post <= $time AND index_blog = 1 AND type = 0  ORDER BY id DESC LIMIT 5");
            $data['breadcrumb'] = $this->Madmin->query_sql_row("SELECT name,slug  FROM categories  WHERE id = {$blog['chuyenmuc']} ");
            if ($blog['chuyenmuc'] != $blog['cate_parent']) {
                $data['breadcrumb_parent'] = $this->Madmin->query_sql_row("SELECT name,slug  FROM categories  WHERE id = {$blog['cate_parent']} ");
            }
            $data['blog'] = $blog;
            $data['title'] = $blog['meta_title'];
            $data['description'] = $blog['meta_des'];
            $data['meta_key'] = $blog['meta_key'];
            $data['meta_img'] = $blog['image'];
            $data['index'] = 1;
            $full_path= str_replace('/amp','',full_path());
            $data['canonical'] = str_replace('/amp','',full_path());
            $data['canonical_amp'] = str_replace(base_url(),base_url('amp/'),$full_path);
            $data['time'] = date('Y-m-d', $blog['updated_at']);
            return $this->load->view('blog/amp_blog', $data);
        } else {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        }
    }

    public function createChar() {
      
    }
    
}
