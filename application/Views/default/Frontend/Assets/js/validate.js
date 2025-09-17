$(document).ready(function(){
    iziToast.settings({
        timeout: 10000,            // tự đóng sau 3s
        position: 'topRight',     // topRight, topLeft, bottomRight, bottomLeft
        close: true,              // hiện nút đóng
        pauseOnHover: true
    });

    // Lắng nghe sự kiện submit của các form
    $("#main-form, #login-form, #register-form").on("submit", function (e) {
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