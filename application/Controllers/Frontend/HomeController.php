<?php

namespace App\Controllers\Frontend;

use System\Core\BaseController;
use System\Libraries\Render;
use App\Libraries\Fastlang as Flang;
use System\Libraries\Session;
use System\Drivers\Cache\UriCache;
use App\Models\EducationModel;

class HomeController extends FrontendController
{
    protected $assets;
    protected $cache;
    protected $settings;

    public function __construct()
    {
        error_reporting(0);
        load_helpers(['frontend']);
        
        $this->initSettings();

        $cache_gzip = option('cache_gzip') ?? 0;
        $this->cache = new UriCache($cache_gzip, 'html');
        $this->cache->cacheLogin(true); //Van cho Caching cho du nguoi dung Login
        $this->cache->cacheMobile(false); //Dung response thi ko can cache mobile tru khi viet 2 giao dien mobile pc khac nhau.
    }

    public function index()
    {
        $cachedata = $this->cache->get();
        if (!empty($cachedata)) {
            $this->cache->headers();
            echo $cachedata;
            exit();
        } else {
            $this->addHead();
            
            $courseModel = new EducationModel('fat_course');
            $courses = $courseModel->getPostAllByQueryCustom('fat_course as course, fat_category as category', "course.*, category.name AS category_name", " WHERE course.status = 'active' AND course.deleted is null AND course.category_id = category.id ORDER BY course.id DESC LIMIT 8");
            $coursesTotal = $courseModel->getPostAllByQueryCustom("fat_course", 'id', " WHERE status = 'active' ");
            
            $blogModel = new EducationModel('fat_blog');
            $blogs = $blogModel->getPostAllByQueryCustom('fat_blog as blog, fat_term as term', "blog.*, term.name AS term_name", " WHERE blog.status = 'active' AND blog.deleted is null AND blog.term_id = term.id ORDER BY blog.id DESC LIMIT 8");
            
            $reviewModel = new EducationModel('fat_review');
            $reviews = $reviewModel->getPostAllByQueryCustom('fat_review', "*", " WHERE status = 'active' ORDER BY id DESC LIMIT 8");
            
         
            $this->data('courses', $courses);
            $this->data('coursesTotal', $coursesTotal);
            $this->data('blogs', $blogs);
            $this->data('reviews', $reviews);
           
            $result = Render::html('Frontend/home/index', $this->data);
            echo $result;

            $cachedata = $this->cache->set($result, true); //true de nhan ve du lieu gzip cho $cachedata, neu false thi nhan ve du lieu raw html.
        }
    }
    
     public function review() {
         if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Lấy các giá trị từ form
            $type = trim(S_POST('type'));
            $name = trim(S_POST('name'));
            $phone = trim(S_POST('phone'));
            $review = trim(S_POST('review'));
        
            // Kiểm tra dữ liệu bắt buộc
            if (empty($type) || $type === 'default' || empty($name) || empty($phone) || empty($review)) {
                // Nếu thiếu thông tin thì trả về lỗi
                echo json_encode(['status' => 'error', 'message' => 'Dữ liệu không hợp lệ']);
                exit;
            } else {
                $data = [
                    'name' => $name,  
                    'type' => $type,  
                    'phone' => $phone,  
                    'content' => $review,  
                    'status' => 'inactive',  
                    'is_read' => 'no',  
                    'created' => date('Y-m-d H:i:s'), 
                ];
                $reviewModel = new EducationModel('fat_review');
                $reviewModel->addPost('fat_review', $data);
                
                 $response = ['status' => 'success'];
        
                // Trả về kết quả cho AJAX
                echo json_encode($response);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Yêu cầu không hợp lệ']);
        }
         
     }
    
