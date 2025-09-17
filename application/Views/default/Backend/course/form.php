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
        <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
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
                                                    <label for="name">Tên khóa học (*)</label>
                                                    <input type="text" name="name" class="form-control validate" id="name" placeholder="Tên khóa học" value="<?= $item['name']; ?>" data-error="#name-error" data-msg="Vui lòng nhập tên khóa học.">
                                                    <small class="text-danger" id="name-error"></small>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="price">Giá (*)</label>
                                                    <input type="text" name="price" class="form-control validate" id="price" placeholder="Giá" value="<?= number_format($item['price'], 0, '', '.') ?? 0; ?>" data-error="#price-error" data-min="1000" data-msg="Vui lòng nhập giá.">
                                                    <small class="text-danger" id="price-error"></small>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="discount">Giảm</label>
                                                    <input type="number" name="discount" class="form-control" id="discount" placeholder="Giá" value="<?= $item['discount'] ?? 0; ?>">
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
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label for="category_id">Loại đào tạo (*)</label>
                                                    <select name="category_id" id="category_id" class="custom-select validate" data-error="#category-error" data-msg="Vui lòng chọn loại đào tạo.">
                                                        <option value="default">Chọn loại đào tạo</option>
                                                        <?php foreach($categories as $category): ?>
                                                        <option value="<?= $category['id']; ?>" <?= $item['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                                                            <?= $category['name']; ?>
                                                        </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <small class="text-danger" id="category-error"></small>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <hr>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label>Thời gian học</label>
                                                    <div id="schedule-list">
                                                        <!-- Lịch học sẽ được render tại đây -->
                                                    </div>
                                                    <button type="button" class="btn btn-primary px-3" id="add-schedule">+ Thêm lịch học</button>
                                                </div>
                                            </div>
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
                                                    <label for="description">Mô tả (*)</label>
                                                    <textarea rows="8" style="max-height: 200px; height: fit-content" cols="120" id="description"
                                                        name="description" class="form-control validate" placeholder="Mô tả" data-error="#description-error" data-msg="Vui lòng nhập mô tả"><?= $item['description']; ?></textarea>
                                                    <small class="text-danger" id="description-error"></small>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="result">Kết qủa đạt được sau khi học (*)</label>
                                                    <textarea rows="8" style="max-height: 200px; height: fit-content" cols="120" id="result"
                                                        name="result" class="form-control validate" placeholder="Kết qủa đạt được sau khi học" data-error="#result-error" data-msg="Vui lòng nhập kết quả sau khi học."><?= $item['result']; ?></textarea>
                                                    <small class="text-danger" id="result-error"></small>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label for="picture">Hình ảnh (*)</label>
                                                    <input type="file" name="picture" class="form-control" id="picture">
                                                    <?php if($item['picture'] != ''):?>
                                                    <img id="display_picture" style="background-color: floralwhite" class="w-100" src="<?= option('upload_folder'); ?>course/<?= $item['picture']?>">
                                                    <?php else: ?>
                                                    <img id="display_picture" style="background-color: floralwhite" class="w-100" src="<?= option('upload_folder') . 'default.png'; ?>" alt="default">
                                                    <?php endif;?>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                                                <input type="hidden" name="id" value="<?= $id; ?>">
                                                <input type="hidden" name="hidden_picture" value="<?= $item['picture']; ?>">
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
            const input = document.getElementById('price');
            
              input.addEventListener('input', function () {
                let raw = this.value.replace(/[^0-9]/g, '');
            
                if (raw === '') {
                  this.value = '';
                  return;
                }
            
                const number = Number(raw);
                const formatted = number.toLocaleString('vi-VN'); // hoặc 'en-US' nếu muốn dùng dấu phẩy
            
                // Nếu lớn hơn hoặc bằng 1 triệu thì thêm " triệu"
                this.value = formatted
              });
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
              const textarea = document.querySelector('#description');
               ClassicEditor.create(textarea)
            });
        </script>
        <script>
            const scheduleList = document.getElementById('schedule-list');
            const addScheduleBtn = document.getElementById('add-schedule');
            let scheduleIndex = 0;
            
            function addScheduleBlock(data = null) {
            
                const index = scheduleIndex++;  
                const selectedDays = (data?.days || []).map(String);
                const start = data?.start_time || '';
                const end = data?.end_time || '';
                const start_date = data?.start_date || '';
                const end_date = data?.end_date || '';
                const type = data?.type || '';
                const total_date = data?.total_date || '';
            
            
                  const block = document.createElement('div');
                  block.classList.add('schedule-block');
            
                  block.innerHTML = `
                    <div>
                      <label>Ngày học:</label><br>
                      ${[2,3,4,5,6,7,8].map(d => `
                        <label style="margin-right:8px">
                          <input type="checkbox" value="${d}" name="schedules[${index}][days][]" ${selectedDays.includes(String(d)) ? 'checked' : ''}> 
                          ${d === 8 ? 'Chủ nhật' : 'Thứ ' + d}
                        </label>
                      `).join('')}
                    </div>
                    <div style="margin-top: 8px;">
                        <label  style="margin-right: 12px; width: 45%;">Giờ bắt đầu: 
                            <input type="time" class="form-control" name="schedules[${index}][start_time]" value="${start}" required>
                        </label>
                      
                        <label style="margin-right: 12px; width: 45%;">Giờ kết thúc: 
                            <input type="time" class="form-control" name="schedules[${index}][end_time]" value="${end}" required>
                        </label>
                        
                        <br>
                        
                        <label style="margin-right: 12px; width: 45%;">Ngày bắt đầu: 
                            <input type="date" class="form-control" name="schedules[${index}][start_date]" value="${start_date}" required>
                        </label>
                        
                        <label style="margin-right: 12px; width: 45%;">Ngày kết thúc: 
                            <input type="date" class="form-control" name="schedules[${index}][end_date]" value="${end_date}">
                        </label>
                        
                        <br>
                        
                        <label style="margin-right: 12px; width: 45%;">Tổng số buổi: 
                            <input type="number" class="form-control" name="schedules[${index}][total_date]" value="${total_date}">
                        </label>
                        
                        <label style="margin-right: 12px; width: 45%;">Hình thức: 
                            <select name="schedules[${index}][type]" id="type" class="custom-select">
                                <option value="online" ${type === 'online'  ? 'selected' : ''}>
                                    Online
                                </option>
                                <option value="offline" ${type === 'offline'  ? 'selected' : ''}>
                                    Offline
                                </option>
                            </select>
                        </label>
                    </div>
                    <button type="button" class="remove-schedule btn btn-danger px-3 mb-2">Xóa</button>
                  `;
                block.querySelector('.remove-schedule').addEventListener('click', () => {
                    block.remove();
                });
            
                scheduleList.appendChild(block);
                
                /* ==== THÊM NGAY SAU scheduleList.appendChild(block); ==== */
                (function attachSmartDateLogic(b){
                  /* Lấy các input trong block vừa sinh ra */
                  const startInp   = b.querySelector('input[name$="[start_date]"]');
                  const endInp     = b.querySelector('input[name$="[end_date]"]');
                  const totalInp   = b.querySelector('input[name$="[total_date]"]');
                  const dayChecks  = [...b.querySelectorAll('input[type="checkbox"][value]')];
                
                  const php2js = d => ({2:1,3:2,4:3,5:4,6:5,7:6,8:0})[d]; // PHP -> JS weekday
                
                  /* Đếm buổi từ start đến end dựa trên các ngày được tick */
                  function calcTotal() {
                    if (!startInp.value || !endInp.value) return;
                    const s = new Date(startInp.value);
                    const e = new Date(endInp.value);
                    if (e < s) return;                       // sai thứ tự – kệ người dùng tự sửa :D
                
                    const actives = dayChecks
                        .filter(c=>c.checked)
                        .map(c=>php2js(Number(c.value)));
                
                    if (!actives.length) return;             // chưa tick ngày nào
                
                    let count = 0;
                    for (let d = new Date(s); d <= e; d.setDate(d.getDate()+1)) {
                      if (actives.includes(d.getDay())) count++;
                    }
                    totalInp.value = count;
                  }
                
                  /* Từ start + số buổi → tìm end date (ngày cuối cùng có buổi học) */
                  function calcEnd() {
                    if (!startInp.value || !totalInp.value) return;
                    const need = Number(totalInp.value);
                    if (isNaN(need) || need <= 0) return;
                
                    const actives = dayChecks
                        .filter(c=>c.checked)
                        .map(c=>php2js(Number(c.value)));
                
                    if (!actives.length) return;
                
                    let got = 0;
                    let d = new Date(startInp.value);
                    while (got < need) {
                      if (actives.includes(d.getDay())) got++;
                      if (got === need) break;
                      d.setDate(d.getDate()+1);
                    }
                    endInp.value = d.toISOString().slice(0,10); // yyyy-mm-dd
                  }
                
                  /* ===== Sự kiện ===== */
                  startInp.addEventListener('change', ()=>{ calcTotal(); calcEnd(); });
                  endInp  .addEventListener('change', calcTotal);
                  totalInp.addEventListener('input' , calcEnd);
                  dayChecks.forEach(c=>c.addEventListener('change', ()=>{ calcTotal(); calcEnd(); }));
                })(block);   // <– truyền block vừa tạo vào IIFE
                /* ==== HẾT PHẦN THÊM ==== */

            }
            
             
            
            addScheduleBtn.addEventListener('click', () => addScheduleBlock());
        </script>
        <script>
            const initialSchedules = <?= json_encode(json_decode($item['schedule'], true), JSON_UNESCAPED_UNICODE) ?>;
            
            document.addEventListener('DOMContentLoaded', () => {
            if (Array.isArray(initialSchedules)) {
              initialSchedules.forEach(schedule => {
                addScheduleBlock(schedule);
              });
            }
            });
        </script>
    </body>
</html>