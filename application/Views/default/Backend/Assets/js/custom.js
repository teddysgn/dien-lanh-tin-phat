iziToast.settings({
    timeout: 10000,            // tự đóng sau 3s
    position: 'topRight',     // topRight, topLeft, bottomRight, bottomLeft
    close: true,              // hiện nút đóng
    pauseOnHover: true
});
    $(document).on('click', '.toggle-status', function(e) {
      e.preventDefault();
      var $btn = $(this);
      var url  = $btn.attr('href');
    
      $.ajax({
        url: url,
        method: 'GET',
        dataType: 'json',
        success: function(res) {
            if(res.success == true){
                var btnClass = 'danger';
                var btnContent = 'Ẩn';
                if(res.status == 'inactive'){
                    btnContent = 'Hiện';
                    btnClass = 'success';
                }
                var href = `${res.href}`
                $btn.replaceWith(`<a href=\"${href}\" class=\"toggle-status btn btn-sm btn-${btnClass}\">${btnContent}</a>`);
                iziToast.success({
                    title: 'Thành công',
                    message: 'Trạng thái đã được cập nhật!'
                });
            } else {
                iziToast.error({
                    title: 'Lỗi',
                    message: res.message || 'Không thể cập nhật trạng thái.'
                });
            }
        },
        error: function(xhr) {
            iziToast.error({
                title: 'Lỗi',
                message: res.message || 'Không thể cập nhật trạng thái.'
            });
        }
      });
    });
    
    $(document).on('click', '.btn-delete', function(e) {
        e.preventDefault();
    
        var $btn = $(this);
        var url  = $btn.attr('href');
        var $tr  = $btn.closest('tr');
    
        // Hiển thị confirm bằng JS thay vì onclick inline
        iziToast.question({
          timeout: 20000,
          close: false,
          overlay: true,
          displayMode: 'once',
          id: 'question',
          zindex: 999,
          title: 'Xác nhận',
          message: 'Bạn có chắc chắn muốn đưa vào thùng rác không?',
          position: 'center',
          buttons: [
            ['<button><b>Đồng ý</b></button>', function (instance, toast) {
                    $.ajax({
                      url: url,
                      method: 'GET',
                      dataType: 'json',
                      success: function(res) {
                        if (res.success) {
                          // Xóa cả dòng khỏi table
                          $tr.remove();
                
                          // Thông báo success
                          iziToast.success({
                            title: 'Thành công',
                            message: res.message || 'Đã đưa vào thùng rác.'
                          });
                        } else {
                          // xóa không thành công
                          iziToast.error({
                            title: 'Lỗi',
                            message: res.message || 'Không thể xóa phần tử.'
                          });
                        }
                      },
                      error: function(xhr, status, error) {
                        iziToast.error({
                          title: 'Lỗi AJAX',
                          message: xhr.responseText || error
                        });
                      }
                    });
                    instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
                    }, true], // true = focus this button
                    ['<button>Hủy</button>', function (instance, toast) {
                      instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
                }]
          ]
        });
      });
      
    $(document).on('click', '.btn-restore', function(e) {
        e.preventDefault();
    
        var $btn = $(this);
        var url  = $btn.attr('href');
        var $tr  = $btn.closest('tr');
    
    
        $.ajax({
          url: url,
          method: 'GET',
          dataType: 'json',
          success: function(res) {
            if (res.success) {
              // Xóa cả dòng khỏi table
              $tr.remove();
    
              // Thông báo success
              iziToast.success({
                title: 'Thành công',
                message: res.message || 'Đã khôi phục thành công.'
              });
            } else {
              // xóa không thành công
              iziToast.error({
                title: 'Lỗi',
                message: res.message || 'Không thể khôi phục phần tử.'
              });
            }
          },
          error: function(xhr, status, error) {
            iziToast.error({
              title: 'Lỗi AJAX',
              message: xhr.responseText || error
            });
          }
        });
      });
      
    $(document).on('click', '.btn-remove', function(e) {
      e.preventDefault();
    
      const $btn = $(this);
      const url  = $btn.attr('href');
      const $tr  = $btn.closest('tr');
    
      iziToast.question({
        timeout:     20000,
        close:       false,
        overlay:     true,
        displayMode: 'once',
        id:          'confirm-delete',
        zindex:      999,
        title:       'Xác nhận',
        message:     'Bạn có chắc chắn muốn xóa phần tử này không?',
        position:    'center',
        buttons: [
          [
            '<button><b>Đồng ý</b></button>',
            function(instance, toast) {
              // Khi đồng ý thì gọi AJAX
              $.ajax({
                url:      url,
                method:   'GET',
                dataType: 'json',
                success: function(res) {
                  if (res.success) {
                    $tr.remove();
                    iziToast.success({
                      title:   'Thành công',
                      message: res.message || 'Đã xóa phần tử.'
                    });
                  } else {
                    iziToast.error({
                      title:   'Lỗi',
                      message: res.message || 'Không thể xóa phần tử.'
                    });
                  }
                },
                error: function(xhr, status, error) {
                  iziToast.error({
                    title:   'Lỗi AJAX',
                    message: xhr.responseText || error
                  });
                }
              });
    
              instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
            },
            true  // focus mặc định vào nút này
          ],
          [
            '<button>Hủy</button>',
            function(instance, toast) {
              instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
            }
          ]
        ]
      });
    });
    

    $(document).ready(function(){
        // Lắng nghe sự kiện submit của các form
        $("#main-form, #course-form, #contact-form, #script-form, #mission-form, #service-form, #password-form, #login-form").on("submit", function (e) {
            var isValid = true;
            var firstErrorMessage = "";
    
            // Chỉ validate trong form đang được submit
            var $form = $(this);
    
            // Xóa hết lỗi cũ trong form
            $form.find(".validate").each(function () {
                var errorSelector = $(this).data("error");
                if (errorSelector) {
                    $(errorSelector).text("");
                }
            });
    
            // Kiểm tra validate cho tất cả các input có class validate trong form đang submit
            $form.find(".validate").each(function () {
                var value = $.trim($(this).val());
                var errorSelector = $(this).data("error");
                var errorMessage = $(this).data("msg");
    
                if (value === "" || value === "default") {
                    if (errorSelector && errorMessage) {
                        $(errorSelector).text(errorMessage);
                        if (!firstErrorMessage) {
                            firstErrorMessage = errorMessage;
                        }
                        isValid = false;
                    }
                }
            });
    
            // Nếu có lỗi, chặn submit và hiển thị thông báo lỗi
            if (!isValid) {
                e.preventDefault();
    
                iziToast.error({
                    title: 'Lỗi',
                    message: 'Vui lòng kiểm tra lại các trường thông tin.',
                    position: 'topRight'
                });
            }
        });
    
        // Xóa lỗi khi người dùng bắt đầu nhập hoặc thay đổi dữ liệu
        $(".validate").on("input change", function () {
            var errorSelector = $(this).data("error");
            if (errorSelector) {
                $(errorSelector).text("");
            }
        });
    });