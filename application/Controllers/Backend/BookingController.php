<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use System\Libraries\Security;
use System\Drivers\Cache\UriCache;
use App\Models\EducationModel;
use App\Models\UsersModel;

class BookingController extends BackendController
{
    protected $cache;
    protected $slug;
    protected $limit;
    protected $name;
    protected $folder_view;
    protected $folder_uploads;

    public function __construct()
    {
        error_reporting(0);
        load_helpers(['frontend']);
        
        $this->initSettings();
        $this->countBooking();

        $this->slug             = 'booking';
        $this->slug_pagination  = 'booking';
        $this->folder_view      = 'booking';
        $this->name             = 'Đặt lịch';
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
     
        $mainModel = new EducationModel('fat_user_course');
        
        $where = 'id > ?';
        $params = array(0);
        $order = 'id DESC';
        
        if(S_GET('q') != null){
            $where .= " (name LIKE ? OR course_name LIKE ?)";
            $params[] = "%" . S_GET('q') . "%";
            $params[] = "%" . S_GET('q') . "%";
        }
        
        if(S_GET('status') != 'default' && S_GET('status') != null){
            $where .= " AND (status = ?)";
            $params[] = S_GET('status');
        }
        
        if(S_GET('purpose') != 'default' && S_GET('purpose') != null){
            $where .= " AND (purpose = ?)";
            $params[] = S_GET('purpose');
        }
        
        if(S_GET('course_name') != 'default' && S_GET('course_name') != null){
            $where .= " AND (course_id = ?)";
            $params[] = S_GET('course_name');
        }
        
        if(S_GET('user_id') != 'default' && S_GET('user_id') != null){
            if(S_GET('user_id') == 0){
                $where .= " AND (user_id = ?)";
                $params[] = 0;
            }
            
            if(S_GET('user_id') == 1) {
                $where .= " AND (user_id > ?)";
                $params[] = 0;
            }
        }
        
        if(S_GET('sort_field') != 'default' && S_GET('sort_value') != 'default' && S_GET('sort_value') != null && S_GET('sort_field') != null){
            $order = S_GET('sort_field') . " " . S_GET('sort_value');
        }
       
        
        
            
        $items = $mainModel->ListsFields('*', $where, $params, $order, $paged, $this->limit);
        
        $studyModel = new EducationModel('fat_study');
        $studies = $studyModel->Lists();
        $this->data('studies', $studies);
        
        
        
        foreach ($items['data'] as &$item) {  // Sử dụng tham chiếu (&) để thay đổi mảng trực tiếp
            $item['added'] = false;  // Mặc định là false
        
            foreach ($studies['data'] as $study) {
                // Kiểm tra điều kiện
                if ($study['course_id'] == $item['course_id'] && $item['user_id'] == $study['user_id']) {
                    $item['added'] = true;  // Nếu điều kiện thỏa mãn, đánh dấu 'added' là true
                    break;  // Nếu đã tìm thấy, không cần kiểm tra thêm
                }
            }
            
            $mainModel->editPost('fat_user_course', $item['id'], ['is_read' => 'yes']);
        }
        
        $courseNames = array_column($items['data'], 'course_name', 'course_id');
      
      
        $this->data('items', $items);
        $this->data('courseNames', $courseNames);
        $this->data('title', 'Đặt lịch');
        $this->data('table_title', 'Danh sách đặt lịch');
        $this->data('paged', $paged);
        $this->data('keyword', S_GET('q') ?? '');
        $this->data('status_selected', S_GET('status') ?? 'default');
        $this->data('purpose_selected', S_GET('purpose') ?? 'default');
        $this->data('course_selected', S_GET('course_name') ?? 'default');
        $this->data('user_selected', S_GET('user_id') ?? 'default');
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
            $where .= " (name LIKE ? OR course_name LIKE ?)";
            $params[] = "%" . S_GET('q') . "%";
            $params[] = "%" . S_GET('q') . "%";
        }
        
        if(S_GET('status') != 'default' && S_GET('status') != null){
            $where .= " AND (status = ?)";
            $params[] = S_GET('status');
        }
        
        if(S_GET('purpose') != 'default' && S_GET('purpose') != null){
            $where .= " AND (purpose = ?)";
            $params[] = S_GET('purpose');
        }
        
        if(S_GET('course_name') != 'default' && S_GET('course_name') != null){
            $where .= " AND (course_id = ?)";
            $params[] = S_GET('course_name');
        }
        
        if(S_GET('user_id') != 'default' && S_GET('user_id') != null){
            if(S_GET('user_id') == 0){
                $where .= " AND (user_id = ?)";
                $params[] = 0;
            }
            
            if(S_GET('user_id') == 1) {
                $where .= " AND (user_id > ?)";
                $params[] = 0;
            }
        }
        

        $items = $mainModel->ListsFields('*', $where, $params, $order, $paged, $this->limit);
        
        $studyModel = new EducationModel('fat_study');
        $studies = $studyModel->Lists();
        $this->data('studies', $studies);
        
        
        
        foreach ($items['data'] as &$item) {  // Sử dụng tham chiếu (&) để thay đổi mảng trực tiếp
            $item['added'] = false;  // Mặc định là false
        
            foreach ($studies['data'] as $study) {
                // Kiểm tra điều kiện
                if ($study['course_id'] == $item['course_id'] && $item['user_id'] == $study['user_id']) {
                    $item['added'] = true;  // Nếu điều kiện thỏa mãn, đánh dấu 'added' là true
                    break;  // Nếu đã tìm thấy, không cần kiểm tra thêm
                }
            }
            
            $mainModel->editPost('fat_user_course', $item['id'], ['is_read' => 'yes']);
        }
        
        $courseNames = array_column($items['data'], 'course_name', 'course_id');
        
        $this->data('title', 'Đặt lịch');
        $this->data('table_title', 'Danh sách đặt lịch');
        $this->data('items', $items);
        $this->data('courseNames', $courseNames);
        $this->data('keyword', S_GET('q') ?? '');
        $this->data('status_selected', S_GET('status') ?? 'default');
        $this->data('purpose_selected', S_GET('purpose') ?? 'default');
        $this->data('course_selected', S_GET('course_name') ?? 'default');
        $this->data('user_selected', S_GET('user_id') ?? 'default');
        $this->data('field_selected', S_GET('sort_field') ?? 'id');
        $this->data('value_selected', S_GET('sort_value') ?? 'default');
        $this->data('paged', $paged);
        $this->data('slug', $this->slug);
        $this->data('slug_pagination', $this->slug_pagination);
        
        
        $result = Render::html('Backend/' . $this->folder_view . '/index', $this->data);
            echo $result;
    }

    public function convert($id, $user_id)
    {
        $mainModel = new EducationModel('fat_user_course');
        $course = $mainModel->getById($id);
        
        $data = [
            'user_id'       => $user_id,
            'course_id'     => $course['course_id'],
            'schedule_id'   => $course['schedule_name'],
            'mark'          => 0
        ];
        
        $studyModel = new EducationModel('fat_study');
        $studyModel->addPost('fat_study', $data);
       
        
        $response = [
            'success' => true,
        ];
        
        // Xuất JSON
        echo json_encode($response);
    }

    public function status($status, $id)
    {
        // $current_status = $status == 'active' ? 'inactive' : 'active';
        $mainModel = new EducationModel('fat_user_course');
        $mainModel->editPost('fat_user_course', $id, ['status' => 'active']);
        $response = [
            'success' => true,
            'status'  => $status,
        ];
        
        // Xuất JSON
        echo json_encode($response);
    }
}
