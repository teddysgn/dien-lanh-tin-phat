function addInput(containerId, labelText, inputType, inputName) {
    const container = document.getElementById(containerId);

    const newDiv = document.createElement('div');
    newDiv.classList.add('form-group', 'col-md-6');

    const label = document.createElement('label');
    label.classList.add('form-control-label');
    label.textContent = labelText;

    const input = document.createElement('input');
    input.classList.add('form-control', 'validate');
    input.type = inputType;
    input.name = inputName;
    input.placeholder = labelText;
    const safeName = inputName.replace(/\[|\]/g, ''); // Xóa dấu [] khỏi name
    const uniqueId = `error-${safeName}-${Date.now()}`; // ID an toàn
    input.setAttribute('data-error', `#${uniqueId}`);
    input.setAttribute('data-msg', `Vui lòng nhập ${labelText}`);

    const errorSpan = document.createElement('small');
    errorSpan.classList.add('text-danger');
    errorSpan.id = input.getAttribute('data-error').replace('#', '');

    const deleteButton = document.createElement('button');
    deleteButton.type = 'button';
    deleteButton.classList.add('btn', 'btn-danger', 'btn-sm', 'mt-2');
    deleteButton.textContent = 'Xóa';

    deleteButton.addEventListener('click', function () {
        container.removeChild(newDiv);
    });
    
    const lineBreak = document.createElement('br');

    newDiv.appendChild(label);
    newDiv.appendChild(input);
    newDiv.appendChild(errorSpan);
    newDiv.appendChild(lineBreak);
    newDiv.appendChild(deleteButton);

    container.appendChild(newDiv);
}

function addTextarea(containerId, labelText, inputName) {
    const container = document.getElementById(containerId);
    const newDiv = document.createElement('div');
    newDiv.classList.add('form-group', 'col-md-6');

    const label = document.createElement('label');
    label.classList.add('form-control-label');
    label.textContent = labelText;

    const textarea = document.createElement('textarea');
    textarea.classList.add('form-control', 'validate');
    textarea.name = inputName;
    textarea.placeholder = labelText;
    textarea.rows = 8;
    textarea.cols = 50;

    const safeName = inputName.replace(/\[|\]/g, '');
    const uniqueId = `error-${safeName}-${Date.now()}`;
    textarea.setAttribute('data-error', `#${uniqueId}`);
    textarea.setAttribute('data-msg', `Vui lòng nhập ${labelText}`);

    const lineBreak = document.createElement('br');
    const errorSpan = document.createElement('small');
    errorSpan.id = uniqueId;
    errorSpan.classList.add('text-danger');

    const deleteButton = document.createElement('button');
    deleteButton.type = 'button';
    deleteButton.classList.add('btn', 'btn-danger', 'btn-sm', 'mt-2');
    deleteButton.textContent = 'Xóa';
    deleteButton.addEventListener('click', function () {
        container.removeChild(newDiv);
    });

    newDiv.appendChild(label);
    newDiv.appendChild(textarea);
    newDiv.appendChild(errorSpan);
    newDiv.appendChild(lineBreak);
    newDiv.appendChild(deleteButton);

    container.appendChild(newDiv);
}

function addLicenseInput(containerId) {
    const container = document.getElementById(containerId);
    const newDiv = document.createElement('div');
    newDiv.classList.add('form-group', 'col-md-6');

    const fields = [
        { label: 'Tên giấy phép', name: 'license[][name]' },
        { label: 'Được cấp bởi', name: 'license[][by]' },
        { label: 'Số giấy phép', name: 'license[][number]' },
        { label: 'Ngày cấp', name: 'license[][date]', type: 'date' }
    ];

    fields.forEach(field => {
        const label = document.createElement('label');
        label.classList.add('form-control-label');
        label.textContent = field.label;

        const input = document.createElement('input');
        input.classList.add('form-control', 'validate');
        input.type = field.type || 'text';
        input.name = field.name;
        input.placeholder = field.label;

        const safeName = field.name.replace(/\[|\]/g, '').replace('][', '_');
        const uniqueId = `error-${safeName}-${Date.now()}`;
        input.setAttribute('data-error', `#${uniqueId}`);
        input.setAttribute('data-msg', `Vui lòng nhập ${field.label}`);

        const lineBreak = document.createElement('br');
        const errorSpan = document.createElement('small');
        errorSpan.id = uniqueId;
        errorSpan.classList.add('text-danger');

        newDiv.appendChild(label);
        newDiv.appendChild(input);
        newDiv.appendChild(errorSpan);
        newDiv.appendChild(lineBreak);
    });

    // Textarea cho mô tả
    const descriptionLabel = document.createElement('label');
    descriptionLabel.classList.add('form-control-label');
    descriptionLabel.textContent = 'Mô tả giấy phép';

    const descriptionTextarea = document.createElement('textarea');
    descriptionTextarea.classList.add('form-control', 'validate');
    descriptionTextarea.name = 'license[][description]';
    descriptionTextarea.placeholder = 'Mô tả giấy phép';
    descriptionTextarea.rows = 8;
    descriptionTextarea.cols = 50;

    const safeName = 'licensedescription';
    const uniqueId = `error-${safeName}-${Date.now()}`;
    descriptionTextarea.setAttribute('data-error', `#${uniqueId}`);
    descriptionTextarea.setAttribute('data-msg', `Vui lòng nhập mô tả`);

    const br = document.createElement('br');
    const errorSpan = document.createElement('small');
    errorSpan.id = uniqueId;
    errorSpan.classList.add('text-danger');

    const deleteButton = document.createElement('button');
    deleteButton.type = 'button';
    deleteButton.classList.add('btn', 'btn-danger', 'btn-sm', 'mt-2');
    deleteButton.textContent = 'Xóa';
    deleteButton.addEventListener('click', function () {
        container.removeChild(newDiv);
    });

    newDiv.appendChild(descriptionLabel);
    newDiv.appendChild(descriptionTextarea);
    newDiv.appendChild(errorSpan);
    newDiv.appendChild(br);
    newDiv.appendChild(deleteButton);

    container.appendChild(newDiv);
}

