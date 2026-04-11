<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tutelage CRM | Welcome</title>
  <!-- Modern Typography -->
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
  <!-- FontAwesome for Premium Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    :root {
      --primary: #6366f1;
      --primary-hover: #4f46e5;
      --bg-dark: #0f172a;
      --card-bg: rgba(30, 41, 59, 0.7);
      --card-border: rgba(255, 255, 255, 0.1);
      --text-main: #f8fafc;
      --text-muted: #94a3b8;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Outfit', sans-serif;
      background-color: var(--bg-dark);
      color: var(--text-main);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      overflow-x: hidden;
      position: relative;
    }

    /* Animated Ambient Background */
    body::before,
    body::after {
      content: '';
      position: absolute;
      width: 500px;
      height: 500px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, transparent 70%);
      z-index: -1;
      animation: pulse 10s infinite alternate;
    }

    body::before {
      top: -100px;
      left: -100px;
    }

    body::after {
      bottom: -100px;
      right: -100px;
      background: radial-gradient(circle, rgba(168, 85, 247, 0.15) 0%, transparent 70%);
      animation-delay: -5s;
    }

    @keyframes pulse {
      0% {
        transform: scale(1) translate(0, 0);
      }

      100% {
        transform: scale(1.2) translate(50px, 50px);
      }
    }

    .header {
      text-align: center;
      margin-bottom: 4rem;
      z-index: 10;
    }

    .logo {
      max-width: 220px;
      margin-bottom: 1.5rem;
      filter: drop-shadow(0 0 10px rgba(99, 102, 241, 0.3));
    }

    h1 {
      font-size: 2.5rem;
      font-weight: 700;
      background: linear-gradient(to right, #fff, #94a3b8);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      letter-spacing: -0.025em;
    }

    .subtitle {
      color: var(--text-muted);
      margin-top: 0.5rem;
      font-weight: 300;
    }

    .container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 2rem;
      width: 100%;
      max-width: 1200px;
      padding: 0 2rem;
      z-index: 10;
    }

    .card {
      background: var(--card-bg);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid var(--card-border);
      border-radius: 24px;
      padding: 2.5rem 2rem;
      text-align: center;
      cursor: pointer;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-decoration: none;
      color: inherit;
    }

    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), transparent);
      opacity: 0;
      transition: opacity 0.4s ease;
    }

    .card:hover {
      transform: translateY(-10px);
      border-color: rgba(99, 102, 241, 0.4);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4),
        0 0 20px rgba(99, 102, 241, 0.1);
    }

    .card:hover::before {
      opacity: 1;
    }

    .icon-box {
      width: 80px;
      height: 80px;
      background: rgba(99, 102, 241, 0.1);
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1.5rem;
      font-size: 2rem;
      color: var(--primary);
      transition: all 0.4s ease;
      border: 1px solid rgba(99, 102, 241, 0.2);
    }

    .card:hover .icon-box {
      background: var(--primary);
      color: white;
      transform: scale(1.1) rotate(5deg);
      box-shadow: 0 0 20px rgba(99, 102, 241, 0.4);
    }

    .card h3 {
      font-size: 1.5rem;
      font-weight: 600;
      margin-bottom: 0.75rem;
    }

    .card p {
      color: var(--text-muted);
      font-size: 0.95rem;
      line-height: 1.5;
    }

    .card .btn-arrow {
      margin-top: 1.5rem;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.05);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
      opacity: 0;
      transform: translateY(10px);
    }

    .card:hover .btn-arrow {
      opacity: 1;
      transform: translateY(0);
      background: var(--primary);
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
      h1 {
        font-size: 2rem;
      }

      .container {
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      }

      .header {
        margin-bottom: 2rem;
        padding: 2rem;
      }

      body {
        padding: 2rem 0;
        justify-content: flex-start;
      }
    }

    footer {
      margin-top: 4rem;
      color: var(--text-muted);
      font-size: 0.85rem;
      z-index: 10;
    }
  </style>
</head>

<body>

  <div class="header">
    <br>
    <img src="https://tutelagestudy6aprilaman.b-cdn.net/storage/front//img/logo_light.png" alt="Tutelage Logo"
      class="logo">
    <h1>Welcome to Tutelage CRM</h1>
    <p class="subtitle">Please select your portal to continue</p>
  </div>

  <div class="container">
    <!-- Admin Card -->
    <a href="<?php echo base_url('admin-login') ?>" class="card">
      <div class="icon-box">
        <i class="fas fa-user-shield"></i>
      </div>
      <h3>Administrator</h3>
      <p>Full system access and management tools for administrators.</p>
      <div class="btn-arrow">
        <i class="fas fa-arrow-right"></i>
      </div>
    </a>

    <!-- Counsellor Card -->
    <a href="<?php echo base_url('counsellor-login') ?>" class="card">
      <div class="icon-box">
        <i class="fas fa-user-graduate"></i>
      </div>
      <h3>Counsellor</h3>
      <p>Manage student leads, follow-ups, and academic consultations.</p>
      <div class="btn-arrow">
        <i class="fas fa-arrow-right"></i>
      </div>
    </a>

    <!-- Franchise Card -->
    <a href="<?php echo base_url('franchise-login') ?>" class="card">
      <div class="icon-box">
        <i class="fas fa-handshake"></i>
      </div>
      <h3>Franchise</h3>
      <p>Partner portal for franchise management and lead tracking.</p>
      <div class="btn-arrow">
        <i class="fas fa-arrow-right"></i>
      </div>
    </a>
  </div>

  <footer>
    &copy; <?php echo date('Y'); ?> Tutelage Study. All rights reserved.
  </footer>

</body>

</html>