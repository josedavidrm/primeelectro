<?php
require 'config.php';


$stmt = $pdo->query("SELECT * FROM productos");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>PrimeElectro - Inicio</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    
    <div class="navbar">
        <div class="logo">PrimeElectro</div>

        <div class="menu">
            <a href="index.php">Inicio</a>
            <a href="carrito.php">Carrito</a>
            <a href="perfil.php">Mi Perfil</a>
            <a href="login.php">Iniciar Sesión</a>
        </div>
    </div>

    <h1 class="titulo">Productos Destacados</h1>

    
    <div class="contenedor">

        <?php foreach ($productos as $p): ?>
            <div class="card">
                <img src="img/<?= $p['imagen'] ?>" alt="Producto">

                <div class="nombre"><?= htmlspecialchars($p['nombre_producto']) ?></div>

                <div class="precio">$<?= number_format($p['precio_producto'], 2) ?></div>

                <form action="procesar_carrito.php" method="POST">
                    <input type="hidden" name="id_producto" value="<?= $p['id'] ?>">

                    <?php if (is_logged_in()): ?>
                        <button class="btn" type="submit">Agregar al carrito</button>
                    <?php else: ?>
                        <a href="login.php">
                            <button class="btn" type="button">Inicia sesión para comprar</button>
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        <?php endforeach; ?>

    </div>

    
    <div class="footer">
        © <?= date('Y') ?> PrimeElectro — Todos los derechos reservados.
    </div>

</body>
</html>
