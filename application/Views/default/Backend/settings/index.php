<?php

use System\Libraries\Session;
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <link rel="shortcut icon" href="<?= option('upload_folder'); ?>settings/<?= $item['logo']; ?>">
      <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
      <title>
         Fat Education | Admin | <?= $title; ?>
      </title>
      <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />
      <link href="/public/assets/backend/icons.css" rel="stylesheet" type="text/css"/>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

      <?= \System\Libraries\Render::renderAsset('head', 'backend') ?>
   </head>
   
<body class="bg-theme" style="background-image: url(<?= option('upload_folder'); ?>bg-themes/1.png);">
 
 <!-- Start wrapper-->
  <div id="wrapper">
  
   <!--Start sidebar-wrapper-->
    <div id="sidebar-wrapper" data-simplebar="" data-simplebar-auto-hide="true">
      <div class="brand-logo">
       <a href="index.html">
         <img src="<?= option('upload_folder'); ?>settings/<?= $item['logo'];?>" class="logo-icon" alt="logo icon">
        <h5 class="logo-text"><?= $item['name'];?></h5>
      </a>
    </div>
    <ul class="sidebar-menu do-nicescrol">
       <li>
         <a href="<?= auth_url('category')?>">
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
 
       <li class="active">
         <a href="<?= auth_url('settings')?>" class="active">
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
      <div class="row mt-3">
         <div class="col-lg-12">
            <div class="card">
               <div class="card-body">
                   <div class="card-title"><?= $title; ?></div>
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
                    <ul class="nav nav-tabs nav-tabs-primary top-icon nav-justified">
                        <li class="nav-item">
                            <a href="javascript:void();" data-target="#website" data-toggle="pill" class="nav-link active"><i class="zmdi zmdi-globe-alt"></i> <span class="hidden-xs">Website</span></a>
                        </li>
                        <li class="nav-item">
                            <a href="javascript:void();" data-target="#script" data-toggle="pill" class="nav-link"><i class="zmdi zmdi-file-text"></i> <span class="hidden-xs">Giấy tờ</span></a>
                        </li>
                        <li class="nav-item">
                            <a href="javascript:void();" data-target="#service" data-toggle="pill" class="nav-link"><i class="zmdi zmdi-info-outline"></i> <span class="hidden-xs">Dịch vụ</span></a>
                        </li>
                        <li class="nav-item">
                            <a href="javascript:void();" data-target="#mission" data-toggle="pill" class="nav-link"><i class="zmdi zmdi-arrows"></i> <span class="hidden-xs">Sứ mệnh</span></a>
                        </li>
                        <li class="nav-item">
                            <a href="javascript:void();" data-target="#contact" data-toggle="pill" class="nav-link"><i class="zmdi zmdi-account-box-phone"></i> <span class="hidden-xs">Liên hệ</span></a>
                        </li>
                    </ul>
                    <div class="tab-content p-3">
                        <div class="tab-pane active" id="website">
                            <button id="btn-delete-cache" class="btn btn-danger px-3 mb-3">Xóa Cache</button>
                            <h5 class="mb-3">Thông tin website</h5>
                            <form method="POST" action="<?= auth_url($slug . '/save'); ?>" enctype="multipart/form-data" id="main-form">
                                <div class="row">
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-control-label">Tên website (*)</label>
                                                <input class="form-control validate" type="text" name="name" value="<?= $item['name']; ?>" placeholder="Tên website" data-error="#name-error" data-msg="Vui lòng nhập tên website.">
                                                <small class="text-danger" id="name-error"></small>
                                            </div>
                                            <div class="form-group">
                                                <label class="form-control-label">Giới thiệu (*)</label>
                                                <textarea class="form-control validate" id="description" name="description" placeholder="Giới thiệu" data-error="#description-error" data-msg="Vui lòng nhập đoạn giới thiệu.">
                                                    <?= $item['description']; ?>
                                                </textarea>
                                                <small class="text-danger" id="description-error"></small>
                                            </div>
                                            <div class="form-group">
                                                <label class="form-control-label">Mô tả ngắn (*)</label>
                                                <textarea class="form-control validate" id="about" name="about" placeholder="Mô tả ngắn" data-error="#about-error" data-msg="Vui lòng nhập mô tả.">
                                                    <?= trim($item['about']); ?>
                                                </textarea>
                                                <small class="text-danger" id="about-error"></small>
                                            </div>
                                            <div class="form-group">
                                                <label class="form-control-label">Slogan (*)</label>
                                                <textarea class="form-control validate" id="slogan" name="slogan" placeholder="Slogan" data-error="#slogan-error" data-msg="Vui lòng nhập slogan.">
                                                    <?= trim($item['slogan']); ?>
                                                </textarea>
                                                <small class="text-danger" id="slogan-error"></small>
                                            </div>
                                            <div class="form-group">
                                                <label class="form-control-label">Copyright</label>
                                                <input class="form-control" type="text" name="copyright" value="<?= $item['copyright']; ?>" placeholder="Copyright">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-control-label">Năm hoạt động</label>
                                                <input class="form-control" type="number" name="start_year" value="<?= $item['start_year']; ?>" placeholder="Năm hoạt động">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-control-label">Ngày thành lập</label>
                                                <input class="form-control" type="date" name="start_date" value="<?= $item['start_date']; ?>" placeholder="Ngày thành lập">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-control-label">Số lượng học viên</label>
                                                <input class="form-control" type="text" name="number_student" value="<?= $item['number_student']; ?>" placeholder="Số lượng học viên">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-control-label">Số lượng giải thưởng</label>
                                                <input class="form-control" type="text" name="number_reward" value="<?= $item['number_reward']; ?>" placeholder="Số lượng giải thưởng">
                                            </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="col-lg-3 col-form-label form-control-label">Logo</label>
                                        <input type="file" name="logo" class="form-control" id="picture">
                                        <?php if($item['logo'] != ''):?>
                                            <img id="display_picture" style="background-color: floralwhite" class="w-100" src="<?= option('upload_folder'); ?>settings/<?= $item['logo']?>">
                                        <?php else: ?>
                                            <img id="display_picture" style="background-color: floralwhite" class="w-100" src="<?= option('upload_folder') . 'default.png'; ?>" alt="default">
                                        <?php endif;?>
                                    </div>
                                    <div class="col-md-12 my-4">
                                        <div class="form-group">
                                            <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                                                <input type="hidden" name="hidden_picture" value="<?= $item['logo']; ?>">
                                                <input type="hidden" name="type" value="website">
                                            <input type="hidden" name="id" value="1">
                                            <button type="submit" class="btn btn-light px-5">Lưu</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <!--/row-->
                        </div>
                        <div class="tab-pane" id="contact">
                            <h5 class="mb-3">Thông tin liên hệ</h5>
                            <form method="POST" action="<?= auth_url($slug . '/save'); ?>" id="contact-form">
                                <div class="row" id="phone-container">
                                    <?php 
                                        $phones = json_decode($item['phone']);
                                    ?>
                                    <?php if(!empty($phones)): ?>
                                        <?php $count_phone = 0; ?>
                                        <?php foreach($phones as $key => $phone): ?>
                                            <div class="form-group col-md-6">
                                                <label class="form-control-label">Số điện thoại</label>
                                                <input class="form-control validate" type="number" name="phone[]" value="<?= $phone; ?>" placeholder="Số điện thoại" data-error="#phone-<?= $key; ?>-error" data-msg="Vui lòng nhập số điện thoại.">
                                                <small class="text-danger" id="phone-<?= $key; ?>-error"></small><br>
                                                <?php if($count_phone > 0): ?>
                                                    <button type="button" class="btn btn-danger btn-sm mt-2">Xóa</button>
                                                <?php endif; ?>
                                            </div>
                                            <?php $count_phone++; ?>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="form-group col-md-6">
                                            <label class="form-control-label">Số điện thoại</label>
                                            <input class="form-control validate" type="number" name="phone[]" value="" placeholder="Số điện thoại" data-error="#phone-error" data-msg="Vui lòng nhập số điện thoại.">
                                            <small class="text-danger" id="phone-error"></small><br>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <button type="button" id="add-phone" class="btn btn-primary mb-2">Thêm</button>
                                <div class="row"  id="email-container">
                                    <?php 
                                        $emails = json_decode($item['email']);
                                    ?>
                                    <?php if(!empty($emails)): ?>
                                        <?php $count_email = 0; ?>
                                        <?php foreach($emails as $key => $email): ?>
                                            <div class="form-group col-md-6">
                                                <label class="form-control-label">Email</label>
                                                <input class="form-control validate" type="email" name="email[]" value="<?= $email; ?>" placeholder="Email" data-error="#email-<?= $key; ?>-error" data-msg="Vui lòng nhập email.">
                                                <small class="text-danger" id="email-<?= $key; ?>-error"></small><br>
                                                <?php if($count_email > 0): ?>
                                                    <button type="button" class="btn btn-danger btn-sm mt-2">Xóa</button>
                                                <?php endif; ?>
                                            </div>
                                            <?php $count_email++; ?>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="form-group col-md-6">
                                            <label class="form-control-label">Email</label>
                                            <input class="form-control validate" type="email" name="email[]" value="" placeholder="Email" data-error="#email-error" data-msg="Vui lòng nhập email.">
                                            <small class="text-danger" id="email-error"></small><br>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <button type="button" id="add-email" class="btn btn-primary mb-2">Thêm</button>
                                <div class="col-md-12 border-bottom my-4"></div>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label class="form-control-label">Địa chỉ</label>
                                        <input class="form-control validate" type="text" name="address" value="<?= $item['address']; ?>" placeholder="Địa chỉ" data-error="#address-error" data-msg="Vui lòng nhập địa chỉ.">
                                        <small class="text-danger" id="address-error"></small>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label class="form-control-label">Bản đồ</label>
                                        <input class="form-control validate" type="text" name="iframe" value="<?= htmlspecialchars($item['iframe']); ?>" placeholder="Bản đồ" data-error="#iframe-error" data-msg="Vui lòng nhập bản đồ.">
                                        <small class="text-danger" id="iframe-error"></small>
                                    </div>
                                    <div class="col-md-12 border-bottom my-4"></div>
                                </div>
                                <div class="row" id="social-container">
                                        <?php 
                                            $socials = json_decode($item['social'], true);
                                        ?>
                                        <?php if(!empty($socials)): ?>
                                            <?php $count_social = 0; ?>
                                            <?php foreach($socials as $key => $social): ?>
                                                <div class="form-group col-lg-6">
                                                    <label class="form-control-label">Tên liên kết</label>
                                                    <input type="text" name="social[][name]" class="form-control validate" placeholder="Fcaebook/Zalo/..." value="<?= $social['name']; ?>" data-error="#social-name-<?= $key; ?>-error" data-msg="Vui lòng nhập tên liên kết.">
                                                    <small class="text-danger" id="social-name-<?= $key; ?>-error"></small><br>
                                                    <label class="form-control-label">Đường dẫn</label>
                                                    <input type="url" name="social[][link]" class="form-control validate" placeholder="Đường dẫn" value="<?= $social['link']; ?>" data-error="#social-limk-<?= $key; ?>-error" data-msg="Vui lòng nhập đường dẫn liên kết.">
                                                    <small class="text-danger" id="social-link-<?= $key; ?>-error"></small><br>
                                                    <?php if($count_social > 0): ?>
                                                        <button type="button" class="btn btn-danger btn-sm mt-2">Xóa</button>
                                                    <?php endif; ?>
                                                </div>
                                                <?php $count_social++; ?>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <div class="form-group col-lg-6">
                                                <label class="form-control-label">Tên liên kết</label>
                                                <input type="text" name="social[][name]" class="form-control validate" placeholder="Fcaebook/Zalo/..." data-error="#social-name-error" data-msg="Vui lòng nhập tên liên kết.">
                                                <small class="text-danger" id="social-name-error"></small><br>
                                                <label>Đường dẫn</label>
                                                <input type="url" name="social[][link]" class="form-control validate" placeholder="Đường dẫn" data-error="#social-link-error" data-msg="Vui lòng nhập đường dẫn liên kết.">
                                                <small class="text-danger" id="social-link-error"></small><br>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <button type="button" id="add-social" class="btn btn-primary mb-2">Thêm</button>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                                        <input type="hidden" name="id" value="1">
                                        <input type="hidden" name="type" value="contact">
                                        <button type="submit" class="btn btn-light px-5">Lưu</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane" id="script">
                              <h5 class="mb-3">Thông tin về giấy tờ</h5>
                            <form method="POST" action="<?= auth_url($slug . '/save'); ?>" id="script-form">
                                <div class="row" id="license-container">
                                    <?php 
                                        $licenses = json_decode($item['license'], true);
                                    ?>
                                    <?php if(!empty($licenses)): ?>
                                        <?php $count_license = 0; ?>
                                        <?php foreach($licenses as $key => $license): ?>
                                            <div class="form-group col-md-6">
                                                <label class="form-control-label">Tên giấy phép</label>
                                                <input class="form-control validate" type="text" name="license[][name]" value="<?= $license['name']; ?>" placeholder="Tên giấy phép" data-error="#license-name-<?= $key; ?>-error" data-msg="Vui lòng nhập tên giấy phép.">
                                                <small class="text-danger" id="license-name-<?= $key; ?>-error"></small><br>
                                                
                                                <label class="form-control-label">Được cấp bởi</label>
                                                <input class="form-control validate" type="text" name="license[][by]" value="<?= $license['by']; ?>" placeholder="Tên tổ chức cấp phép" data-error="#license-by-<?= $key; ?>-error" data-msg="Vui lòng nhập tên tổ chức cấp phép.">
                                                <small class="text-danger" id="license-by-<?= $key; ?>-error"></small><br>
                                                
                                                <label class="form-control-label">Số giấy phép</label>
                                                <input class="form-control validate" type="text" name="license[][number]" value="<?= $license['number']; ?>" placeholder="Số giấy phép" data-error="#license-number-<?= $key; ?>-error" data-msg="Vui lòng nhập số giấy phép.">
                                                <small class="text-danger" id="license-number-<?= $key; ?>-error"></small><br>
                                                
                                                <label class="form-control-label">Ngày cấp</label>
                                                <input class="form-control validate" type="date" name="license[][date]" value="<?= $license['date']; ?>" placeholder="Ngày cấp" data-error="#license-date-<?= $key; ?>-error" data-msg="Vui lòng nhập ngày cấp.">
                                                <small class="text-danger" id="license-date-<?= $key; ?>-error"></small><br>
                                                
                                                <label class="form-control-label">Mô tả giấy phép</label>
                                                <textarea class="form-control" name="license[][description]" rows="8" placeholder="Mô tả"><?= $license['description']; ?></textarea>
                                                <div class="col-md-12 border-bottom mt-4"></div>
                                                <?php if($count_license > 0): ?>
                                                    <button type="button" class="btn btn-danger btn-sm mt-2">Xóa</button>
                                                <?php endif; ?>
                                            </div>
                                            <?php $count_license++ ?>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="form-group col-md-6">
                                            <label class="form-control-label">Tên giấy phép</label>
                                            <input class="form-control validate" type="text" name="license[][name]" placeholder="Tên giấy phép" data-error="#license-name-error" data-msg="Vui lòng nhập tên giấy phép.">
                                            <small class="text-danger" id="license-name-error"></small><br>
                                            <label class="form-control-label">Được cấp bởi</label>
                                            <input class="form-control validate" type="text" name="license[][by]" placeholder="Tên tổ chức cấp phép" data-error="#license-by-error" data-msg="Vui lòng nhập tên tổ chức cấp phép.">
                                            <small class="text-danger" id="license-by-error"></small><br>
                                            <label class="form-control-label">Số giấy phép</label>
                                            <input class="form-control validate" type="text" name="license[][number]" placeholder="Số giấy phép" data-error="#license-number-error" data-msg="Vui lòng nhập số giấy phép.">
                                            <small class="text-danger" id="license-number-error"></small><br>
                                            <label class="form-control-label">Ngày cấp</label>
                                            <input class="form-control validate" type="date" name="license[][date]" placeholder="Ngày cấp" data-error="#license-date-error" data-msg="Vui lòng nhập ngày cấp.">
                                            <small class="text-danger" id="license-date-error"></small><br>
                                            <label class="form-control-label">Mô tả giấy phép</label>
                                            <textarea class="form-control" name="license[][description]" rows="8" placeholder="Mô tả"></textarea>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <button type="button" id="add-license" class="btn btn-primary mb-2">Thêm</button>
                                
                                <div class="row" id="accreditation-container">
                                    <?php 
                                        $accreditations = json_decode($item['accreditation'], true);
                                    ?>
                                    <?php if(!empty($accreditations)): ?>
                                        <?php $count_accreditation = 0; ?>
                                        <?php foreach($accreditations as $accreditation): ?>
                                            <div class="form-group col-md-6">
                                                <label class="form-control-label">Tên chương trình đào tạo</label>
                                                <input class="form-control" type="text" name="accreditation[][name]" value="<?= $accreditation['name']; ?>" placeholder="Tên chương trình đào tạo">
                                                <label class="form-control-label">Loại công nhận</label>
                                                <input class="form-control" type="text" name="accreditation[][type]" value="<?= $accreditation['type']; ?>" placeholder="Chính quy/Không chính quy/Đại tra/v.v.">
                                                <label class="form-control-label">Tổ chức công nhận</label>
                                                <input class="form-control" type="text" name="accreditation[][by]" value="<?= $accreditation['by']; ?>" placeholder="Tổ chức công nhận">
                                                <label class="form-control-label">Ngày cấp</label>
                                                <input class="form-control" type="date" name="accreditation[][date]" value="<?= $accreditation['date']; ?>" placeholder="Ngày cấp">
                                                <label class="form-control-label">Mô tả giấy phép</label>
                                                <textarea class="form-control" name="accreditation[][description]" rows="8" placeholder="Mô tả"><?= $accreditation['description']; ?></textarea>
                                                <div class="col-md-12 border-bottom mt-4"></div>
                                                <?php if($count_accreditation > 0): ?>
                                                    <button type="button" class="btn btn-danger btn-sm mt-2">Xóa</button>
                                                <?php endif; ?>
                                            </div>
                                            <?php $count_accreditation++ ?>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="form-group col-md-6">
                                            <label class="form-control-label">Tên chương trình đào tạo</label>
                                            <input class="form-control" type="text" name="accreditation[][name]" placeholder="Tên chương trình đào tạo">
                                            <label class="form-control-label">Loại công nhận</label>
                                            <input class="form-control" type="text" name="accreditation[][type]" placeholder="Chính quy/Không chính quy/Đại tra/v.v.">
                                            <label class="form-control-label">Tổ chức công nhận</label>
                                            <input class="form-control" type="text" name="accreditation[][by]"  placeholder="Tổ chức công nhận">
                                            <label class="form-control-label">Ngày cấp</label>
                                            <input class="form-control" type="date" name="accreditation[][date]" placeholder="Ngày cấp">
                                            <label class="form-control-label">Mô tả giấy phép</label>
                                            <textarea class="form-control" name="accreditation[][description]" rows="8" placeholder="Mô tả"></textarea>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <button type="button" id="add-accreditation" class="btn btn-primary mb-2">Thêm</button>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                                        <input type="hidden" name="id" value="1">
                                        <input type="hidden" name="type" value="script">
                                        <button type="submit" class="btn btn-light px-5">Lưu</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane" id="service">
                              <h5 class="mb-3">Thông tin dịch vụ</h5>
                              <h5 class="mb-3"><a href="https://themify.me/themify-icons" style="text-decoration: underline;">Link tham khảo ICON</a></h5>
                            <form method="POST" action="<?= auth_url($slug . '/save'); ?>" id="service-form">
                                <div class="row" id="service-container">
                                    <?php 
                                        $services = json_decode($item['service'], true);
                                    ?>
                                    <?php if(!empty($services)): ?>
                                        <?php $count_service = 0; ?>
                                        <?php foreach($services as $key => $service): ?>
                                            <div class="form-group col-md-6">
                                                <label class="form-control-label">Dịch vụ</label>
                                                <input class="form-control validate" type="text" name="service[][name]" value="<?= $service['name']; ?>" placeholder="Tên dịch vụ" data-error="#service-name-<?= $key; ?>-error" data-msg="Vui lòng nhập tên dịch vụ.">
                                                <small class="text-danger" id="service-name-<?= $key; ?>-error"></small><br>
                                                <label class="form-control-label">Nội dung</label>
                                                <input class="form-control validate" type="text" name="service[][content]" value="<?= $service['content']; ?>" placeholder="Nội dung" data-error="#service-content-<?= $key; ?>-error" data-msg="Vui lòng nhập nội dung.">
                                                <small class="text-danger" id="service-content-<?= $key; ?>-error"></small><br>
                                                <label class="form-control-label">Icon</label>
                                                <input class="form-control validate" type="text" name="service[][icon]" value="<?= $service['icon']; ?>" placeholder="Icon" data-error="#service-icon-<?= $key; ?>-error" data-msg="Vui lòng nhập icon cho dịch vụ.">
                                                <small class="text-danger" id="service-icon-<?= $key; ?>-error"></small><br>
                                                <div class="col-md-12 border-bottom mt-4"></div>
                                                <?php if($count_service > 0): ?>
                                                    <button type="button" class="btn btn-danger btn-sm mt-2">Xóa</button>
                                                <?php endif; ?>
                                            </div>
                                            <?php $count_service++ ?>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="form-group col-md-6">
                                            <label class="form-control-label">Dịch vụ</label>
                                            <input class="form-control validate" type="text" name="service[][name]" value="" placeholder="Tên dịch vụ" data-error="#service-name-error" data-msg="Vui lòng nhập tên dịch vụ.">
                                            <small class="text-danger" id="service-name-error"></small><br>
                                            <label class="form-control-label">Nội dung</label>
                                            <input class="form-control validate" type="text" name="service[][content]" value="" placeholder="Nội dung" data-error="#service-content-error" data-msg="Vui lòng nhập nội dung.">
                                            <small class="text-danger" id="service-content-error"></small><br>
                                            <label class="form-control-label">Icon</label>
                                            <input class="form-control validate" type="text" name="service[][icon]" value="" placeholder="Icon" data-error="#service-icon-error" data-msg="Vui lòng nhập icon cho dịch vụ.">
                                            <small class="text-danger" id="service-icon-error"></small><br>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <button type="button" id="add-service" class="btn btn-primary mb-2">Thêm</button>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                                        <input type="hidden" name="id" value="1">
                                        <input type="hidden" name="type" value="service">
                                        <button type="submit" class="btn btn-light px-5">Lưu</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane" id="mission">
                            <h5 class="mb-3">Thông tin sứ mệnh - tầm nhin - giá trị</h5>
                            <form method="POST" action="<?= auth_url($slug . '/save'); ?>" id="mission-form">
                                <div class="row" id="mission-container">
                                    <?php 
                                        $missions = json_decode($item['mission']);
                                    ?>
                                    <?php if(!empty($missions)): ?>
                                        <?php $count_mission = 0; ?>
                                        <?php foreach($missions as $key => $mission): ?>
                                            <div class="form-group col-md-6">
                                                <label class="form-control-label">Sứ mệnh</label>
                                                <input class="form-control validate" type="text" name="mission[]" value="<?= $mission; ?>" placeholder="Sứ mệnh" data-error="#misison-<?= $key; ?>-error" data-msg="Vui lòng nhập sứ mệnh.">
                                                <small class="text-danger" id="misison-<?= $key; ?>-error"></small>
                                                <?php if($count_mission > 0): ?>
                                                    <button type="button" class="btn btn-danger btn-sm mt-2">Xóa</button>
                                                <?php endif; ?>
                                            </div>
                                            <?php $count_mission++; ?>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="form-group col-md-6">
                                            <label class="form-control-label">Sứ mệnh</label>
                                            <input class="form-control validate" type="text" name="mission[]" value="" placeholder="Sứ mệnh" data-error="#misison-error" data-msg="Vui lòng nhập sứ mệnh.">
                                            <small class="text-danger" id="misison-error"></small>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <button type="button" id="add-mission" class="btn btn-primary mb-2">Thêm</button>
                                
                                <div class="row" id="value-container">
                                    <?php 
                                        $values = json_decode($item['value']);
                                    ?>
                                    <?php if(!empty($values)): ?>
                                        <?php $count_value = 0; ?>
                                        <?php foreach($values as $key => $value): ?>
                                            <div class="form-group col-md-6">
                                                <label class="form-control-label">Giá trị cốt lõi</label>
                                                <textarea class="form-control validate" type="text" rows="8" name="value[]" placeholder="Giá trị cốt lõi" data-error="#value-<?= $key; ?>-error" data-msg="Vui lòng nhập giá trị cốt lõi."><?= $value; ?></textarea>
                                                <small class="text-danger" id="value-<?= $key; ?>-error"></small>
                                                <?php if($count_value > 0): ?>
                                                    <button type="button" class="btn btn-danger btn-sm mt-2">Xóa</button>
                                                <?php endif; ?>
                                            </div>
                                            <?php $count_value++; ?>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="form-group col-md-6">
                                            <label class="form-control-label">Giá trị cốt lõi</label>
                                            <textarea class="form-control validate" type="text" rows="8" name="value[]" value="" placeholder="Giá trị cốt lõi" data-error="#value-error" data-msg="Vui lòng nhập giá trị cốt lõi."><?= $value; ?></textarea>
                                            <small class="text-danger" id="value-error"></small>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <button type="button" id="add-value" class="btn btn-primary mb-2">Thêm</button>
                                
                                <div class="row" id="view-container">
                                    <?php 
                                        $views = json_decode($item['view']);
                                    ?>
                                    <?php if(!empty($views)): ?>
                                        <?php $count_view = 0; ?>
                                        <?php foreach($views as $view): ?>
                                            <div class="form-group col-md-6">
                                                <label class="form-control-label">Tầm nhìn</label>
                                                <textarea class="form-control validate" rows="8" name="view[]" placeholder="Tầm nhìn" data-error="#view-<?= $key; ?>-error" data-msg="Vui lòng nhập tầm nhìn."><?= $view; ?></textarea>
                                                <small class="text-danger" id="view-<?= $key; ?>-error"></small>
                                                <?php if($count_view > 0): ?>
                                                    <button type="button" class="btn btn-danger btn-sm mt-2">Xóa</button>
                                                <?php endif; ?>
                                            </div>
                                            <?php $count_view++; ?>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="form-group col-md-6">
                                            <label class="form-control-label">Tầm nhìn</label>
                                            <textarea class="form-control validate" rows="8" name="view[]" placeholder="Tầm nhìn" data-error="#view-error" data-msg="Vui lòng nhập tầm nhìn."><?= $view; ?></textarea>
                                            <small class="text-danger" id="view-error"></small>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <button type="button" id="add-view" class="btn btn-primary mb-2">Thêm</button>
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                                        <input type="hidden" name="id" value="1">
                                        <input type="hidden" name="type" value="mission">
                                        <button type="submit" class="btn btn-light px-5">Lưu</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
         </div>
      </div><!--End Row-->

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
   <script>
        const picture = document.querySelector("#picture");
        var upload_image = "";
        
        picture.addEventListener("change", function () {
            const reader = new FileReader();
            reader.addEventListener("load", () => {
                upload_image = reader.result;
                document.querySelector("#display_picture").src = `${upload_image}`;
            });
            reader.readAsDataURL(this.files[0]);
        });
    </script>
   <script>
        document.addEventListener('DOMContentLoaded', function () {
          const textarea = document.querySelector('#description');
           ClassicEditor.create(textarea)
        });
        

            $(document).ready(function () {
                $('#btn-delete-cache').on('click', function () {
                    iziToast.question({
                        timeout: 20000,
                        close: true,
                        overlay: true,
                        displayMode: 'once',
                        title: 'Xác nhận',
                        message: 'Bạn có chắc chắn muốn xóa cache không?',
                        position: 'center',
                        buttons: [
                            ['<button><b>Đồng ý</b></button>', function (instance, toast) {
                                instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
            
                                // Gửi AJAX đến server
                                $.ajax({
                                    url: "<?= auth_url('settings/cache') ?>",
                                    type: "GET",
                                    dataType: "json",
                                    success: function (response) {
                                        if (response.status === 'success') {
                                            iziToast.success({
                                                title: 'Thành công',
                                                message: 'Xóa cache thành công!!!',
                                                position: 'topRight'
                                            });
                                        } else {
                                            iziToast.error({
                                                title: 'Lỗi',
                                                message: 'Hiện tại chưa có cache!!!',
                                                position: 'topRight'
                                            });
                                        }
                                    },
                                    error: function () {
                                        iziToast.error({
                                            title: 'Lỗi hệ thống',
                                            message: 'Không thể kết nối đến máy chủ.',
                                            position: 'topRight'
                                        });
                                    }
                                });
            
                            }, true],
                            ['<button>Hủy</button>', function (instance, toast) {
                                instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
                            }]
                        ]
                    });
                });
            });

    </script>
    
    
 </body>
</html>