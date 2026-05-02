<?php

function pdo_connect_mysql() {
    $host   = 'localhost';
    $db     = 'eclat_dor';
    $user   = 'root';
    $pass   = '';         
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    try {
        return new PDO($dsn, $user, $pass, $options);
    } catch (PDOException $e) {
        die('Connexion échouée : ' . $e->getMessage());
    }
}
function check_admin()
{
  session_start();
  if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
  }
}
function template_header($title = 'Admin') { ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Éclat d'Or — Admin <?= htmlspecialchars($title) ?></title>


  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:'Jost',sans-serif; background:#faf7f2; color:#1a1a1a; }

    nav {
      display:flex; align-items:center; justify-content:space-between;
      padding:14px 40px; background:#1a1a1a;
    }
    .logo { font-family:'Cormorant Garamond',serif; font-size:22px; font-weight:400; color:#f5f0e8; letter-spacing:.05em; }
    .logo span { color:#B47A3A; }
    .nav-links { display:flex; gap:20px; list-style:none; }
    .nav-links a { font-size:13px; color:#aaa; text-decoration:none; letter-spacing:.05em; transition:color .2s; }
    .nav-links a:hover { color:#B47A3A; }

   
    .content {
      max-width:1000px; margin:40px auto; padding:0 20px;
    }
    .content h2 {
      font-family:'Cormorant Garamond',serif; font-size:30px; font-weight:300;
      margin-bottom:28px; color:#1a1a1a;
    }

   
    table { width:100%; border-collapse:collapse; background:#fff; border-radius:10px; overflow:hidden; box-shadow:0 1px 8px rgba(0,0,0,.06); }
    thead { background:#1a1a1a; }
    thead th { color:#f5f0e8; font-size:11px; letter-spacing:.1em; text-transform:uppercase; padding:14px 16px; text-align:left; font-weight:400; }
    tbody tr { border-bottom:.5px solid #e0d8cc; transition:background .15s; }
    tbody tr:hover { background:#fdf8f2; }
    tbody td { padding:12px 16px; font-size:13px; }
    .badge { display:inline-block; font-size:10px; background:#f5ede0; color:#8a5a20; padding:2px 10px; border-radius:10px; }
    .statut { display:inline-block; font-size:10px; padding:3px 10px; border-radius:10px; }
    .statut.attente  { background:#fff3cd; color:#856404; }
    .statut.confirmee{ background:#d1e7dd; color:#0f5132; }
    .statut.livree   { background:#cfe2ff; color:#084298; }
    .statut.annulee  { background:#f8d7da; color:#842029; }


    .actions { display:flex; gap:8px; }
    .btn-edit, .btn-del {
      padding:5px 14px; font-size:11px; letter-spacing:.05em; text-transform:uppercase;
      border-radius:3px; text-decoration:none; border:none; cursor:pointer; font-family:'Jost',sans-serif;
    }
    .btn-edit { background:#B47A3A; color:#fff; }
    .btn-del  { background:#1a1a1a; color:#f5f0e8; }
    .btn-edit:hover { background:#9a6630; }
    .btn-del:hover  { background:#333; }
    .btn-val { background:#0f5132; color:#fff; }
    .btn-val:hover { background:#198754; }
    
    .content.update, .content.delete {
      max-width:700px;
    }
    form { background:#fff; border-radius:10px; padding:32px; box-shadow:0 1px 8px rgba(0,0,0,.06); display:grid; grid-template-columns:1fr 1fr; gap:16px; }
    form label { font-size:10px; letter-spacing:.1em; text-transform:uppercase; color:#888; align-self:end; margin-bottom:-8px; }
    form input, form select, form textarea {
      padding:9px 12px; border:.5px solid #ccc; border-radius:4px;
      font-size:13px; font-family:'Jost',sans-serif; background:#fff; color:#1a1a1a; width:100%;
    }
    form textarea { grid-column:span 2; height:80px; resize:vertical; }
    form input[type=submit] {
      grid-column:span 2; background:#1a1a1a; color:#f5f0e8;
      border:none; cursor:pointer; font-size:12px; letter-spacing:.1em;
      text-transform:uppercase; padding:12px; border-radius:3px; transition:background .2s;
    }
    form input[type=submit]:hover { background:#B47A3A; }
    .msg { margin-top:16px; padding:12px 20px; background:#d1e7dd; color:#0f5132; border-radius:6px; font-size:13px; }

    .content.delete .box {
      background:#fff; border-radius:10px; padding:36px; box-shadow:0 1px 8px rgba(0,0,0,.06); text-align:center;
    }
    .content.delete p { font-size:15px; color:#444; margin-bottom:24px; }
    .yesno { display:flex; gap:12px; justify-content:center; }
    .yesno a {
      padding:10px 28px; font-size:12px; letter-spacing:.1em; text-transform:uppercase;
      border-radius:3px; text-decoration:none; font-family:'Jost',sans-serif;
    }
    .yesno a:first-child { background:#842029; color:#fff; }
    .yesno a:last-child  { background:#1a1a1a; color:#f5f0e8; }

    .btn-create {
      display:inline-block; margin-bottom:20px; padding:10px 24px;
      background:#B47A3A; color:#fff; text-decoration:none;
      font-size:11px; letter-spacing:.1em; text-transform:uppercase;
      border-radius:3px; font-family:'Jost',sans-serif;
    }
    .btn-create:hover { background:#9a6630; }

 
    .back { display:inline-block; margin-bottom:20px; font-size:12px; color:#888; text-decoration:none; }
    .back:hover { color:#B47A3A; }
  </style>
</head>
<body>


<nav>
  <div class="logo">Éclat <span>d'</span>Or <small style="font-size:11px;color:#888;margin-left:8px;font-family:'Jost',sans-serif;">Admin</small></div>
  <ul class="nav-links">
    <li><a href="login.php">← Site</a></li>
    <li><a href="read_products.php">Produits</a></li>
    <li><a href="read_commandes.php">Commandes</a></li>
  </ul>
</nav>
<?php }
function template_footer() { ?>
</body>
</html>
<?php }