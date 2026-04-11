<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Counsellor Dashboard - Tutelage CRM</title>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --primary: #3498db;
      --primary-hover: #2980b9;
      --glass-bg: rgba(25, 30, 40, 0.4);
      --glass-border: rgba(255, 255, 255, 0.1);
      --text-main: #ffffff;
      --text-muted: rgba(255, 255, 255, 0.7);
    }
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }
    body {
      font-family: 'Outfit', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(-45deg, #0f2027, #203a43, #2c5364, #1c2833);
      background-size: 400% 400%;
      animation: gradientBG 15s ease infinite;
      color: var(--text-main);
      padding: 20px;
    }
    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
    .auth-container {
      width: 100%;
      max-width: 420px;
      margin: 0 auto;
    }
    .text-center { text-align: center; }
    h1.h2 {
      font-weight: 700;
      font-size: 32px;
      margin-bottom: 10px;
      letter-spacing: -0.5px;
    }
    .lead {
      font-weight: 300;
      color: var(--text-muted);
      font-size: 16px;
      margin-bottom: 30px;
    }
    .glass-card {
      background: var(--glass-bg);
      border: 1px solid var(--glass-border);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
      padding: 40px;
      position: relative;
      overflow: hidden;
    }
    .glass-card::before {
      content: '';
      position: absolute;
      top: 0; left: -100%; width: 50%; height: 100%;
      background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.03) 50%, rgba(255,255,255,0) 100%);
      transform: skewX(-25deg);
      animation: shine 8s infinite;
    }
    @keyframes shine {
      0% { left: -100%; }
      20% { left: 200%; }
      100% { left: 200%; }
    }
    .form-group {
      margin-bottom: 20px;
      text-align: left;
    }
    .form-group label {
      display: block;
      font-weight: 500;
      font-size: 14px;
      margin-bottom: 8px;
      color: var(--text-muted);
    }
    .form-control-lg {
      width: 100%;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 12px;
      color: #fff;
      font-family: 'Outfit', sans-serif;
      font-size: 16px;
      padding: 14px 20px;
      transition: all 0.3s ease;
    }
    .form-control-lg:focus {
      background: rgba(255, 255, 255, 0.1);
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.2);
      outline: none;
    }
    .form-control-lg::placeholder { color: rgba(255,255,255,0.3); }
    
    .btn-primary {
      width: 100%;
      background: linear-gradient(135deg, var(--primary), var(--primary-hover));
      border: none;
      border-radius: 12px;
      color: #fff;
      font-family: 'Outfit', sans-serif;
      font-weight: 600;
      font-size: 16px;
      letter-spacing: 0.5px;
      padding: 14px;
      cursor: pointer;
      box-shadow: 0 6px 20px rgba(52, 152, 219, 0.3);
      transition: all 0.3s ease;
      margin-top: 10px;
    }
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(52, 152, 219, 0.5);
    }
    .btn-primary:active { transform: translateY(0); }
    
    a {
      color: var(--primary);
      text-decoration: none;
      transition: all 0.3s ease;
      font-weight: 500;
    }
    a:hover {
      color: #5dade2;
      text-decoration: underline;
    }
    
    .view-password-wrapper {
      display: flex;
      justify-content: flex-end;
      margin-top: -10px;
      margin-bottom: 15px;
    }
    #viewPassword {
      cursor: pointer;
      color: var(--text-muted);
      font-size: 13px;
      transition: color 0.3s;
      background: none;
      border: none;
      font-family: 'Outfit', sans-serif;
      padding: 5px 0;
    }
    #viewPassword:hover { color: #fff; }
    
    .alert {
      padding: 15px;
      border-radius: 12px;
      margin-bottom: 25px;
      position: relative;
      font-size: 14px;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .alert-danger {
      background: rgba(231, 76, 60, 0.15);
      border: 1px solid rgba(231, 76, 60, 0.3);
      color: #ff7675;
    }
    .alert-success {
      background: rgba(46, 204, 113, 0.15);
      border: 1px solid rgba(46, 204, 113, 0.3);
      color: #55efc4;
    }
    .alert .close {
      position: absolute;
      top: 50%;
      right: 15px;
      transform: translateY(-50%);
      background: transparent;
      border: none;
      color: inherit;
      font-size: 20px;
      cursor: pointer;
      opacity: 0.7;
    }
    .alert .close:hover { opacity: 1; }
    
    .links-area {
      margin-top: 25px;
      display: flex;
      justify-content: space-between;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <div class="auth-container">
    <div class="text-center">
      <?php if ($this->session->flashdata('error_msg')) { ?>
        <div class="alert alert-danger">
          <i class="fas fa-exclamation-circle"></i>
          <div><?php echo $this->session->flashdata('error_msg'); ?></div>
          <button type="button" class="close" onclick="this.parentElement.style.display='none';">&times;</button>
        </div>
      <?php } ?>
      <?php if ($this->session->flashdata('success_msg')) { ?>
        <div class="alert alert-success">
          <i class="fas fa-check-circle"></i>
          <div><?php echo $this->session->flashdata('success_msg'); ?></div>
          <button type="button" class="close" onclick="this.parentElement.style.display='none';">&times;</button>
        </div>
      <?php } ?>
      
      <h1 class="h2">Counsellor Dashboard</h1>
      <p class="lead">Sign in to your account</p>
    </div>

    <div class="glass-card">
      <form method="post" action="<?= base_url('CounsellorLogin/signin'); ?>">
        
        <div class="form-group">
          <label>Username</label>
          <input class="form-control-lg" type="text" name="username" placeholder="Enter your username" required />
        </div>
        <div class="form-group">
          <label>Password</label>
          <input class="form-control-lg" type="password" name="password" placeholder="Enter your password" required />
        </div>
        <div class="view-password-wrapper">
          <button type="button" id="viewPassword"><i class="fas fa-eye"></i> Show Password</button>
        </div>
        <button type="submit" class="btn-primary">Sign In</button>
        <div class="links-area">
          <a href="<?php echo base_url(); ?>"><i class="fas fa-arrow-left"></i> Home</a>
          <a href="<?php echo base_url("CounsellorLogin/forgotPassword"); ?>">Forgot Password?</a>
        </div>
        
      </form>
    </div>
  </div>

  <script>
    const togglePassword = document.getElementById('viewPassword');
    if(togglePassword) {
      togglePassword.addEventListener('click', function() {
        // Find adjacent password fields
        const passwordFields = document.querySelectorAll('input[type="password"], input[type="text"][name="password"]');
        let type = 'password';
        
        passwordFields.forEach(field => {
            if(field.name === 'password') {
                type = field.type === 'password' ? 'text' : 'password';
            }
            field.type = type;
        });
        
        if (type === 'text') {
          this.innerHTML = '<i class="fas fa-eye-slash"></i> Hide Password';
        } else {
          this.innerHTML = '<i class="fas fa-eye"></i> Show Password';
        }
      });
    }
  </script>
</body>
</html>