document.addEventListener('DOMContentLoaded', function() {
  // Tab functionality
  const tabTriggers = document.querySelectorAll('.tab-trigger');
  const tabContents = document.querySelectorAll('.tab-content');

  tabTriggers.forEach(trigger => {
    trigger.addEventListener('click', () => {
      const tabId = trigger.getAttribute('data-tab');
      
      // Remove active class from all triggers and contents
      tabTriggers.forEach(t => t.classList.remove('active'));
      tabContents.forEach(c => c.classList.remove('active'));
      
      // Add active class to clicked trigger and corresponding content
      trigger.classList.add('active');
      document.getElementById(`${tabId}-tab`).classList.add('active');
    });
  });

  // Initialize profile form
  const profileForm = document.getElementById('profile-form');
  const fullnameInput = document.getElementById('fullname');
  const usernameInput = document.getElementById('username');
  const emailInput = document.getElementById('email');
  const birthdateInput = document.getElementById('birthdate');
  const birthdateText = document.getElementById('birthdate-text');
  const phoneInput = document.getElementById('phone');
  const addressInput = document.getElementById('address');

  // Profile form validation
  profileForm.addEventListener('submit', function(e) {
    e.preventDefault();
    
    let isValid = true;
    
     // Validate fullname
    if (fullnameInput.value.length < 6) {
      document.getElementById('fullname-error').textContent = 'Ho tên phải có ít nhất 6 ký tự.';
      isValid = false;
    } else {
      document.getElementById('fullname-error').textContent = '';
    }
    
    // Validate username
    if (usernameInput.value.length < 6) {
      document.getElementById('username-error').textContent = 'Tên người dùng phải có ít nhất 6 ký tự.';
      isValid = false;
    } else {
      document.getElementById('username-error').textContent = '';
    }
    
    // Validate email
    if (!isValidEmail(emailInput.value)) {
      document.getElementById('email-error').textContent = 'Email không hợp lệ.';
      isValid = false;
    } else {
      document.getElementById('email-error').textContent = '';
    }
    
    // Validate birthdate
    if (!birthdateInput.value) {
      document.getElementById('birthdate-error').textContent = 'Vui lòng chọn ngày sinh.';
      isValid = false;
    } else {
      document.getElementById('birthdate-error').textContent = '';
    }
    
    if (isValid) {
      // In a real app, you would update the user profile here
      profileForm.submit();
    }
  });

  // Calendar functionality for birthdate
  const birthdateButton = document.getElementById('birthdate-button');
  const birthdateCalendarPopup = document.getElementById('calendar-popup');
  const birthdateCalendar = document.getElementById('calendar');

  birthdateButton.addEventListener('click', function() {
    if (birthdateCalendarPopup.style.display === 'block') {
      birthdateCalendarPopup.style.display = 'none';
    } else {
      birthdateCalendarPopup.style.display = 'block';
      renderCalendar(birthdateCalendar, birthdateInput.value ? new Date(birthdateInput.value) : new Date(), function(date) {
        birthdateInput.value = formatDateForInput(date);
        birthdateText.textContent = formatDate(date);
        birthdateCalendarPopup.style.display = 'none';
      }, function(date) {
        return date > new Date() || date < new Date('1950-01-01');
      });
    }
  });

  // Close calendar when clicking outside
  document.addEventListener('click', function(e) {
    if (!birthdateButton.contains(e.target) && !birthdateCalendarPopup.contains(e.target)) {
    }
  });

  // Password dialog
  const passwordDialog = document.getElementById('password-dialog');
  const changePasswordButton = document.getElementById('change-password-button');
  const cancelPasswordButton = document.getElementById('cancel-password-button');
  const passwordForm = document.getElementById('password-form');

  changePasswordButton.addEventListener('click', function() {
    passwordDialog.style.display = 'flex';
  });

  cancelPasswordButton.addEventListener('click', function() {
    passwordDialog.style.display = 'none';
    passwordForm.reset();
    clearPasswordErrors();
  });

  // Close dialog when clicking outside
  passwordDialog.addEventListener('click', function(e) {
    if (e.target === passwordDialog) {
      passwordDialog.style.display = 'none';
      passwordForm.reset();
      clearPasswordErrors();
    }
  });

  // Password toggle functionality
  const passwordToggles = document.querySelectorAll('.password-toggle');
  
  passwordToggles.forEach(toggle => {
    toggle.addEventListener('click', function() {
      const inputId = toggle.getAttribute('data-for');
      const input = document.getElementById(inputId);
      const eyeIcon = toggle.querySelector('.eye-icon');
      const eyeOffIcon = toggle.querySelector('.eye-off-icon');
      
      if (input.type === 'password') {
        input.type = 'text';
        eyeIcon.style.display = 'none';
        eyeOffIcon.style.display = 'block';
      } else {
        input.type = 'password';
        eyeIcon.style.display = 'block';
        eyeOffIcon.style.display = 'none';
      }
    });
  });

  // Password form validation
  passwordForm.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const currentPassword = document.getElementById('current-password').value;
    const newPassword = document.getElementById('new-password').value;
    const confirmPassword = document.getElementById('confirm-password').value;
    
    let isValid = true;
    
    // Validate current password
    if (currentPassword.length < 8 || currentPassword.length > 20) {
      document.getElementById('current-password-error').textContent = 'Độ dài password yêu cầu từ 8 đến 20 ký tự';
      isValid = false;
    } else {
      document.getElementById('current-password-error').textContent = '';
    }
    
    // Validate new password
    if (newPassword.length < 8 || newPassword.length > 20) {
      document.getElementById('new-password-error').textContent = 'Độ dài password mới yêu cầu từ 8 đến 20 ký tự';
      isValid = false;
    } else {
      document.getElementById('new-password-error').textContent = '';
    }
    
    // Validate confirm password
    if (confirmPassword.length < 8 || confirmPassword.length > 20) {
      document.getElementById('confirm-password-error').textContent = 'Độ dài xác nhận mật khẩu yêu cầu từ 8 đến 20 ký tự.';
      isValid = false;
    } else if (newPassword !== confirmPassword) {
      document.getElementById('confirm-password-error').textContent = 'Mật khẩu xác nhận không khớp với mật khẩu mới.';
      isValid = false;
    } else {
      document.getElementById('confirm-password-error').textContent = '';
    }
    
    if (isValid) {
      passwordForm.submit();
    }
  });

  function clearPasswordErrors() {
    document.getElementById('current-password-error').textContent = '';
    document.getElementById('new-password-error').textContent = '';
    document.getElementById('confirm-password-error').textContent = '';
  }

 const avatarInput = document.getElementById('avatar-input');
  const profileAvatar = document.getElementById('profile-avatar');
  const avatarDataInput = document.getElementById('avatar-data');

  // Handle avatar file selection
  avatarInput.addEventListener('change', function(e) {
    const file = e.target.files[0];
    
    if (file) {
      // Validate file type
      if (!file.type.match('image.*')) {
        alert('Vui lòng chọn file hình ảnh.');
        return;
      }
      
      // Validate file size (max 5MB)
      if (file.size > 5 * 1024 * 1024) {
        alert('Kích thước file không được vượt quá 5MB.');
        return;
      }
      
      // Read and preview the image
      const reader = new FileReader();
      
      reader.onload = function(e) {
        // Update avatar preview
        profileAvatar.src = e.target.result;
        
        // Store the base64 data in the hidden input
        avatarDataInput.value = e.target.result;
      };
      
      reader.readAsDataURL(file);
    }
  });

  // Helper functions
  function formatDate(date) {
    if (!(date instanceof Date)) {
      date = new Date(date);
    }
    return `${padZero(date.getDate())}/${padZero(date.getMonth() + 1)}/${date.getFullYear()}`;
  }

  function formatDateForInput(date) {
    if (!(date instanceof Date)) {
      date = new Date(date);
    }
    return `${date.getFullYear()}-${padZero(date.getMonth() + 1)}-${padZero(date.getDate())}`;
  }

  function padZero(num) {
    return num.toString().padStart(2, '0');
  }

  function formatPrice(price) {
    return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(price);
  }

  function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
  }

  function renderCalendar(container, date, onSelect, isDisabled) {
    const year = date.getFullYear();
    const month = date.getMonth();
    
    // Create calendar header
    const header = document.createElement('div');
    header.className = 'calendar-header';
    
    const monthYearWrapper = document.createElement('div');
    monthYearWrapper.className = 'calendar-title';
    
    // --- Month Select ---
    const monthSelect = document.createElement('select');
    const months = ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'];
    
    months.forEach((m, idx) => {
      const opt = document.createElement('option');
      opt.value = idx;
      opt.textContent = m;
      if (idx === month) opt.selected = true;
      monthSelect.appendChild(opt);
    });
    
    // --- Year Select ---
    const yearSelect = document.createElement('select');
    const currentYear = new Date().getFullYear();
    for (let y = 1950; y <= currentYear; y++) {
      const opt = document.createElement('option');
      opt.value = y;
      opt.textContent = y;
      if (y === year) opt.selected = true;
      yearSelect.appendChild(opt);
    }
    
    monthYearWrapper.appendChild(monthSelect);
    monthYearWrapper.appendChild(yearSelect);

    monthSelect.addEventListener('change', () => {
      const newMonth = parseInt(monthSelect.value);
      const newYear = parseInt(yearSelect.value);
      renderCalendar(container, new Date(newYear, newMonth, 1), onSelect, isDisabled);
    });
    
    yearSelect.addEventListener('change', () => {
      const newMonth = parseInt(monthSelect.value);
      const newYear = parseInt(yearSelect.value);
      renderCalendar(container, new Date(newYear, newMonth, 1), onSelect, isDisabled);
    });

    const nav = document.createElement('div');
    nav.className = 'calendar-nav';
    
    const prevButton = document.createElement('button');
    prevButton.className = 'calendar-nav-button';
    prevButton.innerHTML = '&lt;';
    prevButton.addEventListener('click', function() {
      const prevMonth = new Date(year, month - 1, 1);
      renderCalendar(container, prevMonth, onSelect, isDisabled);
    });
    
    const nextButton = document.createElement('button');
    nextButton.className = 'calendar-nav-button';
    nextButton.innerHTML = '&gt;';
    nextButton.addEventListener('click', function() {
      const nextMonth = new Date(year, month + 1, 1);
      renderCalendar(container, nextMonth, onSelect, isDisabled);
    });
    
    nav.appendChild(prevButton);
    nav.appendChild(nextButton);
    
    header.appendChild(monthYearWrapper);
    header.appendChild(nav);
    
    // Create calendar grid
    const grid = document.createElement('div');
    grid.className = 'calendar-grid';
    
    // Add day headers
    const dayNames = ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'];
    dayNames.forEach(day => {
      const dayHeader = document.createElement('div');
      dayHeader.className = 'calendar-day-header';
      dayHeader.textContent = day;
      grid.appendChild(dayHeader);
    });
    
    // Get the first day of the month
    const firstDay = new Date(year, month, 1);
    const startingDay = firstDay.getDay(); // 0 = Sunday, 1 = Monday, etc.
    
    // Get the number of days in the month
    const lastDay = new Date(year, month + 1, 0);
    const daysInMonth = lastDay.getDate();
    
    // Create empty cells for days before the first day of the month
    for (let i = 0; i < startingDay; i++) {
      const emptyDay = document.createElement('div');
      grid.appendChild(emptyDay);
    }
    
    // Create cells for each day of the month
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    const selectedDate = new Date(date);
    selectedDate.setHours(0, 0, 0, 0);
    
    for (let i = 1; i <= daysInMonth; i++) {
      const dayCell = document.createElement('div');
      dayCell.className = 'calendar-day';
      dayCell.textContent = i;
      
      const currentDate = new Date(year, month, i);
      
      // Check if the day is today
      if (currentDate.getTime() === today.getTime()) {
        dayCell.classList.add('today');
      }
      
      // Check if the day is selected
      if (currentDate.getTime() === selectedDate.getTime()) {
        dayCell.classList.add('selected');
      }
      
      // Check if the day is disabled
      if (isDisabled && isDisabled(currentDate)) {
        dayCell.classList.add('disabled');
      } else {
        dayCell.addEventListener('click', function() {
          onSelect(currentDate);
        });
      }
      
      grid.appendChild(dayCell);
    }
    
    // Clear container and append new calendar
    container.innerHTML = '';
    container.appendChild(header);
    container.appendChild(grid);
  }
});