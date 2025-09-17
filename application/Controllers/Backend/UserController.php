<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use System\Libraries\Security;
use System\Drivers\Cache\UriCache;
use App\Models\EducationModel;
use App\Models\UsersModel;

class UserController extends BackendController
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

        $this->slug             = 'user';
        $this->slug_pagination  = 'user';
        $this->folder_view      = 'user';
        $this->folder_uploads   = 'public/uploads/img/user/';
        $this->name             = 'Người dùng';
        $this->limit            = 10;

        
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
        
        $where = 'deleted is ? AND id <> ?';
        $params = array(null, Session::get('user_id'));
        $order = 'id DESC';
        
        if(S_GET('q') != null){
            $where .= " AND (fullname LIKE ? OR username LIKE ? OR email LIKE ? OR phone LIKE ? OR address LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('group_id') != 'default' && S_GET('group_id') != null){
            $where .= " AND (group_id = ?)";
            $params[] = S_GET('group_id');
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
        
        $groupModel = new EducationModel('fat_group');
        $groups = $groupModel->getAllPosts('fat_group');
        
        $this->data('title', 'Người dùng');
        $this->data('table_title', 'Danh sách người dùng');
        $this->data('paged', $paged);
        $this->data('keyword', S_GET('q') ?? '');
        $this->data('group_selected', S_GET('group_id') ?? 'default');
        $this->data('status_selected', S_GET('status') ?? 'default');
        $this->data('field_selected', S_GET('sort_field') ?? 'id');
        $this->data('value_selected', S_GET('sort_value') ?? 'default');
        $this->data('slug', $this->slug);
        $this->data('groups', $groups);
        $this->data('slug_pagination', $this->slug_pagination);

        $result = Render::html('Backend/' . $this->folder_view . '/index', $this->data);
        echo $result;
    }

    public function paged($paged = 1)
    {
        $this->addHead();

        $mainModel = new EducationModel('fat_' . $this->slug);
        $where = 'deleted is ? AND id <> ?';
        $params = array(null, Session::get('user_id'));
        $order = 'id DESC';
         
        if(S_GET('q') != null){
            $where .= " AND (fullname LIKE ? OR username LIKE ? OR email LIKE ? OR phone LIKE ? OR address LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('group_id') != 'default' && S_GET('group_id') != null){
            $where .= " AND (group_id = ?)";
            $params[] = S_GET('group_id');
        }
        
        if(S_GET('status') != 'default' && S_GET('status') != null){
            $where .= " AND (status = ?)";
            $params[] = S_GET('status');
        }
        
        if(S_GET('sort_field') != 'default' && S_GET('sort_value') != 'default' && S_GET('sort_value') != null && S_GET('sort_field') != null){
            $order = S_GET('sort_field') . " " . S_GET('sort_value');
        }
        

        $items = $mainModel->ListsFields('*', $where, $params, $order, $paged, $this->limit);
        
        $groupModel = new EducationModel('fat_group');
        $groups = $groupModel->getAllPosts('fat_group');

        
        $this->data('title', 'Người dùng');
        $this->data('table_title', 'Danh sách người dùng');
        $this->data('items', $items);
        $this->data('groups', $groups);
        $this->data('keyword', S_GET('q') ?? '');
        $this->data('group_selected', S_GET('group_id') ?? 'default');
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
        if($id == Session::get('user_id')){
            redirect(auth_url('account'));
        }

        $table_title = $id == 0 ? 'Thêm mới người dùng' : 'Chỉnh sửa người dùng';
        
        $mainModel = new EducationModel('fat_' . $this->slug);
        $item = $mainModel->getById($id);
        
        $groupModel = new EducationModel('fat_group');
        $groups = $groupModel->getPostAllByQuery('fat_group', " ORDER BY name ASC");

        $this->data('title', $table_title);
        $this->data('form_title', $table_title);
        $this->data('item', $item);
        $this->data('groups', $groups);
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

            $data = [
                'fullname'              => S_POST('fullname'),
                'username'              => S_POST('username'),
                'email'              => S_POST('email'),
                'status'            => S_POST('status'),
                'birthday'            => S_POST('birthday'),
                'phone'            => S_POST('phone'),
                'address'            => S_POST('address'),
                'group_id'           => S_POST('group_id'),
            ];
            
            if($data['status'] == 'default')  {
                Session::flash('error', 'Vui lòng chọn trạng thái!!!');
                redirect(auth_url($this->slug . '/form/' . $id));
            }
            
            if($data['group_id'] == 'default')  {
                Session::flash('error', 'Vui lòng chọn nhóm người dùng!!!');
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
                $checkName = $mainModel->getPostSingleByQuery('fat_user', " WHERE username = '{$data['username']}'  OR email = '{$data['email']}' AND id <> $id");
                if(!empty($checkName)) {
                    Session::flash('error', 'Username hoặc Email đã tồn tại!!!');
                    redirect(auth_url('account'));
                }
                $data['modified'] = date('Y-m-d H:i:s');
                $data['modified_by'] = $this->user_admin['fullname'];
                $mainModel->editPost('fat_' . $this->slug, $id, $data);
                Session::flash('success', 'Cập nhật ' . $this->name . ' thành công!!!');
            } else {
                $checkName = $mainModel->getPostSingleByQuery('fat_' . $this->slug, " WHERE username = '{$data['username']}'  OR email = '{$data['email']}'");
                if(!empty($checkName)) {
                    Session::flash('error', 'Username hoặc Email đã tồn tại!!!');
                    redirect(auth_url($this->slug . '/form/' . $id));
                }
            
                $data['created'] = date('Y-m-d H:i:s');
                $data['created_by'] = $this->user_admin['fullname'];
                $id = $mainModel->addPost('fat_' . $this->slug, $data);
                Session::flash('success', 'Thêm ' . $this->name . ' thành công!!!');
            }
        }

        redirect(auth_url($this->slug . '/form/' . $id));
    }
    
    public function password($id = 0)
    {
        $this->addHead();
        
        if($id == Session::get('user_id')){
            redirect(auth_url('account'));
        }

        $table_title = 'Thay đổi password';
        
        if (HAS_POST('csrf_token')) {
            $csrf_token = S_POST('csrf_token') ?? '';
            if (!Session::csrf_verify($csrf_token)) {
                Session::flash('error', 'Có lỗi xảy ra!!!');
                redirect(auth_url($this->slug . '/password/' . $id));
            }
            
            $password = md5(S_POST('current_password'));
            
            $mainModel = new EducationModel('fat_' . $this->slug);
            $checkUser = $mainModel->getPostSingleByQuery('fat_' . $this->slug, " WHERE id = {$id}  AND password = '{$password}'");
            
            if(empty($checkUser)){
                Session::flash('error', 'Mật khẩu hiện tại không đúng!!!');
                redirect(auth_url($this->slug . '/password/' . $id));
            }
            
            if(S_POST('password') != S_POST('confirm_password')){
                Session::flash('error', 'Nhập lại mật khẩu không khớp!!!');
                redirect(auth_url($this->slug . '/password/' . $id));
            }
            
            $data['modified'] = date('Y-m-d H:i:s');
            $data['modified_by'] = $this->user_admin['fullname'];
            $data['password'] = md5(S_POST('password'));
            $mainModel->editPost('fat_' . $this->slug, $id, $data);
            Session::flash('success', 'Cập nhật mật khẩu thành công!!!');
        }
        
        
        
        $this->data('title', $table_title);
        $this->data('form_title', $table_title);
        $this->data('slug', $this->slug);
        $this->data('slug_pagination', $this->slug_pagination);
        $this->data('id', $id);
        $this->data('csrf_token', Session::csrf_token(600));

        $result = Render::html('Backend/' . $this->folder_view . '/password', $this->data);
        echo $result;
    }

    public function status($status, $id)
    {
        $current_status = $status == 'active' ? 'inactive' : 'active';
        $mainModel = new EducationModel('fat_' . $this->slug);
        if($id == 1){
            $response = [
                'success' => false,
                'message' => 'Đây là tài khoản mặc định, không thể thay đổi trạng thái!!!',
                'id'      => $id,
            ];
        } else {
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
        }
       
        
        // Xuất JSON
        echo json_encode($response);
    }
    
    public function trash_list()
    {
        if($id == Session::get('user_id')){
            redirect(auth_url('account'));
        }
        
        $this->addHead();
        
        $paged = 1;
     
        $mainModel = new EducationModel('fat_' . $this->slug);
        
        $where = 'deleted is ? AND id <> ?';
        $params = array(null, Session::get('user_id'));
        $order = 'id DESC';
        if(S_GET('q') != null){
            $where .= " AND (fullname LIKE ? OR username LIKE ? OR email LIKE ? OR phone LIKE ? OR address LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('group_id') != 'default' && S_GET('group_id') != null){
            $where .= " AND (group_id = ?)";
            $params[] = S_GET('group_id');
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
        
        $groupModel = new EducationModel('fat_group');
        $groups = $groupModel->getAllPosts('fat_group');
        
        $this->slug_pagination = $this->slug . '/trash/list';
        
        $this->data('title', 'Danh mục');
        $this->data('table_title', 'Thùng rác người dùng');
        $this->data('paged', $paged);
        $this->data('groups', $groups);
        $this->data('keyword', S_GET('q') ?? '');
        $this->data('group_selected', S_GET('group_id') ?? 'default');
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
        $where = 'deleted is ? AND id <> ?';
        $params = array(null, Session::get('user_id'));
        $order = 'id DESC';
        if(S_GET('q') != null){
            $where .= " AND (fullname LIKE ? OR username LIKE ? OR email LIKE ? OR phone LIKE ? OR address LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('group_id') != 'default' && S_GET('group_id') != null){
            $where .= " AND (group_id = ?)";
            $params[] = S_GET('group_id');
        }
        
        if(S_GET('status') != 'default' && S_GET('status') != null){
            $where .= " AND (status = ?)";
            $params[] = S_GET('status');
        }
        
        if(S_GET('sort_field') != 'default' && S_GET('sort_value') != 'default' && S_GET('sort_value') != null && S_GET('sort_field') != null){
            $order = S_GET('sort_field') . " " . S_GET('sort_value');
        }

        $items = $mainModel->ListsFields('*', $where, $params, $order, $paged, $this->limit);
        
        $groupModel = new EducationModel('fat_group');
        $groups = $groupModel->getAllPosts('fat_group');
        
        $this->slug_pagination = $this->slug . '/trash/list';
    
        $this->data('title', 'Danh mục');
        $this->data('table_title', 'Thùng rác người dùng');
        $this->data('items', $items);
        $this->data('groups', $groups);
        $this->data('keyword', S_GET('q') ?? '');
        $this->data('group_selected', S_GET('group_id') ?? 'default');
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
        
        if($id == 1){
            $response = [
                'success' => false,
                'message' => 'Đây là tài khoản mặc định, không thể xóa!!!',
                'id'      => $id,
            ];
        } else {
            $mainModel->editPost('fat_' . $this->slug, $id, $data);
        
            $response = [
                'success' => true,
                'id'      => $id,
            ];
        }
       
        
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
    
    public function logout()
    {
        // Xóa session và cookie
        Session::destroy();
        redirect(auth_url('user/login'));
    }

    public function login()
    {
         $this->addHead();
        //Buoc validate neu co request login.
         if (HAS_POST('csrf_token')) {
            $csrf_token = S_POST('csrf_token') ?? '';
            if (!Session::csrf_verify($csrf_token)) {
                Session::flash('error', 'Có lỗi xảy ra!!!');
                redirect(user_url('login'));
            }
            
            $username = S_POST('username');
            $password = md5(S_POST('password'));
            
            $mainModel = new EducationModel('fat_user');
            $checkUser = $mainModel->getPostSingleByQuery("fat_user", " WHERE username = '{$username}' AND password = '{$password}' AND status = 'active' AND deleted is null AND group_id = 1");
          
            if(empty($checkUser)){
                Session::flash('error', 'Tài khoản không tồn tại!!!');
                redirect(auth_url($this->slug . '/login/' . $id));
            } else {
                Session::set('user_id', $checkUser['id']);
                redirect(auth_url());
            }
        }
        $this->data('title', 'Đăng nhập');
        $this->data('csrf_token', Session::csrf_token(600));
        $result = Render::html('Backend/' . $this->folder_view . '/login', $this->data);
        
        echo $result;
    }
}