    public function questions()
    {
        $cachedata = $this->cache->get();
        if (!empty($cachedata)) {
            $this->cache->headers();
            echo $cachedata;
            exit();
        } else {
            Render::asset('css', '/vendor/bootstrap/css/bootstrap.min.css',          ['area' => 'frontend', 'location' => 'head']);
            Render::asset('css', '/vendor/scrollbar/scrollbar.min.css',          ['area' => 'frontend', 'location' => 'head']);
            Render::asset('css', '/vendor/cubeportfolio/css/cubeportfolio.min.css',          ['area' => 'frontend', 'location' => 'head']);
            Render::asset('css', '/css/style.css',          ['area' => 'frontend', 'location' => 'head']);
            Render::asset('css', '/css/global/global.css',          ['area' => 'frontend', 'location' => 'head']);
            
            Render::asset('js', 'vendor/jquery.min.js', ['area' => 'frontend', 'location' => 'footer']);
            Render::asset('js', 'vendor/jquery.migrate.min.js', ['area' => 'frontend', 'location' => 'footer']);
            Render::asset('js', 'vendor/bootstrap/js/bootstrap.min.js', ['area' => 'frontend', 'location' => 'footer']);
            Render::asset('js', 'vendor/jquery.smooth-scroll.min.js', ['area' => 'frontend', 'location' => 'footer']);
            Render::asset('js', 'vendor/jquery.back-to-top.min.js', ['area' => 'frontend', 'location' => 'footer']);
            Render::asset('js', 'vendor/scrollbar/jquery.scrollbar.min.js', ['area' => 'frontend', 'location' => 'footer']);
            Render::asset('js', 'vendor/jquery.parallax.min.js', ['area' => 'frontend', 'location' => 'footer']);
            Render::asset('js', 'vendor/cubeportfolio/js/jquery.cubeportfolio.min.js', ['area' => 'frontend', 'location' => 'footer']);
    

            Render::asset('js', 'js/global.min.js', ['area' => 'frontend', 'location' => 'footer']);
            Render::asset('js', 'js/components/header-sticky.min.js', ['area' => 'frontend', 'location' => 'footer']);
            Render::asset('js', 'js/components/scrollbar.min.js', ['area' => 'frontend', 'location' => 'footer']);
            Render::asset('js', 'js/components/faq.min.js', ['area' => 'frontend', 'location' => 'footer']);
           
            $questionModel = new EducationModel('fat_question');
            $questions = $questionModel->getAllPosts('fat_question');
            
            $total = count($questions);
            $first_chunk_size = ceil($total / 2);
            $second_chunk_size = $total - $first_chunk_size;
            
            // Tách mảng
            $first_half = array_slice($questions, 0, $first_chunk_size);
            $second_half = array_slice($questions, $first_chunk_size);

         
            $this->data('first_half', $first_half);
            $this->data('second_half', $second_half);
            $this->data('questions', $questions);
           
            $result = Render::html('Frontend/home/question', $this->data);
            echo $result;

            $cachedata = $this->cache->set($result, true); //true de nhan ve du lieu gzip cho $cachedata, neu false thi nhan ve du lieu raw html.
        }
    }
    
    public function contact()
    {
        $cachedata = $this->cache->get();
        if (!empty($cachedata)) {
            $this->cache->headers();
            echo $cachedata;
            exit();
        } else {
            $this->addHead();
           
            $result = Render::html('Frontend/home/contact', $this->data);
            echo $result;

            $cachedata = $this->cache->set($result, true); //true de nhan ve du lieu gzip cho $cachedata, neu false thi nhan ve du lieu raw html.
        }
    }
    
    public function about()
    {
        $cachedata = $this->cache->get();
        if (!empty($cachedata)) {
            $this->cache->headers();
            echo $cachedata;
            exit();
        } else {
            $this->addHead();
           
            $result = Render::html('Frontend/home/about', $this->data);
            echo $result;

            $cachedata = $this->cache->set($result, true); //true de nhan ve du lieu gzip cho $cachedata, neu false thi nhan ve du lieu raw html.
        }
    }
    
    public function booking(){
        if (HAS_POST('csrf_token')) {
            $csrf_token = S_POST('csrf_token') ?? '';
            if (!Session::csrf_verify($csrf_token)){
                Session::flash('error', 'Phiên làm việc của bạn đã hết hạn. Vui lòng tải lại trang và thử lại.' );
                redirect(user_url('booking'));
            }
        
            $input = [
                'course_id'         =>  S_POST('course_id') ?? '',
                'course_name'       =>  $_POST['course_name'] ?? '',
                'schedule_id'       =>  $_POST['schedule_id'] ?? '',
                'schedule_name'     =>  $_POST['schedule_name'] ?? '',
                'name'              =>  $_POST['name'] ?? '',
                'phone'             =>  $_POST['phone'] ?? '',
                'email'             =>  $_POST['email'] ?? '',
                'status'            =>  'pending',
                'is_read'           =>  'no',
                'purpose'           =>  'advise',
                'user_id'           =>  Session::get('user_id') ?? 0,
                'note'              =>  S_POST('note') ?? '',
                'created'           =>  date('Y-m-d H:i:s'),
            ];
            
            $userCourseModel = new EducationModel('fat_user_course');
            
            if(Session::has('user_id')){
                $hasCourse = $userCourseModel->getPostSingleByQuery('fat_user_course', " WHERE course_id = " . $input['course_id'] . " AND user_id = " . Session::get('user_id') . " AND schedule_id = '" . $input['schedule_id']. "'");
             
                
                if(!empty($hasCourse)){
                    Session::flash('error', 'Khóa học này bạn đã tham gia, Vui lòng chọn khóa học khác!!!' );
                    redirect(base_url('booking'));
                }
            }
            
            
            $userCourseModel->addPost('fat_user_course', $input);
            
            Session::flash('success', Flang::_e('Đặt lịch thành công!!!'));
        }
        
        $this->addHead();
        $courseModel = new EducationModel('fat_course');
        $courses = $courseModel->getPostAllByQueryCustom('fat_course as course, fat_category as category', "course.*, category.name AS category_name", " WHERE course.status = 'active' AND course.deleted is null AND course.category_id = category.id ORDER BY course.name ASC");
      
        $this->data('courses', $courses);
        $this->data('csrf_token', Session::csrf_token(600));
        
        $result = Render::html('Frontend/home/booking', $this->data);
        echo $result;
    }
    
