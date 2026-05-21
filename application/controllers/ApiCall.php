<?php
ini_set('display_errors', 0);
defined('BASEPATH') or exit('No direct script access allowed');
class ApiCall extends CI_Controller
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
        $this->load->driver('cache', ['adapter' => 'file']);
    }

    public function getDetail()
    {
        $name = $this->input->get('name');
        $url = "https://b2c-api-cdn.deeplol.gg/summoner/summoner?riot_id_name=".urlencode($name)."&riot_id_tag_line=".urlencode($this->input->get('tag'))."&platform_id=".urlencode($this->input->get('region'));
        $response = file_get_contents($url);
        echo $response;
    }

    public function searchName() {
        $url = "https://b2c-api-cdn.deeplol.gg/summoner/summoner-search-auto-complete?riot_id_name=".urlencode($this->input->get('name'))."&riot_id_tag_line=&platform_id=".$this->input->get('region');
        $response = file_get_contents($url);
        echo $response;
    }

    public function getChampoin() {
        $url = "https://b2c-api-cdn.deeplol.gg/common/champion-info";
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => $url,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'GET',
          CURLOPT_HTTPHEADER => array(
          ),
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        echo $response;
    }
    
    public function get_rank()
    {
        $url = "https://b2c-api-cdn.deeplol.gg/summoner/summoner_rank?";
        $platform_id = $this->input->get('platform_id');
        if($platform_id != "") {
            $url = $url."platform_id=".$platform_id."&";
        }
        $lane = $this->input->get('lane');
        if($platform_id != "") {
            $url = $url."lane=".$lane."&";
        }

        $page = $this->input->get('page');
        if($platform_id != "") {
            $url = $url."page=".$page."&";
        }
       
        $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'accept: application/json, text/plain, */*',
            'accept-language: en-US,en;q=0.9,vi;q=0.8',
            'origin: https://www.deeplol.gg',
            'priority: u=1, i',
            'referer: https://www.deeplol.gg/',
            'sec-ch-ua: "Not)A;Brand";v="8", "Chromium";v="138", "Google Chrome";v="138"',
            'sec-ch-ua-mobile: ?0',
            'sec-ch-ua-platform: "macOS"',
            'sec-fetch-dest: empty',
            'sec-fetch-mode: cors',
            'sec-fetch-site: same-site',
            'user-agent: Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36'
        ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        echo $response;
    }

    public function getVersion() {
        $url = "https://ddragon.leagueoflegends.com/api/versions.json";
        $response = file_get_contents($url);
        echo $response;
    }

    public function getRankUser() {
        $summoner_id = $this->input->get("summoner_id");
        $platform_id = $this->input->get('platform_id');
        $url = "https://b2c-api-cdn.deeplol.gg/summoner/summoner-realtime?platform_id=".$platform_id."&summoner_id=".$summoner_id;
        $response = file_get_contents($url);
        echo $response;
    }

    public function getMatches()
    {
        $puu_id = $this->input->get("puu_id") ? trim($this->input->get("puu_id")) : "";
        $offset = $this->input->get("offset") ? (int)$this->input->get("offset") : 0;
        $type = $this->input->get("type") ? $this->input->get("type") : "ALL";
        $count = $this->input->get("count") ? (int)$this->input->get("count") : 20;
        $champion_id = $this->input->get("champion_id") ? (int)$this->input->get("champion_id") : 0;
        $only_list = $this->input->get("only_list") ? (int)$this->input->get("only_list") : 1;
        $platform_id = $this->input->get("platform_id") ? $this->input->get("platform_id") : "VN2";
        $last_updated_at = $this->input->get("last_updated_at") ? (int)$this->input->get("last_updated_at") : 0;

        header('Content-Type: application/json; charset=utf-8');

        if (empty($puu_id)) {
            echo json_encode([]);
            return;
        }

        // Giới hạn count để tránh gọi quá nhiều request cùng lúc
        if ($count <= 0) {
            $count = 20;
        }

        if ($count > 30) {
            $count = 30;
        }

        $listParams = [
            'puu_id' => $puu_id,
            'platform_id' => $platform_id,
            'offset' => $offset,
            'count' => $count,
            'queue_type' => $type,
            'champion_id' => $champion_id,
            'only_list' => $only_list,
            'last_updated_at' => $last_updated_at,
        ];

        $listCacheKey = $this->cacheKey('match_list', $listParams);

        $matchList = $this->cache->get($listCacheKey);

        if ($matchList === false) {
            $url = "https://b2c-api-cdn.deeplol.gg/match/matches?" . http_build_query($listParams);

            $response = $this->curlGetJson($url, 8);

            $matchList = isset($response["match_id_list"]) && is_array($response["match_id_list"])
                ? $response["match_id_list"]
                : [];

            // Cache list ngắn hơn vì lịch sử đấu có thể cập nhật
            $this->cache->save($listCacheKey, $matchList, 60);
        }

        if (empty($matchList)) {
            echo json_encode([]);
            return;
        }

        $urls = [];
        $urlMap = [];

        foreach ($matchList as $index => $match) {
            if (empty($match["match_id"])) {
                continue;
            }

            $matchId = $match["match_id"];

            $detailCacheKey = $this->cacheKey('match_detail', [
                'match_id' => $matchId,
                'platform_id' => $platform_id,
            ]);

            $cachedDetail = $this->cache->get($detailCacheKey);

            if ($cachedDetail !== false) {
                $matchList[$index]["detail"] = $cachedDetail;
                continue;
            }

            $url = "https://b2c-api-cdn.deeplol.gg/match/match-cached?" . http_build_query([
                'match_id' => $matchId,
                'platform_id' => $platform_id,
            ]);

            $urls[$index] = $url;
            $urlMap[$index] = [
                'cache_key' => $detailCacheKey,
                'match_id' => $matchId,
            ];
        }

        // Gọi song song các match detail chưa có cache
        if (!empty($urls)) {
            $details = $this->curlMultiGetJson($urls, 10);

            foreach ($details as $index => $detail) {
                $matchList[$index]["detail"] = $detail;

                if (!empty($detail) && isset($urlMap[$index])) {
                    // Detail match gần như cố định, cache lâu hơn
                    $this->cache->save($urlMap[$index]['cache_key'], $detail, 86400);
                }
            }
        }

        echo json_encode($matchList, JSON_UNESCAPED_UNICODE);
    }

    private function cacheKey($prefix, $params = [])
    {
        return $prefix . '_' . md5(json_encode($params, JSON_UNESCAPED_UNICODE));
    }

    private function curlGetJson($url, $timeout = 8)
    {
        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'User-Agent: Mozilla/5.0'
            ],
        ]);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        if ($error || $httpCode < 200 || $httpCode >= 300 || empty($response)) {
            return null;
        }

        $data = json_decode($response, true);

        return is_array($data) ? $data : null;
    }

    private function curlMultiGetJson($urls, $timeout = 10)
    {
        $multiHandle = curl_multi_init();
        $curlHandles = [];
        $results = [];

        foreach ($urls as $key => $url) {
            $ch = curl_init();

            curl_setopt_array($ch, [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 3,
                CURLOPT_TIMEOUT => $timeout,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_HTTPHEADER => [
                    'Accept: application/json',
                    'User-Agent: Mozilla/5.0'
                ],
            ]);

            curl_multi_add_handle($multiHandle, $ch);
            $curlHandles[$key] = $ch;
        }

        $running = null;

        do {
            curl_multi_exec($multiHandle, $running);
            curl_multi_select($multiHandle);
        } while ($running > 0);

        foreach ($curlHandles as $key => $ch) {
            $response = curl_multi_getcontent($ch);
            $error = curl_error($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            if (!$error && $httpCode >= 200 && $httpCode < 300 && !empty($response)) {
                $decoded = json_decode($response, true);
                $results[$key] = is_array($decoded) ? $decoded : null;
            } else {
                $results[$key] = null;
            }

            curl_multi_remove_handle($multiHandle, $ch);
            curl_close($ch);
        }

        curl_multi_close($multiHandle);

        return $results;
    }

    public function getDetailMathches() {
        $match_id =  $this->input->get("match_id") ?  $this->input->get("match_id") : "";
        $platform_id =  $this->input->get("platform_id") ?  $this->input->get("platform_id") : "";
        $urlDetail = "https://b2c-api-cdn.deeplol.gg/match/match-cached?match_id=".$match_id."&platform_id=".$platform_id;
        $response = file_get_contents($urlDetail);
        echo $response;
    }

    public function getItems() {
        $url = "https://lol-item.deeplol-gg.workers.dev/?version=14.22&lang=en_US";
        $response = file_get_contents($url);
        echo $response;
    }

    public function getRune() {
        $url = "https://lol-rune.deeplol-gg.workers.dev/?version=14.22&lang=en_US";
        $response = file_get_contents($url);
        echo $response;
    }

    public function getSummoner() {
        $url = "https://summoner.deeplol-gg.workers.dev/?version=14.22&lang=en_US";
        $response = file_get_contents($url);
        echo $response;
    }

    public function getMatchesV2() {
        $count = $this->input->get("count");
        $skip = $this->input->get("skip");
        $uuid = $this->input->get("uuid");
        $region = $this->input->get("region");
        $sign = $this->input->get("sign");
        $timeDbRes = $this->input->get("timeDbRes");
        $url = "https://lmssplus.org/api/riot/v3/matches/preview-list/".$region."/v5/".$uuid."?count=".$count."&skip=".$skip;
        if($sign && $timeDbRes) {
            $url = "https://lmssplus.org/api/riot/v3/matches/preview-list/".$region."/v5/".$uuid."?count=".$count."&skip=".$skip."&sign=".$sign."&timeDbRes=".$timeDbRes;
        }
        $response = file_get_contents($url);
        echo $response;
    }

    public function getInfo() {
        $name = $this->input->get("name");
        $region = $this->input->get("region");
        $url = "https://lmssplus.org/api/riot/v3/summoners/by-name?name=".urlencode($name)."&region=".$region."&api_key=v5";
        try {
            $response = file_get_contents($url);
            echo $response;
        } catch(Exception $ex) {

        }
    }

    public function summoners() {
        $name = trim($_GET['name'] ?? '');
        $tag = trim($_GET['tag'] ?? '');
        $platform = trim($_GET['platform'] ?? 'VN2');

        if ($name === '') {
        echo json_encode([
            'status' => false,
            'summoners' => []
        ], JSON_UNESCAPED_UNICODE);
        exit;
        }

        $url = 'https://b2c-api-cdn.deeplol.gg/summoner/summoner-search-auto-complete'
        . '?riot_id_name=' . urlencode($name)
        . '&riot_id_tag_line=' . urlencode($tag)
        . '&platform_id=' . urlencode($platform);

        $ch = curl_init($url);

        curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTPHEADER => [
            'Referer: https://lmssplus.net/',
            'Accept: */*',
            'User-Agent: Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36'
        ]
        ]);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        if ($response === false || $httpCode < 200 || $httpCode >= 300) {
        echo json_encode([
            'status' => false,
            'message' => $error ?: 'Không thể gọi API summoner',
            'summoners' => []
        ], JSON_UNESCAPED_UNICODE);
        exit;
        }

        $data = json_decode($response, true);

        echo json_encode([
        'status' => true,
        'summoners' => $data['summoners'] ?? []
        ], JSON_UNESCAPED_UNICODE);
    }
}