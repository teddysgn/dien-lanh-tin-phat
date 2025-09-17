<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use System\Drivers\Cache\UriCache;
use App\Models\EducationModel;
use App\Models\UsersModel;

class GroupController extends BackendController
{
    protected $cache;
    protected $slug;
    protected $limit;
    protected $name;
    protected $folder_view;
    protected $admin_user;

    public function __construct()
    {
        error_reporting(0);
        load_helpers(['frontend']);
        
        $this->initSettings();
        $this->countBooking();
        $this->user_admin = $this->getUserLogin(Session::get('user_id'));

        $this->slug             = 'group';
        $this->slug_pagination  = 'group';
        $this->folder_view      = 'group';
        $this->name             = 'Nhóm người dùng';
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
        
        $where = 'deleted is ?';
        $params = array(null);
        $order = 'id DESC';
        
        if(S_GET('q') != null){
            $where .= " AND (name LIKE ?)";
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
        
        $this->data('title', 'Danh mục');
        $this->data('table_title', 'Danh sách danh mục');
        $this->data('$paged', $paged);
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
            $where .= " AND (name LIKE ?)";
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
    
        $this->data('title', 'Nhóm người dùngc');
        $this->data('table_title', 'Danh sách Nhóm người dùng');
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

        $table_title = $id == 0 ? 'Thêm mới nhóm người dùng' : 'Chỉnh sửa nhóm người dùng';
        
        $mainModel = new EducationModel('fat_' . $this->slug);
        $item = $mainModel->getById( $id);

        $this->data('title', $table_title);
        $this->data('form_title', $table_title);
        $this->data('item', $item);
        $this->data('slug', $this->slug);
        $this->data('id', $id);
        $this->data('slug_pagination', $this->slug_pagination);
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
                'name'              => S_POST('name'),
                'slug'              => create_slug(S_POST('name')),
                'status'            => S_POST('status'),
            ];
            
            if($data['status'] == 'default')  {
                Session::flash('error', 'Vui lòng chọn trạng thái!!!');
                redirect(auth_url($this->slug . '/form/' . $id));
            }
            
            if($id == 1 || $id == 2){
                if(S_POST('status') == 'inactive'){
                    Session::flash('error', 'Đây là nhóm người dùng mặc định, không thể thay đổi trạng thái!!!');
                    redirect(auth_url($this->slug . '/form/' . $id));
                }
                
            }

            $mainModel = new EducationModel('fat_' . $this->slug);

            if($id > 0 ){
                $data['modified'] = date('Y-m-d H:i:s');
                $data['modified_by'] = $this->user_admin['fullname'];
                $mainModel->editPost('fat_' . $this->slug, $id, $data);
                Session::flash('success', 'Cập nhật ' . $this->name . ' thành công!!!');
            } else {
                $checkName = $mainModel->getPostBySlug('fat_' . $this->slug, $data['slug']);
                if(!empty($checkName)) {
                    Session::flash('error', 'Tên danh mục đã tồn tại!!!');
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
    
    public function status($status, $id)
    {
        if($id == 1 || $id == 2){
            $response = [
                'success' => false,
                'message' => 'Đây là nhóm người dùng mặc định, không thể thay đổi trạng thái!!!',
                'id'      => $id,
            ];
        } else {
            $current_status = $status == 'active' ? 'inactive' : 'active';
            $mainModel = new EducationModel('fat_' . $this->slug);
            $mainModel->editPost('fat_' . $this->slug, $id, [
                'status' => $current_status,
                'modified' => date('Y-m-d H:i:s'),
                'modified_by' => $this->user_admin['fullname']
            ]);
            $response = [
                'success' => true,
                'id'      => $id,
            ];
        }
        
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
            $where .= " AND (name LIKE ?)";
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
        
        $this->data('title', 'Nhóm người dùng');
        $this->data('table_title', 'Thùng rác nhóm người dùng');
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
            $where .= " AND (name LIKE ?)";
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
    
        $this->data('title', 'Nhóm người dùng');
        $this->data('table_title', 'Thùng rác nhóm người dùng');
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
        if($id == 1 || $id == 2){
            $response = [
                'success' => false,
                'message' => 'Đây là nhóm người dùng mặc định, không thể xóa!!!',
                'id'      => $id,
            ];
        } else {
            $mainModel = new EducationModel('fat_' . $this->slug);
            $data['deleted'] = date('Y-m-d H:i:s');
            $data['deleted_by'] = $this->user_admin['fullname'];
            $mainModel->editPost('fat_' . $this->slug, $id, $data);
            $response = [
                'success' => true,
                'id'      => $id,
            ];
        }
        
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
        if($id == 1 || $id == 2){
            $response = [
                'success' => false,
                'message' => 'Đây là nhóm người dùng mặc định, không thể xóa!!!',
                'id'      => $id,
            ];
        } else {
            $mainModel = new EducationModel('fat_' . $this->slug);
            $mainModel->deletePost( 'fat_' . $this->slug, $id);
            $response = [
                'success' => true,
                'id'      => $id,
            ];
        }
       
        echo json_encode($response);
    }
}
