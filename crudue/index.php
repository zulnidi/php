<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>- CRUD Usuarios</title>

</head>
<body>
    <div class="header">
        <h1>Usuarios Registrados</h1>
    </div>

    <?php
    // Incluir solo lo necesario
    require_once("./entitys/users.php");
    
    try {
        $usuario = new User();
        $datos = $usuario->todosUsuarios();
        
        if (empty($datos)) {
            echo '<div class="user-card">No hay usuarios registrados aún.</div>';
        } else {
            foreach($datos as $d) {
                echo '<div class="user-card">';
                echo '<span class="user-email">' . htmlspecialchars($d['correo']) . '</span>';
                echo '<div>Contraseña: ' . substr(htmlspecialchars($d['contrasena']), 0, 10) . '...</div>';
                echo '</div>';
            }
        }
    } catch (Exception $e) {
        echo '<div class="user-card" style="color:red;">Error al cargar usuarios: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
    ?>
</body>
</html>