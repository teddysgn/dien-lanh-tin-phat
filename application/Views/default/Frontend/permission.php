<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>404 - Không tìm thấy trang</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background-color: black;
      color: #b91c1c;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .container {
      text-align: center;
    }

    h1 {
      font-size: 6rem;
      margin: 0;
      color: #dc2626;
    }

    p {
      font-size: 1.2rem;
      margin: 10px 0;
    }

    a {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background-color: #dc2626;
      color: white;
      text-decoration: none;
      border-radius: 4px;
      transition: background-color 0.3s;
    }

    a:hover {
      background-color: #991b1b;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Lỗi</h1>
    <p>Bạn không có quyền truy cập</p>
    <a href="<?= base_url()?>">Quay về trang chủ</a>
  </div>
</body>
</html>