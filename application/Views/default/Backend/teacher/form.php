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
                        <img src="<?= option('upload_folder'); ?>settings/<?= $settings['logo'];?>" class="logo-icon" alt="logo icon">
                        <h5 class="logo-text">Fat Education</h5>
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
                        <?php if($readCount > 0):?>
                            <small class="badge float-right badge-light">Mới</small>
                        <?php endif; ?>
                     </a>
                   </li>
                   
                   <li class="active">
                     <a href="<?= auth_url('teacher')?>" class="active">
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
                    <form method="POST" action="<?= auth_url($slug . '/save'); ?>" enctype="multipart/form-data" id="main-form">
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
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="name">Tên giảng viên (*)</label>
                                                    <input type="text" name="name" class="form-control validate" id="name" placeholder="Tên giảng viên" value="<?= $item['name']; ?>" data-error="#name-error" data-msg="Vui lòng nhập tên giảng viên.">
                                                    <small class="text-danger" id="name-error"></small>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="email">Email (*)</label>
                                                    <input type="email" name="email" class="form-control validate" id="email" placeholder="Email" value="<?= $item['email']; ?>"data-error="#email-error" data-msg="Vui lòng nhập email.">
                                                    <small class="text-danger" id="email-error"></small>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="phone">Số điện thoại</label>
                                                    <input type="number" name="phone" class="form-control validate" id="phone" placeholder="Số điện thoại" value="<?= $item['phone']; ?>" data-error="#phone-error" data-msg="Vui lòng nhập số điện thoại.">
                                                    <small class="text-danger" id="phone-error"></small>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="birthday">Ngày sinh - mm/dd/yyyy</label>
                                                    <input type="date" name="birthday" class="form-control" id="birthday" placeholder="Ngày sinh" value="<?= $item['birthday']; ?>">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="start_work">Hoạt động từ năm (*)</label>
                                                    <input type="number" name="start_work" class="form-control validate" id="start_work" placeholder="Hoạt động từ năm" value="<?= $item['start_work']; ?>" data-error="#start_work-error" data-msg="Vui lòng nhập anmw hoạt động.">
                                                    <small class="text-danger" id="start_work-error"></small>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="position">Chức vụ (*)</label>
                                                    <input type="text" name="position" class="form-control validate" id="position" placeholder="Chức vụ" value="<?= $item['position']; ?>" data-error="#position-error" data-msg="Vui lòng nhập chức vụ.">
                                                    <small class="text-danger" id="position-error"></small>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="status">Trạng thái (*)</label>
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
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="expertise">Chuyên môn (*)</label>
                                                    <input type="text" name="expertise" class="form-control validate" id="expertise" placeholder="Chuyên môn" value="<?= $item['expertise']; ?>" data-error="#expertise-error" data-msg="Vui lòng nhập chuyên môn.">
                                                    <small class="text-danger" id="expertise-error"></small>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-12 border-bottom my-4"></div>
                                        
                                        <div class="row" id="achievement-container">
                                            <?php 
                                                $achievements = json_decode($item['achievement']);
                                            ?>
                                            <?php if(!empty($achievements)): ?>
                                                <?php $count_achievement = 0; ?>
                                                <?php foreach($achievements as $achievement): ?>
                                                    <div class="form-group col-md-12">
                                                        <label class="form-control-label">Thành tựu (*)</label>
                                                        <input class="form-control" type="text" name="achievement[]" value="<?= $achievement; ?>" placeholder="Thành tựu">
                                                        <?php if($count_achievement > 0): ?>
                                                            <button type="button" class="btn btn-danger btn-sm mt-2">Xóa</button>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php $count_achievement++; ?>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <div class="form-group col-md-12">
                                                    <label class="form-control-label">Thành tựu (*)</label>
                                                    <input class="form-control" type="text" name="achievement[]" value="" placeholder="Thành tựu">
                                                    <small class="text-danger" id="name-error"></small>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <button type="button" id="add-achievement" class="btn btn-primary mb-2">Thêm</button>
                                        
                                        <div class="col-md-12 border-bottom my-4"></div>
                                        
                                        <div class="row" id="degree-container">
                                            <?php 
                                                $degrees = json_decode($item['degree']);
                                            ?>
                                            <?php if(!empty($degrees)): ?>
                                                <?php $count_degree = 0; ?>
                                                <?php foreach($degrees as $degree): ?>
                                                    <div class="form-group col-md-12">
                                                        <label class="form-control-label">Bằng cấp</label>
                                                        <input class="form-control" type="text" name="degree[]" value="<?= $degree; ?>" placeholder="Bằng cấp">
                                                        <?php if($count_degree > 0): ?>
                                                            <button type="button" class="btn btn-danger btn-sm mt-2">Xóa</button>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php $count_degree++; ?>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <div class="form-group col-md-12">
                                                    <label class="form-control-label">Bằng cấp</label>
                                                    <input class="form-control" type="text" name="degree[]" value="" placeholder="Bằng cấp">
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <button type="button" id="add-degree" class="btn btn-primary mb-2">Thêm</button>
                                        
                                        <div class="col-md-12 border-bottom my-4"></div>
                                        
                                        <div class="row" id="experience-container">
                                            <?php 
                                                $experiences = json_decode($item['experience']);
                                            ?>
                                            <?php if(!empty($experiences)): ?>
                                                <?php $count_experience = 0; ?>
                                                <?php foreach($experiences as $experience): ?>
                                                    <div class="form-group col-md-12">
                                                        <label class="form-control-label">Kinh nghiệm</label>
                                                        <input class="form-control" type="text" name="experience[]" value="<?= $experience; ?>" placeholder="Kinh nghiệm">
                                                        <?php if($count_experience > 0): ?>
                                                            <button type="button" class="btn btn-danger btn-sm mt-2">Xóa</button>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php $count_experience++; ?>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <div class="form-group col-md-12">
                                                    <label class="form-control-label">Kinh nghiệm</label>
                                                    <input class="form-control" type="text" name="experience[]" value="" placeholder="Kinh nghiệm">
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <button type="button" id="add-experience" class="btn btn-primary mb-2">Thêm</button>
                                        
                                        <div class="col-md-12 border-bottom my-4"></div>
                                        
                                        <div class="row" id="social-container">
                                            <?php 
                                                $socials = json_decode($item['social'], true);
                                            ?>
                                            <?php if(!empty($socials)): ?>
                                                <?php $count_social = 0; ?>
                                                <?php foreach($socials as $social): ?>
                                                    <div class="form-group col-lg-6">
                                                        <label class="form-control-label">Tên liên kết</label>
                                                        <input type="text" name="social[][name]" class="form-control" placeholder="Fcaebook/Zalo/..." value="<?= $social['name']; ?>">
                                                        <label class="form-control-label">Đường dẫn</label>
                                                        <input type="url" name="social[][link]" class="form-control" placeholder="Đường dẫn" value="<?= $social['link']; ?>">
                                                        <?php if($count_social > 0): ?>
                                                            <button type="button" class="btn btn-danger btn-sm mt-2">Xóa</button>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php $count_social++; ?>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <div class="form-group col-lg-6">
                                                    <label class="form-control-label">Tên liên kết</label>
                                                    <input type="text" name="social[][name]" class="form-control" placeholder="Fcaebook/Zalo/...">
                                                    <label>Đường dẫn</label>
                                                    <input type="url" name="social[][link]" class="form-control" placeholder="Đường dẫn">
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <button type="button" id="add-social" class="btn btn-primary mb-2">Thêm</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="description">Mô tả</label>
                                                    <textarea name="description" class="form-control" rows="8" id="description" placeholder="Mô tả"><?= $item['description']; ?></textarea>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="avatar">Avatar</label>
                                                    <input type="file" name="avatar" class="form-control" id="avatar">
                                                    <?php if($item['avatar'] != ''):?>
                                                    <img id="display_avatar" style="background-color: floralwhite" class="w-100" src="<?= option('upload_folder'); ?>teacher/<?= $item['avatar']?>">
                                                    <?php else: ?>
                                                    <img id="display_avatar" style="background-color: floralwhite" class="w-100" src="<?= option('upload_folder') . 'user/default.jpg'; ?>" alt="default">
                                                    <?php endif;?>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                                                <input type="hidden" name="id" value="<?= $id; ?>">
                                                <input type="hidden" name="hidden_picture" value="<?= $item['avatar']; ?>">
                                                <button type="submit" class="btn btn-light px-5">Lưu</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--End Row-->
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
                        Copyright © 2025 Fat Education Admin
                    </div>
                </div>
            </footer>
            <!--End footer-->
        </div>
        <!--End wrapper-->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/css/iziToast.min.css">
        <script src="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/js/iziToast.min.js"></script>
        <?= \System\Libraries\Render::renderAsset('footer', 'backend') ?>
        <script>
            const picture = document.querySelector("#avatar");
            var upload_image = "";
            
            picture.addEventListener("change", function () {
                const reader = new FileReader();
                reader.addEventListener("load", () => {
                    upload_image = reader.result;
                    document.querySelector("#display_avatar").src = `${upload_image}`;
                });
                reader.readAsDataURL(this.files[0]);
            });
        </script>
        
     
        <script>
            function addInput(containerId, labelText, inputType, inputName) {
                // Lấy container nơi sẽ thêm các input mới
                const container = document.getElementById(containerId);
            
                // Tạo một thẻ div mới cho input
                const newDiv = document.createElement('div');
                newDiv.classList.add('form-group', 'col-md-12');
            
                // Tạo nhãn cho input
                const label = document.createElement('label');
                label.classList.add('form-control-label');
                label.textContent = labelText;
            
                // Tạo input
                const input = document.createElement('input');
                input.classList.add('form-control');
                input.type = inputType;  // Loại input (number, email, v.v.)
                input.name = inputName;  // Đảm bảo name là mảng để gửi đúng dữ liệu
                input.placeholder = labelText;  // Placeholder sẽ là tên của trường
                input.setAttribute('required', ''); // Bắt buộc nhập
            
                // Tạo nút Xóa
                const deleteButton = document.createElement('button');
                deleteButton.type = 'button';
                deleteButton.classList.add('btn', 'btn-danger', 'btn-sm', 'mt-2');
                deleteButton.textContent = 'Xóa';
            
                // Lắng nghe sự kiện click cho nút Xóa
                deleteButton.addEventListener('click', function() {
                    container.removeChild(newDiv);  // Xóa thẻ div chứa label và input
                });
            
                // Gắn nhãn và input vào thẻ div mới
                newDiv.appendChild(label);
                newDiv.appendChild(input);
                newDiv.appendChild(deleteButton);
            
                // Thêm thẻ div mới vào container
                container.appendChild(newDiv);
            }
            
            // Sự kiện cho nút "Thêm" Thành tựu
            document.getElementById('add-achievement').addEventListener('click', function() {
                addInput('achievement-container', 'Thành tựu', 'achievement', 'achievement[]');
            });
            
            // Sự kiện cho nút "Thêm" Bằng cấp
            document.getElementById('add-degree').addEventListener('click', function() {
                addInput('degree-container', 'Bằng cấp', 'degree', 'degree[]');
            });
            
            // Sự kiện cho nút "Thêm" Bằng cấp
            document.getElementById('add-experience').addEventListener('click', function() {
                addInput('experience-container', 'Kinh nghiệm', 'experience', 'experience[]');
            });
            
            document.getElementById('add-social').addEventListener('click', function() {
                const container = document.getElementById('social-container');
            
                // Tạo một thẻ div mới cho các trường thông tin
                const newDiv = document.createElement('div');
                newDiv.classList.add('form-group', 'col-lg-6');
            
                // Tạo nhãn và input cho "Tên liên kết"
                const nameLabel = document.createElement('label');
                nameLabel.classList.add('form-control-label');
                nameLabel.setAttribute('for', 'social-name');
                nameLabel.textContent = 'Tên liên kết';
                const nameInput = document.createElement('input');
                nameInput.classList.add('form-control');
                nameInput.type = 'text';
                nameInput.name = 'social[][name]';
                nameInput.placeholder = 'Tên liên kết';
                nameInput.setAttribute('required', '');  // Bắt buộc nhập
            
                // Tạo nhãn và input cho "Đường dẫn"
                const linkLabel = document.createElement('label');
                linkLabel.classList.add('form-control-label');
                linkLabel.setAttribute('for', 'social-link');
                linkLabel.textContent = 'Đường dẫn';
                const linkInput = document.createElement('input');
                linkInput.classList.add('form-control');
                linkInput.type = 'url';
                linkInput.name = 'social[][link]';
                linkInput.placeholder = 'Đường dẫn';
                linkInput.setAttribute('required', '');  // Bắt buộc nhập
            
                // Tạo nút Xóa
                const deleteButton = document.createElement('button');
                deleteButton.type = 'button';
                deleteButton.classList.add('btn', 'btn-danger', 'btn-sm', 'mt-2');
                deleteButton.textContent = 'Xóa';
            
                // Lắng nghe sự kiện click cho nút Xóa
                deleteButton.addEventListener('click', function() {
                    container.removeChild(newDiv);  // Xóa thẻ div chứa tất cả các input và textarea
                });
            
                // Gắn nhãn, input và nút Xóa vào thẻ div mới
                newDiv.appendChild(nameLabel);
                newDiv.appendChild(nameInput);
                newDiv.appendChild(linkLabel);
                newDiv.appendChild(linkInput);
                newDiv.appendChild(deleteButton);
               
            
                // Thêm thẻ div mới và thẻ phân cách vào container
                container.appendChild(newDiv);
            });
            
            
            // Lắng nghe sự kiện click cho tất cả các nút có lớp btn-danger
            document.querySelectorAll('.btn-danger').forEach(button => {
                button.addEventListener('click', function() {
                    // Tìm thẻ div cha có lớp form-group col-md-6
                    const parentDiv = this.closest('.form-group');
                    
                    // Xóa thẻ div cha khỏi DOM
                    if (parentDiv) {
                        parentDiv.remove();
                    }
                });
            });

        </script>
    </body>
</html>