function addAccreditation(containerId) {
    const container = document.getElementById(containerId);
    const newDiv = document.createElement('div');
    newDiv.classList.add('form-group', 'col-md-6');

    const fields = [
        { label: 'Tên chương trình đào tạo', name: 'accreditation[][name]' },
        { label: 'Loại công nhận', name: 'accreditation[][type]' },
        { label: 'Tổ chức công nhận', name: 'accreditation[][by]' },
        { label: 'Ngày cấp', name: 'accreditation[][date]', type: 'date' }
    ];

    fields.forEach(field => {
        const label = document.createElement('label');
        label.classList.add('form-control-label');
        label.textContent = field.label;

        const input = document.createElement('input');
        input.classList.add('form-control', 'validate');
        input.type = field.type || 'text';
        input.name = field.name;
        input.placeholder = field.label;

        const safeName = field.name.replace(/\[|\]/g, '').replace('][', '_');
        const uniqueId = `error-${safeName}-${Date.now()}`;
        input.setAttribute('data-error', `#${uniqueId}`);
        input.setAttribute('data-msg', `Vui lòng nhập ${field.label}`);

        const lineBreak = document.createElement('br');
        const errorSpan = document.createElement('span');
        errorSpan.id = uniqueId;
        errorSpan.classList.add('text-danger');

        newDiv.appendChild(label);
        newDiv.appendChild(input);
        newDiv.appendChild(errorSpan);
        newDiv.appendChild(lineBreak);
    });

    const descriptionLabel = document.createElement('label');
    descriptionLabel.classList.add('form-control-label');
    descriptionLabel.textContent = 'Mô tả giấy phép';

    const descriptionTextarea = document.createElement('textarea');
    descriptionTextarea.classList.add('form-control', 'validate');
    descriptionTextarea.name = 'accreditation[][description]';
    descriptionTextarea.placeholder = 'Mô tả';
    descriptionTextarea.rows = 8;
    descriptionTextarea.cols = 50;

    const safeName = 'accreditationdescription';
    const uniqueId = `error-${safeName}-${Date.now()}`;
    descriptionTextarea.setAttribute('data-error', `#${uniqueId}`);
    descriptionTextarea.setAttribute('data-msg', `Vui lòng nhập mô tả`);

    const br = document.createElement('br');
    const errorSpan = document.createElement('span');
    errorSpan.id = uniqueId;
    errorSpan.classList.add('text-danger');

    const deleteButton = document.createElement('button');
    deleteButton.type = 'button';
    deleteButton.classList.add('btn', 'btn-danger', 'btn-sm', 'mt-2');
    deleteButton.textContent = 'Xóa';
    deleteButton.addEventListener('click', function () {
        container.removeChild(newDiv);
    });

    newDiv.appendChild(descriptionLabel);
    newDiv.appendChild(descriptionTextarea);
    newDiv.appendChild(errorSpan);
    newDiv.appendChild(br);
    newDiv.appendChild(deleteButton);

    container.appendChild(newDiv);
}

// Sự kiện cho nút "Thêm" số điện thoại
document.getElementById('add-phone').addEventListener('click', function() {
    addInput('phone-container', 'Số điện thoại', 'number', 'phone[]');
});

// Sự kiện cho nút "Thêm" email
document.getElementById('add-email').addEventListener('click', function() {
    addInput('email-container', 'Email', 'email', 'email[]');
});