    public function search(){
        $this->addHead();
        
        $this->data('csrf_token', Session::csrf_token(600));
        
        $result = Render::html('Frontend/home/coming', $this->data);
        echo $result;
    }
    
    public function service(){
        $cachedata = $this->cache->get();
        if (!empty($cachedata)) {
            $this->cache->headers();
            echo $cachedata;
            exit();
        } else {
            $this->addHead();
            $result = Render::html('Frontend/home/coming', $this->data);
            echo $result;
        }
    }
    
    public function policies(){
        $cachedata = $this->cache->get();
        if (!empty($cachedata)) {
            $this->cache->headers();
            echo $cachedata;
            exit();
        } else {
            $this->addHead();
            $result = Render::html('Frontend/home/policies', $this->data);
            echo $result;
        }
    }
    
    public function terms(){
        $cachedata = $this->cache->get();
        if (!empty($cachedata)) {
            $this->cache->headers();
            echo $cachedata;
            exit();
        } else {
            $this->addHead();
            $result = Render::html('Frontend/home/terms', $this->data);
            echo $result;
        }
    }
    
    public function permission(){
        $cachedata = $this->cache->get();
        if (!empty($cachedata)) {
            $this->cache->headers();
            echo $cachedata;
            exit();
        } else {
            $result = Render::html('Frontend/permission');
            echo $result;
        }
    }
    
    public function errors(){
        $cachedata = $this->cache->get();
        if (!empty($cachedata)) {
            $this->cache->headers();
            echo $cachedata;
            exit();
        } else {
            $result = Render::html('Frontend/404');
            echo $result;
        }
    }
    
    private function addHead(){
        Render::asset('css', '/vendor/bootstrap/css/bootstrap.min.css',          ['area' => 'frontend', 'location' => 'head']);
        Render::asset('css', '/css/animate.css',          ['area' => 'frontend', 'location' => 'head']);
        Render::asset('css', '/vendor/scrollbar/scrollbar.min.css',          ['area' => 'frontend', 'location' => 'head']);
        Render::asset('css', '/vendor/magnific-popup/magnific-popup.css',          ['area' => 'frontend', 'location' => 'head']);
        Render::asset('css', '/vendor/swiper/swiper.min.css',          ['area' => 'frontend', 'location' => 'head']);
        Render::asset('css', '/vendor/cubeportfolio/css/cubeportfolio.min.css',          ['area' => 'frontend', 'location' => 'head']);
        Render::asset('css', '/css/style.css',          ['area' => 'frontend', 'location' => 'head']);
        Render::asset('css', '/css/global/global.css',          ['area' => 'frontend', 'location' => 'head']);


        Render::asset('js', 'vendor/jquery.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'vendor/jquery.migrate.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'vendor/bootstrap/js/bootstrap.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'vendor/jquery.smooth-scroll.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'vendor/jquery.back-to-top.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'vendor/scrollbar/jquery.scrollbar.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'vendor/magnific-popup/jquery.magnific-popup.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'vendor/swiper/swiper.jquery.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'vendor/waypoint.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'vendor/counterup.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'vendor/jquery.parallax.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'vendor/cubeportfolio/js/jquery.cubeportfolio.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'vendor/jquery.wow.min.js', ['area' => 'frontend', 'location' => 'footer']);


        Render::asset('js', 'js/global.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'js/components/faq.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'js/components/header-sticky.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'js/components/scrollbar.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'js/components/magnific-popup.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'js/components/swiper.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'js/components/counter.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'js/components/portfolio-3-col.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'js/components/parallax.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'js/components/wow.min.js', ['area' => 'frontend', 'location' => 'footer']);
    }
}
