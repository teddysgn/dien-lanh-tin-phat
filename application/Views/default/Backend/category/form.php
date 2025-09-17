<?php

use System\Libraries\Session;
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <link rel="shortcut icon" href="<?= option('upload_folder'); ?>settings/<?= $settings['logo']; ?>">
      <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
      <title>
         <?= $settings['name']; ?> | Admin | <?= $title; ?>
      </title>
      <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />
      <link href="/public/assets/backend/icons.css" rel="stylesheet" type="text/css"/>

      <?= \System\Libraries\Render::renderAsset('head', 'backend') ?>
   </head>
   
<body class="bg-theme" style="background-image: url(<?= option('upload_folder'); ?>bg-themes/1.png);">
 
 <!-- Start wrapper-->
  <div id="wrapper">
  
   <!--Start sidebar-wrapper-->
    <div id="sidebar-wrapper" data-simplebar="" data-simplebar-auto-hide="true">
      <div class="brand-logo">
       <a href="<?= base_url(); ?>">
         <img src="<?= option('upload_folder'); ?>settings/<?= $settings['logo'];?>" class="logo-icon" alt="logo icon">
        <h5 class="logo-text"><?= $settings['name']; ?></h5>
      </a>
    </div>
    <ul class="sidebar-menu do-nicescrol">
                   <li class="active">
                     <a href="<?= auth_url('category')?>" class="active">
                       <i class="zmdi zmdi-collection-bookmark"></i> <span>Loại đào tạo</span>
                     </a>
                   </li>
             
                   <li>
                     <a href="<?= auth_url('course')?>">
                       <i class="zmdi zmdi-book"></i> <span>Khóa học</span>
                     </a>
                   </li>
             
                   <li>
                     <a href="<?= auth_url('term')?>">
                       <i class="zmdi zmdi-layers"></i> <span>Loại bài viết</span>
                     </a>
                   </li>
             
                   <li>
                     <a href="<?= auth_url('blog')?>">
                       <i class="zmdi zmdi-library"></i> <span>Bài viết</span>
                     </a>
                   </li>
             
                   <li>
                     <a href="<?= auth_url('group')?>">
                       <i class="zmdi zmdi-accounts"></i> <span>Nhóm người dùng</span>
                     </a>
                   </li>
             
                   <li>
                     <a href="<?= auth_url('user')?>">
                       <i class="zmdi zmdi-account"></i> <span>Người dùng</span>
                     </a>
                   </li>
             
                   <li>
                     <a href="<?= auth_url('question')?>">
                       <i class="zmdi zmdi-toys"></i> <span>Câu hỏi</span>
                     </a>
                   </li>
             
                   <li>
                     <a href="<?= auth_url('booking')?>">
                       <i class="zmdi zmdi-notifications-active"></i> <span>Đặt lịch</span>
                        <?php if($readCount > 0):?>
                            <small class="badge float-right badge-light">Mới</small>
                        <?php endif; ?>
                     </a>
                   </li>
                   
                   <li>
                     <a href="<?= auth_url('teacher')?>">
                       <i class="zmdi zmdi-account-box-o"></i> <span>Giảng viên</span>
                     </a>
                   </li>
                   
                   <li>
                     <a href="<?= auth_url('student')?>">
                       <i class="zmdi zmdi-face"></i> <span>Học viên</span>
                     </a>
                   </li>
                   
                   <li>
                     <a href="<?= auth_url('review')?>">
                       <i class="zmdi zmdi-mood"></i> <span>Đánh giá</span>
                       <?php if($readReview > 0):?>
                            <small class="badge float-right badge-light">Mới</small>
                        <?php endif; ?>
                     </a>
                   </li>
             
                   <li>
                     <a href="<?= auth_url('settings')?>">
                       <i class="zmdi zmdi-settings"></i> <span>Cài đặt</span>
                     </a>
                   </li>
             
             
                    <li>
                    <a href="<?= auth_url('user/logout')?>">
                       <i class="zmdi zmdi-long-arrow-return"></i> <span>Đăng xuất</span>
                     </a>
                   </li>
                 </ul>
    
    </div>
    <!--End sidebar-wrapper-->
 
 <!--Start topbar header-->
