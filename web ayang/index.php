<?php
session_start();
$is_logged_in = isset($_SESSION['nama']);
$user_nama    = $_SESSION['nama'] ?? '';
$user_role    = $_SESSION['role'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Nemora Atelier</title>
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  
  <style>
    :root {
      --bg-cream: #fff8f6;
      --bg-blush: #fff1ed;
      --bg-card-soft: #faebe6;
      --bg-sage: rgba(215, 228, 200, 0.3);
      --brand: #844f5a;
      --brand-hover: #6e3f49;
      --olive: #56624c;
      --olive-text: #5a6650;
      --text-main: #514345;
      --text-dark: #211a18;
      --border-brand: rgba(132, 79, 90, 0.12);
      --border-olive: rgba(86, 98, 76, 0.22);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      background-color: var(--bg-cream);
      font-family: 'Plus Jakarta Sans', sans-serif;
      color: var(--text-main);
      line-height: 1.5;
    }

    a {
      text-decoration: none;
      color: inherit;
    }

    button, input, select {
      font-family: inherit;
    }

    /* Navbar */
    .navbar {
      position: sticky;
      top: 0;
      z-index: 50;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 16px 32px;
      background-color: rgba(255, 248, 246, 0.85);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--border-brand);
    }

    .nav-spacer {
      width: 80px;
    }

    .brand-title {
      font-family: 'Playfair Display', serif;
      font-style: italic;
      font-size: 24px;
      color: var(--brand);
      font-weight: 400;
    }

    .nav-actions {
      display: flex;
      align-items: center;
      gap: 12px;
      min-width: 80px;
      justify-content: flex-end;
    }

    .nav-link {
      font-size: 14px;
      font-weight: 500;
      transition: color 0.2s ease;
    }

    .nav-link:hover {
      color: var(--brand);
    }

    .nav-badge-link {
      font-size: 12px;
      font-weight: 600;
      color: var(--brand);
      text-decoration: underline;
      text-underline-offset: 4px;
    }

    .nav-greeting {
      font-size: 12px;
      color: rgba(81, 67, 69, 0.8);
    }

    /* Hero Section */
    .hero {
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 64px 16px 48px;
      max-width: 896px;
      margin: 0 auto;
      text-align: center;
      gap: 24px;
    }

    .eyebrow {
      font-size: 12px;
      letter-spacing: 0.2em;
      color: var(--brand);
      opacity: 0.85;
      text-transform: uppercase;
      font-weight: 600;
    }

    .hero-heading {
      font-family: 'Playfair Display', serif;
      font-size: 28px;
      color: var(--brand);
      font-weight: 500;
    }

    .hero-heading span {
      font-style: italic;
    }

    .search-box {
      display: flex;
      align-items: center;
      width: 100%;
      max-width: 576px;
      background-color: var(--bg-blush);
      border-radius: 9999px;
      padding: 8px;
      border: 1px solid var(--border-brand);
      box-shadow: 0 2px 10px rgba(132, 79, 90, 0.04);
    }

    .search-input {
      flex: 1;
      background: transparent;
      border: none;
      padding: 6px 16px;
      font-size: 14px;
      outline: none;
      color: var(--text-main);
    }

    .search-input::placeholder {
      color: #9ca3af;
    }

    .search-btn {
      background-color: var(--brand);
      color: #ffffff;
      border: none;
      padding: 10px 24px;
      border-radius: 9999px;
      font-size: 14px;
      font-weight: 500;
      cursor: pointer;
      transition: background-color 0.2s ease;
    }

    .search-btn:hover {
      background-color: var(--brand-hover);
    }

    /* Category Filters */
    .filter-bar {
      display: flex;
      align-items: center;
      gap: 8px;
      overflow-x: auto;
      width: 100%;
      justify-content: center;
      padding: 8px 0;
    }

    .filter-btn {
      padding: 8px 20px;
      border-radius: 9999px;
      font-size: 14px;
      border: 1px solid var(--border-olive);
      color: var(--olive);
      background-color: transparent;
      flex-shrink: 0;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .filter-btn:hover {
      background-color: #ffffff;
    }

    .filter-btn.active {
      background-color: var(--brand);
      color: #ffffff;
      border-color: var(--brand);
    }

    /* Container */
    .container {
      max-width: 1152px;
      margin: 0 auto;
      padding: 48px 24px;
    }

    .section-header {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      margin-bottom: 24px;
      gap: 16px;
    }

    .section-title {
      font-family: 'Playfair Display', serif;
      font-size: 22px;
      color: var(--brand);
      font-weight: 500;
    }

    .section-sub {
      font-size: 14px;
      color: rgba(81, 67, 69, 0.8);
    }

    .editorial-link {
      font-style: italic;
      font-size: 14px;
      color: var(--brand);
      text-decoration: underline;
      text-underline-offset: 4px;
    }

    /* Seasonal Inspo Grid */
    .inspo-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
      height: 450px;
    }

    .inspo-card {
      position: relative;
      border-radius: 16px;
      overflow: hidden;
      min-height: 350px;
    }

    .inspo-card img,
    .inspo-subcard img {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .overlay-maroon {
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(132, 79, 90, 0.7), transparent);
    }

    .overlay-pink {
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(255, 182, 193, 0.7), transparent);
    }

    .inspo-caption {
      position: absolute;
      bottom: 24px;
      left: 24px;
      color: #ffffff;
    }

    .inspo-caption span {
      display: block;
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.2em;
      opacity: 0.85;
      margin-bottom: 4px;
    }

    .inspo-caption h4 {
      font-family: 'Playfair Display', serif;
      font-size: 18px;
      font-weight: 500;
    }

    .inspo-stack {
      display: flex;
      flex-direction: column;
      gap: 24px;
      height: 100%;
    }

    .inspo-subcard {
      position: relative;
      flex: 1;
      border-radius: 16px;
      overflow: hidden;
      min-height: 200px;
    }

    .tint-maroon {
      position: absolute;
      inset: 0;
      background-color: rgba(132, 79, 90, 0.2);
    }

    .tint-olive {
      position: absolute;
      inset: 0;
      background-color: rgba(86, 98, 76, 0.2);
    }

    .center-overlay {
      position: absolute;
      inset: 0;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .pill-shortcut {
      padding: 8px 24px;
      border-radius: 9999px;
      background-color: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(8px);
      border: none;
      font-size: 14px;
      cursor: pointer;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
      transition: background-color 0.2s ease;
    }

    .pill-shortcut:hover {
      background-color: #ffffff;
    }

    /* Rental Collection Grid */
    .product-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 24px;
    }

    .product-item {
      display: flex;
      flex-direction: column;
      gap: 12px;
      cursor: pointer;
      animation: fadeIn 0.3s ease-in-out;
    }

    .product-item.hidden-item {
      display: none;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(6px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .product-thumb {
      position: relative;
      aspect-ratio: 3 / 4;
      background-color: var(--bg-card-soft);
      border-radius: 16px;
      overflow: hidden;
    }

    .product-thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s ease;
    }

    .product-item:hover .product-thumb img {
      transform: scale(1.05);
    }

    .badge-new {
      position: absolute;
      top: 12px;
      left: 12px;
      background-color: var(--olive);
      color: #ffffff;
      font-size: 10px;
      padding: 4px 10px;
      border-radius: 9999px;
      font-weight: 500;
      letter-spacing: 0.05em;
    }

    .wishlist-btn {
      position: absolute;
      top: 12px;
      right: 12px;
      width: 32px;
      height: 32px;
      border: none;
      background-color: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(8px);
      border-radius: 50%;
      color: #9ca3af;
      cursor: pointer;
      display: grid;
      place-items: center;
      font-size: 14px;
      transition: color 0.2s ease;
    }

    .wishlist-btn:hover,
    .wishlist-btn.liked {
      color: #ef4444;
    }

    .product-info {
      text-align: center;
    }

    .product-title {
      font-size: 14px;
      font-weight: 500;
      color: #111827;
    }

    .product-price {
      font-size: 14px;
      color: var(--brand);
      font-family: 'Playfair Display', serif;
      margin-top: 2px;
    }

    .product-price span {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-style: italic;
      font-size: 12px;
      color: #6b7280;
    }

    .no-products {
      text-align: center;
      padding: 48px 0;
      font-family: 'Playfair Display', serif;
      font-size: 18px;
      color: var(--brand);
    }

    .hidden {
      display: none !important;
    }

    /* Atelier Information */
    .atelier-section {
      max-width: 1280px;
      margin: 0 auto;
      padding: 64px 24px;
      display: flex;
      flex-direction: column;
      gap: 56px;
    }

    .center-header {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 12px;
      text-align: center;
    }

    .center-header span {
      font-size: 13px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.14em;
      color: var(--olive);
    }

    .center-header h2 {
      font-family: 'Playfair Display', serif;
      font-size: 40px;
      font-weight: 700;
      font-style: italic;
      color: var(--brand);
    }

    .divider-line {
      height: 1px;
      width: 64px;
      background-color: rgba(132, 79, 90, 0.3);
    }

    .two-col-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 32px;
    }

    .card-blush {
      background-color: var(--bg-blush);
      border-radius: 24px;
      padding: 40px;
      border: 1px solid rgba(86, 98, 76, 0.12);
      display: flex;
      flex-direction: column;
      gap: 28px;
    }

    .card-blush h3 {
      font-family: 'Playfair Display', serif;
      font-size: 28px;
      color: var(--brand);
    }

    .step-item {
      display: flex;
      gap: 20px;
    }

    .step-circle {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      display: grid;
      place-items: center;
      font-family: 'Playfair Display', serif;
      flex-shrink: 0;
      background-color: rgba(132, 79, 90, 0.18);
      color: var(--brand);
      font-weight: 600;
    }

    .step-circle.primary {
      background-color: var(--brand);
      color: #ffffff;
    }

    .step-item h4 {
      font-family: 'Playfair Display', serif;
      font-size: 19px;
      color: var(--text-dark);
      font-weight: 500;
    }

    .step-item p {
      font-size: 14px;
      margin-top: 4px;
    }

    .right-col-stack {
      display: flex;
      flex-direction: column;
      gap: 24px;
    }

    .card-sage {
      background-color: var(--bg-sage);
      border-radius: 24px;
      padding: 32px;
      border: 1px solid rgba(86, 98, 76, 0.12);
      display: flex;
      flex-direction: column;
      gap: 18px;
    }

    .card-sage h3 {
      font-family: 'Playfair Display', serif;
      font-size: 24px;
      color: var(--olive);
      font-weight: 500;
    }

    .terms-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 14px;
      font-size: 14px;
      color: var(--olive-text);
    }

    .terms-list li {
      display: flex;
      align-items: flex-start;
      gap: 12px;
    }

    .dot-olive {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background-color: var(--olive);
      margin-top: 7px;
      flex-shrink: 0;
    }

    .banner-card {
      position: relative;
      height: 192px;
      border-radius: 24px;
      overflow: hidden;
      background-color: #eedfdb;
      padding: 24px;
      display: flex;
      align-items: flex-end;
    }

    .banner-card img {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0.4;
      mix-blend-mode: multiply;
    }

    .banner-pill {
      position: relative;
      z-index: 2;
      border-radius: 9999px;
      background-color: rgba(255, 248, 246, 0.85);
      padding: 8px 16px;
      font-family: 'Playfair Display', serif;
      font-size: 14px;
      color: var(--brand);
    }

    /* Panduan Lengkap */
    .guide-card {
      background-color: #ffffff;
      border-radius: 24px;
      padding: 48px;
      box-shadow: 0 12px 32px rgba(132, 79, 90, 0.06);
    }

    .guide-header {
      text-align: center;
      max-width: 640px;
      margin: 0 auto 40px;
    }

    .guide-header h3 {
      font-family: 'Playfair Display', serif;
      font-size: 28px;
      color: var(--brand);
    }

    .guide-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 32px;
    }

    .guide-grid h4 {
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: var(--brand);
    }

    .guide-grid p {
      font-size: 14px;
      margin-top: 8px;
      line-height: 1.65;
    }

    .quote-text {
      text-align: center;
      font-family: 'Playfair Display', serif;
      font-style: italic;
      font-size: 16px;
    }

    /* Visit Our Atelier & Reservation Form */
    .visit-grid {
      display: grid;
      grid-template-columns: 7fr 5fr;
      gap: 32px;
      align-items: start;
    }

    .map-frame {
      position: relative;
      height: 280px;
      width: 100%;
      border-radius: 24px;
      overflow: hidden;
      border: 1px solid var(--border-brand);
      background-color: #e5e7eb;
    }

    .map-overlay-card {
      position: absolute;
      bottom: 16px;
      left: 16px;
      max-width: 280px;
      background-color: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(8px);
      padding: 16px;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
      border: 1px solid var(--border-brand);
      pointer-events: none;
    }

    .map-overlay-card span {
      font-size: 10px;
      text-transform: uppercase;
      letter-spacing: 0.16em;
      font-weight: 600;
      color: var(--brand);
      display: block;
      margin-bottom: 4px;
    }

    .map-overlay-card p {
      font-size: 12px;
      line-height: 1.5;
    }

    .info-mini-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
      margin-top: 24px;
    }

    .info-mini-card {
      background-color: var(--bg-blush);
      padding: 24px;
      border-radius: 24px;
      border: 1px solid var(--border-brand);
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .icon-circle {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      background-color: #ffffff;
      display: grid;
      place-items: center;
      font-size: 14px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .info-mini-card h4 {
      font-family: 'Playfair Display', serif;
      font-style: italic;
      font-size: 18px;
      color: var(--brand);
    }

    .info-mini-card p {
      font-size: 12px;
      margin-top: 6px;
      line-height: 1.6;
    }

    .reserve-card {
      background-color: #ffffff;
      padding: 32px;
      border-radius: 24px;
      box-shadow: 0 12px 32px rgba(132, 79, 90, 0.06);
      border: 1px solid var(--border-brand);
      display: flex;
      flex-direction: column;
      gap: 24px;
      position: relative;
    }

    .floral-mark {
      position: absolute;
      top: 24px;
      right: 24px;
      opacity: 0.25;
      font-size: 22px;
    }

    .reserve-card h3 {
      font-family: 'Playfair Display', serif;
      font-style: italic;
      font-size: 24px;
      color: var(--brand);
    }

    .reserve-form {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .form-field {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .form-field label {
      font-size: 11px;
      font-weight: 600;
      color: rgba(132, 79, 90, 0.9);
      text-transform: uppercase;
      letter-spacing: 0.06em;
    }

    .form-control {
      background-color: var(--bg-cream);
      padding: 12px 16px;
      border-radius: 12px;
      font-size: 12px;
      border: 1px solid rgba(132, 79, 90, 0.16);
      outline: none;
      color: var(--text-main);
      transition: border-color 0.2s ease;
    }

    .form-control:focus {
      border-color: var(--brand);
    }

    .reserve-submit {
      width: 100%;
      background-color: var(--brand);
      color: #ffffff;
      border: none;
      padding: 14px;
      border-radius: 9999px;
      font-size: 12px;
      font-weight: 500;
      cursor: pointer;
      margin-top: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: background-color 0.2s ease;
    }

    .reserve-submit:hover {
      background-color: var(--brand-hover);
    }

    /* Floating WhatsApp Button */
    .wa-float {
      position: fixed;
      bottom: 32px;
      right: 32px;
      z-index: 50;
      display: flex;
      align-items: center;
    }

    .wa-tooltip {
      margin-right: 12px;
      background-color: #ffffff;
      color: var(--brand);
      padding: 6px 12px;
      border-radius: 8px;
      font-size: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.2s ease;
    }

    .wa-float:hover .wa-tooltip {
      opacity: 1;
    }

    .wa-circle {
      width: 56px;
      height: 56px;
      border-radius: 50%;
      background-color: var(--brand);
      color: #ffffff;
      display: grid;
      place-items: center;
      box-shadow: 0 8px 20px rgba(132, 79, 90, 0.3);
      transition: transform 0.2s ease;
    }

    .wa-float:hover .wa-circle {
      transform: scale(1.08);
    }

    /* Modal Quick View */
    .modal-overlay {
      position: fixed;
      inset: 0;
      background-color: rgba(0, 0, 0, 0.5);
      z-index: 60;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 16px;
      backdrop-filter: blur(4px);
    }

    .modal-card {
      background-color: #ffffff;
      border-radius: 24px;
      max-width: 420px;
      width: 100%;
      padding: 28px;
      display: flex;
      flex-direction: column;
      gap: 14px;
      position: relative;
    }

    .modal-close {
      position: absolute;
      top: 16px;
      right: 18px;
      background: none;
      border: none;
      font-size: 22px;
      color: #9ca3af;
      cursor: pointer;
    }

    .modal-close:hover {
      color: #1f2937;
    }

    .modal-wa-btn {
      width: 100%;
      background-color: var(--brand);
      color: #ffffff;
      text-align: center;
      padding: 12px;
      border-radius: 9999px;
      font-size: 14px;
      font-weight: 500;
      margin-top: 8px;
    }

    .modal-wa-btn:hover {
      background-color: var(--brand-hover);
    }

    /* Responsive */
    @media (max-width: 1024px) {
      .product-grid {
        grid-template-columns: repeat(2, 1fr);
      }
      .visit-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 768px) {
      .navbar {
        padding: 14px 18px;
      }
      .nav-spacer {
        display: none;
      }
      .filter-bar {
        justify-content: flex-start;
      }
      .inspo-grid {
        grid-template-columns: 1fr;
        height: auto;
      }
      .two-col-grid,
      .guide-grid,
      .info-mini-grid {
        grid-template-columns: 1fr;
      }
      .card-blush,
      .guide-card {
        padding: 24px;
      }
    }

    @media (max-width: 520px) {
      .product-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar">
    <div class="nav-spacer"></div>
    <h1 class="brand-title">Nemora Atelier</h1>
    <div class="nav-actions">
      <?php if ($is_logged_in): ?>
        <?php if ($user_role === 'admin'): ?>
          <a href="admin-dashboard.php" class="nav-badge-link">Dashboard</a>
        <?php endif; ?>
        <span class="nav-greeting">Hi, <?= htmlspecialchars($user_nama) ?></span>
        <a href="logout.php" class="nav-link">Logout</a>
      <?php else: ?>
        <a href="login.html" class="nav-link">Login</a>
      <?php endif; ?>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <span class="eyebrow">The Art of Picnic Dressing</span>
    
    <h2 class="hero-heading">
      Curated elegance for your most <span>ethereal</span> moments.
    </h2>

    <!-- Search Bar -->
    <div class="search-box">
      <input 
        id="search-input"
        type="text" 
        placeholder="Search for your dream dress..." 
        class="search-input"
      />
      <button id="search-btn" type="button" class="search-btn">Discover</button>
    </div>

    <!-- Category Filters -->
    <div class="filter-bar">
      <button type="button" class="filter-btn active" data-category="all">All</button>
      <button type="button" class="filter-btn" data-category="mini-dress">Mini Dress</button>
      <button type="button" class="filter-btn" data-category="long-dress">Long Dress</button>
      <button type="button" class="filter-btn" data-category="tops">Tops</button>
      <button type="button" class="filter-btn" data-category="skirt-skort">Skirt &amp; Skort</button>
    </div>
  </section>

  <!-- Section Seasonal Inspo -->
  <section class="container">
    <div class="section-header">
      <div>
        <h3 class="section-title">Seasonal Inspo</h3>
        <p class="section-sub" style="font-style: italic;">Find your vibe for the weekend</p>
      </div>
      <a href="#collection" class="editorial-link">View Editorial</a>
    </div>

    <div class="inspo-grid">
      <!-- Card 1 -->
      <div class="inspo-card">
        <img src="WhatsApp Image 2026-08-23 at 22.18.47.jpeg" alt="Aku ganteng" />
        <div class="overlay-maroon"></div>
        <div class="inspo-caption">
          <span>Vibe Check</span>
          <h4>Aku ganteng</h4>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="inspo-card">
        <img src="WhatsApp Image 2026-08-23 at 22.18.46.jpeg" alt="kamu cantik" />
        <div class="overlay-pink"></div>
        <div class="inspo-caption">
          <span>Vibe Check</span>
          <h4>kamu cantik</h4>
        </div>
      </div>

      <!-- Card 3 & 4 Tumpuk Vertikal -->
      <div class="inspo-stack">
        <div class="inspo-subcard">
          <img src="WhatsApp Image 2026-08-23 at 22.14.24.jpeg" alt="Accessories" />
          <div class="tint-maroon"></div>
          <div class="center-overlay">
            <button type="button" onclick="triggerFilter('long-dress')" class="pill-shortcut" style="color: var(--brand);">
              Dress
            </button>
          </div>
        </div>

        <div class="inspo-subcard">
          <img src="WhatsApp Image 2026-08-23 at 22.18.22.jpeg" alt="Essentials" />
          <div class="tint-olive"></div>
          <div class="center-overlay">
            <button type="button" onclick="triggerFilter('mini-dress')" class="pill-shortcut" style="color: var(--olive);">
              Mini Dress
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Section Rental Collection -->
  <section id="collection" class="container">
    <div class="section-header">
      <div>
        <h3 class="section-title">The Rental Collection</h3>
        <p class="section-sub">Sustainable luxury for your next event.</p>
      </div>
    </div>

    <div id="no-products" class="no-products hidden">
      Tidak ada produk yang sesuai dengan pencarian Anda.
    </div>

    <div id="product-grid" class="product-grid">
      <!-- Card 1 -->
      <div class="product-item" data-category="mini-dress" data-name="Peony Bloom Slip" data-price="Rp 10.000 / days">
        <div class="product-thumb">
          <img src="https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=600&q=80" alt="Peony Bloom Slip" />
          <span class="badge-new">NEW</span>
          <button type="button" class="wishlist-btn">♥</button>
        </div>
        <div class="product-info">
          <h4 class="product-title">Peony Bloom Slip</h4>
          <p class="product-price">Rp 10.000 <span>/ days</span></p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="product-item" data-category="long-dress" data-name="Meadow Sage Long Dress" data-price="Rp 15.000 / days">
        <div class="product-thumb">
          <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=600&q=80" alt="Meadow Sage Long Dress" />
          <button type="button" class="wishlist-btn">♥</button>
        </div>
        <div class="product-info">
          <h4 class="product-title">Meadow Sage Long Dress</h4>
          <p class="product-price">Rp 15.000 <span>/ days</span></p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="product-item" data-category="tops" data-name="Lace Blouse Soft" data-price="Rp 12.000 / days">
        <div class="product-thumb">
          <img src="https://images.unsplash.com/photo-1564257631407-4deb1f99d992?auto=format&fit=crop&w=600&q=80" alt="Lace Blouse Soft" />
          <button type="button" class="wishlist-btn">♥</button>
        </div>
        <div class="product-info">
          <h4 class="product-title">Lace Blouse Soft</h4>
          <p class="product-price">Rp 12.000 <span>/ days</span></p>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="product-item" data-category="skirt-skort" data-name="Ethereal Pleated Skirt" data-price="Rp 18.000 / days">
        <div class="product-thumb">
          <img src="https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?auto=format&fit=crop&w=600&q=80" alt="Ethereal Pleated Skirt" />
          <button type="button" class="wishlist-btn">♥</button>
        </div>
        <div class="product-info">
          <h4 class="product-title">Ethereal Pleated Skirt</h4>
          <p class="product-price">Rp 18.000 <span>/ days</span></p>
        </div>
      </div>

      <!-- Card 5 -->
      <div class="product-item" data-category="mini-dress" data-name="Floral Vintage Mini" data-price="Rp 14.000 / days">
        <div class="product-thumb">
          <img src="https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=600&q=80" alt="Floral Vintage Mini" />
          <button type="button" class="wishlist-btn">♥</button>
        </div>
        <div class="product-info">
          <h4 class="product-title">Floral Vintage Mini</h4>
          <p class="product-price">Rp 14.000 <span>/ days</span></p>
        </div>
      </div>

      <!-- Card 6 -->
      <div class="product-item" data-category="long-dress" data-name="Silk Rose Gown" data-price="Rp 25.000 / days">
        <div class="product-thumb">
          <img src="https://images.unsplash.com/photo-1566174053879-31528523f8ae?auto=format&fit=crop&w=600&q=80" alt="Silk Rose Gown" />
          <button type="button" class="wishlist-btn">♥</button>
        </div>
        <div class="product-info">
          <h4 class="product-title">Silk Rose Gown</h4>
          <p class="product-price">Rp 25.000 <span>/ days</span></p>
        </div>
      </div>
    </div>
  </section>

  <!-- Section Atelier Information -->
  <section class="atelier-section">
    <div class="center-header">
      <span>Our Boutique</span>
      <h2>Atelier Information</h2>
      <div class="divider-line"></div>
    </div>

    <div class="two-col-grid">
      <!-- Cara Pemesanan -->
      <div class="card-blush">
        <h3>Cara Pemesanan</h3>

        <div class="step-item">
          <div class="step-circle primary">1</div>
          <div>
            <h4>Pilih Koleksi</h4>
            <p>Jelajahi galeri gaun kami dan temukan busana yang sempurna untuk momen istimewa Anda.</p>
          </div>
        </div>

        <div class="step-item">
          <div class="step-circle">2</div>
          <div>
            <h4>Cek Ketersediaan</h4>
            <p>Hubungi admin melalui WhatsApp untuk memastikan tanggal penyewaan masih tersedia.</p>
          </div>
        </div>

        <div class="step-item">
          <div class="step-circle">3</div>
          <div>
            <h4>Lengkapi Administrasi</h4>
            <p>Lakukan pembayaran DP dan lengkapi formulir penyewaan dengan data diri yang valid.</p>
          </div>
        </div>
      </div>

      <!-- Syarat & Banner -->
      <div class="right-col-stack">
        <div class="card-sage">
          <h3>Syarat &amp; Ketentuan</h3>
          <ul class="terms-list">
            <li>
              <span class="dot-olive"></span>
              <span>Periode sewa standar adalah 3 hari (Ambil - Pakai - Kembali).</span>
            </li>
            <li>
              <span class="dot-olive"></span>
              <span>Penyewa wajib menjaminkan kartu identitas asli (KTP/Passport).</span>
            </li>
            <li>
              <span class="dot-olive"></span>
              <span>Keterlambatan pengembalian dikenakan denda per hari.</span>
            </li>
          </ul>
          <a href="#visit-atelier" class="editorial-link" style="width: fit-content; margin-top: 6px;">Baca Selengkapnya</a>
        </div>

        <div class="banner-card">
          <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&q=80" alt="Boutique" />
          <span class="banner-pill">Boutique Etiquette</span>
        </div>
      </div>
    </div>

    <!-- Panduan Lengkap -->
    <div class="guide-card">
      <div class="guide-header">
        <h3>Panduan Lengkap Penyewaan</h3>
        <p class="section-sub" style="margin-top: 8px;">Semua hal yang perlu Anda ketahui untuk pengalaman sewa yang menyenangkan.</p>
      </div>

      <div class="guide-grid">
        <div>
          <h4>Kebersihan &amp; Perawatan</h4>
          <p>Biaya sewa sudah termasuk jasa laundry profesional. Kami mohon agar gaun tidak dicuci secara mandiri.</p>
        </div>
        <div>
          <h4>Pembatalan &amp; Jadwal Ulang</h4>
          <p>DP tidak dapat dikembalikan jika terjadi pembatalan sepihak. Reschedule diperbolehkan maksimal 1 kali.</p>
        </div>
        <div>
          <h4>Pengiriman &amp; Pengembalian</h4>
          <p>Pengiriman dapat dilakukan melalui ojek online (instant/sameday) atau kurir ekspedisi. Biaya ditanggung penyewa.</p>
        </div>
        <div>
          <h4>Deposit Jaminan</h4>
          <p>Beberapa koleksi memerlukan deposit uang tunai sebagai jaminan tambahan yang akan dikembalikan setelah sewa selesai.</p>
        </div>
      </div>
    </div>

    <p class="quote-text">Crafting memories, one dress at a time.</p>
  </section>

  <!-- Section Visit Our Atelier -->
  <section id="visit-atelier" class="container" style="padding-bottom: 80px;">
    <div class="center-header" style="margin-bottom: 48px;">
      <h2 style="font-size: 34px; font-weight: 500;">Visit Our Atelier</h2>
      <p class="section-sub" style="max-width: 540px;">
        Step into a world of romantic silhouettes and ethereal fabrics. Experience the textures of our curation in person.
      </p>
    </div>

    <div class="visit-grid">
      <!-- Kiri: Map + Info -->
      <div>
        <div class="map-frame">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d495.0265128307405!2d108.4845616144936!3d-6.984276995943!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f142fa3c63007%3A0x98f37c7e91c08f38!2sJl.%20Jend.%20Sudirman%20No.100%2C%20Awirarangan%2C%20Kec.%20Kuningan%2C%20Kabupaten%20Kuningan%2C%20Jawa%20Barat%2045511!5e0!3m2!1sid!2sid!4v1793865099893!5m2!1sid!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>

          <div class="map-overlay-card">
            <span>📍 Atelier Location</span>
            <p>
              Jl. Jend. Sudirman No.100,<br/>
              Awirarangan, Kec. Kuningan,<br/>
              Kabupaten Kuningan, Jawa Barat 45511
            </p>
          </div>
        </div>

        <div class="info-mini-grid">
          <div class="info-mini-card">
            <div class="icon-circle">🕒</div>
            <div>
              <h4>Studio Hours</h4>
              <p>
                <strong>Mon – Fri:</strong> 10:00 - 18:00<br/>
                <strong>Sat – Sun:</strong> By Appointment Only
              </p>
            </div>
          </div>

          <div class="info-mini-card">
            <div class="icon-circle">💬</div>
            <div>
              <h4>Direct Contact</h4>
              <p>
                <strong>Instagram:</strong> @nemora.atelier<br/>
                <strong>WhatsApp:</strong> 62 819-3785-7998
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Kanan: Form Reserve -->
      <div class="reserve-card">
        <div class="floral-mark">🌸</div>

        <div>
          <h3>Reserve a Piece</h3>
          <p class="section-sub" style="font-size: 12px; margin-top: 4px;">
            Send your inquiry and we'll save it to the system.
          </p>
        </div>

        <form id="reserve-form" action="proses_reservasi.php" method="POST" class="reserve-form">
          <div class="form-field">
            <label>Full Name</label>
            <input type="text" id="reserve-name" name="nama" placeholder="Your Name" required class="form-control" />
          </div>

          <div class="form-field">
            <label>Rental Date</label>
            <input type="date" id="reserve-date" name="tanggal_sewa" required class="form-control" />
          </div>

          <div class="form-field">
            <label>Item Name</label>
            <select id="reserve-item" name="item_name" required class="form-control">
              <option value="">Select a Collection Piece</option>
              <option value="Peony Bloom Slip">Peony Bloom Slip</option>
              <option value="Meadow Sage Long Dress">Meadow Sage Long Dress</option>
              <option value="Lace Blouse Soft">Lace Blouse Soft</option>
              <option value="Ethereal Pleated Skirt">Ethereal Pleated Skirt</option>
              <option value="Floral Vintage Mini">Floral Vintage Mini</option>
              <option value="Silk Rose Gown">Silk Rose Gown</option>
            </select>
          </div>

          <div class="form-field">
            <label>Instagram Username</label>
            <input type="text" id="reserve-ig" name="instagram" placeholder="@yourhandle" required class="form-control" />
          </div>

          <button type="submit" class="reserve-submit">
            <span>Simpan Reservasi</span>
            <span>&gt;</span>
          </button>
        </form>
      </div>
    </div>
  </section>

  <!-- Floating WA Button -->
  <a 
    href="https://wa.me/+6281937857998?text=Halo%20Admin,%20saya%20ingin%20bertanya%20tentang%20koleksi%20sewa" 
    target="_blank" 
    class="wa-float"
  >
    <span class="wa-tooltip">Tanya Admin</span>
    <div class="wa-circle">
      <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12c0 1.82.49 3.53 1.35 5L2 22l5.1-1.31A9.93 9.93 0 0012 22c5.52 0 10-4.48 10-10S17.52 2 12 2z"/></svg>
    </div>
  </a>

  <!-- Modal Quick View Detail Produk -->
  <div id="product-modal" class="modal-overlay hidden">
    <div class="modal-card">
      <button id="close-modal" type="button" class="modal-close">&times;</button>
      <h3 id="modal-title" class="section-title" style="font-size: 24px;">Nama Produk</h3>
      <p id="modal-price" style="font-size: 14px; font-weight: 500;">Harga</p>
      <p style="font-size: 12px; color: #6b7280; line-height: 1.6;">
        Gaun kurasi eksklusif untuk momen piknik dan acara kasual elegan Anda. Termasuk jasa dry cleaning profesional.
      </p>
      <a id="modal-wa-btn" href="#" target="_blank" class="modal-wa-btn">
        Sewa via WhatsApp
      </a>
    </div>
  </div>

  <!-- JavaScript Filter, Search, Wishlist, Modal -->
  <script>
    function triggerFilter(targetCategory) {
      const filterButtons = document.querySelectorAll('.filter-btn');
      filterButtons.forEach(btn => {
        if (btn.getAttribute('data-category') === targetCategory) {
          btn.click();
        }
      });

      const collectionSection = document.getElementById('product-grid');
      if (collectionSection) {
        collectionSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      const filterButtons = document.querySelectorAll('.filter-btn');
      const productItems = document.querySelectorAll('.product-item');
      const searchInput = document.getElementById('search-input');
      const searchBtn = document.getElementById('search-btn');
      const noProducts = document.getElementById('no-products');

      let currentCategory = 'all';

      function applyFilter() {
        const query = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;

        productItems.forEach(item => {
          const category = item.getAttribute('data-category');
          const title = item.querySelector('.product-title').textContent.toLowerCase();

          const matchCategory = (currentCategory === 'all' || category === currentCategory);
          const matchSearch = title.includes(query);

          if (matchCategory && matchSearch) {
            item.classList.remove('hidden-item');
            visibleCount++;
          } else {
            item.classList.add('hidden-item');
          }
        });

        noProducts.classList.toggle('hidden', visibleCount > 0);
      }

      filterButtons.forEach(button => {
        button.addEventListener('click', () => {
          filterButtons.forEach(btn => btn.classList.remove('active'));
          button.classList.add('active');
          currentCategory = button.getAttribute('data-category');
          applyFilter();
        });
      });

      searchInput.addEventListener('input', applyFilter);
      searchBtn.addEventListener('click', applyFilter);

      document.querySelectorAll('.wishlist-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
          e.stopPropagation();
          btn.classList.toggle('liked');
        });
      });

      const modal = document.getElementById('product-modal');
      const closeModal = document.getElementById('close-modal');
      const modalTitle = document.getElementById('modal-title');
      const modalPrice = document.getElementById('modal-price');
      const modalWaBtn = document.getElementById('modal-wa-btn');

      productItems.forEach(item => {
        item.addEventListener('click', () => {
          const name = item.getAttribute('data-name');
          const price = item.getAttribute('data-price');
          modalTitle.textContent = name;
          modalPrice.textContent = price;
          modalWaBtn.href = `https://wa.me/+6281937857998?text=${encodeURIComponent('Halo Admin, saya ingin menyewa ' + name + ' (' + price + ')')}`;
          modal.classList.remove('hidden');
        });
      });

      closeModal.addEventListener('click', () => {
        modal.classList.add('hidden');
      });

      modal.addEventListener('click', (e) => {
        if (e.target === modal) {
          modal.classList.add('hidden');
        }
      });
    });
  </script>

</body>
</html>