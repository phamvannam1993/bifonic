<?php

defined('BASEPATH') or exit('No direct script access allowed');
class Image extends CI_Controller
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
    }
    public function profileIcons($item1 = "", $item2 = "", $item3 = "", $item4 = "")
    {

        $version = "14.22.1";
        if( $this->input->get('version')) {
            $version = $this->input->get("version");
        }
        $image = 'https://deeplol-ddragon-cdn.deeplol.gg/cdn/'. $version.'/img/'.$item3.'/'.$item4.'?w=64&h=64&f=webp';

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $image,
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
        header('Content-Type: image/x-png'); //or whatever
    }

    public function uploadImage() {
        $url = "https://lmssplus.org".$this->input->get('url');

        $name = $this->input->get('name');
        $folder = $this->input->get('folder');
        if (file_exists('assets/images/'.$folder.'/'.$name)) { 
           return true;
        }
        $url =  $url.$name;
        file_put_contents('assets/images/'.$folder.'/'.$name, file_get_contents($url));
    }
}
