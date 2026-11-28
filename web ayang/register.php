<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Daftar Akun - Nemora Atelier</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      background-color: #fff8f6;
      font-family: 'Plus Jakarta Sans', sans-serif;
      color: #514345;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 16px;
    }
    .register-card {
      background-color: #ffffff;
      border-radius: 24px;
      padding: 40px 32px;
      max-width: 420px;
      width: 100%;
      box-shadow: 0 10px 30px rgba(132, 79, 90, 0.08);
      border: 1px solid rgba(132, 79, 90, 0.15);
      display: flex;
      flex-direction: column;
      gap: 24px;
    }
    .register-header { text-align: center; display: flex; flex-direction: column; gap: 8px; }
    .brand-logo { font-family: 'Playfair Display', serif; font-style: italic; font-size: 28px; color: #844f5a; text-decoration: none; }
    .form-group { display: flex; flex-direction: column; gap: 6px; }
    .form-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #844f5a; }
    .form-input { background-color: #fff8f6; padding: 12px 16px; border-radius: 12px; font-size: 14px; border: 1px solid rgba(132, 79, 90, 0.2); outline: none; }
    .submit-btn { width: 100%; background-color: #844f5a; color: #ffffff; padding: 14px 0; border-radius: 9999px; border: none; font-size: 14px; font-weight: 500; cursor: pointer; }
    .submit-btn:hover { background-color: #6e3f49; }
    .login-link { text-align: center; font-size: 12px; color: #888; }
    .login-link a { color: #844f5a; text-decoration: underline; }
  </style>
</head>
<body>

  <div class="register-card">
    <div class="register-header">
      <a href="index.php" class="brand-logo">Nemora Atelier</a>
      <p style="font-size: 13px; color: #888;">Buat akun baru untuk mulai menyewa.</p>
    </div>

    <!-- Mengarah ke file proses register -->
    <form action="proses_register.php" method="POST" style="display: flex; flex-direction: column; gap: 16px;">
      
      <div class="form-group">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" required placeholder="Nama Kamu" class="form-input" />
      </div>

      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" required placeholder="user@nemora.com" class="form-input" />
      </div>

      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" required placeholder="••••••••" class="form-input" />
      </div>

      <!-- Default role otomatis diset sebagai 'user' -->
      <input type="hidden" name="role" value="user">

      <button type="submit" class="submit-btn">Daftar Sekarang</button>
    </form>

    <div class="login-link">
      Sudah punya akun? <a href="login.html">Masuk di sini</a>
    </div>
  </div>

</body>
</html>