<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use System\Drivers\Cache\UriCache;
use App\Models\EducationModel;
use App\Models\UsersModel;

class SettingsController extends BackendController
{
    protected $slug;
    protected $limit;
    protected $name;
    protected $folder_view;
    protected $folder_uploads;

    public function __construct()
    {
        error_reporting(0);
        
        $this->countBooking();
        $this->initSettings();
        
        load_helpers(['frontend']);
        //init cache for all function at this Controller.
        $this->slug             = 'settings';
        $this->folder_view      = 'settings';
        $this->folder_uploads   = 'public/uploads/img/settings/';
        $this->name             = 'Cài đặt';
        $this->limit            = 10;

    }

    public function index($paged = 1)
    {
        $this->addHead();
        Render::asset('js', 'js/settings.js', ['area' => 'backend', 'location' => 'footer']);
        
        $mainModel = new EducationModel('fat_' . $this->slug);
        $item = $mainModel->getById(1);
        
        $usersModel = new UsersModel();
        $user = $usersModel->getUserById(Session::get('user_id'));
            
        $this->data('title', 'Cài đặt');
        $this->data('slug', $this->slug);
        $this->data('item', $item);
        $this->data('user', $user);
        $this->data('csrf_token', Session::csrf_token(600));
        $result = Render::html('Backend/settings/index', $this->data);
        echo $result;

    }
    
