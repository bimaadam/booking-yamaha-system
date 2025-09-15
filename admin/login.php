<?php
session_start();
if(isset($_SESSION['admin'])){ header("Location: login.php"); exit; }
$msg = isset($_SESSION['msg'])? $_SESSION['msg'] : "";
unset($_SESSION['msg']);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Login Admin - Yamaha Service</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"/>
<style>
  body {
    margin:0; padding:0;
    height:100vh; overflow:hidden;
    background:#000;
    display:flex; justify-content:center; align-items:center;
    font-family: 'Segoe UI', sans-serif;
    color:#fff;
  }
  canvas#bgAnim {
    position:absolute; top:0; left:0;
    width:100%; height:100%;
    z-index:-1;
  }
  .login-card {
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(18px);
    border-radius: 20px;
    padding: 40px 35px;
    width:100%; max-width:420px;
    box-shadow:0 20px 40px rgba(0,0,0,.6);
    animation: slideIn 1.2s ease;
  }
  .login-card h3 {
    font-weight:700;
    letter-spacing:1px;
    margin-bottom:25px;
  }
  .logo {
    width:90px; height:90px;
    margin:0 auto 20px;
    display:block;
    animation: pulse 2s infinite, rotateY 6s infinite linear;
  }
  .form-control {
    background: rgba(255,255,255,0.15);
    border:none; color:#fff;
    padding-left:42px;
  }
  .form-control::placeholder { color:#ddd; }
  .input-group-text {
    background: transparent;
    border: none;
    color:#fff;
    position:absolute;
    left:12px; top:8px;
    font-size:1.2rem;
  }
  .btn-login {
    background: linear-gradient(270deg,#0d6efd,#6610f2,#20e3b2);
    background-size:600% 600%;
    border:none;
    font-weight:bold;
    letter-spacing:1px;
    animation: gradientAnim 8s ease infinite;
    transition:.3s;
    box-shadow:0 5px 15px rgba(0,0,0,.4);
  }
  .btn-login:hover { transform:scale(1.05); }
  @keyframes slideIn {
    from { opacity:0; transform: translateY(50px);}
    to { opacity:1; transform: translateY(0);}
  }
  @keyframes rotateY {
    0%{ transform:rotateY(0deg);}
    100%{ transform:rotateY(360deg);}
  }
  @keyframes gradientAnim {
    0%{background-position:0% 50%}
    50%{background-position:100% 50%}
    100%{background-position:0% 50%}
  }
</style>
</head>
<body>
<canvas id="bgAnim"></canvas>
<div class="login-card animate__animated animate__fadeInDown">
  <img src="../assets/logo_yamaha.png" class="logo rounded-circle bg-white p-2" alt="Logo Yamaha">
  <h3 class="text-center">Login Admin</h3>
  <?php if($msg): ?>
    <div class="alert alert-danger text-center p-2"><?= $msg ?></div>
  <?php endif; ?>
  <form method="post" action="proses_login.php">
    <div class="mb-3 position-relative">
      <i class="fa fa-user input-group-text"></i>
      <input type="text" name="username" class="form-control" placeholder="Username" required>
    </div>
    <div class="mb-3 position-relative">
      <i class="fa fa-lock input-group-text"></i>
      <input type="password" name="password" class="form-control" placeholder="Password" required>
    </div>
    <button class="btn btn-login w-100 py-2 text-white">LOGIN</button>
  </form>
</div>

<script>
// Background animasi partikel (bintang)
const canvas = document.getElementById('bgAnim');
const ctx = canvas.getContext('2d');
canvas.width = window.innerWidth;
canvas.height = window.innerHeight;
let particles = [];

class Particle {
  constructor(){
    this.x = Math.random()*canvas.width;
    this.y = Math.random()*canvas.height;
    this.r = Math.random()*2+1;
    this.dx = (Math.random()-0.5)*0.5;
    this.dy = (Math.random()-0.5)*0.5;
  }
  draw(){
    ctx.beginPath();
    ctx.arc(this.x,this.y,this.r,0,Math.PI*2);
    ctx.fillStyle='rgba(255,255,255,0.8)';
    ctx.fill();
  }
  update(){
    this.x+=this.dx;
    this.y+=this.dy;
    if(this.x<0||this.x>canvas.width) this.dx*=-1;
    if(this.y<0||this.y>canvas.height) this.dy*=-1;
    this.draw();
  }
}

function init(){
  particles=[];
  for(let i=0;i<120;i++){ particles.push(new Particle()); }
}
function animate(){
  ctx.clearRect(0,0,canvas.width,canvas.height);
  particles.forEach(p=>p.update());
  requestAnimationFrame(animate);
}
init(); animate();
window.addEventListener("resize",()=>{
  canvas.width=window.innerWidth;
  canvas.height=window.innerHeight;
  init();
});
</script>
</body>
</html>
