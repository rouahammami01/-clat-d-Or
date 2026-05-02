<?php
session_start();

$admin_user = 'rourou';
$admin_pass = 'rourou123';

$error = '';

if (!empty($_POST)) {
  if ($_POST['username'] === $admin_user && $_POST['password'] === $admin_pass) {
    $_SESSION['admin'] = true;
    header('Location: read_products.php');
    exit;
  } else {
    $error = 'Identifiants incorrects.';
  }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Éclat d'Or — Connexion</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Jost', sans-serif;
      background: #faf7f2;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
    }

    .box {
      background: #fff;
      border: 0.5px solid #e0d8cc;
      border-radius: 12px;
      padding: 48px 40px;
      width: 100%;
      max-width: 420px;
      text-align: center;
    }

    .logo {
      font-family: 'Cormorant Garamond', serif;
      font-size: 28px;
      font-weight: 400;
      letter-spacing: 0.08em;
      margin-bottom: 6px;
    }

    .logo span {
      color: #B47A3A;
    }

    .sub {
      font-size: 11px;
      color: #888;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      margin-bottom: 32px;
    }

    .cards {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      margin-bottom: 28px;
    }

    .role-card {
      border: 0.5px solid #e0d8cc;
      border-radius: 10px;
      padding: 20px 12px;
      cursor: pointer;
      transition: border-color 0.2s;
    }

    .role-card:hover {
      border-color: #B47A3A;
    }

    .role-card.active {
      border: 2px solid #B47A3A;
      background: #fdf8f2;
    }

    .role-icon {
      font-size: 26px;
      margin-bottom: 8px;
    }

    .role-title {
      font-size: 14px;
      font-weight: 500;
      color: #1a1a1a;
      margin-bottom: 4px;
    }

    .role-desc {
      font-size: 11px;
      color: #888;
    }

    .form-admin {
      display: none;
      text-align: left;
    }

    .form-admin.show {
      display: block;
    }

    label {
      display: block;
      font-size: 10px;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: #888;
      margin-bottom: 5px;
      margin-top: 14px;
    }

    input[type=text],
    input[type=password] {
      width: 100%;
      padding: 9px 12px;
      border: 0.5px solid #ccc;
      border-radius: 4px;
      font-size: 13px;
      font-family: 'Jost', sans-serif;
    }

    .error {
      font-size: 12px;
      color: #842029;
      margin-top: 10px;
    }

    .btn {
      width: 100%;
      margin-top: 18px;
      padding: 12px;
      background: #1a1a1a;
      color: #f5f0e8;
      font-size: 12px;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      border: none;
      border-radius: 2px;
      cursor: pointer;
      font-family: 'Jost', sans-serif;
    }

    .btn:hover {
      background: #B47A3A;
    }

    .btn-client {
      width: 100%;
      margin-top: 12px;
      padding: 12px;
      background: none;
      border: 0.5px solid #B47A3A;
      color: #B47A3A;
      font-size: 12px;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      border-radius: 2px;
      cursor: pointer;
      font-family: 'Jost', sans-serif;
      text-decoration: none;
      display: block;
      text-align: center;
    }

    .btn-client:hover {
      background: #B47A3A;
      color: #fff;
    }

    .form-client {
      display: none;
    }

    .form-client.show {
      display: block;
    }
  </style>
</head>

<body>
  <div class="box">
    <div class="logo">Éclat <span>d'</span>Or</div>
    <p class="sub">Choisissez votre espace</p>

    <div class="cards">
      <div class="role-card" id="card-client" onclick="selectRole('client')">
        <div class="role-icon">🛍️</div>
        <div class="role-title">Client</div>
        <div class="role-desc">Parcourir & commander</div>
      </div>
      <div class="role-card" id="card-admin" onclick="selectRole('admin')">
        <div class="role-icon">⚙️</div>
        <div class="role-title">Admin</div>
        <div class="role-desc">Gérer le site</div>
      </div>
    </div>

    <div class="form-client" id="form-client">
      <a href="index.html" class="btn-client">Accéder au site →</a>
    </div>

    <div class="form-admin" id="form-admin">
      <form method="post">
        <label>Nom d'utilisateur</label>
        <input type="text" name="username" placeholder="admin" required>
        <label>Mot de passe</label>
        <input type="password" name="password" placeholder="••••••••" required>
        <?php if ($error): ?>
          <p class="error">
            <?= $error ?>
          </p>
        <?php endif; ?>
        <button class="btn" type="submit">Connexion →</button>
      </form>
    </div>
  </div>

  <script>
    function selectRole(role) {
      document.getElementById('card-client').classList.remove('active');
      document.getElementById('card-admin').classList.remove('active');
      document.getElementById('form-client').classList.remove('show');
      document.getElementById('form-admin').classList.remove('show');
      document.getElementById('card-' + role).classList.add('active');
      document.getElementById('form-' + role).classList.add('show');
    }
  </script>
</body>

</html>