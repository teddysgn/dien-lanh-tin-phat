<?php

use System\Libraries\Session;
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <link rel="shortcut icon" href="<?= option('upload_folder'); ?>settings/<?= $settings['logo'];?>">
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
                   <li>
                     <a href="<?= auth_url('category')?>">
                       <i class="zmdi zmdi-collection-bookmark"></i> <span>Loại đào tạo</span>
                     </a>
                   </li>
             
                   <li class="active">
                     <a href="<?= auth_url('course')?>" class="active">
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
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
                <h5 class="card-title"><?= $table_title; ?></h5>
                <a href="<?= auth_url($slug . '/form/0')?>" class="btn btn-success px-2 mx-1">Thêm mới</a>
                <a href="<?= auth_url($slug . '/trash/list')?>" class="btn btn-danger px-2 mx-1">Thùng rác</a>
                <div class="mb-3"></div>
                <form method="GET" action="<?= auth_url($slug)?>" id="index-form">
                    <div class="row">
                        <div class="col-lg-3">
                            <label for="status">Loại đào tạo</label>
                            <select name="category_id" id="category_id" class="custom-select">
                                <option value="default">Tất cả</option>
                                <?php foreach($categories as $category): ?>
                                    <option value="<?= $category['id']; ?>" <?= $category_selected == $category['id'] ? 'selected' : ''; ?>>
                                        <?= $category['name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <label for="status">Trạng thái</label>
                            <select name="status" id="status" class="custom-select">
                                <option value="default">Tất cả</option>
                                <option value="active" <?= $status_selected == 'active' ? 'selected' : ''; ?>>
                                    Hiện
                                </option>
                                <option value="inactive" <?= $status_selected == 'inactive' ? 'selected' : ''; ?>>
                                    Ẩn
                                </option>
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <?php
                                $sort_fields = [
                                    'name'      => 'Tên',    
                                    'price'     => 'Giá',    
                                    'discount'  => 'Giá giảm',    
                                    'created'   => 'Ngày tạo',    
                                    'modified'  => 'Ngày sửa',    
                                    'view'      => 'Lượt xem', 
                                ];
                            ?>
                            <label for="status">Sắp xếp</label>
                            <select name="sort_field" id="sort_field" class="custom-select">
                                <option value="default" disabled="" selected="">Mặc định</option>
                                <?php foreach($sort_fields as $key => $field): ?>
                                    <option value="<?= $key; ?>" <?= $field_selected == $key ? 'selected' : ''; ?>>
                                        <?= $field; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-lg-3">
                            <label for="status">Xếp theo</label>
                            <select name="sort_value" id="sort_value" class="custom-select">
                                <option value="default" disabled="" selected="">Chọn kiểu xếp</option>
                                <option value="desc" <?= $value_selected == 'desc' ? 'selected' : ''; ?>>Giảm dần</option>
                                <option value="asc" <?= $value_selected == 'asc' ? 'selected' : ''; ?>>Tăng dần</option>
                            </select>
                        </div>
                    </div>
                </form>
                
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
              <div class="table-responsive">
                <table class="table">
                  <thead>
                    <tr>
                      <th scope="col">#</th>
                      <th scope="col">Tên</th>
                      <th scope="col">Hình ảnh</th>
                      <th scope="col">Giá</th>
                      <th scope="col">Giảm</th>
                      <th scope="col">Trạng thái</th>
                      <th scope="col">Loại đào tạo</th>
                      <th scope="col">Tạo</th>
                      <th scope="col">Sửa</th>
                      <th scope="col">View</th>
                      <th scope="col">Hành động</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $count = 1; ?>
                        <?php foreach($items['data'] as $item): ?>
                            <tr>
                                <td><?= $count; ?></td>
                                <td><a href="<?= auth_url($slug . '/form/' . $item['id'])?>"><?= $item['name']; ?></a></td>
                                <td><img width="150" src="<?= option('upload_folder') . 'course/' . $item['picture'];?>" alt="<?= $item['name']; ?>"></td>
                                <td>
                                   <?= number_format($item['price'], 0, '', '.'); ?>
                                </td> 
                                <td>
                                    <?= $item['discount']; ?>
                                </td> 
                                <td>
                                    <a href="<?= auth_url($slug . '/status/' . $item['status'] . '/' . $item['id'])?>" class="btn btn-sm btn-<?= $item['status'] == 'active' ? 'success' : 'danger';?> text-white toggle-status"><?= $item['status'] == 'active' ? 'Hiện' : 'Ẩn'; ?>
                                    </a>
                                </td>
                                <td>
                                    <?php foreach($categories as $category): ?>
                                        <?= $item['category_id'] == $category['id'] ? $category['name'] : ''; ?>
                                    <?php endforeach; ?>
                                </td> 
                                 <td>
                                    <p><?= date("H:i:s d/m/Y", strtotime($item['created']));?></p> 
                                    <p><?= $item['created_by']; ?></p>
                                </td>
                                <td>
                                    <p><?= date("H:i:s d/m/Y", strtotime($item['modified']));?></p>
                                      <p><?= $item['modified_by']; ?></p>
                                </td> 
                                <td>
                                    <?= $item['view']; ?>
                                </td> 
                                <td>
                                    <a href="<?= auth_url($slug . '/trash/' . $item['id'])?>" class="btn btn-sm btn-warning btn-delete py-2">
                                       <i class="zmdi zmdi-delete"></i>
                                    </a>
                                    <a href="<?= auth_url($slug . '/delete/' . $item['id'])?>" class="btn btn-sm btn-danger btn-remove py-2">
                                       <i class="zmdi zmdi-delete"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php $count++; ?>
                        <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div><!--End Row-->
      
      
        <?php if (!empty($items['data'])): ?>
            <?php if ($items['is_next'] == true || $paged > 1): ?>
                <ul class="pagination justify-content-center">
                    <?php
                        // Lấy trang hiện tại, mặc định là 1 nếu không có
                        $currentPage = isset($paged) ? (int)$paged : 1;
                        $slug = rtrim($slug_pagination, '/'); // Đảm bảo không có '/' ở cuối
                        $isNext = isset($items['is_next']) && $items['is_next'] == 1;
        
                        // Tính toán trang bắt đầu và kết thúc
                        $startPage = max(1, $currentPage - 2); // Hiển thị tối đa 2 trang trước
                        $endPage = $isNext ? $currentPage + 1 : $currentPage; // Hiển thị chỉ 1 trang sau
        
                        // Hàm xây dựng URL với các tham số $_GET và đường dẫn '/paged/{page}/'
                        function build_pagination_url($slug, $page)
                        {
                            // Lấy tất cả các tham số hiện có từ $_GET
                            $query_params = $_GET;
        
                            // Loại bỏ tham số 'paged' nếu có để tránh trùng lặp
                            unset($query_params['paged']);
        
                            // Xây dựng chuỗi truy vấn từ các tham số còn lại
                            $query_string = http_build_query($query_params);
        
                            // Xây dựng URL phân trang với đường dẫn '/paged/{page}/'
                            $url = auth_url(rtrim($slug, '/'). '/paged/' . $page . '/') ;
        
                            // Thêm chuỗi truy vấn nếu có
                            if (!empty($query_string)) {
                                $url .= '?' . $query_string;
                            }
        
                            return $url;
                        }
                        ?>
                    <!-- Hiển thị trang đầu nếu cần -->
                    <?php if($currentPage > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?= htmlspecialchars(build_pagination_url($slug, $currentPage - 1)); ?>">
                                    Previous
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if ($startPage > 1): ?>
                        <li class="page-item"> 
                            <a class="page-link" href="<?= htmlspecialchars(build_pagination_url($slug, 1)); ?>">
                                1
                            </a>
                        </li> 
                        <?php if ($startPage > 2): ?>
                            <span>...</span>
                        <?php endif; ?>
                    <?php endif; ?>
        
                    <!-- Hiển thị các trang ở giữa -->
                    <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                        <?php if ($i == $currentPage): ?>
                            <li class="page-item disabled"> 
                                <span class="page-link">
                                    <?= $i; ?>
                                </span>
                            </li>
                        <?php else: ?>
                            <li class="page-item">
                                <a class="page-link" href="<?= htmlspecialchars(build_pagination_url($slug, $i)); ?>">
                                    <?= $i; ?>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endfor; ?>
        
                    <!-- Hiển thị nút "Next" -->
                    <?php if ($isNext): ?>
                        <li class="page-item">
                            <a class="page-link" href="<?= htmlspecialchars(build_pagination_url($slug, $currentPage + 1)); ?>">
                                Next
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            <?php endif; ?>
        <?php endif; ?>

	  
	  <!--start overlay-->
		  <div class="overlay toggle-menu"></div>
		<!--end overlay-->

    </div>
    <!-- End container-fluid-->
    
    </div>
   
   <!--End content-wrapper-->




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
    <!-- 1. Include iziToast CSS & JS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js"></script>
    <?= \System\Libraries\Render::renderAsset('footer', 'backend') ?>
    <script>
        document.getElementById('category_id').addEventListener('change', function () {
            document.getElementById('index-form').submit();
        });
        document.getElementById('status').addEventListener('change', function () {
            document.getElementById('index-form').submit();
        });
        document.getElementById('sort_field').addEventListener('change', function () {
            document.getElementById('sort_value').value = 'default';
        });
        document.getElementById('sort_value').addEventListener('change', function () {
            document.getElementById('index-form').submit();
        });
    </script>
   
 </body>
</html>