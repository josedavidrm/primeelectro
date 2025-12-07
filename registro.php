<?php

require 'config.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $correo = strtolower(trim($_POST['correo'] ?? ''));
    $pass = $_POST['contrasena'] ?? '';
    $pass2 = $_POST['contrasena2'] ?? '';

    if ($nombre === '' || $apellido === '' || $correo === '' || $pass === '' || $pass2 === '') {
        $errors[] = "Completa todos los campos.";
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Correo inválido.";
    }

    if ($pass !== $pass2) {
        $errors[] = "Las contraseñas no coinciden.";
    }

    if (strlen($pass) < 6) {
        $errors[] = "La contraseña debe tener al menos 6 caracteres.";
    }

    if (empty($errors)) {
        
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ?");
        $stmt->execute([$correo]);
        if ($stmt->fetch()) {
            $errors[] = "El correo ya está registrado.";
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, apellido, correo, contrasena, rol) VALUES (?, ?, ?, ?, 'usuario')");
            $stmt->execute([$nombre, $apellido, $correo, $hash]);
            $success = true;
            
            header('Location: login.php?registered=1');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Registro - PrimeElectro</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
  <header><div class="container"><h2>PrimeElectro</h2></div></header>
  <main class="container">
    <div class="card" style="max-width:520px;margin:24px auto;">
      <h3>Crear cuenta</h3>

      <?php if (!empty($errors)): ?>
        <div style="color:#b00020;">
          <?php foreach ($errors as $err) echo "<div>" . e($err) . "</div>"; ?>
        </div>
      <?php endif; ?>

      <form method="post" novalidate>
        <div class="form-row"><input class="input" name="nombre" placeholder="Nombre" value="<?= e($_POST['nombre'] ?? '') ?>" required></div>
        <div class="form-row"><input class="input" name="apellido" placeholder="Apellido" value="<?= e($_POST['apellido'] ?? '') ?>" required></div>
        <div class="form-row"><input class="input" name="correo" placeholder="Correo electrónico" type="email" value="<?= e($_POST['correo'] ?? '') ?>" required></div>
        <div class="form-row"><input class="input" name="contrasena" placeholder="Contraseña" type="password" required></div>
        <div class="form-row"><input class="input" name="contrasena2" placeholder="Confirmar contraseña" type="password" required></div>
        <div><button class="btn btn-primary" type="submit">Crear cuenta</button> <a href="login.php">Ya tengo cuenta</a></div>
      </form>
    </div>
  </main>
</body>
</html>