     public function save()
    {
        if (HAS_POST('csrf_token')) {
            $id = S_POST('id');
            $csrf_token = S_POST('csrf_token') ?? '';
            if (!Session::csrf_verify($csrf_token)) {
                Session::flash('error', 'Có lỗi xảy ra!!!');
                redirect(auth_url($this->slug));
            }
            
            $type = S_POST('type');
            $data = [];
            switch($type){
                case 'website':
                    $data = [
                        'name'              => S_POST('name'),
                        'about'             => S_POST('about'),
                        'description'       => $_POST['description'],
                        'slogan'            => $_POST['slogan'],
                        'copyright'         => S_POST('copyright'),
                        'start_year'        => S_POST('start_year'),
                        'start_date'        => S_POST('start_date'),
                        'number_student'    => S_POST('number_student'),
                        'number_reward'     => S_POST('number_reward'),
                    ];
                    break;
                case 'service':
                    $result_service = array_map(function($name, $content, $icon) {
                        return [
                            'name' => $name,
                            'content' => $content,
                            'icon' => $icon
                        ];
                    }, array_column($_POST['service'], 'name'), array_column($_POST['service'], 'content'), array_column($_POST['service'], 'icon'));
                    $service  = json_encode($result_service);
                    $data = [
                        'service'           => $service
                    ];
                    break;
                case 'mission':
                    $mission    = json_encode(S_POST('mission'));
                    $view       = json_encode(S_POST('view'));
                    $value      = json_encode(S_POST('value'));
                    $data = [
                        'mission'           => $mission,
                        'view'              => $view,
                        'value'             => $value,
                    ];
                    break;
                case 'contact':
                    $phone  = json_encode(S_POST('phone'));
                    $email  = json_encode(S_POST('email'));
                    
                    $result_social = array_map(function($name, $link) {
                        return [
                            'name' => $name,
                            'link' => $link,
                        ];
                    }, array_column($_POST['social'], 'name'), array_column($_POST['social'], 'link'));
                    $social  = json_encode($result_social);
                    
                    $data = [
                        'phone'             => $phone,
                        'iframe'            => $_POST['iframe'],
                        'address'           => S_POST('address'),
                        'email'             => $email,
                        'social'            => $social,
                    ];
                    break;
                case 'script':
                    $result_license = array_map(function($name, $by, $number, $date, $description) {
                        return [
                            'name' => $name,
                            'by' => $by,
                            'number' => $number,
                            'date' => $date,
                            'description' => $description
                        ];
                    }, array_column($_POST['license'], 'name'), array_column($_POST['license'], 'by'), array_column($_POST['license'], 'number'),  array_column($_POST['license'], 'date'), array_column($_POST['license'], 'description'));
                    
                    $result_accreditation = array_map(function($name, $type, $by, $date, $description) {
                        return [
                            'name' => $name,
                            'type' => $type,
                            'by' => $by,
                            'date' => $date,
                            'description' => $description
                        ];
                    }, array_column($_POST['accreditation'], 'name'), array_column($_POST['accreditation'], 'type'), array_column($_POST['accreditation'], 'by'),  array_column($_POST['accreditation'], 'date'), array_column($_POST['accreditation'], 'description'));
                    
                    $license        = json_encode($result_license);
                    $accreditation  = json_encode($result_accreditation);
                    
                    $data = [
                        'license'           => $license,
                        'accreditation'     => $accreditation,
                    ];
                    break;
            }

            
            
           
            $mainModel = new EducationModel('fat_' . $this->slug);
            
            // FILES
            if($type == 'website') {
                if ($_FILES['logo']["error"] == 0 && $_FILES['logo']["name"] != '') {
                    $src = $_FILES['logo']['tmp_name'];
                    $originalName = $_FILES['logo']['name'];
                    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                    
                    if (!file_exists($this->folder_uploads)) {
                        mkdir($this->folder_uploads, 0777, true);
                    } 
                    
                    $newName = substr(bin2hex(random_bytes(10)), 0, 10) . '.webp';
                    
                    while (file_exists($this->folder_uploads . $newName)) {
                        $newName = substr(bin2hex(random_bytes(10)), 0, 10) . '.webp';
                    } 
                    
                    $destination =  $this->folder_uploads . $newName;
                    $data['logo'] = $newName;
        
                    if ($ext !== 'webp') {
                        switch ($ext) {
                            case 'jpg':
                            case 'jpeg':
                                $img = imagecreatefromjpeg($src);
                                break;
                            case 'png':
                                $img = imagecreatefrompng($src);
                                imagepalettetotruecolor($img);
                                imagealphablending($img, true);
                                imagesavealpha($img, true);
                                break;
                            case 'gif':
                                $img = imagecreatefromgif($src);
                                break;
                        }
                        
                        imagewebp($img, $destination, 20);
                    } else {
                        copy($src, $destination);
                    }
                   
        
                    $hidden_picture = $this->folder_uploads . S_POST('hidden_picture');
                
                    if($id > 0){
                        if (file_exists($hidden_picture)) {
                            unlink($hidden_picture);
                        }
                    }
                } 
        
                if( $_FILES['logo']["name"] == ''){
                    unset($data['logo']);
                }
            }
            
            $mainModel->editPost('fat_' . $this->slug, $id, $data);
            Session::flash('success', 'Cập nhật thành công!!!');
        }
        
        redirect(auth_url($this->slug . '/index'));
    }
    
    public function cache()
    {
        $folderToDelete = ROOT_PATH . '/writeable/cache';
        if ($this->deleteFolder($folderToDelete)) {
            $response = [
                'status' => 'success',
            ];
        } else {
            $response = [
                'status' => 'fail',
            ];
        }
        
        // Xuất JSON
        echo json_encode($response);

    }
    
    public function deleteFolder($folderPath) {
        if (!is_dir($folderPath)) {
            return false; // Không phải thư mục
        }
    
        // Duyệt tất cả file và thư mục con
        $items = scandir($folderPath);
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
    
            $path = $folderPath . DIRECTORY_SEPARATOR . $item;
    
            if (is_dir($path)) {
                // Đệ quy nếu là thư mục
                $this->deleteFolder($path);
            } else {
                // Xóa file
                unlink($path);
            }
        }
    
        // Sau khi xóa hết bên trong, xóa thư mục chính
        return rmdir($folderPath);
    }
}
