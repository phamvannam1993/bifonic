<?php
error_reporting(1);
defined('BASEPATH') or exit('No direct script access allowed');
class PageMeta extends CI_Controller
{
    public function __construct() {
        parent::__construct();
        $this->load->model(['Madmin', 'MPageMeta']);
        $this->load->database();
        $this->load->helper(array('form', 'url'));
        $this->load->helper(['url', 'func_helper', 'images']);
        $this->load->library(['session', 'pagination311', 'upload']);
        if (!admin()) { 
            redirect('/admin/login/');
        }
    }

    public function form($id = 0) {
        $data['content'] = '/back-end/page_meta/form';
        $data['id'] = $id;
        $post = $this->input->post("post");
        if(!empty($post)) {
            $content = preg_replace('/(<[^>]+) id=".*?"/i', '$1', $post['content']);
            $post['content'] = preg_replace('/(<[^>]+) style=".*?"/i', '$1', $content);
            if (isset($_FILES['image']) && $_FILES['image']['name'] !== "") {
                $folder = "assets/uploads/pages";
                $post["image"] = $this->putFile($_FILES["image"], $folder, "image");
            }
            if($id == 0) {
                $post['created_at'] = date('Y-m-d H:i:s');
            }
            $post['updated_at'] = date('Y-m-d H:i:s');
            try {
                if($id > 0) {
                    $this->Madmin->update("id = $id", $post,"page_meta");
                } else {
                    $this->Madmin->insert($post,'page_meta');
                }
                redirect('/admin/page_meta');
            } catch(Exception $ex) {
               echo $ex;
               die;
            }
            
        }
        if($id > 0) {
            $post = $this->Madmin->get_by("id=$id", "page_meta");
            $data["post"] = $post;
        }
        $this->load->view('admin/index', $data);
    }

    function putFile($file, $folder, $name)
    {
        $time = time();
        if ($file['name'] !== "") {
            $ext = getExtensionFile($file['name']);
            if (empty($ext)) {
                return "";
            }
            $fileName = $time . $ext;
            $config['file_name'] = $fileName;
            $config['upload_path'] = $folder;
            $config['allowed_types'] = '*';
            $this->load->library('upload', $config);
            $this->upload->initialize($config);
            if (!$this->upload->do_upload($name)) {
                $error = array('error' => $this->upload->display_errors());
            }
            return $config['upload_path'] . '/' . $fileName;
        }
        return "";
    }

    public function delete() {
        try {
            $id = $this->input->post("id");
            $this->MPost->delete($id);
            echo json_encode(["success" => true, "message" => "Xóa thành công"]);
        } catch(\Exception $ex) {
            echo json_encode(["success" => false, "message" => "Xóa thất bại"]);
        }
    }

    public function detail($slug) {
        $data['canonical'] = full_path();
        $post = $this->MPost->getOneBy(["slug" => $slug]);
        if(empty($post)) {
            
            set_status_header(404);
            return $this->load->view('errors/html/error_404');
            redirect("/");
        }
        $list = $this->MPost->get([]);
        $data['title'] = $post->title;
        $data["description"] = $post->meta_des;
        $data["keyword"] = $post->keyword;
        $data['post'] = $post;
        $data['categories'] = $list;
        $this->load->view('front-end/page_meta/detail', $data);
    }

    public function index() {
        $data['title'] = "Danh sách page meta";
        $page = $this->input->get('page') ? $this->input->get('page') : 1; 
        $perPage = $this->input->get('limit') ? $this->input->get('limit') : 50; // số mục mỗi trang
        $search = $this->input->get('search') ? $this->input->get('search') : ""; 
        $total = $this->MPageMeta->count_all(['search' => $search]); // tổng số mục
        $totalPage = ceil($total / $perPage);

        // Tính vị trí mục đầu và cuối trên trang hiện tại
        $firstItem = ($page - 1) * $perPage + 1;
        $lastItem = min($firstItem + $perPage - 1, $total);

        // Tạo URL phân trang
        function pageUrl($p) {
            return '?page=' . $p;
        }
        $offset = ($page - 1) * $perPage;
        $persons = $this->MPageMeta->get(['limit' => $perPage, 'offset' => $offset, 'search' => $search]);
        $previousPageUrl = $page > 1 ? pageUrl($page - 1) : null;
        $nextPageUrl = $page < $totalPage ? pageUrl($page + 1) : null;

        // Tạo danh sách trang sẽ hiển thị
        $pagesToShow = [];

        if ($totalPage <= 5) {
            // Nếu <= 5 trang thì hiển thị hết
            for ($i = 1; $i <= $totalPage; $i++) {
                $pagesToShow[] = $i;
            }
        } else {
            // Luôn hiển thị trang 1
            $pagesToShow[] = 1;

            // Các trang ở giữa
            $start = max(2, $page - 1);
            $end = min($totalPage - 1, $page + 1);

            if ($start > 2) {
                $pagesToShow[] = '...';
            }

            for ($i = $start; $i <= $end; $i++) {
                $pagesToShow[] = $i;
            }

            if ($end < $totalPage - 1) {
                $pagesToShow[] = '...';
            }
            // Luôn hiển thị trang cuối
            $pagesToShow[] = $totalPage;
        }
        $data['datas'] = $persons;
        $data['lastItem'] = $lastItem;
        $data['page'] = $page;
        $data['search'] = $search;
        $data['pagesToShow'] = $pagesToShow; 
        $data['perPage'] = $perPage;
        $data['totalPage'] = $totalPage;
        $data['firstItem'] = $firstItem;
        $data['nextPageUrl'] = $nextPageUrl;
        $data['previousPageUrl'] = $previousPageUrl;
        $data['content'] = '/back-end/page_meta/index';
        $this->load->view('admin/index', $data);
    }
}
