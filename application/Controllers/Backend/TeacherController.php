<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use System\Libraries\Security;
use System\Drivers\Cache\UriCache;
use App\Models\EducationModel;
use App\Models\UsersModel;

class TeacherController extends BackendController
{
    protected $cache;
    protected $slug;
    protected $limit;
    protected $name;
    protected $folder_view;
    protected $folder_uploads;
    protected $admin_user;

    public function __construct()
    {
        error_reporting(0);
        load_helpers(['frontend']);
        
        $this->initSettings();
        $this->countBooking();
        $this->user_admin = $this->getUserLogin(Session::get('user_id'));

        $this->slug             = 'teacher';
        $this->slug_pagination  = 'teacher';
        $this->folder_view      = 'teacher';
        $this->folder_uploads   = 'public/uploads/img/teacher/';
        $this->name             = 'Giảng viên';
        $this->limit            = 2;

        
        $cache_gzip = option('cache_gzip') ?? 0;
        $this->cache = new UriCache($cache_gzip, 'html');
        $this->cache->cacheLogin(true); 
        $this->cache->cacheMobile(false); 
    }

    public function index()
    {
        $this->addHead();
        
        $paged = 1;
     
        $mainModel = new EducationModel('fat_' . $this->slug);
        
        $where = 'deleted is ?';
        $params = array(null);
        $order = 'id DESC';
        
        if(S_GET('q') != null){
            $where .= " AND (fullname LIKE ? OR username LIKE ? OR email LIKE ? OR birthday LIKE ? OR phone LIKE ? )";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('status') != 'default' && S_GET('status') != null){
            $where .= " AND (status = ?)";
            $params[] = S_GET('status');
        }
        
        if(S_GET('sort_field') != 'default' && S_GET('sort_value') != 'default' && S_GET('sort_value') != null && S_GET('sort_field') != null){
            $order = S_GET('sort_field') . " " . S_GET('sort_value');
        }
            
        $items = $mainModel->ListsFields('*', $where, $params, $order, $paged, $this->limit);
        $this->data('items', $items);
    
        
        $this->data('title', 'Giảng viên');
        $this->data('table_title', 'Danh sách giảng viên');
        $this->data('paged', $paged);
        $this->data('keyword', S_GET('q') ?? '');
        $this->data('status_selected', S_GET('status') ?? 'default');
        $this->data('field_selected', S_GET('sort_field') ?? 'id');
        $this->data('value_selected', S_GET('sort_value') ?? 'default');
        $this->data('slug', $this->slug);
        $this->data('slug_pagination', $this->slug_pagination);

        $result = Render::html('Backend/' . $this->folder_view . '/index', $this->data);
        echo $result;
    }

    public function paged($paged = 1)
    {
        $this->addHead();

        $mainModel = new EducationModel('fat_' . $this->slug);
        $where = 'deleted is ?';
        $params = array(null);
        $order = 'id DESC';
        if(S_GET('q') != null){
            $where .= " AND (fullname LIKE ? OR username LIKE ? OR email LIKE ? OR birthday LIKE ? OR phone LIKE ? )";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('status') != 'default' && S_GET('status') != null){
            $where .= " AND (status = ?)";
            $params[] = S_GET('status');
        }
        
        if(S_GET('sort_field') != 'default' && S_GET('sort_value') != 'default' && S_GET('sort_value') != null && S_GET('sort_field') != null){
            $order = S_GET('sort_field') . " " . S_GET('sort_value');
        }
        

        $items = $mainModel->ListsFields('*', $where, $params, $order, $paged, $this->limit);
        
        $this->data('title', 'Giảng viên');
        $this->data('table_title', 'Danh sách giảng viên');
        $this->data('items', $items);
        $this->data('keyword', S_GET('q') ?? '');
        $this->data('status_selected', S_GET('status') ?? 'default');
        $this->data('field_selected', S_GET('sort_field') ?? 'id');
        $this->data('value_selected', S_GET('sort_value') ?? 'default');
        $this->data('paged', $paged);
        $this->data('slug', $this->slug);
        $this->data('slug_pagination', $this->slug_pagination);
        
        
        $result = Render::html('Backend/' . $this->folder_view . '/index', $this->data);
            echo $result;
    }

