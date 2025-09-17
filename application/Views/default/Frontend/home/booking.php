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
    <title>Đặt lịch tư vấn | <?= $settings['name']; ?></title>
    <meta name="description" content="Trang đặt lịch tư vấn cho các khóa học, giúp bạn lựa chọn khóa học phù hợp với nhu cầu học tập của mình. Đặt lịch ngay hôm nay để được tư vấn chi tiết!">
    <meta name="keywords" content="đặt lịch tư vấn, khóa học trực tuyến, tư vấn học trực tuyến, tư vấn khóa học">
    <meta name="author" content="<?= $settings['name']; ?>">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph Tags (OG) cho mạng xã hội -->
    <meta property="og:title" content="Đặt Lịch Tư Vấn Khóa Học - Tên Trang Web">
    <meta property="og:description" content="Đặt lịch tư vấn cho các khóa học trực tuyến, với đội ngũ chuyên gia tư vấn sẵn sàng hỗ trợ bạn chọn lựa khóa học phù hợp.">
    <meta property="og:image" content="<?= option('upload_folder'); ?>settings/<?= $settings['logo'];?>"> <!-- Thay bằng URL hình ảnh -->
    <meta property="og:url" content="<?= base_url('booking'); ?>">
    <meta property="og:type" content="website">

    <?php
        Render::block('head', [
            'layout' => 'default',
            'settings' => $settings
        ]);
    ?>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <style>
        #mCSB_1_container {
            height: 100%;
        }
        
        option {
            color: black;
        }
        
    </style>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Service",
      "name": "Tư Vấn Khóa Học Trực Tuyến",
      "description": "Dịch vụ tư vấn về các khóa học trực tuyến, giúp bạn lựa chọn khóa học phù hợp với nhu cầu học tập.",
      "provider": {
        "@type": "Organization",
        "name": "<?= $settings['name']; ?>"
      },
      "url": "<?= base_url('booking'); ?>",
      "serviceType": "Tư Vấn Khóa Học",
      "areaServed": {
        "@type": "Place",
        "name": "Việt Nam"
      },
      "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "<?= preg_replace('/^0/', '+84', $settings['phone_1']); ?>",
        "contactType": "Customer Service",
        "areaServed": "VN",
        "availableLanguage": "Vietnamese"
      },
      "offers": {
        "@type": "Offer",
        "url": "<?= base_url('booking'); ?>",
        "priceCurrency": "VND",
        "price": "0",
        "eligibleRegion": {
          "@type": "Place",
          "name": "Việt Nam"
        }
      }
    }
    </script>
    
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
                'layout' => 'default',
                'active' => 'booking',
                'settings' => $settings
            ]);
        ?>
        <!--========== END HEADER ==========-->

        <!--========== SWIPER SLIDER ==========-->

       <div class="s-promo-block-v7 g-bg-position--center g-bg-color--dark-light" style="background: url('<?= option('upload_folder'); ?>1920x1080/05.jpg') no-repeat;">
            <div class="g-container--sm g-padding-y-125--xs g-padding-y-125--xsm">
                <div class="g-text-center--xs g-margin-b-60--xs">
                    <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--white-opacity g-letter-spacing--2 g-margin-b-25--xs">Đặt lịch</p>
                    <h2 class="g-font-size-32--xs g-font-size-36--md g-color--white g-font-family--playfair">Tư vấn khóa học</h2>
                </div>
                <form class="center-block g-width-500--sm g-width-550--md" action="<?= base_url('booking'); ?>" method="POST" id="bookingForm">
                    <div class="g-margin-b-30--xs">
                        <input type="text" class="form-control s-form-v3__input" name="name" id="name" placeholder="Họ tên (*)">
                        <div class="form-message error-message" id="name-error"></div>
                    </div>
                    <div class="row g-margin-b-50--xs">
                        <div class="col-sm-6 g-margin-b-30--xs g-margin-b-0--md">
                            <input type="text" class="form-control s-form-v3__input" name="email" id="email" placeholder="Email (*)">
                            <div class="form-message error-message" id="email-error"></div>
                        </div>
                        <div class="col-sm-6">
                            <input type="number" class="form-control s-form-v3__input" name="phone" id="phone" placeholder="Số điện thoại (*)">
                            <div class="form-message error-message" id="phone-error"></div>
                        </div>
                    </div>
                    <div class="g-margin-b-30--xs">
                        <select name="course_id" class="form-control s-form-v3__input" id="course_select">
                            <option value="default">Chọn khóa học</option>
                        <?php foreach($courses as $course): ?>
                            <option value="<?= $course['id']; ?>"><?= $course['name']; ?></option>
                        <?php endforeach; ?>
                        </select>
                         <div class="form-message error-message" id="course-error"></div>
                    </div>
                    
                    <div id="course_info" style="display: none;">
                        <div class="g-margin-b-30--xs">
                            <select id="schedule" class="form-control s-form-v3__input" name="schedule_id" style="background: transparent">
                                <option value="default">Chọn lịch học</option>
                            </select>
                            <div class="form-message error-message" id="schedule-error"></div>
                        </div>
                    </div>
                  
                    <div class="g-margin-b-80--xs">
                        <textarea class="form-control s-form-v3__input" name="note" rows="5" placeholder="Ghi chú"></textarea>
                    </div>
                    <div class="g-text-center--xs">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token; ?>">
                        <input type="hidden" name="course_name" value="">
                        <input type="hidden" name="schedule_name" value="">
                        <button type="submit" class="text-uppercase s-btn s-btn--md s-btn--white-brd g-radius--50 g-padding-x-70--xs g-margin-b-20--xs">Đặt lịch</button>
                    </div>
                </form>
                <div class="g-text-center--xs g-margin-b-60--xs">
                    <p class="text-uppercase g-font-size-14--xs g-font-weight--700 g-color--white-opacity g-letter-spacing--2 g-margin-b-25--xs">Hoặc liên hệ</p>
                    <div class="g-text-center--xs flex justify-center gap-4">
                        <a href="tel:<?= $phones[0]; ?>"><img title="Phone" width="40" src="<?= option('upload_folder'); ?>socials/Phone.png"></a>
                        <a href="https://zalo.me/<?= $phones[0]; ?>"><img title="Zalo" width="40" src="<?= option('upload_folder'); ?>socials/Zalo.png"></a>
                    </div>
                </div>
                
            </div>
        </div>
        
        <?php
            Render::block('footer', [
                'layout' => 'default',
                'active' => 'booking',
                'settings' => $settings,
                'socials' => $socials,
                'phones' => $phones
                ]);
        ?>
        
        <script>
        // Mảng chứa thông tin khóa học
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
                                'schedules' => $display
                            ];
                        }
                    }
                }
            } 
            
            
                
            

            // Lọc dữ liệu để loại bỏ các phần tử có start_date nhỏ hơn ngày hiện tại
            $filtered_data = array_filter($schedules, function($item) use ($current_date) {
                return $item['start_date'] >= $current_date;
            });
            
            // Đặt lại chỉ số mảng sau khi lọc
            $schedules = array_values($filtered_data);
            ?>
    
            const courseDetails = <?php echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>;
                
            // Lắng nghe sự kiện thay đổi của select box khóa học
            document.getElementById("course_select").addEventListener("change", function () {
                const selectedCourse = this.value;
                const courseInfo = document.getElementById("course_info");
                const scheduleSelect = document.getElementById("schedule");
                const courseNameInput = document.querySelector('input[name="course_name"]');
                const scheduleNameInput = document.querySelector('input[name="schedule_name"]');
            
                // Lấy tên khóa học từ select (textContent của option được chọn)
                const courseName = this.options[this.selectedIndex].textContent;
                courseNameInput.value = courseName;  // Điền vào input hidden khóa học
            
                // Kiểm tra nếu khóa học được chọn không phải là "default"
                if (selectedCourse !== "default") {
                    // Hiển thị thông tin khóa học
                    scheduleSelect.innerHTML = '<option value="default">Chọn lịch học</option>'; // Reset danh sách lịch học
                    const schedules = courseDetails[selectedCourse];
            
                    // Nếu khóa học có lịch học
                    if (schedules && schedules.length > 0) {
                        schedules.forEach(function(schedule, index) {
                            const option = document.createElement("option");
                            // Tạo giá trị value theo định dạng course_id-schedule_id
                            option.value = `${selectedCourse}-${index + 1}`;  // Chú ý `index + 1` để bắt đầu từ 1
                            option.textContent = schedule.schedules;
                            scheduleSelect.appendChild(option);
                        });
                    } else {
                        // Nếu không có lịch học, thêm thông báo rằng khóa học chưa có lịch học
                        const option = document.createElement("option");
                        option.value = "default";
                        option.textContent = "Khóa học hiện chưa có lịch học";
                        scheduleSelect.appendChild(option);
                    }
            
                    // Hiển thị phần thông tin khóa học
                    courseInfo.style.display = "block";
                } else {
                    // Nếu không chọn khóa học, ẩn thông tin khóa học
                    courseInfo.style.display = "none";
                }
            });
            
            document.getElementById("schedule").addEventListener("change", function () {
                const selectedSchedule = this.value;
                const scheduleNameInput = document.querySelector('input[name="schedule_name"]');
            
                // Lấy tên lịch học từ select (textContent của option được chọn)
                const scheduleName = this.options[this.selectedIndex].textContent;
                scheduleNameInput.value = scheduleName;  // Điền vào input hidden lịch học
            });


        
        document.addEventListener('DOMContentLoaded', function() {
            // Lắng nghe sự kiện submit của form
            document.getElementById("bookingForm").addEventListener("submit", function (e) {
                e.preventDefault();  // Ngừng submit để kiểm tra validation
        
                // Lấy các trường input
                const name = document.getElementById("name");
                const email = document.getElementById("email");
                const phone = document.getElementById("phone");
                const courseSelect = document.getElementById("course_select");
                const scheduleSelect = document.getElementById("schedule");
        
                // Reset lỗi trước khi kiểm tra
                resetErrors();
        
                let hasError = false;
        
                // Kiểm tra họ tên
                if (name.value.trim() === "") {
                    showError("name-error", "Họ tên là bắt buộc");
                    hasError = true;
                } else {
                    hideError("name-error"); // Ẩn lỗi khi người dùng nhập họ tên
                }
        
                // Kiểm tra email
                if (email.value.trim() === "") {
                    showError("email-error", "Email là bắt buộc");
                    hasError = true;
                } else if (!validateEmail(email.value)) {
                    showError("email-error", "Email không hợp lệ");
                    hasError = true;
                } else {
                    hideError("email-error"); // Ẩn lỗi khi email hợp lệ
                }
        
                // Kiểm tra số điện thoại
                if (phone.value.trim() === "") {
                    showError("phone-error", "Số điện thoại là bắt buộc");
                    hasError = true;
                } else {
                    hideError("phone-error"); // Ẩn lỗi khi số điện thoại hợp lệ
                }
        
                // Kiểm tra chọn khóa học
                if (courseSelect.value === "default") {
                    showError("course-error", "Vui lòng chọn khóa học");
                    hasError = true;
                } else {
                    hideError("course-error"); // Ẩn lỗi khi khóa học đã được chọn
                }
        
                // Kiểm tra chọn lịch học chỉ khi khóa học đã được chọn
                if (courseSelect.value !== "default" && scheduleSelect && scheduleSelect.value === "default") {
                    showError("schedule-error", "Vui lòng chọn lịch học");
                    hasError = true;
                } else {
                    hideError("schedule-error"); // Ẩn lỗi lịch học khi lịch học đã được chọn
                }
        
                // Nếu không có lỗi, submit form
                if (!hasError) {
                    this.submit();  // Submit form nếu không có lỗi
                }
            });
        
            // Hàm hiển thị thông báo lỗi
            function showError(errorId, message) {
                const errorElement = document.getElementById(errorId);
                if (errorElement) {  // Kiểm tra xem phần tử có tồn tại không
                    errorElement.style.display = "block";
                    errorElement.textContent = message;
                }
            }
        
            // Hàm ẩn thông báo lỗi khi người dùng đã nhập
            function hideError(errorId) {
                const errorElement = document.getElementById(errorId);
                if (errorElement) {
                    errorElement.style.display = "none";
                }
            }
        
            // Hàm reset tất cả thông báo lỗi
            function resetErrors() {
                const errorElements = document.querySelectorAll(".form-message");
                errorElements.forEach(function (errorElement) {
                    errorElement.style.display = "none";
                });
            }
        
            // Hàm kiểm tra email hợp lệ
            function validateEmail(email) {
                const regex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
                return regex.test(email);
            }
        
            // Lắng nghe sự kiện 'input' cho các trường text và 'change' cho các select box
            const inputs = document.querySelectorAll('input[type="text"], input[type="email"], input[type="number"], select');
            inputs.forEach(input => {
                input.addEventListener('input', function () {
                    const errorId = `${input.name}-error`;
                    hideError(errorId);  // Ẩn lỗi khi người dùng nhập
                });
            });
        
            // Lắng nghe sự kiện 'change' cho khóa học (select course)
            document.getElementById("course_select").addEventListener('change', function () {
                const errorId = "course-error";
                hideError(errorId);  // Ẩn lỗi khi người dùng chọn khóa học
            });
        
            // Lắng nghe sự kiện 'change' cho lịch học (select schedule)
            document.getElementById("schedule").addEventListener('change', function () {
                const errorId = "schedule-error";
                hideError(errorId);  // Ẩn lỗi khi người dùng chọn lịch học
            });
        });


    </script>
    </body>
</html>

