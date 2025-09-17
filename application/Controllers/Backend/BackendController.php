<?php

namespace App\Controllers\Backend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Libraries\Session;
use System\Drivers\Cache\UriCache;
use App\Models\EducationModel;
use App\Models\UsersModel;


class BackendController extends BaseController
{
    protected $cache;
    protected $settings;
    protected $admin_user;

    public function __construct()
    {
        error_reporting(0);
        load_helpers(['frontend']);
        
        $this->initSettings();
        $this->countBooking();
        
        //init cache for all function at this Controller.
        $cache_gzip = option('cache_gzip') ?? 0;
        $this->cache = new UriCache($cache_gzip, 'html');
        $this->cache->cacheLogin(true); //Van cho Caching cho du nguoi dung Login
        $this->cache->cacheMobile(false); //Dung response thi ko can cache mobile tru khi viet 2 giao dien mobile pc khac nhau.
    }

    protected function addHead() {
        Render::asset('css', '/css/pace.min.css',    ['area' => 'backend', 'location' => 'head']);
        Render::asset('js', '/js/pace.min.js',    ['area' => 'backend', 'location' => 'head']);
        Render::asset('css', '/plugins/vectormap/jquery-jvectormap-2.0.2.css',    ['area' => 'backend', 'location' => 'head']);
        Render::asset('css', '/plugins/simplebar/css/simplebar.css',    ['area' => 'backend', 'location' => 'head']);
        Render::asset('css', '/css/bootstrap.min.css',    ['area' => 'backend', 'location' => 'head']);
        Render::asset('css', '/css/animate.css',    ['area' => 'backend', 'location' => 'head']);
        Render::asset('css', '/css/sidebar-menu.css',    ['area' => 'backend', 'location' => 'head']);
        Render::asset('css', '/css/app-style.css',    ['area' => 'backend', 'location' => 'head']);


        Render::asset('js', 'js/jquery.min.js', ['area' => 'backend', 'location' => 'footer']);
        Render::asset('js', 'js/popper.min.js', ['area' => 'backend', 'location' => 'footer']);
        Render::asset('js', 'js/bootstrap.min.js', ['area' => 'backend', 'location' => 'footer']);
        Render::asset('js', 'plugins/simplebar/js/simplebar.js', ['area' => 'backend', 'location' => 'footer']);
        Render::asset('js', 'js/sidebar-menu.js', ['area' => 'backend', 'location' => 'footer']);
        Render::asset('js', 'js/jquery.loading-indicator.js', ['area' => 'backend', 'location' => 'footer']);
        Render::asset('js', 'js/app-script.js', ['area' => 'backend', 'location' => 'footer']);
        Render::asset('js', 'js/index.js', ['area' => 'backend', 'location' => 'footer']);
        Render::asset('js', 'js/custom.js', ['area' => 'backend', 'location' => 'footer']);
    }
    
    protected function initSettings(){
        $settingsModel = new EducationModel('fat_settings');
        $this->settings = $settingsModel->getById(1);
            
        $usersModel = new UsersModel();
        $user = $usersModel->getUserById(Session::get('user_id'));
        $this->data('settings', $this->settings);
        $this->data('user', $user);

    }
    
    protected function getUserLogin($id) {
        $usersModel = new UsersModel();
        return $usersModel->getUserById($id);
    }
    
    protected function countBooking(){
        $courseModel = new EducationModel('fat_user_course');
        $courses = $courseModel->Lists();
        
        $courseItems = array_filter($courses['data'], function($item) {
            return $item['is_read'] == 'no';
        });
        
        $reviewModel = new EducationModel('fat_review');
        $reviews = $reviewModel->Lists();
        
        $reviewItems = array_filter($reviews['data'], function($item) {
            return $item['is_read'] == 'no';
        });
        
        $readCount = count($courseItems);
        $readReview = count($reviewItems);
        $this->data('readCount', $readCount);
        $this->data('readReview', $readReview);
    }
}