    public function form($id = 0)
    {
        $this->addHead();

        $table_title = $id == 0 ? 'Thêm mới giảng viên' : 'Chỉnh sửa giảng viên';
        
        $mainModel = new EducationModel('fat_' . $this->slug);
        $item = $mainModel->getById($id);
        

        $this->data('title', $table_title);
        $this->data('form_title', $table_title);
        $this->data('item', $item);
        $this->data('slug', $this->slug);
        $this->data('slug_pagination', $this->slug_pagination);
        $this->data('id', $id);
        $this->data('csrf_token', Session::csrf_token(600));

        $result = Render::html('Backend/' . $this->folder_view . '/form', $this->data);
        echo $result;
    }

    public function save()
    {
        if (HAS_POST('csrf_token')) {
            $id = S_POST('id');
            $csrf_token = S_POST('csrf_token') ?? '';
            if (!Session::csrf_verify($csrf_token)) {
                Session::flash('error', 'Có lỗi xảy ra!!!');
                redirect(auth_url($this->slug . '/form/' . $id));
            }

            $result_social = array_map(function($name, $link) {
                return [
                    'name' => $name,
                    'link' => $link,
                ];
            }, array_column($_POST['social'], 'name'), array_column($_POST['social'], 'link'));
            $social  = json_encode($result_social);
        
            $data = [
                'name'              => S_POST('name'),
                'expertise'         => S_POST('expertise'),
                'email'             => S_POST('email'),
                'status'            => S_POST('status'),
                'birthday'          => S_POST('birthday'),
                'start_work'        => S_POST('start_work'),
                'position'          => S_POST('position'),
                'phone'             => S_POST('phone'),
                'description'       => $_POST['description'],
                'social'            => $social,
                'degree'            => json_encode($_POST['degree']),
                'achievement'       => json_encode($_POST['achievement']),
                'experience'        => json_encode($_POST['experience']),
            ];
            
            if($data['status'] == 'default')  {
                Session::flash('error', 'Vui lòng chọn trạng thái!!!');
                redirect(auth_url($this->slug . '/form/' . $id));
            }
            
            $mainModel = new EducationModel('fat_' . $this->slug);
            
            // FILES
            if ($_FILES['avatar']["error"] == 0 && $_FILES['avatar']["name"] != '') {
                $src = $_FILES['avatar']['tmp_name'];
                $originalName = $_FILES['avatar']['name'];
                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                
                if (!file_exists($this->folder_uploads)) {
                    mkdir($this->folder_uploads, 0777, true);
                } 
                
                $newName = substr(bin2hex(random_bytes(10)), 0, 10) . '.webp';
                
                while (file_exists($this->folder_uploads . $newName)) {
                    $newName = substr(bin2hex(random_bytes(10)), 0, 10) . '.webp';
                } 
                
                $destination =  $this->folder_uploads . $newName;
                $data['avatar'] = $newName;
    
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
    
            if( $_FILES['avatar']["name"] == ''){
                unset($data['avatar']);
            }

            if($id > 0 ){
                $data['modified'] = date('Y-m-d H:i:s');
                $data['modified_by'] = $this->user_admin['fullname'];
                $mainModel->editPost('fat_' . $this->slug, $id, $data);
                Session::flash('success', 'Cập nhật ' . $this->name . ' thành công!!!');
            } else {
                $data['created'] = date('Y-m-d H:i:s');
                $data['created_by'] = $this->user_admin['fullname'];
                $id = $mainModel->addPost('fat_' . $this->slug, $data);
                Session::flash('success', 'Thêm ' . $this->name . ' thành công!!!');
            }
        }

        redirect(auth_url($this->slug . '/form/' . $id));
    }
    
    public function status($status, $id)
    {
        $current_status = $status == 'active' ? 'inactive' : 'active';
        $mainModel = new EducationModel('fat_' . $this->slug);
        $mainModel->editPost('fat_' . $this->slug, $id, [
            'status' => $current_status,
            'modified' => date('Y-m-d H:i:s'),
            'modified_by' => $this->user_admin['fullname']
        ]);
        $response = [
            'success' => true,
            'status'  => $status,
            'href'    => auth_url($this->slug . '/status/' . $current_status . '/' . $id),
        ];
        
        // Xuất JSON
        echo json_encode($response);
    }
    
    public function trash_list()
    {
        $this->addHead();
        
        $paged = 1;
     
        $mainModel = new EducationModel('fat_' . $this->slug);
        
        $where = 'deleted <> ?';
        $params = [''];
        $order = 'id DESC';
        if(S_GET('q') != null){
            $where .= " AND (fullname LIKE ? OR username LIKE ? OR email LIKE ? OR birthday LIKE ? OR phone LIKE ? )";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('status') != 'default' && S_GET('status') != null){
            $where .= " AND (status = ?)";
            $params[] = S_GET('status');
        }
        
        if(S_GET('sort_field') != 'default' && S_GET('sort_value') != 'default' && S_GET('sort_value') != null && S_GET('sort_field') != null){
            $order = S_GET('sort_field') . " " . S_GET('sort_value');
        }
        
        
        $items = $mainModel->ListsFields('*', $where, $params, $order, $paged, $this->limit);
        $this->data('items', $items);
    
        
        $this->slug_pagination = $this->slug . '/trash/list';
        
        $this->data('title', 'Danh mục');
        $this->data('table_title', 'Thùng rác bài viết');
        $this->data('paged', $paged);
        $this->data('keyword', S_GET('q') ?? '');
        $this->data('status_selected', S_GET('status') ?? 'default');
        $this->data('field_selected', S_GET('sort_field') ?? 'id');
        $this->data('value_selected', S_GET('sort_value') ?? 'default');
        $this->data('slug', $this->slug);
        $this->data('slug_pagination', $this->slug_pagination);

        $result = Render::html('Backend/' . $this->folder_view . '/trash', $this->data);
        echo $result;
    }
    
    public function trash_paged($paged = 1)
    {
        $this->addHead();

        $mainModel = new EducationModel('fat_' . $this->slug);
        $where = 'deleted <> ?';
        $params = [''];
        $order = 'id DESC';
        if(S_GET('q') != null){
            $where .= " AND (fullname LIKE ? OR username LIKE ? OR email LIKE ? OR birthday LIKE ? OR phone LIKE ? )";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('status') != 'default' && S_GET('status') != null){
            $where .= " AND (status = ?)";
            $params[] = S_GET('status');
        }
        
        if(S_GET('sort_field') != 'default' && S_GET('sort_value') != 'default' && S_GET('sort_value') != null && S_GET('sort_field') != null){
            $order = S_GET('sort_field') . " " . S_GET('sort_value');
        }

        $items = $mainModel->ListsFields('*', $where, $params, $order, $paged, $this->limit);
        
        $this->slug_pagination = $this->slug . '/trash/list';
    
        $this->data('title', 'Danh mục');
        $this->data('table_title', 'Thùng rác giảng viêng');
        $this->data('items', $items);
        $this->data('keyword', S_GET('q') ?? '');
        $this->data('status_selected', S_GET('status') ?? 'default');
        $this->data('field_selected', S_GET('sort_field') ?? 'id');
        $this->data('value_selected', S_GET('sort_value') ?? 'default');
        $this->data('paged', $paged);
        $this->data('slug', $this->slug);
        $this->data('slug_pagination', $this->slug_pagination);
        $result = Render::html('Backend/' . $this->folder_view . '/trash', $this->data);
        echo $result;
    }
    
    public function trash_remove($id)
    {
        $mainModel = new EducationModel('fat_' . $this->slug);
        $data['deleted'] = date('Y-m-d H:i:s');
        $data['deleted_by'] = $this->user_admin['fullname'];
        $mainModel->editPost('fat_' . $this->slug, $id, $data);
        
        $response = [
            'success' => true,
            'id'      => $id,
        ];
        
        // Xuất JSON
        echo json_encode($response);
    }
    
     public function restore($id)
    {
        $mainModel = new EducationModel('fat_' . $this->slug);
        $data['deleted'] = null;
        $data['deleted_by'] = null;
        $mainModel->editPost('fat_' . $this->slug, $id, $data);
        $response = [
            'success' => true,
            'id'      => $id,
        ];
        
        // Xuất JSON
        echo json_encode($response);
    }

    public function delete($id)
    {
        $mainModel = new EducationModel('fat_' . $this->slug);
        $item = $mainModel->getById($id);

        if($item['avatar'] != null){
            $file_path = $this->folder_uploads . $item['avatar'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
        
        $mainModel->deletePost( 'fat_' . $this->slug, $id); 
        $response = [
            'success' => true,
            'id'      => $id,
        ];
        
        // Xuất JSON
        echo json_encode($response);
    }
}
