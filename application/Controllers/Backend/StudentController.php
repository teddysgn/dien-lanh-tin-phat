<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use System\Libraries\Security;
use System\Drivers\Cache\UriCache;
use App\Models\EducationModel;
use App\Models\UsersModel;

class StudentController extends BackendController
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

        $this->slug             = 'student';
        $this->slug_pagination  = 'student';
        $this->folder_view      = 'student';
        $this->folder_uploads   = 'public/uploads/img/user/';
        $this->name             = 'Học viên';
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
     
        $mainModel = new EducationModel('fat_user');
        
        $where = 'deleted is ?';
        $params = [null];
        
        $where .= ' AND group_id = ?';
        $params[] = "2";
        $order = 'id DESC';
        
         if(S_GET('q') != null){
            $where .= " AND (fullname LIKE ? OR username LIKE ? OR email LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('sort_field') != 'default' && S_GET('sort_value') != 'default' && S_GET('sort_value') != null && S_GET('sort_field') != null){
            $order = S_GET('sort_field') . " " . S_GET('sort_value');
        }
            
        $items = $mainModel->ListsFields('*', $where, $params, $order, $paged, $this->limit);
        $this->data('items', $items);
        
        $groupModel = new EducationModel('fat_group');
        $groups = $groupModel->getAllPosts('fat_group');
        
        $this->data('title', 'Học viên');
        $this->data('table_title', 'Danh sách học viên');
        $this->data('paged', $paged);
        $this->data('keyword', S_GET('q') ?? '');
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

        $mainModel = new EducationModel('fat_user');
        $where = 'deleted is ?';
        $params = [null];
        
        $where .= ' AND group_id = ?';
        $params[] = "2";
        $order = 'id DESC';
        
        if(S_GET('q') != null){
            $where .= " AND (fullname LIKE ? OR username LIKE ? OR email LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(S_GET('sort_field') != 'default' && S_GET('sort_value') != 'default' && S_GET('sort_value') != null && S_GET('sort_field') != null){
            $order = S_GET('sort_field') . " " . S_GET('sort_value');
        }
        

        $items = $mainModel->ListsFields('*', $where, $params, $order, $paged, $this->limit);
        
        $groupModel = new EducationModel('fat_group');
        $groups = $groupModel->getAllPosts('fat_group');

        
        $this->data('title', 'Học viên');
        $this->data('table_title', 'Danh sách học viên');
        $this->data('items', $items);
        $this->data('groups', $groups);
        $this->data('keyword', S_GET('q') ?? '');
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
        
        $table_title = $id == 0 ? 'Thêm mới học viên' : 'Chỉnh sửa học viên';
        
        if($id > 0){
            $userModel = new EducationModel('fat_user');
            $item = $userModel->getById($id);
            
            
            
            $studyModel = new EducationModel('fat_study');
            $studies = $studyModel->getPostAllByQuery('fat_study', " WHERE user_id = {$id} ORDER BY course_id ASC");
            
            $courseModel = new EducationModel('fat_course');
            $courses = $courseModel->getPostAllByQuery('fat_course', " ORDER BY name ASC");
           
            if(!empty($studies)){
                $mark = 0;
                foreach ($studies as $study) {
                    $mark += $study['mark'];
                }
                $average = round($mark / count($studies), 2);
            }
            
            $this->data('item', $item);
            $this->data('average', $average);
            $this->data('studies', $studies);
            $this->data('courses', $courses);
        }
        

        $this->data('title', $table_title);
        $this->data('form_title', $table_title);
        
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
            
            switch($_POST['type']){
                case 'study':
                    $data = array();
        
                    foreach($_POST['course_id'] as $key => $value){
                        $data[] = [
                            'id' => $_POST['schedule'][$key] ?? 0,
                            'course_id' => $value,
                            'schedule_id' => $_POST['schedule_id'][$key],
                            'user_id' => S_POST('id'),
                            'modified' => date('Y-m-d H:i:s'),
                            'modified_by' => $this->user_admin['fullname'],
                        ];
                    }
                    
                    $mainModel = new EducationModel('fat_study');
                    
                    foreach($data as $input){
                        if($input['id'] > 0){
                            $mainModel->editPost('fat_study', $input['id'], $input);
                        } else {
                            $mainModel->addPost('fat_study', $input);
                        }
                        
                    }
                    
                    Session::flash('success', 'Cập nhật thành công!!!');
                    
                    break;
                case 'info':
                    $data = [
                        'fullname'          => S_POST('fullname'),
                        'username'          => S_POST('username'),
                        'email'             => S_POST('email'),
                        'status'            => S_POST('status'),
                        'group_id'          => 2,
                        'birthday'          => S_POST('birthday'),
                        'phone'             => S_POST('phone'),
                        'address'           => S_POST('address'),
                    ];
                    
                    if($data['status'] == 'default')  {
                        Session::flash('error', 'Vui lòng chọn trạng thái!!!');
                        redirect(auth_url($this->slug . '/form/' . $id));
                    }
                    
                    $mainModel = new EducationModel('fat_user');
                    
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
                        $mainModel->editPost('fat_user', $id, $data);
                        Session::flash('success', 'Cập nhật ' . $this->name . ' thành công!!!');
                    } else {
                        $checkName = $mainModel->getPostSingleByQuery('fat_user', " WHERE username = '{$data['username']}'  OR email = '{$data['email']}'");
                        if(!empty($checkName)) {
                            Session::flash('error', 'Username hoặc Email đã tồn tại!!!');
                            redirect(auth_url($this->slug . '/form/' . $id));
                        }
                    
                        $data['created'] = date('Y-m-d H:i:s');
                        $data['created_by'] = $this->user_admin['fullname'];
                        $data['password']          = md5('username');
                        $id = $mainModel->addPost('fat_user', $data);
                        Session::flash('success', 'Thêm ' . $this->name . ' thành công!!!');
                    }
                    
                    break;
                case 'mark':
                    $mainModel = new EducationModel('fat_study');
                    
                    foreach($_POST['course_id'] as $key => $value){
                        $data[] = [
                            'id' => $value,
                            'mark' => $_POST['mark'][$key],
                            'modified' => date('Y-m-d H:i:s'),
                            'modified_by' => $this->user_admin['fullname'],
                        ];
                    }
                    foreach($data as $input){
                         $mainModel->editPost('fat_study', $input['id'], $input);
                    }
                    Session::flash('success', 'Cập nhật điểm số thành công!!!');
                    
                    break;
            }
        }

        redirect(auth_url($this->slug . '/form/' . $id));
    }
}
