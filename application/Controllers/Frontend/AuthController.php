<?php

namespace App\Controllers\Frontend;

use System\Core\BaseController;
use App\Models\EducationModel;
use System\Libraries\Security;
use System\Libraries\Session;
use System\Libraries\Render;

class AuthController extends BaseController
{

    protected $usersModel;
    protected $assets;
    protected $mailer;

    public function __construct()
    {
        load_helpers(['frontend']);
    }


    public function logout()
    {
        // Xóa session và cookie
        Session::destroy();
        redirect(base_url('user/login'));
    }

    public function login($back_url = '')
    {
        //Buoc validate neu co request login.
         if (HAS_POST('csrf_token')) {
            $csrf_token = S_POST('csrf_token') ?? '';
            if (!Session::csrf_verify($csrf_token)) {
                Session::flash('error', 'Có lỗi xảy ra!!!');
                redirect(user_url('login'));
            }
            
            $username = S_POST('username');
            $password = md5(S_POST('password'));
            
            $mainModel = new EducationModel('fat_user');
            $checkUser = $mainModel->getPostByQuery("fat_user WHERE username = {$username} AND password = '{$password}'");
            
            if(empty($checkUser)){
                Session::flash('error', 'Tài khoản không tồn tại!!!');
                redirect(auth_url($this->slug . '/password/' . $id));
            }
        }
        
        $this->data('csrf_token', Session::csrf_token(600));


        echo Render::html('Frontend/auth/login', $this->data);
    }


}
