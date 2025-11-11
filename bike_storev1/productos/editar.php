<?php
require_once('../config/db.php');

// Obtener el ID del producto a editar
$product_id = $_GET['product_id'];

// Consultar el producto y el nombre de la categoría usando JOIN
$sql = "SELECT p.*, c.descripcion AS category_name FROM productos p 
        LEFT JOIN categorias c ON p.category_id = c.category_id 
        WHERE p.product_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $image = $_POST['current_image']; // Mantener la imagen actual por defecto

    // Verificar si se ha subido una nueva imagen
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        // Definir la carpeta de destino para las imágenes
        $uploadDirectory = __DIR__ . '/../uploads/';
        $imageName = basename($_FILES['image']['name']);
        $imagePath = $uploadDirectory . $imageName;

        // Mover el archivo cargado a la carpeta uploads/
        if (move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
            $image = '../uploads/' . $imageName; // Nueva imagen
        } else {
            echo "<div class='alert alert-danger mt-3'>Error al cargar la imagen.</div>";
        }
    }

    // Actualizar el producto en la base de datos
    $sql = "UPDATE productos SET product_name = ?, price = ?, category_id = ?, image = ? WHERE product_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$product_name, $price, $category_id, $image, $product_id]);

    // Redirigir al listado de productos después de actualizar
    header("Location: listar.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
    <!-- Agregar Bootstrap CSS desde CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4 text-center text-primary">Editar Producto</h2>

        <form method="post" class="shadow-sm p-4 rounded border" style="max-width: 500px; margin: auto;" enctype="multipart/form-data">
            <input type="hidden" name="current_image" value="<?= $product['image'] ?>">

            <div class="mb-3">
                <label for="product_name" class="form-label">Nombre del Producto</label>
                <input type="text" class="form-control" id="product_name" name="product_name" value="<?= $product['product_name'] ?>" required>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Precio</label>
                <input type="number" class="form-control" id="price" name="price" value="<?= $product['price'] ?>" required>
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Categoría</label>
                <select class="form-select" id="category_id" name="category_id" required>
                    <?php
                    // Obtener todas las categorías para el select
                    $categories = $pdo->query("SELECT * FROM categorias")->fetchAll();
                    foreach ($categories as $category):
                        $selected = ($product['category_id'] == $category['category_id']) ? 'selected' : '';
                    ?>
                        <option value="<?= $category['category_id'] ?>" <?= $selected ?>><?= $category['descripcion'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Imagen del Producto</label>
                <input type="file" class="form-control" id="image" name="image" accept="image/*">
            </div>

            <!-- Mostrar imagen actual -->
            <?php if ($product['image']): ?>
                <div class="mb-3">
                    <label class="form-label">Imagen Actual</label>
                    <img src="<?= $product['image'] ?>" alt="Imagen de <?= $product['product_name'] ?>" class="img-fluid" style="max-width: 200px;">
                </div>
            <?php endif; ?>

            <button type="submit" class="btn btn-primary w-100 mb-3">Actualizar Producto</button>
        </form>
    </div>

    <!-- Agregar Bootstrap JS desde CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
