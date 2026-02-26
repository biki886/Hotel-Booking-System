<?php
// admin/login.php — Castor Retreat Admin Login
session_start();

if (isset($_SESSION['admin_logged_in'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once '../db.php';

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username && $password) {
        try {
            $pdo  = getDB();
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = :u LIMIT 1");
            $stmt->execute([':u' => $username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_name']      = $admin['username'];
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Invalid username or password.';
            }
        } catch (PDOException $e) {
            $error = 'Database error. Please ensure setup.sql has been imported.';
        }
    } else {
        $error = 'Please enter both username and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | Castor Retreat</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root {
      --green:  #01442e;
      --gold:   #c9a96e;
      --dark:   #1a1a1a;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--green);
      background-image:
        radial-gradient(ellipse at 20% 50%, rgba(201,169,110,0.08) 0%, transparent 60%),
        radial-gradient(ellipse at 80% 20%, rgba(255,255,255,0.04) 0%, transparent 50%);
      font-family: 'Poppins', sans-serif;
    }
    .login-wrapper { width: 100%; max-width: 420px; padding: 20px; }
    .login-logo {
      text-align: center;
      margin-bottom: 36px;
    }
    .login-logo img { height: 56px; }
    .login-card {
      background: #fff;
      padding: 44px 40px;
      box-shadow: 0 32px 80px rgba(0,0,0,0.4);
    }
    .login-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.6rem;
      color: var(--dark);
      margin-bottom: 4px;
    }
    .login-sub {
      font-size: 0.72rem;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: var(--gold);
      margin-bottom: 32px;
    }
    .form-label {
      font-size: 0.68rem;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: #888;
      margin-bottom: 6px;
      display: block;
    }
    .form-input {
      width: 100%;
      border: none;
      border-bottom: 1.5px solid #ddd;
      padding: 10px 36px 10px 4px;
      font-family: 'Poppins', sans-serif;
      font-size: 0.95rem;
      color: var(--dark);
      outline: none;
      transition: border-color 0.3s;
      background: transparent;
    }
    .form-input:focus { border-bottom-color: var(--gold); }
    .form-group {
      position: relative;
      margin-bottom: 28px;
    }
    .form-group i {
      position: absolute;
      right: 8px; bottom: 12px;
      color: #ccc;
      font-size: 0.85rem;
    }
    .btn-login {
      width: 100%;
      background: var(--green);
      color: #fff;
      border: none;
      padding: 14px;
      font-family: 'Poppins', sans-serif;
      font-size: 0.78rem;
      letter-spacing: 2px;
      text-transform: uppercase;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.3s, transform 0.2s;
    }
    .btn-login:hover { background: #012e1f; transform: translateY(-1px); }
    .error-box {
      background: rgba(192,57,43,0.08);
      border-left: 4px solid #c0392b;
      color: #c0392b;
      font-size: 0.82rem;
      padding: 12px 16px;
      margin-bottom: 24px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .login-footer {
      text-align: center;
      margin-top: 20px;
      font-size: 0.72rem;
      color: rgba(255,255,255,0.3);
    }
    .login-footer a { color: var(--gold); text-decoration: none; }
    .login-hint {
      background: rgba(201,169,110,0.1);
      border: 1px solid rgba(201,169,110,0.2);
      padding: 12px 16px;
      margin-bottom: 24px;
      font-size: 0.75rem;
      color: rgba(255,255,255,0.6);
      text-align: center;
      position: relative;
    }
    .show-pw {
      position: absolute;
      right: 8px; bottom: 12px;
      background: none;
      border: none;
      color: #ccc;
      cursor: pointer;
      font-size: 0.85rem;
      padding: 0;
    }
    .show-pw:hover { color: var(--gold); }
  </style>
</head>
<body>
  <div class="login-wrapper">

    <div class="login-logo">
      <img src="https://www.castorretreat.com/images/logo-white.png" alt="Castor Retreat">
    </div>

    <div class="login-card">
      <h1 class="login-title">Admin Login</h1>
      <p class="login-sub">Castor Retreat Portal</p>

      <?php if ($error): ?>
      <div class="error-box"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-input" placeholder="Enter username"
                 value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus>
          <i class="fas fa-user"></i>
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <input type="password" name="password" id="passInput" class="form-input" placeholder="Enter password" required>
          <button type="button" class="show-pw" onclick="
            var i = document.getElementById('passInput');
            i.type = i.type === 'password' ? 'text' : 'password';
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
          "><i class="fas fa-eye"></i></button>
        </div>
        <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt me-2"></i>Login to Dashboard</button>
      </form>
    </div>

    <div class="login-footer">
      <a href="../index.html">← Back to Website</a>
    </div>
  </div>
</body>
</html>
