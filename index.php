<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Yamaha Deta Berlian - Sistem Booking Servis</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <style>
    body {
      background: url('assets/GS7Pux.jpg') no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: "Segoe UI", sans-serif;
    }
    .overlay {
      position: absolute;
      top:0; left:0; right:0; bottom:0;
      background: rgba(0,0,0,0.6);
    }
    .card {
      background: rgba(255,255,255,0.1);
      border-radius: 25px;
      padding: 35px;
      max-width: 600px;
      width: 100%;
      text-align: center;
      backdrop-filter: blur(12px);
      z-index: 2;
    }
    .card img {
      height: 100px;
      margin-bottom: 20px;
      animation: pulse 2s infinite;
    }
    .btn-lg {
      font-size: 1.2rem;
      font-weight: bold;
      padding: 14px;
      border-radius: 15px;
      transition: transform .3s ease;
    }
    .btn-lg:hover {
      transform: scale(1.05) rotate(-1deg);
    }
    @keyframes pulse {
      0% { transform: scale(1);}
      50% { transform: scale(1.1);}
      100% { transform: scale(1);}
    }
  </style>
</head>
<body>
  <div class="overlay"></div>
  <div class="card shadow-lg animate__animated animate__fadeInDown">
    <img src="assets/Yamaha-Motor-with-slogan-logo-.png" alt="Yamaha Logo" class="animate__animated animate__bounceIn animate__infinite">
    <h2 class="mb-4 animate__animated animate__fadeInUp">Sistem Booking Servis<br><span class="text-primary">Yamaha Deta Berlian</span></h2>
    
    <div class="d-grid gap-3 animate__animated animate__fadeInUp animate__delay-1s">
      <a href="customer/login.php" class="btn btn-primary btn-lg">👤 Customer Login</a>
      <a href="admin/login.php" class="btn btn-danger btn-lg">⚙️ Admin Login</a>
      <a href="teknisi/teknisi_login.php" class="btn btn-warning btn-lg text-dark">👨‍🔧 Portal Teknisi</a>
    </div>
    
    <p class="mt-4 mb-0 text-light animate__animated animate__fadeInUp animate__delay-2s">
      © <?=date('Y')?> Yamaha Deta Berlian - All Rights Reserved
    </p>
  </div>
</body>
</html>
