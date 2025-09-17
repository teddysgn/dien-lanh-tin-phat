<?php

namespace App\Controllers\Frontend;

use System\Core\BaseController;
use System\Libraries\Render;
use App\Libraries\Fastlang as Flang;
use System\Drivers\Cache\UriCache;
use App\Models\EducationModel;

class TeacherController extends FrontendController
{
    protected $assets;
    protected $cache;
    protected $slug;
    protected $limit;
    protected $name;
    protected $folder_view;

    public function __construct()
    {
        error_reporting(0);
        load_helpers(['frontend']);
        
        $this->initSettings();
        
        $this->slug             = 'teacher';
        $this->slug_pagination  = 'teacher';
        $this->folder_view      = 'teacher';
        $this->name             = 'Đội ngũ giảng viên';
        $this->limit            = 12;
        

        //init cache for all function at this Controller.
        $cache_gzip = option('cache_gzip') ?? 0;
        $this->cache = new UriCache($cache_gzip, 'html');
        $this->cache->cacheLogin(true); //Van cho Caching cho du nguoi dung Login
        $this->cache->cacheMobile(false); //Dung response thi ko can cache mobile tru khi viet 2 giao dien mobile pc khac nhau.
    }

    public function index()
    {
        $this->addHead();
        
        $paged = 1;
 
        $mainModel = new EducationModel('fat_' . $this->slug);
        
        $where = 'deleted is ?';
        $params = [null];
        
        $where .= " AND status = ?";
        $params[] = "active";
        
        $items = $mainModel->ListsFields('*', $where, $params, '', $paged, 999);
        
        $this->data('items', $items);
        $this->data('slug', $this->slug);
        $this->data('slug_pagination', $this->slug_pagination);
       
        $result = Render::html('Frontend/' . $this->folder_view . '/index', $this->data);
        echo $result;
    }
    
    public function detail($id)
    {
        // $cachedata = $this->cache->get();
        // if (!empty($cachedata)) {
        //     $this->cache->headers();
        //     echo $cachedata;
        //     exit();
        // } else {
            $this->addHead();
            
            $mainModel = new EducationModel('fat_' . $this->slug);
            
            $where = 'deleted is ?';
            $params = [null];
            
            $where .= " AND status = ?";
            $params[] = "active";
            
            $where .= " AND id = ?";
            $params[] = $id;
            
            $item = $mainModel->getById($id);
            
            $experiences = json_decode($item['experience'], true);
            $degrees = json_decode($item['degree'], true);
            $achievements = json_decode($item['achievement'], true);
            $socials_teacher = json_decode($item['social'], true);
            
            if(empty($item)){
                redirect(base_url($this->slug));
            }
          
            $this->data('item', $item);
            $this->data('id', $id);
            $this->data('degrees', $degrees);
            $this->data('experiences', $experiences);
            $this->data('achievements', $achievements);
            $this->data('socials_teacher', $socials_teacher);
    
            $result = Render::html('Frontend/' . $this->folder_view . '/detail', $this->data);
            echo $result;

        //     $cachedata = $this->cache->set($result, true); //true de nhan ve du lieu gzip cho $cachedata, neu false thi nhan ve du lieu raw html.
        // }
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
        Render::asset('js', 'js/components/header-sticky.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'js/components/scrollbar.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'js/components/magnific-popup.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'js/components/swiper.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'js/components/counter.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'js/components/portfolio-3-col.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'js/components/parallax.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'js/components/google-map.min.js', ['area' => 'frontend', 'location' => 'footer']);
        Render::asset('js', 'js/components/wow.min.js', ['area' => 'frontend', 'location' => 'footer']);
    }
}
