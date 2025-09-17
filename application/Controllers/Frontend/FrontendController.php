<?php

namespace App\Controllers\Frontend;

use System\Core\BaseController;
use System\Libraries\Render;
use System\Drivers\Cache\UriCache;
use App\Models\EducationModel;

class FrontendController extends BaseController
{
    protected $assets;
    protected $cache;
    protected $settings;

    public function __construct()
    {
        error_reporting(0);
        load_helpers(['frontend']);

        $cache_gzip = option('cache_gzip') ?? 0;
        $this->cache = new UriCache($cache_gzip, 'html');
        $this->cache->cacheLogin(true); //Van cho Caching cho du nguoi dung Login
        $this->cache->cacheMobile(false); //Dung response thi ko can cache mobile tru khi viet 2 giao dien mobile pc khac nhau.
    }

    protected function initSettings(){
        $settingsModel = new EducationModel('fat_settings');
        $this->settings = $settingsModel->getById(1);
            
        $services       = json_decode($this->settings['service'], true);
        $missions       = json_decode($this->settings['mission'], true);
        $licenses       = json_decode($this->settings['license'], true);
        $accreditations = json_decode($this->settings['accreditation'], true);
        $views          = json_decode($this->settings['view'], true);
        $values         = json_decode($this->settings['value'], true);
        
        
        $socials = json_decode($this->settings['social'], true);
        $emails = json_decode($this->settings['email'], true);
        $phones = json_decode($this->settings['phone'], true);
     
     
        $this->data('missions', $missions);
        $this->data('licenses', $licenses);
        $this->data('accreditations', $accreditations);
        $this->data('views', $views);
        $this->data('values', $values);
        $this->data('settings', $this->settings);
        $this->data('socials', $socials);
        $this->data('services', $services);
        $this->data('emails', $emails);
        $this->data('phones', $phones);
    }
}
