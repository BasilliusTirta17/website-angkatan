<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bisnis Digital 2025 | Politeknik Negeri Lhokseumawe</title>
  <meta name="description" content="Website resmi Angkatan 2025 Program Studi Bisnis Digital Politeknik Negeri Lhokseumawe">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body { overflow: hidden; }
    .landing-page {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 2rem;
      position: relative;
      z-index: 1;
    }
    .landing-logo {
      width: 160px;
      height: 160px;
      border-radius: 24px;
      object-fit: contain;
      background: rgba(255,255,255,0.04);
      border: 1px solid rgba(255,255,255,0.08);
      padding: 1rem;
      margin-bottom: 2.5rem;
      animation: logoFloat 3s ease-in-out infinite;
    }
    .landing-logo-placeholder {
      width: 160px;
      height: 160px;
      border-radius: 24px;
      background: rgba(255,255,255,0.04);
      border: 1px solid rgba(255,255,255,0.08);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 4rem;
      font-weight: 900;
      color: rgba(255,255,255,0.3);
      margin-bottom: 2.5rem;
      animation: logoFloat 3s ease-in-out infinite;
    }
    @keyframes logoFloat {
      0%,100% { transform: translateY(0); }
      50%      { transform: translateY(-10px); }
    }
    .landing-prodi {
      font-size: clamp(1rem, 2.5vw, 1.1rem);
      font-weight: 600;
      letter-spacing: 0.3em;
      text-transform: uppercase;
      color: rgba(255,255,255,0.4);
      margin-bottom: 0.6rem;
    }
    .landing-title {
      font-size: clamp(2.5rem, 8vw, 5.5rem);
      font-weight: 900;
      letter-spacing: -0.03em;
      line-height: 1;
      color: #ffffff;
      margin-bottom: 0.6rem;
      animation: fadeSlideUp 0.8s ease forwards;
    }
    .landing-year {
      font-size: clamp(1.5rem, 5vw, 3rem);
      font-weight: 300;
      letter-spacing: 0.3em;
      color: rgba(255,255,255,0.35);
      margin-bottom: 2.5rem;
      animation: fadeSlideUp 0.8s ease 0.15s forwards;
      opacity: 0;
    }
    @keyframes fadeSlideUp {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    .landing-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.8rem;
      padding: 16px 48px;
      background: #ffffff;
      color: #0a0a0a;
      font-family: 'Inter', sans-serif;
      font-size: 1rem;
      font-weight: 700;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      border: none;
      border-radius: 50px;
      cursor: pointer;
      text-decoration: none;
      transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
      animation: fadeSlideUp 0.8s ease 0.3s forwards;
      opacity: 0;
      box-shadow: 0 0 40px rgba(255,255,255,0.15);
    }
    .landing-btn:hover {
      transform: scale(1.06);
      box-shadow: 0 0 60px rgba(255,255,255,0.3);
    }
    .landing-btn svg {
      transition: transform 0.3s ease;
    }
    .landing-btn:hover svg {
      transform: translateX(4px);
    }
    .landing-dots {
      position: absolute;
      bottom: 2.5rem;
      left: 50%;
      transform: translateX(-50%);
      display: flex;
      gap: 6px;
    }
    .landing-dot {
      width: 4px; height: 4px;
      border-radius: 50%;
      background: rgba(255,255,255,0.3);
    }
    .landing-dot.active { background: rgba(255,255,255,0.8); }
    .bg-landing {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      z-index: 0;
      overflow: hidden;
    }
    .bg-landing img {
      width: 70vmin;
      max-width: 600px;
      position: absolute;
      top: 50%; left: 50%;
      transform: translate(-50%, -50%);
      opacity: 0.04;
      filter: grayscale(1) blur(2px);
      pointer-events: none;
    }
    .bg-landing .no-bg {
      position: absolute;
      top: 50%; left: 50%;
      transform: translate(-50%, -50%);
      font-size: 40vw;
      font-weight: 900;
      color: rgba(255,255,255,0.025);
      letter-spacing: -0.05em;
      pointer-events: none;
      user-select: none;
    }
  </style>
</head>
<body>
<?php
$siteData = json_decode(file_get_contents(__DIR__ . '/data/site.json'), true);
$logoPath = ($siteData['logo'] && file_exists(__DIR__ . '/uploads/logo/' . $siteData['logo']))
    ? 'uploads/logo/' . $siteData['logo']
    : '';
?>

<div class="bg-landing">
  <?php if ($logoPath): ?>
    <img src="<?= htmlspecialchars($logoPath) ?>" alt="">
  <?php else: ?>
    <div class="no-bg">BD</div>
  <?php endif; ?>
</div>

<main class="landing-page">
  <?php if ($logoPath): ?>
    <img src="<?= htmlspecialchars($logoPath) ?>" alt="Logo Angkatan" class="landing-logo">
  <?php else: ?>
    <div class="landing-logo-placeholder">BD</div>
  <?php endif; ?>

  <p class="landing-prodi">Prodi</p>
  <h1 class="landing-title">Bisnis Digital</h1>
  <p class="landing-year">2025</p>

  <a href="dashboard.php" class="landing-btn">
    Visit
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
      <path d="M5 12h14M12 5l7 7-7 7"/>
    </svg>
  </a>

  <div class="landing-dots">
    <div class="landing-dot active"></div>
    <div class="landing-dot"></div>
    <div class="landing-dot"></div>
  </div>
</main>

<div id="toast-container"></div>
<script src="assets/js/main.js"></script>
</body>
</html>