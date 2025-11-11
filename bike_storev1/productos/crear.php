<?php
require_once('../config/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $image = null;

    // Verificar si se ha subido una imagen
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        // Definir la carpeta de destino para las imágenes
        $uploadDirectory = __DIR__ . '/../uploads/'; // Aseguramos que sea la ruta correcta
        $imageName = basename($_FILES['image']['name']);
        $imagePath = $uploadDirectory . $imageName;

        // Mover el archivo cargado a la carpeta uploads/
        if (move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
            $image = '../uploads/' . $imageName; // Guardamos la ruta relativa para el listado
        } else {
            echo "<div class='alert alert-danger mt-3'>Error al cargar la imagen.</div>";
        }
    }

    // Insertar el producto con la imagen en la base de datos
    $sql = "INSERT INTO productos (product_name, price, category_id, image) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$product_name, $price, $category_id, $image]);

    // Redirigir al listado de productos después de crear
    header("Location: listar.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Producto</title>
    <!-- Agregar Bootstrap CSS desde CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4 text-center text-primary">Crear Producto</h2>

        <form method="post" class="shadow-sm p-4 rounded border" style="max-width: 500px; margin: auto;" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="product_name" class="form-label">Nombre del Producto</label>
                <input type="text" class="form-control" id="product_name" name="product_name" required>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Precio</label>
                <input type="number" class="form-control" id="price" name="price" required>
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Categoría</label>
                <select class="form-select" id="category_id" name="category_id" required>
                    <option value="1">Categoría 1</option>
                    <option value="2">Categoría 2</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Imagen del Producto</label>
                <input type="file" class="form-control" id="image" name="image" accept="image/*">
            </div>

            <button type="submit" class="btn btn-success w-100 mb-3">Crear Producto</button>
        </form>
    </div>

    <!-- Agregar Bootstrap JS desde CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
