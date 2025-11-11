<?php
require_once('../config/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'];
    $usuario = $_POST['usuario'];
    $password = $_POST['password'] ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;
    $email = $_POST['email'];
    $role = $_POST['role'];

    // Actualizar usuario en la base de datos
    $sql = "UPDATE usuarios SET usuario = ?, password = ?, email = ?, role = ? WHERE user_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$usuario, $password, $email, $role, $user_id]);

    // Redirigir al listado de usuarios después de la actualización
    header("Location: listar.php");
    exit();
}

$user_id = $_GET['user_id'];
$sql = "SELECT * FROM usuarios WHERE user_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$usuario = $stmt->fetch();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
    <!-- Agregar Bootstrap CSS desde CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4 text-center text-primary">Editar Usuario</h2>

        <!-- Formulario con estilo Bootstrap -->
        <form method="post" class="shadow-sm p-4 rounded border" style="max-width: 500px; margin: auto;">
            <input type="hidden" name="user_id" value="<?= $usuario['user_id'] ?>">

            <div class="mb-3">
                <label for="usuario" class="form-label">Usuario</label>
                <input type="text" class="form-control" id="usuario" name="usuario" value="<?= $usuario['usuario'] ?>" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Deja vacío si no deseas cambiarla">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= $usuario['email'] ?>" required>
            </div>

            <div class="mb-3">
                <label for="role" class="form-label">Rol</label>
                <select class="form-select" id="role" name="role" required>
                    <option value="admin" <?= $usuario['role'] == 'admin' ? 'selected' : '' ?>>Administrador</option>
                    <option value="user" <?= $usuario['role'] == 'user' ? 'selected' : '' ?>>Usuario</option>
                </select>
            </div>

            <!-- Botones de acción -->
            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">Actualizar Usuario</button>
                <a href="listar.php" class="btn btn-secondary">Cancelar</a> <!-- Botón de cancelar -->
            </div>
        </form>
    </div>

    <!-- Agregar Bootstrap JS desde CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