// Sự kiện cho nút "Thêm" Sứ mệnh
document.getElementById('add-mission').addEventListener('click', function() {
    addInput('mission-container', 'Sứ mệnh', 'text', 'mission[]');
});

// Sự kiện cho nút "Thêm" Giá trị cốt lõi
document.getElementById('add-value').addEventListener('click', function() {
    addTextarea('value-container', 'Giá trị cốt lõi', 'value[]');
});

// Sự kiện cho nút "Thêm" Tầm nhìn
document.getElementById('add-view').addEventListener('click', function() {
    addTextarea('view-container', 'Tầm nhìn', 'view[]');
});

// Sự kiện cho nút "Thêm" Giấy phép
document.getElementById('add-license').addEventListener('click', function() {
    addLicenseInput('license-container');
});

// Sự kiện cho nút "Thêm" Công nhận
document.getElementById('add-accreditation').addEventListener('click', function() {
    addAccreditation('accreditation-container');
});

document.getElementById('add-service').addEventListener('click', function () {
    const serviceContainer = document.getElementById('service-container');
    const newServiceDiv = document.createElement('div');
    newServiceDiv.classList.add('form-group', 'col-md-6');

    const fields = [
        { label: 'Dịch vụ', name: 'service[][name]', placeholder: 'Dịch vụ' },
        { label: 'Nội dung', name: 'service[][content]', placeholder: 'Nội dung' },
        { label: 'Icon', name: 'service[][icon]', placeholder: 'Icon' }
    ];

    fields.forEach(field => {
        const label = document.createElement('label');
        label.classList.add('form-control-label');
        label.textContent = field.label;

        const input = document.createElement('input');
        input.classList.add('form-control', 'validate');
        input.type = 'text';
        input.name = field.name;
        input.placeholder = field.placeholder;

        const safeName = field.name.replace(/\[|\]/g, '').replace('][', '_');
        const uniqueId = `error-${safeName}-${Date.now()}`;
        input.setAttribute('data-error', `#${uniqueId}`);
        input.setAttribute('data-msg', `Vui lòng nhập ${field.label}`);

        const br = document.createElement('br');
        const errorSpan = document.createElement('small');
        errorSpan.id = uniqueId;
        errorSpan.classList.add('text-danger');

        newServiceDiv.appendChild(label);
        newServiceDiv.appendChild(input);
        newServiceDiv.appendChild(errorSpan);
        newServiceDiv.appendChild(br);
    });

    const deleteButton = document.createElement('button');
    deleteButton.type = 'button';
    deleteButton.classList.add('btn', 'btn-danger', 'btn-sm', 'mt-2');
    deleteButton.textContent = 'Xóa';
    deleteButton.addEventListener('click', function () {
        serviceContainer.removeChild(newServiceDiv);
    });

    newServiceDiv.appendChild(deleteButton);
    serviceContainer.appendChild(newServiceDiv);
});



// Lắng nghe sự kiện click cho tất cả các nút có lớp btn-danger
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

document.getElementById('add-social').addEventListener('click', function () {
    const container = document.getElementById('social-container');
    const newDiv = document.createElement('div');
    newDiv.classList.add('form-group', 'col-lg-6');

    const fields = [
        { label: 'Tên liên kết', name: 'social[][name]', type: 'text', placeholder: 'Tên liên kết' },
        { label: 'Đường dẫn', name: 'social[][link]', type: 'url', placeholder: 'Đường dẫn' }
    ];

    fields.forEach(field => {
        const label = document.createElement('label');
        label.classList.add('form-control-label');
        label.textContent = field.label;

        const input = document.createElement('input');
        input.classList.add('form-control', 'validate');
        input.type = field.type;
        input.name = field.name;
        input.placeholder = field.placeholder;

        // Tạo ID lỗi an toàn
        const safeName = field.name.replace(/\[|\]/g, '').replace('][', '_');
        const uniqueId = `error-${safeName}-${Date.now()}`;
        input.setAttribute('data-error', `#${uniqueId}`);
        input.setAttribute('data-msg', `Vui lòng nhập ${field.label}`);

        const br = document.createElement('br');
        const errorSpan = document.createElement('small');
        errorSpan.classList.add('text-danger');
        errorSpan.id = uniqueId;

        newDiv.appendChild(label);
        newDiv.appendChild(input);
        newDiv.appendChild(errorSpan);
        newDiv.appendChild(br);
    });

    const deleteButton = document.createElement('button');
    deleteButton.type = 'button';
    deleteButton.classList.add('btn', 'btn-danger', 'btn-sm', 'mt-2');
    deleteButton.textContent = 'Xóa';
    deleteButton.addEventListener('click', function () {
        container.removeChild(newDiv);
    });

    newDiv.appendChild(deleteButton);
    container.appendChild(newDiv);
});