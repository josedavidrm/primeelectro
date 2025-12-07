<?php

require 'config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = strtolower(trim($_POST['correo'] ?? ''));
    $pass = $_POST['contrasena'] ?? '';

    if ($correo === '' || $pass === '') {
        $errors[] = "Completa ambos campos.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id, nombre, apellido, correo, contrasena, rol FROM usuarios WHERE correo = ?");
        $stmt->execute([$correo]);
        $user = $stmt->fetch();
        if ($user && password_verify($pass, $user['contrasena'])) {
           
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['correo'] = $user['correo'];
            $_SESSION['rol'] = $user['rol'];
            $_SESSION['nombre'] = $user['nombre'];
            
            header('Location: index.php');
            exit;
        } else {
            $errors[] = "Credenciales inválidas.";
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Login - PrimeElectro</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
  <header><div class="container"><h2>PrimeElectro</h2></div></header>
  <main class="container">
    <div class="card" style="max-width:440px;margin:24px auto;">
      <h3>Iniciar sesión</h3>

      <?php if (isset($_GET['registered'])): ?>
        <div style="color:green;">Registro completado. Inicia sesión.</div>
      <?php endif; ?>

      <?php if (!empty($errors)): ?>
        <div style="color:#b00020;">
          <?php foreach ($errors as $err) echo "<div>" . e($err) . "</div>"; ?>
        </div>
      <?php endif; ?>

      <form method="post" novalidate>
        <div class="form-row"><input class="input" name="correo" placeholder="Correo" type="email" value="<?= e($_POST['correo'] ?? '') ?>" required></div>
        <div class="form-row"><input class="input" name="contrasena" placeholder="Contraseña" type="password" required></div>
        <div><button class="btn btn-primary" type="submit">Entrar</button> <a href="register.php">Crear cuenta</a></div>
      </form>
    </div>
  </main>
</body>
</html>
