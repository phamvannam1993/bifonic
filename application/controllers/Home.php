<?php

ini_set('display_errors', 0);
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
        $this->load->model(['MChampion', 'Madmin', 'MChampionStats']);
        $this->load->library(['champion', 'arena']);
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
        $this->load->driver('cache', [
            'adapter' => 'file',
            'backup'  => 'file'
        ]);
        $this->load->vars(['patch' => $this->MChampion->getVersion()]);
    }

    private function cacheKey($prefix, $params = [])
    {
        return $prefix . '_' . md5(json_encode($params, JSON_UNESCAPED_UNICODE));
    }

    private function remember($key, $ttl, $callback)
    {
        $cached = $this->cache->get($key);

        if ($cached !== false) {
            return $cached;
        }

        $data = $callback();

        if ($data !== null && $data !== false) {
            $this->cache->save($key, $data, $ttl);
        }

        return $data;
    }

    private function getChampionListCached()
    {
        return $this->remember('champion_list_all', 86400, function () {
            return $this->MChampion->get();
        });
    }

    private function getChampionBySlugCached($slug)
    {
        $key = $this->cacheKey('champion_by_slug', [
            'slug' => $slug
        ]);

        return $this->remember($key, 86400, function () use ($slug) {
            return $this->MChampion->getOneBy(['slug' => $slug]);
        });
    }

    private function buildChampionMaps($champList)
    {
        $championNames = [];
        $championSlugs = [];

        if (!empty($champList)) {
            foreach ($champList as $item) {
                $championNames[$item['champion_id']] = $item['name'];
                $championSlugs[$item['champion_id']] = $item['slug'];
            }
        }

        return [
            'names' => $championNames,
            'slugs' => $championSlugs,
        ];
    }

    public function clearCache()
    {
        $this->cache->clean();

        echo 'Cache cleared';
    }

    public function index()
    {
        $data = [];

        $response = $this->remember('home_champion_tier', 1800, function () {
            return $this->champion->get();
        });

        $data['champions'] = [];
        $data['response'] = $response;

        if (!empty($response['championTier']['stats'])) {
            $data['champions'] = $response['championTier']['stats'];
        }

        $chamList = $this->getChampionListCached();
        $maps = $this->buildChampionMaps($chamList);
        $data["schema"] = !empty($pageMeta) ? $pageMeta->schema : '';
        $data['champion_names'] = $maps['names'];
        $data['champion_slug'] = $maps['slugs'];
        $data['index'] = 1;
        $data['ranks'] = $this->ranks();
        $data['schema'] = '
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@graph": [
            {
              "@type": "Organization",
              "@id": "https://mobaloops.com/#organization",
              "name": "MobaLoops",
              "url": "https://mobaloops.com/",
              "logo": {
                "@type": "ImageObject",
                "url": "' . base_url('assets/images/logo.png') . '"
              },
              "contactPoint": {
                "@type": "ContactPoint",
                "email": "contact@mobaloops.com",
                "telephone": "+84377019011",
                "contactType": "customer service",
                "availableLanguage": ["Vietnamese", "English"]
              },
              "sameAs": [
                "https://www.facebook.com/mobaloops/",
                "https://www.tiktok.com/@mobaloops",
                "https://www.youtube.com/@mobaloops",
                "https://discord.gg/Q9B7WDhMUm",
                "https://www.instagram.com/mobaloops.com2026/"
              ]
            },
            {
              "@type": "LocalBusiness",
              "@id": "https://mobaloops.com/#localbusiness",
              "name": "CÔNG TY TNHH KỸ THUẬT TÂM QUANG EMT",
              "taxID": "3702478970",
              "telephone": "+84377019011",
              "email": "contact@mobaloops.com",
              "address": {
                "@type": "PostalAddress",
                "streetAddress": "Bùi Xương Trạch, Phường Khương Đình",
                "addressLocality": "Quận Thanh Xuân",
                "addressRegion": "Hà Nội",
                "postalCode": "100000",
                "addressCountry": "VN"
              },
              "parentOrganization": {
                "@id": "https://mobaloops.com/#organization"
              }
            },
            {
              "@type": "Person",
              "@id": "https://mobaloops.com/#founder",
              "name": "Khuất Hữu Nghĩa",
              "jobTitle": "Founder & Lead Data Analyst",
              "worksFor": {
                "@id": "https://mobaloops.com/#organization"
              },
              "url": "' . base_url('author/khuat-huu-nghia') . '"
            }
          ]
        }
        </script>';
        $data['regions'] = $this->regions();
        $version = $this->MChampion->getVersion();
        $data['title'] = 'Moba Loops: Bảng Ngọc, Cách Lên Đồ & Thống Kê LMHT hàng đầu VN';
        $data['title_h1'] = 'Hệ Thống Phân Tích LMHT Trực Tuyến Bản '.$version['patch'];
        $data['description'] = 'Công cụ phân tích dữ liệu LMHT chuẩn Thách Đấu. Tra cứu giáo án leo rank, tỷ lệ thắng theo meta và phân tích kèo đấu (matchup) chính xác từng bản cập nhật.';
        $this->load->view('front-end/home', $data);
    }

    public function SkillOrder($buildData) {
        $skillOrder = $buildData['skill_order'] ?? [];
        $skills = $skillOrder['max_order'] ?? [];
        $skillLevels = $skillOrder['levels'] ?? [];

        /**
         * Map level => skill key
         * ví dụ:
         * [
         *   1 => 'E',
         *   2 => 'Q',
         *   3 => 'W',
         *   6 => 'R'
         * ]
         */
        $levelMap = [];
        foreach ($skillLevels as $row) {
            if (!empty($row['level']) && !empty($row['upgrade'])) {
                $levelMap[(int)$row['level']] = strtoupper(trim($row['upgrade']));
            }
        }

        /**
         * Chuẩn hóa danh sách skill để luôn có Q/W/E/R nếu xuất hiện trong levels
         */
        $skillMap = [];
        foreach ($skills as $skill) {
            $key = strtoupper(trim($skill['key'] ?? ''));
            if ($key !== '') {
                $skillMap[$key] = [
                    'key' => $key,
                    'name' => $skill['name'] ?? $key,
                    'icon' => $skill['icon'] ?? '',
                ];
            }
        }

        /**
         * Nếu levels có R nhưng max_order chưa có R thì thêm R vào
         */
        foreach (['Q', 'W', 'E', 'R'] as $skillKey) {
            if (in_array($skillKey, $levelMap, true) && !isset($skillMap[$skillKey])) {
                $skillMap[$skillKey] = [
                    'key' => $skillKey,
                    'name' => $skillKey,
                    'icon' => '',
                ];
            }
        }

        /**
         * Sắp xếp thứ tự hiển thị skill cố định: Q, W, E, R
         * hoặc nếu bạn muốn giữ thứ tự gốc rồi thêm R cuối thì có thể đổi logic này
         */
        $orderedSkills = [];
        foreach (['Q', 'W', 'E', 'R'] as $skillKey) {
            if (isset($skillMap[$skillKey])) {
                $orderedSkills[] = $skillMap[$skillKey];
            }
        }

        /**
         * Tạo map skill key => các level được nâng
         * ví dụ:
         * [
         *   'Q' => [2,4,5,7,9],
         *   'W' => [3,14,15,17,18],
         *   'E' => [1,8,10,12,13],
         *   'R' => [6,11,16]
         * ]
         */
        $skillLevelRows = [];
        foreach ($orderedSkills as $skill) {
            $key = strtoupper($skill['key'] ?? '');
            if ($key !== '') {
                $skillLevelRows[$key] = [];
            }
        }

        for ($i = 1; $i <= 18; $i++) {
            if (!empty($levelMap[$i])) {
                $skillKey = $levelMap[$i];
                if (!isset($skillLevelRows[$skillKey])) {
                    $skillLevelRows[$skillKey] = []; 
                }
                $skillLevelRows[$skillKey][] = $i;
            }
        }

        /**
         * Chuỗi max order bên trái
         * Hiển thị tất cả skill đang có, gồm cả R
         */
        $basicSkillOrder = $orderedSkills;
        return $basicSkillOrder;
    }

    public function getMetaDes($buildData, $cham_name, $role_text, $patch) {
        $stats = $buildData['champion_stats'] ?? [];
        $winRate = $stats['win_rate'] ?? '';
        $matches = $stats['matches'] ?? '';
        $text = $cham_name.' Đi '.$role_text.' hiện đang là một sự lựa chọn Off-Meta / Giải trí (Troll Pick) tại phiên bản '.$patch.'. Với tỷ lệ thắng vô cùng khiêm tốn ở mức '.$winRate.' (dựa trên '.$matches.' trận), rõ ràng đây không phải là giáo án để leo Rank. Tuy nhiên, nếu bạn đang tìm kiếm một lối chơi "phá cách" trong đấu thường (Normal) cùng bạn bè, dưới đây là cách lên đồ và vòng rừng tối ưu nhất để sinh tồn.';
        return $text;
    }

    public function champions()
    {
        $data = [];

        $response = $this->remember('champions_champion_tier', 1800, function () {
            return $this->champion->get();
        });

        $data['champions'] = [];

        if (!empty($response['championTier']['stats'])) {
            $data['champions'] = $response['championTier']['stats'];
        }

        $chamList = $this->getChampionListCached();
        $maps = $this->buildChampionMaps($chamList);

        $data['champion_names'] = $maps['names'];
        $data['champion_slug'] = $maps['slugs'];
        $version = $this->MChampion->getVersion();
        $data['title'] = 'Danh Sách 168+ Tướng LMHT: Tỷ Lệ Thắng & Khắc Chế '. $version['split'].' ';
        $data['description'] = 'Bách khoa toàn thư LMHT. Ai đang thống trị meta? Tra cứu nhanh chỉ số sức mạnh, tỷ lệ cấm/chọn và xem ngay tướng nào đang "nổi lên" ở bản vá hiện tại';
        $data['title_h1'] = 'Danh Sách & Thông Số Tướng LMHT Bản Cập Nhật '. $version['patch'].'';
        $this->load->view('front-end/champion/list', $data);
    }

    public function championDetail()
    {
        $data = [];
        set_time_limit(0);

        $params = [
            'role' => 'MID',
            'tier' => 'MASTER',
            'region' => 'WORLD',
            'champion' => 'Vex'
        ];

        $cacheKey = $this->cacheKey('champion_detail', $params);

        $response = $this->remember($cacheKey, 1800, function () use ($params) {
            return $this->champion->getDetail($params);
        });

        $data['buildData'] = $response;

        $this->load->view('front-end/champion/detail', $data);
    }

    public function build($slug)
    {
        $champ = $this->getChampionBySlugCached($slug);
        
        if (!$champ) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        }
    
        set_time_limit(0);
    
        $role = 'TOP';
        $tier = $this->input->get('tier') ? $this->input->get('tier') : 'Emerald+';
        $region = $this->input->get('region') ? $this->input->get('region') : 'WORLD';
        $matchup = $this->input->get('matchup') ? $this->input->get('matchup') : '';
    
        $params = [
            'role' => $role,
            'tier' => $tier,
            'matchup' => $matchup,
            'region' => $region,
            'champion' => $champ->slug == 'wukong' ? 'MonkeyKing' : str_replace('-', '', $champ->slug)
        ];
    
        $cacheKey = $this->cacheKey('champion_build_detail', $params);
    
        $response = $this->remember($cacheKey, 1800, function () use ($params) {
            return $this->champion->buildDetail($params);
        });
    
        $data = [];
        $data['request'] = $params;
        $data['champ_name'] = $champ->name;
        $data['champ_slug'] = $slug;
        $data['tab'] = 1;
        $data['buildData'] = $response;
        $buildData = $response;
        $skillOrder = $this->SkillOrder($response);
        if(!empty($buildData['skill_order'])) {
            $this->MChampion->update($champ->id, ['skill_data' => json_encode($skillOrder)]);
        }
        if(empty($buildData['skill_order'])) {
            $champ = $this->MChampion->getOneBy(['id' => $champ->id]);
            $skillOrders = !empty($champ->skill_data)  ? json_decode($champ->skill_data) : [];
        }
       
        $data['skillOrders'] = $skillOrders;
        $data['ranks'] = $this->ranks();
        $data['regions'] = $this->regions();
    
        $rankText = $tier;
    
        foreach ($data['ranks'] as $rank) {
            if ($rank['value'] == $tier) {
                $rankText = $rank['name'];
                break;
            }
        }
    
        $data['pos_url'] = "/champions/" . $champ->slug . "/build/top";
    
        $roleText = $this->roles()[$role];
        $version = $this->MChampion->getVersion();
        $data['title_h1'] = 'Cách Lên Đồ & Bảng Ngọc '.$data['champ_name'].' '.$roleText.' Patch '.$version['patch'].'';
        $data['des_header'] = 'Hướng dẫn lối chơi, Ngọc bổ trợ, Trang bị và Chỉ số cho ' . $roleText . ' tại rank ' . $rankText . ' Phiên bản (Patch) '.$version['patch'].'.';
        $data['des_header2'] = 'Hướng dẫn lối chơi tỷ lệ thắng cao, các tướng khắc chế, Ngọc bổ trợ, Chỉ số và Kỹ năng cho ' . $data['champ_name'] . ' tại rank ' . $rankText . ' ở Phiên bản '.$version['patch'].'.';
        $data['title'] = 'Bảng Ngọc '.$data['champ_name'].' '.$roleText.' '.$version['split'].': Cách Lên Đồ Lỗi Meta';
        $data['description'] = 'Xem ngay giáo án '.$data['champ_name'].' '.$roleText.' đang khuynh đảo rank Việt. Hướng dẫn lên đồ chuẩn, bảng ngọc tối ưu và combo kỹ năng có tỷ lệ thắng cao nhất từ Pro.';
        $text = $this->getMetaDes($buildData, $data['champ_name'], $roleText, $version['patch']);
        $this->load->view('front-end/champion/build', $data);
    }

    public function buildRole($slug, $roleId)
    {
       
        $champ = $this->getChampionBySlugCached($slug);
    
        if (!$champ) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        }
    
        $roleID = $this->roleID();
    
        if (!isset($roleID[$roleId])) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        }
    
        set_time_limit(0);
    
        $role = $roleID[$roleId];
        $tier = $this->input->get('tier') ? $this->input->get('tier') : 'Emerald+';
        $region = $this->input->get('region') ? $this->input->get('region') : 'WORLD';
        $matchup = $this->input->get('matchup') ? $this->input->get('matchup') : '';
    
        $params = [
            'role' => $role,
            'tier' => $tier,
            'matchup' => $matchup,
            'region' => $region,
            'champion' => $champ->slug == 'wukong' ? 'MonkeyKing' : str_replace('-', '', $champ->slug)
        ];
    
        $cacheKey = $this->cacheKey('champion_build_role_detail', $params);
    
        $response = $this->remember($cacheKey, 1800, function () use ($params) {
            return $this->champion->buildDetail($params);
        });
        $data = [];
        $data['request'] = $params;
        $data['champ_name'] = $champ->name;
        $data['champ_slug'] = $slug;
        $data['tab'] = 1;
        $data['buildData'] = $response;
        $data['ranks'] = $this->ranks();
        $data['regions'] = $this->regions();
        $rankText = $tier;
        $buildData = $response;
        $skillOrder = $this->SkillOrder($response);

        if(!empty($buildData['skill_order'])) {
            
            $this->MChampion->update($champ->id, ['skill_data' => json_encode($skillOrder)]);
        }
        if(empty($buildData['skill_order'])) {
            $champ = $this->MChampion->getOneBy(['id' => $champ->id]);
            $skillOrders = !empty($champ->skill_data)  ? json_decode($champ->skill_data) : [];
        }
        $data['skillOrders'] = $skillOrders;
    
        foreach ($data['ranks'] as $rank) {
            if ($rank['value'] == $tier) {
                $rankText = $rank['name'];
                break;
            }
        }
    
        $data['pos_url'] = "/champions/" . $champ->slug . "/build/" . $roleId;
    
        $roleText = $this->roles()[$role];
        $version = $this->MChampion->getVersion();
        $data['title_h1'] = 'Cách Lên Đồ & Bảng Ngọc '.$data['champ_name'].' '.$roleText.' Patch '.$version['patch'].'';
        $data['des_header'] = 'Hướng dẫn lối chơi, Ngọc bổ trợ, Trang bị và Chỉ số cho ' . $roleText . ' tại rank ' . $rankText . ' Phiên bản (Patch) 26.9.';
        $data['des_header2'] = 'Hướng dẫn lối chơi tỷ lệ thắng cao, các tướng khắc chế, Ngọc bổ trợ, Chỉ số và Kỹ năng cho ' . $data['champ_name'] . ' tại rank ' . $rankText . ' ở Phiên bản 26.9.';
        $data['title'] = 'Bảng Ngọc '.$data['champ_name'].' '.$roleText.' '. $version['patch'].': Cách Lên Đồ Lỗi Meta';
        $data['description'] = 'Xem ngay giáo án '.$data['champ_name'].' '.$roleText.' đang khuynh đảo rank Việt. Hướng dẫn lên đồ chuẩn, bảng ngọc tối ưu và combo kỹ năng có tỷ lệ thắng cao nhất từ Pro.';
        $text = $this->getMetaDes($buildData, $data['champ_name'], $roleText, $version['patch']);
        $this->load->view('front-end/champion/build_role', $data);
    }

    public function roleID(){
        return [
            'top' => 'TOP',
            'bot' => 'BOT',
            'support' => 'SUPPORT',
            'mid' => 'MID',
            'jungle' => 'JUNGLE'
        ];
    }

    public function roles() {
        return [
            'TOP' => 'Đường trên',
            'BOT' => 'Đường dưới',
            'SUPPORT' => 'Hỗ trợ',
            'MID' => 'Đường giữa',
            'JUNGLE' => 'Đường rừng'
        ];
    }

    public function aram($slug)
    {
        $champ = $this->getChampionBySlugCached($slug);

        if (!$champ) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        }

        set_time_limit(0);

        $role = $this->input->get('role') ? $this->input->get('role') : 'TOP';
        $tier = $this->input->get('tier') ? $this->input->get('tier') : 'Emerald+';
        $region = $this->input->get('region') ? $this->input->get('region') : 'WORLD';
        $matchup = $this->input->get('matchup') ? $this->input->get('matchup') : '';

        $params = [
            'role' => $role,
            'tier' => $tier,
            'matchup' => $matchup,
            'region' => $region,
            'champion' => $champ->slug == 'wukong' ? 'MonkeyKing' : str_replace('-', '', $champ->slug)
        ];

        $cacheKey = $this->cacheKey('champion_aram_detail', $params);

        $response = $this->remember($cacheKey, 1800, function () use ($params) {
            return $this->champion->aramDetail($params);
        });

        $data = [];
        $data['tab'] = 3;
        $data['request'] = $params;
        $data['champ_name'] = $champ->name;
        $data['champ_slug'] = $slug;
        $data['buildData'] = $response;
        $data['ranks'] = $this->ranks();
        $data['regions'] = $this->regions();
        $version = $this->MChampion->getVersion();
        $skillOrder = $this->SkillOrder($response);
        $buildData = $response;
        if(!empty($buildData['skill_order'])) {
            $this->MChampion->update($champ->id, ['skill_data' => json_encode($skillOrder)]);
        }
        if(empty($buildData['skill_order'])) {
            $champ = $this->MChampion->getOneBy(['slug' => $champ->slug]);
            $skillOrders = !empty($champ->skill_data)  ? json_decode($champ->skill_data, true) : [];
        }
        $data['skillOrders'] = $skillOrders;
        $data['des_header'] = $champ->name . ' Build ARAM, Ngọc bổ trợ, Trang bị và Chỉ số Phiên bản (Patch) 26.9. ';
        $data['des_header2'] = 'Hướng dẫn lối chơi ' . $champ->name . ' ARAM tỷ lệ thắng cao, Ngọc bổ trợ, Chỉ số và Trang bị ở Phiên bản 26.9.';
        $data['title_h1'] = 'Build ' . $champ->name . ' ARAM Bản Cập Nhật '.$version['patch'].'';
        $data['title'] = 'Bảng Ngọc ' . $champ->name . ' ARAM '. $version['split'].' : Lên Đồ Gánh Team 5v5';
        $data['description'] = 'Đổ xúc xắc ra ' . $champ->name . '? Đừng bỏ lỡ cách lên đồ ARAM sở hữu tỷ lệ thắng cao nhất. Chọn ngọc khôn ngoan và tối đa hóa sát thương tại Vực Gió Hú';
        $this->load->view('front-end/champion/aram', $data);
    }

    public function urf($slug)
    {
        $champ = $this->getChampionBySlugCached($slug);

        if (!$champ) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        }

        set_time_limit(0);

        $role = $this->input->get('role') ? $this->input->get('role') : 'TOP';
        $tier = $this->input->get('tier') ? $this->input->get('tier') : 'Emerald+';
        $region = $this->input->get('region') ? $this->input->get('region') : 'WORLD';
        $matchup = $this->input->get('matchup') ? $this->input->get('matchup') : '';

        $params = [
            'role' => $role,
            'tier' => $tier,
            'matchup' => $matchup,
            'region' => $region,
            'champion' => $champ->slug == 'wukong' ? 'MonkeyKing' : str_replace('-', '', $champ->slug)
        ];

        $cacheKey = $this->cacheKey('champion_urf_detail', $params);

        $response = $this->remember($cacheKey, 1800, function () use ($params) {
            return $this->champion->urfDetail($params);
        });

        $data = [];
        $data['tab'] = 4;
        $data['request'] = $params;
        $data['champ_name'] = $champ->name;
        $data['champ_slug'] = $slug;
        $data['buildData'] = $response;
        $data['ranks'] = $this->ranks();
        $data['regions'] = $this->regions();
        $version = $this->MChampion->getVersion();
        $skillOrder = $this->SkillOrder($response);
        $buildData = $response;
        if(!empty($buildData['skill_order'])) {
            $this->MChampion->update($champ->id, ['skill_data' => json_encode($skillOrder)]);
        }
        if(empty($buildData['skill_order'])) {
            $champ = $this->MChampion->getOneBy(['slug' => $champ->slug]);
            $skillOrders = !empty($champ->skill_data)  ? json_decode($champ->skill_data, true) : [];
        }
        $data['skillOrders'] = $skillOrders;
        $data['des_header'] = $champ->name . ' Build URF, Ngọc bổ trợ, Trang bị và Chỉ số Phiên bản (Patch) 26.9.';
        $data['des_header2'] = 'Hướng dẫn lối chơi ' . $champ->name . ' URF tỷ lệ thắng cao, Ngọc bổ trợ, Chỉ số và Trang bị ở Phiên bản 26.9.';
        $data['title_h1'] = 'Cách Chơi ' . $champ->name . ' URF Tối Ưu Patch '.$version['patch'].'';
        $data['title'] = 'Bảng Ngọc ' . $champ->name . ' URF '.$version['split'].': Cách Lên Đồ Oneshot 1 Hít';
        $data['description'] = 'Làm chủ ' . $champ->name . ' URF với bộ trang bị sốc sát thương khủng nhất. Tận dụng 80% giảm hồi chiêu cùng lối cộng ngọc hack game chỉ có tại Moba Loops.';
        $this->load->view('front-end/champion/urf', $data);
    }

    public function arena($slug)
    {
        $champ = $this->getChampionBySlugCached($slug);

        if (!$champ) {
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
        }

        set_time_limit(0);

        $role = $this->input->get('role') ? $this->input->get('role') : 'TOP';
        $tier = $this->input->get('tier') ? $this->input->get('tier') : 'Emerald+';
        $region = $this->input->get('region') ? $this->input->get('region') : 'WORLD';
        $matchup = $this->input->get('matchup') ? $this->input->get('matchup') : '';

        $champion = $champ->slug == 'wukong' ? 'MonkeyKing' : str_replace('-', '', $champ->slug);

        $params = [
            'role' => $role,
            'tier' => $tier,
            'matchup' => $matchup,
            'region' => $region,
            'champion' => $champion
        ];

        $cacheKey = $this->cacheKey('champion_arena_detail', [
            'champion' => $champion
        ]);

        $response = $this->remember($cacheKey, 1800, function () use ($champion) {
            return $this->arena->get($champion);
        });

        $data = [];
        $data['tab'] = 5;
        $data['request'] = $params;
        $data['champ_name'] = $champ->name;
        $data['champ_slug'] = $slug;
        $data['buildData'] = $response;
        $data['ranks'] = $this->ranks();
        $data['regions'] = $this->regions();
        $version = $this->MChampion->getVersion();
        $skillOrder = $this->SkillOrder($response);
        $buildData = $response;
        if(!empty($buildData['skill_order'])) {
            $this->MChampion->update($champ->id, ['skill_data' => json_encode($skillOrder)]);
        }
        if(empty($buildData['skill_order'])) {
            $champ = $this->MChampion->getOneBy(['slug' => $champ->slug]);
            $skillOrders = !empty($champ->skill_data)  ? json_decode($champ->skill_data, true) : [];
        }
       
        $data['skillOrders'] = $skillOrders;
        $data['des_header'] = $champ->name . ' Build Arena, Ngọc bổ trợ, Trang bị và Chỉ số Phiên bản (Patch) 26.9.';
        $data['des_header2'] = 'Hướng dẫn lối chơi ' . $champ->name . ' Arena tỷ lệ thắng cao, Ngọc bổ trợ, Chỉ số và Trang bị ở Phiên bản 26.9.';
        $data['title'] = '' . $champ->name . ' Võ Đài (Arena) '.$version['split'].': Top Lõi Nâng Cấp & Lên Đồ';
        $data['title_h1'] = '' . $champ->name . ' Võ Đài (Arena) - Lõi Công Nghệ & Build '.$version['patch'].'';
        $data['description'] = 'Bí quyết Top 1 Võ Đài cùng ' . $champ->name . '. Thống kê Lõi Công Nghệ (Augments) tỷ lệ thắng cao nhất và chiến thuật mua trang bị Prismatics không thể bị đánh bại';
        $this->load->view('front-end/champion/arena', $data);
    }

    public function ranks()
    {
        return [
            [
                'value' => 'Master+',
                'name' => 'Bậc Master+',
                'icon' => '/assets/images/icon-ranks/master_plus.svg'
            ],
            [
                'value' => 'Diamond+',
                'name' => 'Bậc Kim Cương +',
                'icon' => '/assets/images/icon-ranks/diamond_plus.svg'
            ],
            [
                'value' => 'Emerald+',
                'name' => 'Bậc Lục Bảo+',
                'icon' => '/assets/images/icon-ranks/emerald_plus.svg'
            ],
            [
                'value' => 'Platinum+',
                'name' => 'Bậc Bạch Kim+',
                'icon' => '/assets/images/icon-ranks/platinum_plus.svg'
            ],
            [
                'value' => 'Challenger',
                'name' => 'Thách Đấu',
                'icon' => '/assets/images/icon-ranks/challenger.svg'
            ],
            [
                'value' => 'Grandmaster',
                'name' => 'Đại Cao Thủ',
                'icon' => '/assets/images/icon-ranks/grandmaster.svg'
            ],
            [
                'value' => 'Master',
                'name' => 'Cao Thủ',
                'icon' => '/assets/images/icon-ranks/master.svg',
                'selected' => true
            ],
            [
                'value' => 'Diamond',
                'name' => 'Kim Cương',
                'icon' => '/assets/images/icon-ranks/diamond.svg'
            ],
            [
                'value' => 'Emerald',
                'name' => 'Lục Bảo',
                'icon' => '/assets/images/icon-ranks/emerald.svg'
            ],
            [
                'value' => 'Platinum',
                'name' => 'Bạch Kim',
                'icon' => '/assets/images/icon-ranks/platinum.svg'
            ],
            [
                'value' => 'Gold',
                'name' => 'Vàng',
                'icon' => '/assets/images/icon-ranks/gold.svg'
            ],
            [
                'value' => 'Silver',
                'name' => 'Bạc',
                'icon' => '/assets/images/icon-ranks/silver.svg'
            ],
            [
                'value' => 'Bronze',
                'name' => 'Đồng',
                'icon' => '/assets/images/icon-ranks/bronze.svg'
            ],
            [
                'value' => 'Iron',
                'name' => 'Sắt',
                'icon' => '/assets/images/icon-ranks/iron.svg'
            ]
        ];
    }

    public function regions() {
        return [
            [
                'value' => 'WORLD',
                'label' => 'Toàn thế giới',
                'code'  => 'world',
                'name'  => 'WORLD'
            ],
            [
                'value' => 'NA1',
                'label' => 'Bắc Mỹ',
                'code'  => 'na1',
                'name'  => 'NA'
            ],
            [
                'value' => 'BR1',
                'label' => 'Brazil',
                'code'  => 'br1',
                'name'  => 'BR'
            ],
            [
                'value' => 'EUN1',
                'label' => 'Bắc Âu & Đông Âu',
                'code'  => 'eun1',
                'name'  => 'EUNE'
            ],
            [
                'value' => 'EUW1',
                'label' => 'Tây Âu',
                'code'  => 'euw1',
                'name'  => 'EUW'
            ],
            [
                'value' => 'JP1',
                'label' => 'Nhật Bản',
                'code'  => 'jp1',
                'name'  => 'JP'
            ],
            [
                'value'    => 'KR',
                'label'    => 'Hàn Quốc',
                'code'     => 'kr',
                'name'     => 'KR',
                'selected' => true
            ],
            [
                'value' => 'LA1',
                'label' => 'Bắc Mỹ Latinh',
                'code'  => 'la1',
                'name'  => 'LAN'
            ],
            [
                'value' => 'LA2',
                'label' => 'Nam Mỹ Latinh',
                'code'  => 'la2',
                'name'  => 'LAS'
            ],
            [
                'value' => 'OC1',
                'label' => 'Châu Đại Dương',
                'code'  => 'oc1',
                'name'  => 'OCE'
            ],
            [
                'value' => 'PH2',
                'label' => 'Philippines',
                'code'  => 'ph2',
                'name'  => 'PH'
            ],
            [
                'value' => 'RU',
                'label' => 'Nga',
                'code'  => 'ru',
                'name'  => 'RU'
            ],
            [
                'value' => 'SG2',
                'label' => 'Singapore',
                'code'  => 'sg2',
                'name'  => 'SG'
            ],
            [
                'value' => 'TH2',
                'label' => 'Thái Lan',
                'code'  => 'th2',
                'name'  => 'TH'
            ],
            [
                'value' => 'TR1',
                'label' => 'Thổ Nhĩ Kỳ',
                'code'  => 'tr1',
                'name'  => 'TR'
            ],
            [
                'value' => 'TW2',
                'label' => 'Đài Loan',
                'code'  => 'tw2',
                'name'  => 'TW'
            ],
            [
                'value' => 'VN2',
                'label' => 'Việt Nam',
                'code'  => 'vn2',
                'name'  => 'VN'
            ]
        ];
    }
    
    public function detail($slug)
    {
      $page = $this->Madmin->query_sql_row("SELECT * FROM blogs WHERE type = 1 AND alias = '$slug' ");
      if (!$page) {
  
        set_status_header(404);
        return $this->load->view('errors/html/error_404');
        return redirect('/');
      }
  
      if($page['alias'] == 'download-auto-fco') {
        $data['html'] = $page['meta_des'];
        echo $data['html'];die;
      }
      $data['pages'] = $page;
      $data['canonical'] = base_url($page['alias']);
      $data['meta_image'] = $page['image'];
      $data['title'] = $page['meta_title'];
      $data['index'] = 1;
      $data['description'] = $page['meta_des'];
      $data['keywords'] = $page['meta_key'];
      $this->load->view('front-end/blogs/page', $data);
    }
    
    public function author($alias)
    {
      $author = $this->Madmin->get_by(['alias' => $alias], 'admin');
      if ($author == null) {
        set_status_header(404);
        return $this->load->view('errors/html/error_404');
      } else {
        if ($_SERVER['REQUEST_URI'] != '/author/' . $author['alias'] . '') {
          redirect('/author/' . $author['alias'] . '', 'location', 301);
        }
        $data['author'] = $author;
        $data['title'] = $author['title'];
        $data['description'] = $author['meta_des'];
        $data["schema"] = $author['schema'];
        $data['keywords'] = $author['name'];
        $data['meta_image'] = $author['image'];
        // $data['index'] = 1;
        return $this->load->view('front-end/author/index', $data);
      }
    }
}