<header class="topbar-nav">
        <nav class="navbar navbar-expand fixed-top">
            <ul class="navbar-nav mr-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link toggle-menu" href="javascript:void();">
                    <i class="icon-menu menu-icon"></i>
                    </a>
                </li>
                <li class="nav-item">
                   <form class="search-bar" method="GET" action="<?= auth_url($slug_pagination)?>">
                       <div class="form-group d-flex mb-0">
                         <input type="text" class="form-control" name="q" placeholder="Nhập từ khóa..." value="<?= $keyword; ?>">
                         <button type="submit" class="btn btn-sm btn-light"><i class="icon-magnifier"></i></button>
                       </div>
                   </form>
                </li>
            </ul>
            <ul class="navbar-nav align-items-center right-nav-link">
                <li class="nav-item dropdown-lg">
                    <a href="<?= auth_url($slug . '/form/0')?>" class="btn btn-success px-3">Thêm mới</a>
                </li>
                <li class="nav-item">
                   <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" data-toggle="dropdown" href="#">
                     <span class="user-profile"><img src="<?= option('upload_folder')?>user/<?= $user['avatar'] ?? 'default.jpg'?>" class="img-circle" alt="user avatar"></span>
                   </a>
                   <ul class="dropdown-menu dropdown-menu-right">
                    <li class="dropdown-item user-details">
                     <a href="javaScript:void();">
                        <div class="media">
                          <div class="avatar"><img class="align-self-start mr-3" src="<?= option('upload_folder')?>user/<?= $user['avatar'] ?? 'default.jpg'?>" alt="user avatar"></div>
                         <div class="media-body">
                         <h6 class="mt-2 user-title"><?= $user['fullname']?></h6>
                         <p class="user-subtitle"><?= $user['email']?></p>
                         </div>
                        </div>
                       </a>
                     </li>
                     <li class="dropdown-divider"></li>
                     <li class="dropdown-item"><a href="<?= auth_url('booking'); ?>"><i class="icon-bell mr-2"></i> Đặt lịch</a></li>
                     <li class="dropdown-divider"></li>
                     <li class="dropdown-item"><a href="<?= auth_url('account'); ?>"><i class="icon-user mr-2"></i> Tài khoản</a></li>
                     <li class="dropdown-divider"></li>
                     <li class="dropdown-item"><a href="<?= auth_url('settings'); ?>"><i class="icon-settings mr-2"></i> Cài đặt</a></li>
                     <li class="dropdown-divider"></li>
                     <li class="dropdown-item"><a href="<?= auth_url('user/logout'); ?>"><i class="icon-power mr-2"></i> Đăng xuất</a></li>
                   </ul>
                 </li>
            </ul>
        </nav>
    </header> 
 <!--End topbar header-->
 
 <div class="clearfix"></div>
    
 <div class="content-wrapper">
   <div class="container-fluid">
    <form method="POST" action="<?= auth_url($slug . '/save'); ?>" id="main-form">
      <div class="row mt-3">
         <div class="col-lg-6">
            <div class="card">
               <div class="card-body">
                  <div class="card-title"><?= $form_title; ?></div>
                   <a href="<?= auth_url($slug)?>" class="btn btn-light px-5"><i class="zmdi zmdi-chevron-left mr-3"></i> Danh sách</a>
                   <div class="mb-3"></div>
                   <?php if (Session::has_flash('success')):?>
                        <div class="alert alert-success alert-dismissible" role="alert">
        				    <button type="button" class="close" data-dismiss="alert">×</button>
        				    <div class="alert-success">
        					    <i class="icon-success"></i>
        				    </div>
        				    <div class="alert-message">
        				        <span><?= Session::flash('success') ?></span>
        				    </div>
                        </div>
                    <?php endif;?>
                     <?php if (Session::has_flash('error')):?>
                        <div class="alert alert-danger alert-dismissible" role="alert">
        				    <button type="button" class="close" data-dismiss="alert">×</button>
        				    <div class="alert-danger">
        					    <i class="icon-danger"></i>
        				    </div>
        				    <div class="alert-message">
        				        <span><?= Session::flash('error') ?></span>
        				    </div>
                        </div>
                    <?php endif;?>
                  <hr>
                     <div class="form-group">
                        <label for="name">Tên loại chương trình</label>
                        <input type="text" name="name" class="form-control validate" id="name" placeholder="Tên loại chương trình" value="<?= $item['name']; ?>" data-error="#name-error" data-msg="Vui lòng nhập tên loại chương trình.">
                        <small class="text-danger" id="name-error"></small>
                     </div>
                     <div class="form-group">
                        <label for="status">Trạng thái</label>
                        <select name="status" id="status" class="custom-select validate" data-error="#status-error" data-msg="Vui lòng chọn trạng thái.">
                           <option value="default">Chọn trạng thái</option>
                           <option value="active" <?= $item['status'] == 'active' ? 'selected' : ''; ?>>
                             Hiện
                            </option>
                          <option value="inactive" <?= $item['status'] == 'inactive' ? 'selected' : ''; ?>>
                             Ẩn
                          </option>
                        </select>
                        <small class="text-danger" id="status-error"></small>
                     </div>
                     <div class="form-group">
                        <label for="suitable">Phù hợp với đối tượng</label>
                        <input type="text" name="suitable" class="form-control validate" id="suitable" placeholder="Đối tượng" value="<?= $item['suitable']; ?>" data-error="#suitable-error" data-msg="Vui lòng nhập đối tượng  phù hợp.">
                        <small class="text-danger" id="suitable-error"></small>
                     </div>
               </div>
            </div>
         </div>
         <div class="col-lg-6">
             <div class="card">
               <div class="card-body">
                 <div class="form-group">
                    <label for="description">Mô tả</label>
                    <textarea name="description" class="form-control" id="description" placeholder="Mô tả"><?= $item['description']; ?></textarea>
                 </div>
                 <div class="form-group">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                    <input type="hidden" name="id" value="<?= $id; ?>">
                    <button type="submit" class="btn btn-light px-5">Lưu</button>
                 </div>
                </div>
            </div>
         </div>
      </div><!--End Row-->
      </form>

	<!--start overlay-->
      <div class="overlay toggle-menu"></div>
		<!--end overlay-->

    </div>
    <!-- End container-fluid-->
    
   </div>




    <!--Start Back To Top Button-->
     <a href="javaScript:void();" class="back-to-top"><i class="fa fa-angle-double-up"></i> </a>
     <!--End Back To Top Button-->
    
    <!--Start footer-->
    <footer class="footer">
       <div class="container">
         <div class="text-center">
           <?= $settings['copyright']; ?>
         </div>
       </div>
     </footer>
    <!--End footer-->

    </div><!--End wrapper-->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/css/iziToast.min.css">
    <script src="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/js/iziToast.min.js"></script>
    <?= \System\Libraries\Render::renderAsset('footer', 'backend') ?>
    
 </body>
</html>