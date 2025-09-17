<?php

namespace App\Controllers\Frontend;

use System\Core\BaseController;
use System\Libraries\Render;
use App\Libraries\Fastlang as Flang;
use System\Drivers\Cache\UriCache;
use App\Models\EducationModel;

class CourseController extends FrontendController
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
        load_helpers(['images']);
        load_helpers(['frontend']);
        
        $this->slug             = 'course';
        $this->slug_pagination  = 'course';
        $this->folder_view      = 'course';
        $this->name             = 'Khóa học';
        $this->limit            = 12;
        
        $this->initSettings();
        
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
        
        if(isset($_GET['q']) && S_GET('q') != null){
            $where .= " AND (name LIKE ?) OR (description LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(isset($_GET['category_id']) && S_GET('category_id') != 'default'){
            $where .= " AND category_id = ?";
            $params[] = S_GET('category_id');
        }
        
        $order = 'id ASC';
        if(S_GET('sort') != 'default'){
            switch (S_GET('sort')) {
                case 'sort_new':
                    $order = "id DESC";
                    break;
                case 'sort_view':
                    $order = "view DESC";
                    break;
                case 'sort_price_asc':
                    $order = "price ASC";
                    break;
                case 'sort_price_desc':
                    $order = "price DESC";
                    break;
            }
        }
        
        $items = $mainModel->ListsFields('*', $where, $params, $order, $paged, $this->limit);
        
        $categoryModel = new EducationModel('fat_category');
        $categories = $categoryModel->getPostAllByQuery('fat_category', " WHERE status = 'active' AND deleted is null ORDER BY name ASC");
        
        
        $this->data('items', $items);
        $this->data('categories', $categories);
        $this->data('slug', $this->slug);
        $this->data('keyword', $_GET['q'] ?? '');
        $this->data('sort', $_GET['sort'] ?? 'default');
        $this->data('category_id', $_GET['category_id'] ?? 'default');
        $this->data('slug_pagination', $this->slug_pagination);
       
        $result = Render::html('Frontend/' . $this->folder_view . '/index', $this->data);
        echo $result;
    }
    
    public function paged($paged = 1)
    {
        $this->addHead();
    
        $mainModel = new EducationModel('fat_' . $this->slug);
            
        $where = 'deleted is ?';
        $params = [null];
        
        $where .= " AND status = ?";
        $params[] = "active";
        
        if(isset($_GET['q']) && S_GET('q') != null){
            $where .= " AND (name LIKE ?) OR (description LIKE ?)";
            $params[] = "%" .S_GET('q') . "%";
            $params[] = "%" .S_GET('q') . "%";
        }
        
        if(isset($_GET['category_id']) && S_GET('category_id') != 'default'){
            $where .= " AND category_id = ?";
            $params[] = S_GET('category_id');
        }
        
        $order = 'id ASC';
        if(S_GET('sort') != 'default'){
            switch (S_GET('sort')) {
                case 'sort_new':
                    $order = "id DESC";
                    break;
                case 'sort_view':
                    $order = "view DESC";
                    break;
                case 'sort_price_asc':
                    $order = "price ASC";
                    break;
                case 'sort_price_desc':
                    $order = "price DESC";
                    break;
            }
        }
    
        $items = $mainModel->ListsFields('*', $where, $params, $order, $paged, $this->limit);
        
        if(empty($items['data'])){
            redirect(base_url($this->slug));
        }
        
        $categoryModel = new EducationModel('fat_category');
        $categories = $categoryModel->getPostAllByQuery('fat_category', " ORDER BY name ASC");
        
        $this->data('items', $items);
        $this->data('categories', $categories);
        $this->data('paged', $paged);
        $this->data('slug', $this->slug);
        $this->data('keyword', $_GET['q'] ?? '');
        $this->data('sort', $_GET['sort'] ?? 'default');
        $this->data('category_id', $_GET['category_id'] ?? 'default');
        $this->data('slug_pagination', $this->slug_pagination);
    
    
        $result = Render::html('Frontend/' . $this->folder_view . '/index', $this->data);
        echo $result;
    }
    
    public function detail($slug)
    {
        $cachedata = $this->cache->get();
        if (!empty($cachedata)) {
            $this->cache->headers();
            echo $cachedata;
            exit();
        } else {
            $this->addHead();
            
            $mainModel = new EducationModel('fat_' . $this->slug);
            
            $item = $mainModel->getPostSingleByQueryCustom('fat_course as course, fat_category as category', "course.*, category.name AS category_name, category.suitable AS category_suitable, category.description AS category_description", " WHERE course.status = 'active' AND course.deleted is null AND course.category_id = category.id AND course.slug = '{$slug}'");
            
            if(empty($item)){
                redirect(base_url('errors'));
            }
            
          
            $mainModel->editPostTableCustom('slug = ?', $slug, ['view' => $item['view'] + 1]);
          
            $relatedItems =  $mainModel->getPostAllByQueryCustom('fat_course', "*", " WHERE status = 'active' AND deleted is null AND category_id = {$item['category_id']} AND id <> {$item['id']} ORDER BY id DESC LIMIT 6");
            
          
            $this->data('item', $item);
            $this->data('slug', $slug);
            $this->data('relatedItems', $relatedItems);
    
            $result = Render::html('Frontend/' . $this->folder_view . '/detail', $this->data);
            echo $result;

            $cachedata = $this->cache->set($result, true); //true de nhan ve du lieu gzip cho $cachedata, neu false thi nhan ve du lieu raw html.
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
