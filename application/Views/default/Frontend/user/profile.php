<?php
    namespace System\Libraries;
    
    if (Session::has_flash('success')){
        $success = Session::flash('success');
    }
    
    if (Session::has_flash('error')){
        $error = Session::flash('error');
    }
    ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Hồ sơ người dùng | <?= $settings['name']; ?></title>
        <?php
            Render::block('head', [
                'layout' => 'default',
                'settings' => $settings
            ]);
        ?>
        <style>
            #mCSB_1_container {
            height: 100%;
            }
            .cbp-caption-activeWrap * {
            color: rgb(255 255 255 / .8) !important;
            }
        </style>
        <?php if(!empty($success)): ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'success',
                    title: 'Thành công',
                    text: '<?= $success;?>',
                    confirmButtonText: 'Đóng',
                });
            });
        </script>
        <?php endif; ?>
        <?php if(!empty($error)): ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Có lỗi xảy ra',
                    text: '<?= $error;?>',
                    confirmButtonText: 'Đóng',
                });
            });
        </script>
        <?php endif; ?>
    </head>
    <body>
        <!--========== HEADER ==========-->
         <?php
            Render::block('header', [
                'layout' => 'layout_1',
                'active' => 'user',
                'settings' => $settings
            ]);
        ?>
        <!--========== END HEADER ==========-->
        <!--========== PAGE CONTENT ==========-->
        <div id="js__scroll-to-section" class="g-container--md g-padding-y-80--xs g-padding-y-80--sm">
            <h1 class="g-font-size-32--xs g-font-size-36--md g-text-center--xs g-padding-y-40--xs g-font-family--playfair">Hồ sơ người dùng</h1>
            <div class="container">
                <div class="tabs">
                    <div class="tabs-list">
                        <button class="tab-trigger active" data-tab="profile">Thông tin</button>
                        <button class="tab-trigger" data-tab="history">Lịch sử</button>
                        <button class="tab-trigger" data-tab="schedule">Đặt lịch</button>
                    </div>
                    <!-- Profile Tab Content -->
                    <div class="tab-content active" id="profile-tab">
                        <div class="card">
                            <div class="card-header">
                                <div class="profile-header">
                                    <div>
                                        <h2 class="card-title g-font-family--playfair">Thông tin cá nhân</h2>
                                        <p class="card-description">Cập nhật thông tin cá nhân của bạn</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card-content">
                                <form id="profile-form" class="form" method="POST" action="<?= user_url('profile'); ?>" enctype="multipart/form-data">
                                    <div class="form-item">
                                        <div class="avatar-container">
                                            <div class="avatar">
                                                <?php
                                                    $avatar = $user['avatar'] == '' ? 'default.jpg' :  $user['avatar'];
                                                    ?>
                                                <img src="<?= option('upload_folder'); ?>user/<?= $avatar; ?>" alt="Avatar" id="profile-avatar">
                                            </div>
                                            <div class="avatar-upload">
                                                <label for="avatar-input" class="avatar-upload-label">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                        <polyline points="17 8 12 3 7 8"></polyline>
                                                        <line x1="12" y1="3" x2="12" y2="15"></line>
                                                    </svg>
                                                    Thay đổi
                                                </label>
                                                <input type="file" id="avatar-input" name="avatar" accept="image/*" style="display: none;">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-item">
                                        <label for="fullname" class="form-label">Họ và tên</label>
                                        <input type="text" id="fullname" name="fullname" class="form-control s-form-v4__input" placeholder="Họ và tên" value="<?= $user['fullname']; ?>">
                                        <div class="form-message" id="fullname-error"></div>
                                    </div>
                                    <div class="form-grid">
                                        <div class="form-item">
                                            <label for="username" class="form-label">Tên người dùng</label>
                                            <input type="text" id="username" name="username" class="form-control s-form-v4__input" placeholder="Tên người dùng" value="<?= $user['username']; ?>">
                                            <div class="form-message" id="username-error"></div>
                                        </div>
                                        <div class="form-item">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" id="email" name="email" class="form-control s-form-v4__input" placeholder="Email" value="<?= $user['email']; ?>">
                                            <div class="form-message" id="email-error"></div>
                                        </div>
                                        <div class="form-item">
                                            <label for="birthdate" class="form-label">Ngày sinh</label>
                                            <div class="date-picker">
                                                <button type="button" id="birthdate-button" class="form-control s-form-v4__input">
                                                    <span id="birthdate-text"><?= $date = $user['birthday'] != null ? date("d/m/Y", strtotime($user['birthday'])) : 'Chọn ngày sinh';?></span>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
                                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                                    </svg>
                                                </button>
                                                <div id="calendar-popup" class="calendar-popup" tabindex="-1" style="display: none;">
                                                    <div id="calendar" class="calendar"></div>
                                                </div>
                                                <input type="hidden" id="birthdate" name="birthday" value="<?= date("Y-m-d", strtotime($user['birthday']));?>">
                                            </div>
                                            <div class="form-message" id="birthdate-error"></div>
                                        </div>
                                        <div class="form-item">
                                            <label for="phone" class="form-label">Số điện thoại</label>
                                            <input type="number" id="phone" name="phone" class="form-control s-form-v4__input" placeholder="Số điện thoại" value="<?= $user['phone']; ?>">
                                            <div class="form-message" id="phone-error"></div>
                                        </div>
                                    </div>
                                    <div class="form-item">
                                        <label for="address" class="form-label">Địa chỉ</label>
                                        <input type="text" id="address" name="address" class="form-control s-form-v4__input" placeholder="Địa chỉ" value="<?= $user['address']; ?>">
                                        <div class="form-message" id="address-error"></div>
                                    </div>
                                    <div class="form-actions">
                                        <button type="button" id="change-password-button" class="s-btn s-btn--sm s-btn--white-bg g-padding-x-40--xs g-margin-b-20--xs">Đổi mật khẩu</button>
                                        <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                                        <input type="hidden" name="id" value="<?= $user['id']; ?>">
                                        <input type="hidden" name="hidden_picture" value="<?= $user['avatar']; ?>">
                                        <button type="submit" class="s-btn s-btn--sm s-btn--primary-bg g-padding-x-40--xs g-margin-b-20--xs">Lưu thay đổi</button>
                                    </div>
                                </form>
                                <div class="form-item" style="margin-top: 2.5rem">
                                    <label for="fullname" class="form-label">Chỉnh sửa lần cuối</label>
                                    <span>
                                    <?= $user['modified'] != null ?  date("H:i:s d/m/Y", strtotime($user['modified'])) : 'Chưa cập nhật lần nào';?>
                                    </span>
                                </div>
                                <div class="form-item" style="margin-top: 2.5rem">
                                    <a href="<?= user_url('logout')?>" class="s-btn s-btn--sm s-btn--dark-bg g-padding-x-40--xs g-margin-b-20--xs">Đăng xuất</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Course History Tab Content -->
                    <div class="tab-content" id="history-tab">
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title g-font-family--playfair">Lịch sử khóa học</h2>
                                <p class="card-description">Danh sách các khóa học bạn đã tham gia</p>
                                <div class="search-container">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="search-icon">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    </svg>
                                    <input type="text" id="history-search" class="form-control s-form-v4__input search-input" placeholder="Tìm kiếm khóa học...">
                                </div>
                            </div>
                            <div class="card-content">
                                <div id="course-history" class="course-grid">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Course Scheduling Tab Content -->
                    <div class="tab-content" id="schedule-tab">
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title g-font-family--playfair">Đặt lịch học</h2>
                                <p class="card-description">Chọn khóa học và lịch học phù hợp</p>
                            </div>
                            <div class="card-content">
                                <form id="schedule-form" class="form" method="POST" action="<?= user_url('booking')?>">
                                    <div class="form-item">
                                        <label for="course-purpose" class="form-label">Mục đích</label>
                                        <div class="select-container">
                                            <select id="course-purpose" name="purpose" class="form-control s-form-v4__input">
                                                <option value="" disabled selected>Chọn mục đích</option>
                                                <option value="buy">Mua khóa học</option>
                                                <option value="advise">Cần tư vấn</option>
                                            </select>
                                        </div>
                                        <div class="form-message" id="course-purpose-error"></div>
                                    </div>
                                    <div class="form-item">
                                        <label for="course-select" class="form-label">Khóa học</label>
                                        <div class="select-container">
                                            <select id="course-select" name="courseId" class="form-control s-form-v4__input">
                                                <option value="" disabled selected>Chọn khóa học</option>
                                                <!-- Options will be inserted here by JavaScript -->
                                            </select>
                                        </div>
                                        <div class="form-message" id="course-select-error"></div>
                                    </div>
                                    <!-- Course price display -->
                                    <div id="course-price-container" class="form-item" style="display: none;">
                                        <label class="form-label">Giá khóa học</label>
                                        <div id="course-price" class="price-display"></div>
                                    </div>
                                    <!-- Course price display -->
                                    <div id="course-detail-container" class="form-item" style="display: none;">
                                        <label class="form-label">Thông tin khóa học</label>
                                        <div id="course-detail" class="price-display"></div>
                                    </div>
                                    <!-- Course schedule select -->
                                    <div id="course-schedule-container" class="form-item" style="display: none;">
                                        <label for="course-schedule" class="form-label">Lịch học</label>
                                        <div class="select-container">
                                            <select id="course-schedule" name="scheduleId" class="form-control s-form-v4__input">
                                                <option value="" disabled selected>Chọn lịch học</option>
                                                <!-- Schedule options will be inserted here by JavaScript -->
                                            </select>
                                        </div>
                                        <div class="form-message" id="course-schedule-error"></div>
                                    </div>
                                    <input type="hidden" name="courseName" id="course-name" value="">
                                    <input type="hidden" name="scheduleName" id="schedule-name" value="">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token;?>">
                                    <button type="submit" class="s-btn s-btn--sm s-btn--primary-bg g-padding-x-40--xs g-margin-b-20--xs" id="schedule-submit-button" style="display: none;">Đặt lịch</button>
                                </form>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title g-font-family--playfair">Lịch sử đặt lịch</h2>
                                <p class="card-description">Danh sách yêu cầu bạn đã gửi</p>
                                <div class="search-container">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="search-icon">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    </svg>
                                    <input type="text" id="course-search" class="form-control s-form-v4__input search-input" placeholder="Tìm kiếm khóa học...">
                                </div>
                            </div>
                            <div class="card-content">
                                <div id="course-grid" class="course-grid">
                                    <!-- Course cards will be inserted here by JavaScript -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Password Change Dialog -->
            <div id="password-dialog" class="dialog-overlay">
                <div class="dialog container">
                    <div class="dialog-header">
                        <h2 class="dialog-title">Thay đổi mật khẩu</h2>
                        <p class="dialog-description">Nhập mật khẩu hiện tại và mật khẩu mới để thay đổi.</p>
                    </div>
                    <form id="password-form" class="form" method="POST" action="<?= user_url('password'); ?>">
                        <div class="form-item">
                            <label for="current-password" class="form-label">Mật khẩu hiện tại</label>
                            <div class="password-input-container">
                                <input type="password" id="current-password" name="currentPassword" class="form-control s-form-v4__input" placeholder="Nhập mật khẩu hiện tại">
                                <button type="button" class="password-toggle" data-for="current-password">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon eye-icon">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon eye-off-icon" style="display: none;">
                                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                        <line x1="1" y1="1" x2="23" y2="23"></line>
                                    </svg>
                                </button>
                            </div>
                            <div class="form-message" id="current-password-error"></div>
                        </div>
                        <div class="form-item">
                            <label for="new-password" class="form-label">Mật khẩu mới</label>
                            <div class="password-input-container">
                                <input type="password" id="new-password" name="newPassword" class="form-control s-form-v4__input" placeholder="Nhập mật khẩu mới">
                                <button type="button" class="password-toggle" data-for="new-password">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon eye-icon">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon eye-off-icon" style="display: none;">
                                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                        <line x1="1" y1="1" x2="23" y2="23"></line>
                                    </svg>
                                </button>
                            </div>
                            <div class="form-message" id="new-password-error"></div>
                        </div>
                        <div class="form-item">
                            <label for="confirm-password" class="form-label">Xác nhận mật khẩu mới</label>
                            <div class="password-input-container">
                                <input type="password" id="confirm-password" name="confirmPassword" class="form-control s-form-v4__input" placeholder="Xác nhận mật khẩu mới">
                                <button type="button" class="password-toggle" data-for="confirm-password">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon eye-icon">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon eye-off-icon" style="display: none;">
                                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                        <line x1="1" y1="1" x2="23" y2="23"></line>
                                    </svg>
                                </button>
                            </div>
                            <div class="form-message" id="confirm-password-error"></div>
                        </div>
                        <div class="dialog-footer">
                            <button type="button" id="cancel-password-button" class="s-btn s-btn--sm s-btn--dark-bg g-padding-x-40--xs g-margin-b-20--xs">Hủy</button>
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                            <input type="hidden" name="id" value="<?= $user['id']; ?>">
                            <button type="submit" class="s-btn s-btn--sm s-btn--primary-bg g-padding-x-40--xs g-margin-b-20--xs">Lưu thay đổi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End Google Map -->
        
        <?php
            Render::block('footer', [
                'layout' => 'layout_1',
                'active' => 'account',
                'socials' => $socials,
                'settings' => $settings,
                'phones' => $phones
                ]);
        ?>
        <script>
            <?php
                $dayMap = [
                    "2" => "Thứ 2",
                    "3" => "Thứ 3",
                    "4" => "Thứ 4",
                    "5" => "Thứ 5",
                    "6" => "Thứ 6",
                    "7" => "Thứ 7",
                    "8" => "Chủ Nhật"
                ];
                ?>
            const courseSchedules = 
               <?php
                $current_date = date('Y-m-d');
                
                foreach ($courses as $course) {
                    $courseId = $course['id'];
                    $schedules = json_decode($course['schedule'], true);
                    
                    
                    if(!empty($schedules)) {
                        $result[$courseId] = [];
                        foreach ($schedules as $index => $item) {
                            $startDate      =  date("d/m/Y", strtotime($item['start_date']));
                            if($startDate < $current_date){
                                $mappedDays     = array_map(fn($d) => $dayMap[$d] ?? $d, $item['days']);
                                $dayStr         = implode(', ', $mappedDays);
                                $timeStr        = "{$item['start_time']} - {$item['end_time']}";
                                $type           =  ucfirst($item['type'] ?? '');
                                $total          =  $item['total_date'] ?? '';
                                $display        = "$dayStr | $timeStr | $startDate | $type | $total buổi";
                                $result[$courseId][] = [
                                    'id' => "{$courseId}-" . ($index + 1),
                                    'days' => $dayStr,
                                    'time' => $timeStr,
                                    'startDate' => $startDate,
                                    'display' => $display
                                ];
                            }
                        }
                    }
                } 
                ?>
                
                
               
                <?php
                echo !empty($result) ? json_encode($result, JSON_UNESCAPED_UNICODE) : '[]'; 
                ?>;
              
            
            
                // Thay thế phần xử lý đặt lịch học trong file JavaScript hiện tại
                document.addEventListener('DOMContentLoaded', function() {
                // Các phần code khác giữ nguyên...
            
                    // Course scheduling
                    const courseSelect            = document.getElementById('course-select');
                    const coursePriceContainer    = document.getElementById('course-price-container');
                    const coursePrice             = document.getElementById('course-price');
                    const courseName              = document.getElementById('course-name');
                    const scheduleName            = document.getElementById('schedule-name');
                    const courseDetailContainer   = document.getElementById('course-detail-container');
                    const courseDetail            = document.getElementById('course-detail');
                    const courseScheduleContainer = document.getElementById('course-schedule-container');
                    const courseScheduleSelect    = document.getElementById('course-schedule');
                    const coursePurposeSelect     = document.getElementById('course-purpose');
                    const scheduleForm            = document.getElementById('schedule-form');
                    const scheduleSubmitButton    = document.getElementById('schedule-submit-button');
                
                    const availableCourses = [
                        <?php foreach ($courses as $course): ?>
                            { 
                                id: "<?= $course['id']; ?>", 
                                name: "<?= htmlspecialchars_decode($course['name']); ?>", 
                                price: <?= $course['price']; ?>,
                                slug: "<?= $course['slug']; ?>"
                            },
                        <?php endforeach;?>
                    ];
            
                
                    function formatPrice(price) {
                        return price.toLocaleString('vi-VN', { style: 'currency', currency: 'VND' });
                    }
            
                    // Fill course select
                    availableCourses.forEach(course => {
                        const option = document.createElement('option');
                        option.value = course.id;
                        option.textContent = course.name;
                        courseSelect.appendChild(option);
                    });
                
                    // Handle course selection
                    courseSelect.addEventListener('change', function() {
                    const selectedCourseId = this.value;
                    
                    if (!selectedCourseId) {
                        return;  // Nếu không chọn khóa học, dừng lại
                    }
                
                    if (selectedCourseId) {
                          const selectedCourse = availableCourses.find(course => course.id === selectedCourseId);
                          
                          courseName.value = selectedCourse.name;
                          
                          // Show course price
                          coursePrice.textContent = formatPrice(selectedCourse.price);
                          coursePriceContainer.style.display = 'block';
                          
                          const detail = document.createElement('a');
                          detail.href = "<?= base_url('course/detail/')?>" + selectedCourse.slug;
                          detail.innerText = "Click vào đây";
                          courseDetail.replaceChildren(detail);
                          courseDetailContainer.style.display = 'block';
                          
                          // Populate schedule options
                          populateScheduleOptions(selectedCourseId);
                          
                          // Show schedule select
                          courseScheduleContainer.style.display = 'block';
                          
                          // Show submit button
                          scheduleSubmitButton.style.display = 'inline-flex';
                    } else {
                        // Hide price, schedule select, and submit button if no course is selected
                        coursePriceContainer.style.display = 'none';
                        courseScheduleContainer.style.display = 'none';
                        scheduleSubmitButton.style.display = 'none';
                    }
            });
            
                // Populate schedule options based on selected course
                function populateScheduleOptions(courseId) {
                    courseScheduleSelect.innerHTML = '<option value="" disabled selected>Chọn lịch học</option>';
                    
                    const schedules = courseSchedules[courseId] || [];  // Tránh việc gọi forEach trên undefined
                    
                    if (schedules.length === 0) {
                        const option = document.createElement('option');
                        option.disabled = true;
                        option.textContent = 'Không có lịch học';
                        courseScheduleSelect.appendChild(option);
                        return;
                    }
                
                    schedules.forEach(schedule => {
                        const option = document.createElement('option');
                        option.value = schedule.id;
                        option.textContent = schedule.display;
                        courseScheduleSelect.appendChild(option);
                    });
                }
            
            
                // Schedule form validation
                scheduleForm.addEventListener('submit', function(e) {
                    e.preventDefault();  // Ngừng hành động mặc định của form
                
                    const courseId = courseSelect.value;
                    const scheduleId = courseScheduleSelect.value;
                    const purposeId = coursePurposeSelect.value;
                    
                    scheduleName.value = courseScheduleSelect.options[courseScheduleSelect.selectedIndex].text;
                    
                    let isValid = true;
                    
                    // Kiểm tra khóa học
                    if (!courseId) {
                        document.getElementById('course-select-error').textContent = 'Vui lòng chọn khóa học.';
                        isValid = false;
                    } else {
                        document.getElementById('course-select-error').textContent = '';
                    }
                    
                    // Kiểm tra mục đích
                    if (!purposeId) {
                        document.getElementById('course-purpose-error').textContent = 'Vui lòng chọn mục đích.';
                        isValid = false;
                    } else {
                        document.getElementById('course-purpose-error').textContent = '';
                    }
                    
                    // Kiểm tra lịch học
                    if (!scheduleId) {
                        document.getElementById('course-schedule-error').textContent = 'Vui lòng chọn lịch học.';
                        isValid = false;
                    } else {
                        document.getElementById('course-schedule-error').textContent = '';
                    }
                    
                    // Nếu hợp lệ, gửi form
                    if (isValid) {
                        // Gọi submit() khi mọi điều kiện đều hợp lệ
                        scheduleForm.submit();  // Gửi form
                    }
                });
                
                
                //================================================================================= LỊCH SỬ KHÓA HỌC =================================================================================

                
                function renderCourseHistory(courses, grid, search) {
                    grid.innerHTML = '';
                    
                    if (courses.length === 0) {
                      grid.innerHTML = `
                        <div class="col-span-full empty-message">
                          Không tìm thấy khóa học nào phù hợp với từ khóa "${search.value}"
                        </div>
                      `;
                      return;
                    }
                    
                    courses.forEach(course => {
                        const courseCard = document.createElement('div');
                        var id = course.id;

                        var $scheduleItem = course.scheduleName.split('|');
                    
                        // Phần đầu tiên chứa thông tin ngày và giờ
                        var $schedule = $scheduleItem[0].trim() + ' - ' + $scheduleItem[1].trim();
                        


                        // Hàm để tính ngày tiếp theo của khóa học
                        

                        var startDateParts = course.startDate.split('/');
                        var courseStartDate = new Date(startDateParts[2], startDateParts[1] - 1, startDateParts[0]);
                        
                        var endDateParts = course.endDate.split('/');
                        var courseEndDate = new Date(endDateParts[2], endDateParts[1] - 1, endDateParts[0]);
                      
            
                        courseCard.className = 'course-card';
                        courseCard.innerHTML = `
                            <a href="<?= base_url('course/detail/')?>${course.slug}">
                                <img src="${course.image}" alt="${course.name}" class="course-image">
                            </a>
                            <div class="course-content">
                              <h3 class="course-title">${course.name}</h3>
                              <p class="course-date">Ngày khai giảng: ${course.startDate}</p>
                              <p class="course-date g-color--primary">${$schedule}</p>
                            </div>
                            <div class="course-footer">
                              <div class="course-price">
                                <span class="course-label">Giá:</span>
                                ${formatPrice(course.price)}
                              </div>
                              <div class="course-progress">
                                <span class="course-label">Số buổi:</span>
                                ${course.totalDate}
                              </div>
                            </div>
                            
                        `;
                        grid.appendChild(courseCard);
                    });
                }
                
                const historyGrid = document.getElementById('course-history');
                const historySearch = document.getElementById('history-search');
                <?php
                /* $rawBookings là mảng bạn đưa ở trên */
                $courseHistory = array_map(function ($course) {
                    $schedules = explode("|", $course['schedule_id']);
                    return [
                        'id'            => (int)$course['id'],      
                        'slug'          => $course['slug'],             // hoặc $b['course_id'] tuỳ ý
                        'name'          => $course['name'],
                        // tuỳ nhu cầu, thêm giá / ảnh / tiến độ:
                        'price'         => $course['price'],                               // ví dụ đặt mặc định 0
                        'image'         => option('upload_folder') . 'course/' . $course['picture'],   // hoặc lấy từ DB
                        'startDate'     => $schedules[2],
                        'endDate'       => $schedules[3],
                        'totalDate'     => $schedules[4], 
                        // bonus: các trường khác
                        'scheduleName'  => $course['schedule_id'],
                    ];
                }, $studies);
                ?>
                    
                const historyData = <?= json_encode($courseHistory, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>;
                renderCourseHistory(historyData, historyGrid, historySearch);
                
                historySearch.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, ""); // Chuẩn hóa và loại bỏ dấu
                
                    if (searchTerm === '') {
                        renderCourseHistory(historyData, historyGrid, historySearch);
                        return;
                    }
                
                    // Tạo regex để so sánh gần giống như LIKE của SQL
                    const regex = new RegExp(searchTerm.split('').join('.*'), 'i'); // Tạo regex với các ký tự ngắt quãng
                    
                    // Lọc dữ liệu lịch sử khóa học với tên không dấu
                    const filteredCourses = historyData.filter(course => {
                        const courseNameNormalized = course.name.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
                        return regex.test(courseNameNormalized); // Kiểm tra tên khóa học đã chuẩn hóa với regex
                    });
                
                    renderCourseHistory(filteredCourses, historyGrid, historySearch);
                });

                //================================================================================= LỊCH SỬ ĐẶT LỊCH =================================================================================
                
                function renderScheduleHistory(courses, grid, search) {
                    grid.innerHTML = '';
                    
                    if (courses.length === 0) {
                      grid.innerHTML = `
                        <div class="col-span-full empty-message">
                          Không tìm thấy khóa học nào phù hợp với từ khóa "${search.value}"
                        </div>
                      `;
                      return;
                    }
                    
                    courses.forEach(course => {
                        const courseCard = document.createElement('div');
                        var $scheduleItem = course.scheduleName.split('|');
                    
                        // Phần đầu tiên chứa thông tin ngày và giờ
                        var $schedule = $scheduleItem[0].trim() + ' - ' + $scheduleItem[1].trim();
                      
                        var content = ''
                        var background   = ''
                        var purpose   = ''
                        switch(course.status){
                            case 'pending':
                                content = 'Chờ phản hồi';
                                background = 'gold';
                                break;
                            case 'active':
                                content = 'Đã xác nhận';
                                background = 'primary';
                                break;
                              
                        }
                        
                        switch(course.purpose){
                            case 'buy':
                                contentPurpose = 'Mua khóa học';
                                break;
                            case 'advise':
                                contentPurpose = 'Tư vấn';
                                break;
                              
                        }
        
                        courseCard.className = 'course-card';
                        courseCard.innerHTML = `
                            <a href="<?= base_url('course/detail/')?>${course.slug}">
                                <img src="${course.image}" alt="${course.name}" class="course-image">
                            </a>
                            <div class="course-content">
                                <h3 class="course-title">${course.name}</h3>
                                <p class="course-date">Ngày khai giảng: ${course.startDate}</p>
                                <p class="course-date g-color--gold">${contentPurpose}</p>
                                <p class="course-date g-color--primary">${$schedule}</p>
                                <button type="button" class="s-btn s-btn--sm s-btn--${background}-bg g-padding-x-40--xs g-margin-b-20--xs">${content}</button>
                            </div>
                        
                            <div class="course-footer">
                                <div class="course-price">
                                    <span class="course-label">Giá:</span>
                                    ${formatPrice(course.price)}
                                </div>
                                <div class="course-progress">
                                    <span class="course-label">Số buổi:</span>
                                    ${course.totalDate}
                                </div>
                            </div>
                      `;
                      grid.appendChild(courseCard);
                    });
                }
                // Course history
                const courseGrid = document.getElementById('course-grid');
                const courseSearch = document.getElementById('course-search');
                  
                    <?php
                /* $rawBookings là mảng bạn đưa ở trên */
                $schedulesHistory = array_map(function ($course) {
                    $schedules = explode("|", $course['schedule_name']);
                    return [
                        'id'            => (int)$course['id'],                   // hoặc $b['course_id'] tuỳ ý
                        'name'          => $course['course_name'],   
                        'slug'          => create_slug($course['course_name']),      
                        // tuỳ nhu cầu, thêm giá / ảnh / tiến độ:
                        'price'         => $course['price'],                               // ví dụ đặt mặc định 0
                        'image'         => option('upload_folder') . 'course/' . $course['picture'],   // hoặc lấy từ DB
                        'startDate'     => $schedules[2],
                        'totalDate'     => $schedules[4],             // nếu có tiến độ
                        // bonus: các trường khác
                        'scheduleName'  => $course['schedule_name'],
                        'status'        => $course['status'],
                        'purpose'       => $course['purpose'],
                    ];
                }, $coursesBooked);
                ?>
                    
                const courseHistoryData = <?= json_encode($schedulesHistory, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>;
                
                // Render course history
                
                
                // Initial render
                renderScheduleHistory(courseHistoryData, courseGrid, courseSearch);
                
            
                // Search functionality
                courseSearch.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, ""); // Chuẩn hóa và loại bỏ dấu
                       
                    if (searchTerm === '') {
                        renderScheduleHistory(courseHistoryData, courseGrid, courseSearch);
                        return;
                    }
                    
                    // Chuyển tên khóa học sang dạng không dấu để so sánh
                    const filteredCourses = courseHistoryData.filter(course => {
                        const courseNameNormalized = course.name.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
                        return courseNameNormalized.includes(searchTerm);
                    });
                
                    renderScheduleHistory(filteredCourses, courseGrid, courseSearch);
                });
                
                function calculateProgress(startDate, totalDate, scheduleName) {
                    // Loại bỏ khoảng trắng thừa cho startDate, totalDate đã được chuyển thành số
                    totalDate = parseInt(totalDate, 10);  // Đảm bảo totalDate là một số nguyên (bỏ .trim())
                    
                    let classesPassed = calculateCompletedSessions(startDate, totalDate, scheduleName);
                    
                    // If classesPassed is greater than totalDate, cap it at totalDate
                    let progress = Math.min((classesPassed / totalDate) * 100, 100);
                    
                    
                    // Nếu tiến độ nhỏ hơn 0, gán mặc định là 0
                    if (progress < 0) {
                        progress = 0;
                    }
                    
                    return progress.toFixed(2);  // Return progress rounded to 2 decimal places and add '%'
                }
                    
                function calculateCompletedSessions(startDate, totalDate, scheduleName) {
                    startDate = startDate.trim();
                    totalDate = parseInt(totalDate, 10); // Đảm bảo totalDate là một số nguyên (bỏ .trim())
                    
                    if (isNaN(totalDate)) {
                        return 0;  // Trả về 0 nếu totalDate không hợp lệ
                    }
                    
                    // Convert startDate (dd/mm/yyyy) to Date object
                    var startDate = new Date(startDate.split('/').reverse().join('-'));
                    
                    // Kiểm tra xem ngày bắt đầu có hợp lệ không
                    if (isNaN(startDate.getTime())) {
                        return 0;  // Trả về 0 nếu ngày bắt đầu không hợp lệ
                    }
                    
                    // Get today's date
                    const today = new Date();
                    
                    // Calculate the number of days between start date and today
                    const oneDay = 24 * 60 * 60 * 1000; // milliseconds in a day
                    const daysBetween = Math.floor((today - startDate) / oneDay);
                    
                    // Extract the days of the week from scheduleName
                    const daysOfWeek = scheduleName.split('|')[0].trim(); // Ex: "Thứ 2 - 4 - 6"
                    const days = daysOfWeek.split('-'); // ["Thứ 2", "Thứ 4", "Thứ 6"] (3 days in week)
                    const classesPerWeek = days.length; // Number of classes per week
                    
                    // Calculate the number of weeks passed
                    const weeksPassed = Math.floor(daysBetween / 7);
                    
                    // Calculate the total number of classes passed up until today
                    let classesPassed = weeksPassed * classesPerWeek;
                    
                    if (classesPassed < 0) {
                        classesPassed = 0;
                    }
                    
                    return classesPassed;
                }
                
            });
        </script>
        <style>
            .progress-bar-container {
            width: 100%;
            height: 20px;
            background-color: #f3f3f3; /* Màu nền của progress bar */
            border-radius: 10px;
            overflow: hidden;
            margin-top: 5px;
            }
            .progress-bar {
            height: 100%;
            background-color: #13b1cd; /* Màu xanh cho thanh tiến độ */
            text-align: center;
            line-height: 20px;
            color: white;
            font-weight: bold;
            border-radius: 10px;
            transition: width 0.5s ease; /* Thêm hiệu ứng chuyển động cho thanh tiến độ */
            }
        </style>
    </body>
</html>