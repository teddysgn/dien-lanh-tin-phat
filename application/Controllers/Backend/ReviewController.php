<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use System\Libraries\Security;
use System\Drivers\Cache\UriCache;
use App\Models\EducationModel;
use App\Models\UsersModel;

class ReviewController extends BackendController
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

        $this->slug             = 'review';
        $this->slug_pagination  = 'review';
        $this->folder_view      = 'review';
        $this->name             = 'Đánh giá';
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
     
        $mainModel = new EducationModel('fat_review');
        
        $where = '';
        $params = array();
        $order = 'id DESC';
        
        if(S_GET('q') != null){
            $where .= " (name LIKE ? OR content LIKE ?)";
            $params[] = "%" . S_GET('q') . "%";
            $params[] = "%" . S_GET('q') . "%";
        }
        
        if(S_GET('status') != 'default' && S_GET('status') != null){
            $where .= " AND (status = ?)";
            $params[] = S_GET('status');
        }
        
        if(S_GET('sort_field') != 'default' && S_GET('sort_value') != 'default' && S_GET('sort_value') != null && S_GET('sort_field') != null){
            $order = S_GET('sort_field') . " " . S_GET('sort_value');
        }
        
            
        $items = $mainModel->ListsFields('*', $where, $params, $order, $paged, $this->limit);
        
        foreach ($items['data'] as $item) {
            $mainModel->editPost('fat_review', $item['id'], ['is_read' => 'yes']);
        }
        
        $this->data('items', $items);
        $this->data('title', 'Đánh giá');
        $this->data('table_title', 'Danh sách đánh giá');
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

        $mainModel = new EducationModel('fat_user_course');
        $where = '';
        $params = array();
        $order = 'id DESC';
        if(S_GET('q') != null){
            $where .= " (name LIKE ? OR content LIKE ?)";
            $params[] = "%" . S_GET('q') . "%";
            $params[] = "%" . S_GET('q') . "%";
        }
        
        if(S_GET('status') != 'default' && S_GET('status') != null){
            $where .= " AND (status = ?)";
            $params[] = S_GET('status');
        }
        
        if(S_GET('sort_field') != 'default' && S_GET('sort_value') != 'default' && S_GET('sort_value') != null && S_GET('sort_field') != null){
            $order = S_GET('sort_field') . " " . S_GET('sort_value');
        }
        

        $items = $mainModel->ListsFields('*', $where, $params, $order, $paged, $this->limit);
        foreach ($items['data'] as $item) {
            $mainModel->editPost('fat_review', $item['id'], ['is_read' => 'yes']);
        }
        
        
        $this->data('title', 'Đánh giá');
        $this->data('table_title', 'Danh sách đánh giá');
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

    public function status($status, $id)
    {
        // $current_status = $status == 'active' ? 'inactive' : 'active';
        $mainModel = new EducationModel('fat_review');
        
        $mainModel->editPost('fat_' . $this->slug, $id, [
            'status' => $current_status,
            'modified' => date('Y-m-d H:i:s'),
            'modified_by' => $this->user_admin['fullname']
        ]);
        $response = [
            'success' => true,
            'status'  => $status,
            'href'    => "#",
        ];
        
        // Xuất JSON
        echo json_encode($response);
    }
}
