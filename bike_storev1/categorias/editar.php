<?php
require_once('../config/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = $_POST['category_id'];
    $descripcion = $_POST['descripcion'];

    // Actualizar categoría en la base de datos
    $sql = "UPDATE categorias SET descripcion = ? WHERE category_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$descripcion, $category_id]);

    // Redirigir al listado de categorías después de actualizar
    header("Location: listar.php");
    exit();
}

$category_id = $_GET['category_id'];
$sql = "SELECT * FROM categorias WHERE category_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$category_id]);
$categoria = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Categoría</title>
    <!-- Agregar Bootstrap CSS desde CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="text-center mb-4">Editar Categoría</h2>
                <form method="post" class="shadow-sm p-4 rounded border">
                    <input type="hidden" name="category_id" value="<?= $categoria['category_id'] ?>">

                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion" value="<?= $categoria['descripcion'] ?>" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-primary">Actualizar Categoría</button>
                        <a href="listar.php" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Agregar Bootstrap JS desde CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
