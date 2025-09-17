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
                    <li>
                        <a href="<?= auth_url('teacher')?>">
                        <i class="zmdi zmdi-account-box-o"></i> <span>Giảng viên</span>
                        </a>
                    </li>
                    <li class="active">
                        <a href="<?= auth_url('student')?>" class="active">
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
                            <ul class="nav nav-tabs nav-tabs-primary top-icon nav-justified">
                                <li class="nav-item">
                                    <a href="javascript:void();" data-target="#info" data-toggle="pill" class="nav-link active"><i class="zmdi zmdi-info-outline"></i> <span class="hidden-xs">Thông tin</span></a>
                                </li>
                                
                                <?php if($id != 0): ?>
                                    <li class="nav-item">
                                        <a href="javascript:void();" data-target="#course" data-toggle="pill" class="nav-link"><i class="zmdi zmdi-book"></i> <span class="hidden-xs">Khóa học</span></a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="javascript:void();" data-target="#mark" data-toggle="pill" class="nav-link"><i class="zmdi zmdi zmdi-assignment-o"></i> <span class="hidden-xs">Điểm số</span></a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                            
                            <div class="tab-content p-3">
                                <div class="tab-pane active" id="info">
                                    <h5 class="mb-3">Thông tin học viên</h5>
                                    <form method="POST" action="<?= auth_url($slug . '/save'); ?>" enctype="multipart/form-data" id="main-form">
                                        <div class="row mt-3">
                                            <div class="col-lg-6">
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <label for="username">Username (*)</label>
                                                            <input type="text" name="username" class="form-control validate" id="username" placeholder="Username" value="<?= $item['username']; ?>" data-error="#username-error" data-msg="Vui lòng nhập username.">
                                                            <small class="text-danger" id="username-error"></small>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="email">Email</label>
                                                            <input type="email" name="email" class="form-control" id="email" placeholder="Email" value="<?= $item['email']; ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="fullname">Họ tên học viên (*)</label>
                                                            <input type="text" name="fullname" class="form-control validate" id="fullname" placeholder="Họ tên học viên" value="<?= $item['fullname'] ?>" data-error="#fullname-error" data-msg="Vui lòng nhập họ tên học viên.">
                                                            <small class="text-danger" id="fullname-error"></small>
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
                                                            <label for="phone">Số điện thoại</label>
                                                            <input type="number" name="phone" class="form-control" id="phone" placeholder="Số điện thoại" value="<?= $item['phone']; ?>">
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
                                                            <label for="address">Địa chỉ</label>
                                                            <textarea rows="8" style="max-height: 200px; height: fit-content" cols="120" id="address"
                                                                name="address" class="form-control" placeholder="Địa chỉ"><?= $item['address']; ?></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-lg-12">
                                                                <div class="form-group">
                                                                    <label for="avatar">Avatar (*)</label>
                                                                    <input type="file" name="avatar" class="form-control" id="avatar">
                                                                    <?php if($item['avatar'] != ''):?>
                                                                    <img id="display_avatar" style="background-color: floralwhite" class="w-100" src="<?= option('upload_folder'); ?>user/<?= $item['avatar']?>">
                                                                    <?php else: ?>
                                                                    <img id="display_avatar" style="background-color: floralwhite" class="w-100" src="<?= option('upload_folder') . 'user/default.jpg'; ?>" alt="default">
                                                                    <?php endif;?>
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                                                                <input type="hidden" name="id" value="<?= $id; ?>">
                                                                <input type="hidden" name="type" value="info">
                                                                <input type="hidden" name="hidden_picture" value="<?= $item['avatar']; ?>">
                                                                <button type="submit" class="btn btn-light px-5">Lưu</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="tab-pane" id="course">
                                    <h5 class="mb-3">Khóa học đã đăng ký</h5>
                                    <form method="POST" action="<?= auth_url($slug . '/save'); ?>" enctype="multipart/form-data" id="course-form">
                                        <div class="row mt-3">
                                            <div class="col-lg-12">
                                                <div id="course-container">
                                                    <?php if(!empty($studies)): ?>
                                                        <?php $count_study = 0; ?>
                                                        <?php foreach($studies as $key => $study): ?>
                                                            <div class="row">
                                                                <?php
                                                                    $optionCourses = '';
                                                                    foreach($courses as $course){
                                                                        $selectedCourse = $course['id'] == $study['course_id'] ? 'selected' : '';
                                                                        $optionCourses .= "<option value='{$course['id']}' ".$selectedCourse.">
                                                                                                    ".$course['name']."
                                                                                              </option>";
                                                                    }
                                                                ?>
                                                                <div class="col-lg-6 form-group">
                                                                    <label for="course">Khóa học (*)</label>
                                                                    <select name="course_id[]" class="custom-select courses validate" data-error="#course-<?= $key; ?>-error" data-msg="Vui lòng chọn khóa học.">
                                                                        <option value="default">Chọn khóa học</option>
                                                                            <?= $optionCourses; ?>
                                                                    </select>
                                                                    <small class="text-danger" id="course-<?= $key; ?>-error"></small>
                                                                </div>
                                                                <div class="col-lg-6 form-group">
                                                                    <label for="schedule">Lịch học (*)</label>
                                                                    <select name="schedule_id[]" id="schedule" class="custom-select schedules validate" data-error="#schedule-<?= $key; ?>-error" data-msg="Vui lòng chọn lịch học.">
                                                                        
                                                                    </select>
                                                                    <small class="text-danger" id="schedule-<?= $key; ?>-error"></small>
                                                                </div>
                                                                <?php if($count_study > 0): ?>
                                                                    <div class="col-lg-12 form-group">
                                                                        <button type="button" class="btn btn-danger btn-sm mt-2">Xóa</button>
                                                                    </div>
                                                                <?php endif; ?>
                                                                
                                                                <?php $count_study++ ?>
                                                            </div>
                                                            <input type="hidden" name="schedule[]" value="<?= $study['id'];?>">
                                                    
                                                        <?php endforeach; ?>
                                                           
                                                    <?php else: ?>
                                                        <div class="row">
                                                            <?php
                                                                $optionCourses = '';
                                                                foreach($courses as $course){
                                                                    $selectedCourse = $course['id'] == $study['course_id'] ? 'selected' : '';
                                                                    $optionCourses .= "<option value='{$course['id']}' ".$selectedCourse.">
                                                                                                ".$course['name']."
                                                                                          </option>";
                                                                }
                                                            ?>
                                                            <div class="col-lg-6 form-group">
                                                                <label for="course">Khóa học (*)</label>
                                                                <select name="course_id[]" class="custom-select courses validate" data-error="#course-error" data-msg="Vui lòng chọn khóa học.">
                                                                    <option value="default">Chọn khóa học</option>
                                                                        <?php foreach($courses as $course): ?>
                                                                            <option value="<?= $course['id']; ?>">
                                                                                <?= $course['name']; ?>
                                                                            </option>
                                                                        <?php endforeach; ?>
                                                                </select>
                                                                <small class="text-danger" id="course-error"></small>
                                                            </div>
                                                            <div class="col-lg-6 form-group">
                                                                <label for="schedule">Lịch học (*)</label>
                                                                <select name="schedule_id[]" id="schedule" class="custom-select schedules validate" data-error="#schedule-error" data-msg="Vui lòng chọn lịch học.">
                                                                    
                                                                </select>
                                                                <small class="text-danger" id="schedule-error"></small>
                                                            </div>
                                                            <?php $count_study++ ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <button type="button" id="add-course" class="btn btn-primary mb-2">Thêm</button>
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                                                            <input type="hidden" name="id" value="<?= $id; ?>">
                                                            <input type="hidden" name="type" value="study">
                                                            <button type="submit" class="btn btn-light px-5">Lưu</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="tab-pane" id="mark">
                                    <h5 class="mb-3">Điểm số: <?= $average; ?>/10</h5>
                                    <form method="POST" action="<?= auth_url($slug . '/save'); ?>" enctype="multipart/form-data">
                                        <div class="row mt-3">
                                            <div class="col-lg-12">
                                                <div id="course-container">
                                                    <?php if(!empty($studies)): ?>
                                                        <?php foreach($studies as $study): ?>
                                                            <div class="row">
                                                                <div class="form-group col-lg-6">
                                                                    <label for="phone">Tên khóa học</label>
                                                                    <?php foreach($courses as $course): ?>
                                                                        <?php if($course['id'] == $study['course_id']): ?>
                                                                            <input disabled="" class="form-control" value="<?= $course['name']; ?>">
                                                                            <input type="hidden" name="course_id[]" class="form-control" value="<?= $study['id']; ?>">
                                                                        <?php endif;?>
                                                                    <?php endforeach;?>
                                                                    
                                                                </div>
                                                                 <div class="form-group col-lg-6">
                                                                    <label for="phone">Điểm số (*)</label>
                                                                    <input type="number" name="mark[]" max="10" min="0" class="form-control" id="mark" placeholder="Điểm số" value="<?= $study['mark']; ?>">
                                                                </div>
                                                            </div>

                                                        <?php endforeach; ?>
                                                           
                                                    <?php else: ?>
                                                    
                                                    <?php endif; ?>
                                                </div>
                                                <button type="button" id="add-course" class="btn btn-primary mb-2">Thêm</button>
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                                                            <input type="hidden" name="id" value="<?= $id; ?>">
                                                            <input type="hidden" name="type" value="mark">
                                                            <button type="submit" class="btn btn-light px-5">Lưu</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End Row-->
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
            <?php
                $result = array_map(function($course) {
                    return [
                        'id' => $course['id'],
                        'name' => htmlspecialchars($course['name']),
                        'schedule' => $course['schedule'],
                    ];
                }, $courses);
                ?>
            const coursesData = <?= json_encode($result, JSON_PRETTY_PRINT);?>;
            
            
            document.querySelectorAll('.courses').forEach(function(courseSelect) {
            courseSelect.addEventListener('change', function() {
            const courseId = this.value;
            const scheduleSelect = this.closest('.row').querySelector('.schedules');
            
            // Xóa các option cũ trong select
            scheduleSelect.innerHTML = '<option value="default">-- Chọn lịch học --</option>';
            
            if (courseId) {
            const course = coursesData.find(c => c.id == courseId);
            
            if (course) {
                const currentDate = new Date();
            
                // Chuyển chuỗi JSON thành mảng nếu là chuỗi JSON
                let schedule = course.schedule;
                if (typeof schedule === 'string') {
                    try {
                        // Phân tích chuỗi JSON thành mảng
                        schedule = JSON.parse(schedule);
                    } catch (e) {
                        console.error('Lỗi phân tích JSON:', e);
                        schedule = []; // Gán mảng trống nếu phân tích JSON thất bại
                    }
                }
            
                // Lọc các lịch học có start_date lớn hơn ngày hiện tại
                schedule.forEach(s => {
                    const startDate = new Date(s.start_date);
            
                    // Kiểm tra xem ngày bắt đầu có lớn hơn ngày hiện tại không
                    if (startDate > currentDate) {
                        // Chuyển đổi các ngày thành tên ngày
                        const days = s.days.map(day => {
                            switch (day) {
                                case "2": return "Thứ 2";
                                case "3": return "Thứ 3";
                                case "4": return "Thứ 4";
                                case "5": return "Thứ 5";
                                case "6": return "Thứ 6";
                                case "7": return "Thứ 7";
                                case "8": return "Chủ Nhật";
                                default: return "";
                            }
                        }).join(", ");
            
                        // Chuyển đổi định dạng ngày tháng
                        const formattedStartDate = `${startDate.getDate()}/${startDate.getMonth() + 1}/${startDate.getFullYear()}`;
            
                        // Tạo chuỗi lịch học
                        const scheduleInfo = `${days} | ${s.start_time} - ${s.end_time} | ${formattedStartDate} | ${s.type.charAt(0).toUpperCase() + s.type.slice(1)} | ${s.total_date} buổi`;
            
                        // Tạo option cho dropdown
                        const option = document.createElement("option");
                        option.value = `${scheduleInfo}`; // Set value cho option
                        option.textContent = scheduleInfo; // Hiển thị chuỗi lịch học
            
                        // Thêm option vào dropdown lịch học
                        scheduleSelect.appendChild(option);
                    }
                });
            }
            }
            });
            });
            
            document.getElementById("add-course").addEventListener("click", function() {
            addCourseInput("course-container");
            });
            
            function addCourseInput(containerId) {
                const container = document.getElementById(containerId);
            
                // Tạo một thẻ div mới cho khóa học và lịch học
                const newDiv = document.createElement('div');
                newDiv.classList.add('row');
            
                const uniqueId = Math.random().toString(36).substr(2, 9); // tạo ID ngẫu nhiên tránh trùng
            
                // ===== KHÓA HỌC =====
                const courseDiv = document.createElement('div');
                courseDiv.classList.add('col-lg-6', 'form-group');
            
                const courseLabel = document.createElement('label');
                courseLabel.setAttribute('for', 'courses');
                courseLabel.textContent = 'Khóa học (*)';
            
                const courseSelect = document.createElement('select');
                courseSelect.classList.add('custom-select', 'courses', 'validate');
                courseSelect.name = 'course_id[]';
                courseSelect.setAttribute('data-error', `#course-error-${uniqueId}`);
                courseSelect.setAttribute('data-msg', 'Vui lòng chọn khóa học.');
            
                const defaultOption = document.createElement('option');
                defaultOption.value = 'default';
                defaultOption.textContent = 'Chọn khóa học';
                courseSelect.appendChild(defaultOption);
            
                // Lặp qua các khóa học từ PHP
                <?php foreach($courses as $course): ?>
                var courseOption = document.createElement('option');
                courseOption.value = '<?= $course['id']; ?>';
                courseOption.textContent = '<?= htmlspecialchars_decode($course['name']); ?>';
                courseSelect.appendChild(courseOption);
                <?php endforeach; ?>
            
                const courseError = document.createElement('small');
                courseError.classList.add('text-danger');
                courseError.setAttribute('id', `course-error-${uniqueId}`);
            
                courseDiv.appendChild(courseLabel);
                courseDiv.appendChild(courseSelect);
                courseDiv.appendChild(courseError);
            
                // ===== LỊCH HỌC =====
                const scheduleDiv = document.createElement('div');
                scheduleDiv.classList.add('col-lg-6', 'form-group');
            
                const scheduleLabel = document.createElement('label');
                scheduleLabel.setAttribute('for', 'schedule');
                scheduleLabel.textContent = 'Lịch học (*)';
            
                const scheduleSelect = document.createElement('select');
                scheduleSelect.classList.add('custom-select', 'schedules', 'validate');
                scheduleSelect.name = 'schedule_id[]';
                scheduleSelect.setAttribute('data-error', `#schedule-error-${uniqueId}`);
                scheduleSelect.setAttribute('data-msg', 'Vui lòng chọn lịch học.');
            
                const defaultScheduleOption = document.createElement('option');
                defaultScheduleOption.value = 'default';
                defaultScheduleOption.textContent = '-- Chọn lịch học --';
                scheduleSelect.appendChild(defaultScheduleOption);
            
                const scheduleError = document.createElement('small');
                scheduleError.classList.add('text-danger');
                scheduleError.setAttribute('id', `schedule-error-${uniqueId}`);
            
                scheduleDiv.appendChild(scheduleLabel);
                scheduleDiv.appendChild(scheduleSelect);
                scheduleDiv.appendChild(scheduleError);
            
                // ===== NÚT XÓA =====
                const deleteDiv = document.createElement('div');
                deleteDiv.classList.add('col-lg-6', 'form-group');
            
                const deleteButton = document.createElement('button');
                deleteButton.type = 'button';
                deleteButton.classList.add('btn', 'btn-danger', 'btn-sm', 'mt-2');
                deleteButton.textContent = 'Xóa';
            
                deleteButton.addEventListener('click', function () {
                    container.removeChild(newDiv);
                });
            
                deleteDiv.appendChild(deleteButton);
            
                // ===== GHÉP LẠI =====
                newDiv.appendChild(courseDiv);
                newDiv.appendChild(scheduleDiv);
                newDiv.appendChild(deleteDiv);
            
                container.appendChild(newDiv);
            
                // ===== XỬ LÝ CẬP NHẬT LỊCH HỌC THEO KHÓA =====
                courseSelect.addEventListener('change', function () {
                    const selectedCourseId = this.value;
                    const scheduleSelect = this.closest('.row').querySelector('.schedules');
            
                    // Xóa option cũ
                    scheduleSelect.innerHTML = '<option value="default">-- Chọn lịch học --</option>';
            
                    if (selectedCourseId && selectedCourseId !== "default") {
                        const course = coursesData.find(c => c.id == selectedCourseId);
            
                        if (course) {
                            const currentDate = new Date();
                            let schedule = course.schedule;
            
                            if (typeof schedule === 'string') {
                                try {
                                    schedule = JSON.parse(schedule);
                                } catch (e) {
                                    console.error('Lỗi phân tích JSON:', e);
                                    schedule = [];
                                }
                            }
            
                            schedule.forEach(s => {
                                const startDate = new Date(s.start_date);
                                if (startDate > currentDate) {
                                    const days = s.days.map(day => {
                                        switch (day) {
                                            case "2": return "Thứ 2";
                                            case "3": return "Thứ 3";
                                            case "4": return "Thứ 4";
                                            case "5": return "Thứ 5";
                                            case "6": return "Thứ 6";
                                            case "7": return "Thứ 7";
                                            case "8": return "Chủ Nhật";
                                            default: return "";
                                        }
                                    }).join(", ");
            
                                    const formattedStartDate = `${startDate.getDate()}/${startDate.getMonth() + 1}/${startDate.getFullYear()}`;
                                    const scheduleInfo = `${days} | ${s.start_time} - ${s.end_time} | ${formattedStartDate} | ${s.type.charAt(0).toUpperCase() + s.type.slice(1)} | ${s.total_date} buổi`;
            
                                    const option = document.createElement("option");
                                    option.value = scheduleInfo;
                                    option.textContent = scheduleInfo;
            
                                    scheduleSelect.appendChild(option);
                                }
                            });
                        }
                    }
                });
            }

            
            document.querySelectorAll('.btn-danger').forEach(button => {
                button.addEventListener('click', function() {
                    // Tìm thẻ div cha có lớp form-group col-md-6
                    const parentDiv = this.closest('.form-group.col-md-6');
                    
                    // Xóa thẻ div cha khỏi DOM
                    if (parentDiv) {
                        parentDiv.remove();
                    }
                });
            });
            
            const ScheduleData = <?= json_encode($studies, JSON_PRETTY_PRINT);?>;
            
            // Giả sử bạn đã có currentDate (ngày hiện tại)
            const currentDate = new Date();
            
            // Lấy tất cả các thẻ select với class 'courses'
            const coursesSelectElements = document.querySelectorAll('.courses');
            
            // Lặp qua tất cả các thẻ select 'courses'
            coursesSelectElements.forEach((coursesSelect) => {
                // Lấy ID của khóa học đang được chọn từ thẻ select hiện tại
                const selectedCourseId = parseInt(coursesSelect.value);
            
                // Tìm khóa học trong mảng coursesData theo ID
                const selectedCourse = coursesData.find(course => course.id === selectedCourseId);
            
                // Lấy lịch học từ khóa học trong coursesData (dựa vào ID)
                const courseSchedules = JSON.parse(selectedCourse.schedule); // Đảm bảo schedule là một mảng JSON hợp lệ
            
                // Tìm phần tử select 'schedule' tương ứng
                const scheduleSelect = coursesSelect.closest('.row')?.querySelector('.schedules'); // Giả sử phần tử schedule nằm trong container của coursesSelect
            
                // Kiểm tra nếu tìm thấy scheduleSelect và courseSchedules
                if (scheduleSelect && courseSchedules) {
                    // Xóa tất cả các option cũ trong scheduleSelect
                    scheduleSelect.innerHTML = "";
            
                    // Tìm lịch học đã được chọn trong ScheduleData theo course_id
                    const selectedSchedule = ScheduleData.find(schedule => schedule.course_id === selectedCourseId);
            
                    // Duyệt qua các lịch học và tạo các option cho select.schedule
                    courseSchedules.forEach(s => {
                        const startDate = new Date(s.start_date);
                        if (startDate > currentDate) {
                            const days = s.days.map(day => {
                                switch (day) {
                                    case "2": return "Thứ 2";
                                    case "3": return "Thứ 3";
                                    case "4": return "Thứ 4";
                                    case "5": return "Thứ 5";
                                    case "6": return "Thứ 6";
                                    case "7": return "Thứ 7";
                                    case "8": return "Chủ Nhật";
                                    default: return "";
                                }
                            }).join(", ");
            
                            const formattedStartDate = `${startDate.getDate()}/${startDate.getMonth() + 1}/${startDate.getFullYear()}`;
                            const scheduleInfo = `${days} | ${s.start_time} - ${s.end_time} | ${formattedStartDate} | ${s.type.charAt(0).toUpperCase() + s.type.slice(1)} | ${s.total_date} buổi`;
            
                            // Tạo một option mới với thông tin lịch học
                            const option = document.createElement("option");
                            option.value = scheduleInfo;
                            option.textContent = scheduleInfo;
            
                            // Kiểm tra nếu schedule_info của lịch học trùng với schedule đã được chọn từ ScheduleData
                            if (selectedSchedule && selectedSchedule.schedule_id === scheduleInfo) {
                                option.selected = true;
                            }
            
                            // Thêm option vào phần tử select
                            scheduleSelect.appendChild(option);
                        }
                    });
                }
            });


        </script>
    </body>
</html>