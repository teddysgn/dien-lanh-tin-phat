<?php

namespace App\Controllers\Frontend;

use System\Core\BaseController;
use System\Libraries\Render;
use App\Libraries\Fastlang as Flang;
use System\Libraries\Session;
use System\Drivers\Cache\UriCache;
use App\Models\EducationModel;
use App\Models\UsersModel;
use System\Libraries\Validate;

class UserController extends FrontendController
{
    protected $assets;
    protected $cache;
    protected $settings;
    protected $folder_uploads;

    public function __construct()
    {
        load_helpers(['images']);
        load_helpers(['frontend']);
        
        $this->initSettings();
        $this->folder_uploads   = 'public/uploads/img/user/';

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
            $courses = $courseModel->getPostAllByQueryCustom('fat_course as course, fat_category as category ', "course.*, category.name AS category_name", " WHERE course.status = 'active' AND course.deleted is null AND course.category_id = category.id ORDER BY course.id DESC LIMIT 6");
            $coursesTotal = $courseModel->getPostAllByQueryCustom("fat_course", 'id', " WHERE status = 'active' ");
            
            $blogModel = new EducationModel('fat_course');
            $blogs = $blogModel->getPostAllByQueryCustom('fat_blog as blog, fat_term as term', "blog.*, term.name AS term_name", " WHERE blog.status = 'active' AND blog.deleted is null AND blog.term_id = term.id ORDER BY blog.id DESC LIMIT 6");
            
         
            $this->data('courses', $courses);
            $this->data('coursesTotal', $coursesTotal);
            $this->data('blogs', $blogs);
           
            $result = Render::html('Frontend/home/index', $this->data);
            echo $result;

            $cachedata = $this->cache->set($result, true); //true de nhan ve du lieu gzip cho $cachedata, neu false thi nhan ve du lieu raw html.
        }
    }
    
    public function login()
    {
        $this->addHead();
       
        if (HAS_POST('username')) {
            $csrf_token = S_POST('csrf_token') ?? '';
            if (!Session::csrf_verify($csrf_token)){
                Session::flash('error', 'Phiên làm việc của bạn đã hết hạn. Vui lòng tải lại trang và thử lại.' );
                redirect(user_url('login'));
            }
            $input = [
                'username'  =>  S_POST('username') ?? '',
                'password'  =>  S_POST('password') ?? '',
                'fullname'  =>  S_POST('username') ?? '',
            ];

            $rules = [
                'username' => [
                    'rules' => [Validate::length(1, 150)],
                    'messages' => ['Đây là trường bắt buộc']
                ],
                'password' => [
                    'rules' => [Validate::length(1, null)],
                    'messages' => ['Đây là trường bắt buộc']
                ]
            ];
            $validator = new Validate();
            if (!$validator->check($input, $rules)) {
                $errors = $validator->getErrors();
                $this->data('errors', $errors);
                Session::flash('error', 'Có lỗi xảy ra!!!' );
            } else {
                return $this->_login($input);
            }
        }
        
        $this->data('csrf_token', Session::csrf_token(600));
        $result = Render::html('Frontend/user/login', $this->data);
        echo $result;
    }
    
    private function _login($input)
    {
        $usersModel = new UsersModel();
        $user = $usersModel->getUserByUsername($input['username']);

        if ($user && $user['password'] == md5($input['password'])) {
            if ($user['status'] !== 'active') {
                Session::flash('error', 'Tài khoản đã bị vô hiệu hóa');
                redirect(user_url('login'));
                exit();
            }
            // Set thông tin đăng nhập vào session
            setcookie('fateducation_logged', $user['id'], time() + 86400, '/');
            Session::set('user_id', $user['id']);
            // Tái tạo session ID để tránh session fixation
            Session::regenerate();
            Session::flash('success', 'Đăng nhập thành công!!!');

            redirect(user_url('profile'));
            
            // redirect(auth_url('/userinfo/'. $user['id']));
        } else {
            // echo 'Dang nhap that bai';

            Session::flash('error', 'Tài khoản không tồn tại');
            redirect(user_url('login'));
        }
    }
    
    public function register()
    {
        $this->addHead();
       
        if (HAS_POST('username')) {
            $csrf_token = S_POST('csrf_token') ?? '';
            if (!Session::csrf_verify($csrf_token)){
                Session::flash('error', 'Phiên làm việc của bạn đã hết hạn. Vui lòng tải lại trang và thử lại.' );
                redirect(user_url('login'));
            }
            $input = [
                'username'  =>  S_POST('username') ?? '',
                'password'  =>  S_POST('password') ?? '',
                'confirm'   =>  S_POST('confirm') ?? '',
            ];

            $rules = [
                'username' => [
                    'rules' => [
                        Validate::length(6, 30),
                    ],
                    'messages' => [
                        'Độ dài tên đăng nhập yêu cầu từ 6 đến 30 ký tự.'
                    ]
                ],
                'password' => [
                    'rules' => [Validate::length(8, 20)],
                    'messages' => ['Độ dài tên đăng nhập yêu cầu từ 8 đến 20 ký tự.']
                ],
                'confirm' => [
                    'rules' => [
                        Validate::equals($input['password']),
                    ],
                    'messages' => ['Mật khẩu xác nhận không khớp với mật khẩu.']
                ]
            ];
            $validator = new Validate();
            if (!$validator->check($input, $rules)) {
                $errors = $validator->getErrors();
                $this->data('errors', $errors);
                Session::flash('error', 'Có lỗi xảy ra!!!' );
            } else {
                $errors = [];
                $usersModel = new UsersModel();
                if ($usersModel->getUserByUsername($input['username'])) {
                    $errors['username'] = ['Tên đăng nhập đã tồn tại trong hệ thống.'];
                    $isExists = true;
                }
                
                if (!isset($isExists) && empty($errors)) {
                    $input['username']      = $input['username'];
                    $input['fullname']      = $input['username'];
                    $input['email']         = $input['username'];
                    $input['password']      = md5($input['password']);
                    $input['avatar']        = '';
                    $input['group_id']      = '2';
                    $input['status']        = 'active';
                    $input['birthday']      = date('Y-m-d');
                    $input['created']       = date('Y-m-d H:i:s');
                    $input['created_by']    = $input['username'];
                    return $this->_register($input);
                } else {
                    $this->data('errors', $errors);
                }
            }
        }
        
        $this->data('csrf_token', Session::csrf_token(600));
        $result = Render::html('Frontend/user/register', $this->data);
        echo $result;
    }
    
    private function _register($input)
    {
        $usersModel = new UsersModel();
        $user_id = $usersModel->addUser($input);
        
        if ($user_id) {
            Session::flash('success', Flang::_e('Đăng ký thành công!!!'));
            $this->data('csrf_token', Session::csrf_token(600));
            redirect(user_url("login"));
        } else {
            Session::flash('error', Flang::_e('Có lỗi xảy ra!!!'));
            redirect(user_url('register'));
        }
    }
    
    public function logout()
    {
        // Xóa session và cookie
        Session::destroy();
        setcookie('fateducation_logged', '', time() - 3600, '/');
        redirect(user_url('login'));
    }
    
    public function profile()
    {
        Render::asset('css', '/vendor/bootstrap/css/bootstrap.min.css',          ['area' => 'frontend', 'location' => 'head']);
        Render::asset('css', '/css/animate.css',          ['area' => 'frontend', 'location' => 'head']);
        Render::asset('css', '/vendor/scrollbar/scrollbar.min.css',          ['area' => 'frontend', 'location' => 'head']);
        Render::asset('css', '/css/style.css',          ['area' => 'frontend', 'location' => 'head']);
        Render::asset('css', '/css/global/global.css',          ['area' => 'frontend', 'location' => 'head']);
        Render::asset('css', '/css/user.css',          ['area' => 'frontend', 'location' => 'head']);
        
        Render::asset('js', 'vendor/jquery.min.js', ['area' => 'frontend', 'location' => 'footer']);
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
        Render::asset('js', 'vendor/cubeportfolio/js/jquery.cubeportfolio.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'vendor/jquery.parallax.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'vendor/jquery.wow.min.js', ['area' => 'frontend', 'location' => 'footer']);


        Render::asset('js', 'js/global.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'js/components/faq.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'js/components/header-sticky.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'js/components/scrollbar.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'js/user.js', ['area' => 'frontend', 'location' => 'footer']);
        
        $usersModel = new UsersModel();
        $user = $usersModel->getUserById(Session::get('user_id'));
        
        $courseModel = new EducationModel('fat_course');
        $courses = $courseModel->getPostAllByQueryCustom('fat_course as course, fat_category as category', "course.*, category.name AS category_name", " WHERE course.status = 'active' AND course.deleted is null AND course.category_id = category.id ORDER BY course.name ASC");
        
        $userCourseModel = new EducationModel('fat_user_course');
        $coursesBooked = $userCourseModel->getPostAllByQueryCustom('fat_user_course as uc, fat_course as c', 'uc.*, c.picture, c.price', ' WHERE uc.user_id = ' . Session::get('user_id') . ' AND c.id = uc.course_id');
        
        $studyModel = new EducationModel('fat_study');
        $studies = $studyModel->getPostAllByQueryCustom('fat_study as s, fat_course as c', 's.*, c.picture, c.price, c.schedule, c.name, c.slug', ' WHERE s.user_id = ' . Session::get('user_id') . ' AND c.id = s.course_id');
        
        if (HAS_POST('csrf_token')) {
            $csrf_token = S_POST('csrf_token') ?? '';
            if (!Session::csrf_verify($csrf_token)){
                Session::flash('error', 'Phiên làm việc của bạn đã hết hạn. Vui lòng tải lại trang và thử lại.' );
                redirect(user_url('profile'));
            }
            $input = [
                'username'  =>  S_POST('username') ?? '',
                'fullname'  =>  S_POST('fullname') ?? '',
                'email'     =>  S_POST('email') ?? '',
                'phone'     =>  S_POST('phone') ?? '',
                'address'   =>  S_POST('address') ?? '',
                'birthday'  =>  S_POST('birthday') ?? '',
                'id'        =>  S_POST('id') ?? '',
            ];

            $rules = [
                'username' => [
                    'rules' => [Validate::length(1, 150)],
                    'messages' => ['Đây là trường bắt buộc']
                ],
                'fullname' => [
                    'rules' => [Validate::length(1, null)],
                    'messages' => ['Đây là trường bắt buộc']
                ],
                'email' => [
                    'rules' => [Validate::length(1, null)],
                    'messages' => ['Đây là trường bắt buộc']
                ],
                'phone' => [
                    'rules' => [Validate::length(1, null)],
                    'messages' => ['Đây là trường bắt buộc']
                ],
            ];
            $validator = new Validate();
            if (!$validator->check($input, $rules)) {
                $errors = $validator->getErrors();
                $this->data('errors', $errors);
                Session::flash('error', 'Có lỗi xảy ra!!!' );
            } else {
                return $this->_profile($input);
            }
        }
        
        $this->data('user', $user);
        $this->data('courses', $courses);
        $this->data('studies', $studies);
        $this->data('coursesBooked', $coursesBooked);
        $this->data('csrf_token', Session::csrf_token(600));
        
        $result = Render::html('Frontend/user/profile', $this->data);
        echo $result;
    }
    
    private function _profile($input)
    {
        $usersModel = new UsersModel();
        
        $checkName = $mainModel->getPostSingleByQuery('fat_user', " WHERE username = '{$input['username']}'  OR email = '{$input['email']}' AND id <> {$input['id']}");
        if(!empty($checkName)) {
            Session::flash('error', 'Username hoặc Email đã tồn tại!!!');
            redirect(user_url('profile'));
        }
    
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
            $input['avatar'] = $newName;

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
        
            unlink($hidden_picture);
        } 

        if( $_FILES['avatar']["name"] == ''){
            unset($input['avatar']);
        }
         
        $input['modified'] = date('Y-m-d H:i:s');
        $input['modified_by'] = $input['fullname'];
        
        $user_id = $usersModel->updateUser($input['id'], $input);
        
        if ($user_id) {
            Session::flash('success', Flang::_e('Cập nhật thành công!!!'));
            $this->data('csrf_token', Session::csrf_token(600));
            redirect(user_url("profile"));
        } else {
            Session::flash('error', Flang::_e('Có lỗi xảy ra!!!'));
            redirect(user_url('profile'));
        }
    }
    
    public function password()
    {
        if (HAS_POST('csrf_token')) {
            $csrf_token = S_POST('csrf_token') ?? '';
            if (!Session::csrf_verify($csrf_token)){
                Session::flash('error', 'Phiên làm việc của bạn đã hết hạn. Vui lòng tải lại trang và thử lại.' );
                redirect(user_url('profile'));
            }
            $input = [
                'currentPassword'   =>  S_POST('currentPassword') ?? '',
                'password'          =>  S_POST('newPassword') ?? '',
                'confirm'           =>  S_POST('confirmPassword') ?? '',
                'id'                =>  S_POST('id') ?? '',
            ];

            $rules = [
                'currentPassword' => [
                    'rules' => [Validate::length(8, 20)],
                    'messages' => ['Độ dài mật khẩu yêu cầu từ 8 đến 20 ký tự.']
                ],
                'password' => [
                    'rules' => [Validate::length(8, 20)],
                    'messages' => ['Độ dài mật khẩu mới yêu cầu từ 8 đến 20 ký tự.']
                ],
                'confirm' => [
                    'rules' => [
                        Validate::equals($input['password']),
                    ],
                    'messages' => ['Mật khẩu xác nhận không khớp với mật khẩu.']
                ]
            ];
          
            $validator = new Validate();
            if (!$validator->check($input, $rules)) {
                $errors = $validator->getErrors();
                $this->data('errors', $errors);
                Session::flash('error', 'Có lỗi xảy ra!!!' );
            } else {
                $usersModel = new UsersModel();
                $user = $usersModel->getUserById(Session::get('user_id'));
                
                if(md5($input['currentPassword']) != $user['password']){
                    Session::flash('error', 'Mật khẩu hiện tại không khớp!!!' );
                    redirect(user_url('profile'));
                }
        
                $input['password'] = md5($input['password']);
                $input['modified'] = date('Y-m-d H:i:s');
                $input['modified_by'] = $input['fullname'];
                
                $user_id = $usersModel->updateUser($input['id'], $input);
                
                if ($user_id) {
                    Session::flash('success', Flang::_e('Cập nhật thành công!!!'));
                    $this->data('csrf_token', Session::csrf_token(600));
                    redirect(user_url("profile"));
                } else {
                    Session::flash('error', Flang::_e('Có lỗi xảy ra!!!'));
                    redirect(user_url('profile'));
                }
            }
        }
    }

    public function booking()
    {
        if (HAS_POST('csrf_token')) {
            $csrf_token = S_POST('csrf_token') ?? '';
            if (!Session::csrf_verify($csrf_token)){
                Session::flash('error', 'Phiên làm việc của bạn đã hết hạn. Vui lòng tải lại trang và thử lại.' );
                redirect(user_url('profile'));
            }
            $input = [
                'course_id'         =>  S_POST('courseId') ?? '',
                'course_name'       =>  $_POST['courseName'] ?? '',
                'schedule_id'       =>  S_POST('scheduleId') ?? '',
                'schedule_name'     =>  $_POST['scheduleName'] ?? '',
                'purpose'           =>  $_POST['purpose'] ?? '',
                'status'            =>  'pending',
                'is_read'           =>  'no',
                'user_id'           =>  Session::get('user_id') ?? 0,
            ];
            
            $userCourseModel = new EducationModel('fat_user_course');
            $hasCourse = $userCourseModel->getPostSingleByQuery('fat_user_course', " WHERE course_id = " . $input['course_id'] . " AND user_id = " . Session::get('user_id') . " AND schedule_id = '" . $input['schedule_id']. "'");
         
            
            if(!empty($hasCourse)){
                Session::flash('error', 'Khóa học này bạn đã tham gia, Vui lòng chọn khóa học khác!!!' );
                redirect(user_url('profile'));
            }
            
            
            $usersModel = new UsersModel();
            $user = $usersModel->getUserById(Session::get('user_id'));
            
            if(!empty($user)){ // Đã đăng nhập
                $input['name'] = $user['fullname'];
                $input['email'] = $user['email'];
                $input['phone'] = $user['phone'];
            } else { // Chưa đăng nhập
                $input['name'] = S_POST('name') ?? '';
                $input['email'] = S_POST('email') ?? '';
                $input['phone'] = S_POST('phone') ?? '';
            }
            
            $input['created'] = date('Y-m-d H:i:s');
            
            
            $userCourseModel->addPost('fat_user_course', $input);
            
            Session::flash('success', Flang::_e('Đặt lịch thành công!!!'));
            $this->data('csrf_token', Session::csrf_token(600));
            redirect(user_url("profile"));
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
        Render::asset('js', 'vendor/cubeportfolio/js/jquery.cubeportfolio.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'vendor/jquery.parallax.min.js', ['area' => 'frontend', 'location' => 'footer']);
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
        Render::asset('js', 'js/validate.js', ['area' => 'frontend', 'location' => 'footer']);
    }
}
