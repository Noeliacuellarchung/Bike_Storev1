<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bike Store</title>
    <!-- Agregar Bootstrap 5 desde CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Barra de navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Bike Store</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="productos/listar.php">Ver Productos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="categorias/listar.php">Ver Categorías</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="usuarios/listar.php">Ver Usuarios</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Jumbotron o Hero Section -->
    <header class="bg-primary text-white text-center py-5">
        <div class="container">
            <h1 class="display-4">Bienvenido a Bike Store</h1>
            <p class="lead">Encuentra las mejores bicicletas y accesorios para tu aventura.</p>
        </div>
    </header>

    <!-- Contenido Principal -->
    <div class="container mt-5">
        <div class="row">
            <!-- Card para Productos -->
            <div class="col-lg-4 mb-4">
                <div class="card shadow border-light rounded">
                    <img src="https://via.placeholder.com/500x300" class="card-img-top" alt="Productos">
                    <div class="card-body">
                        <h5 class="card-title">Productos</h5>
                        <p class="card-text">Explora nuestra amplia variedad de bicicletas y accesorios diseñados para tu comodidad y aventura.</p>
                        <a href="productos/listar.php" class="btn btn-primary">Ver Productos</a>
                    </div>
                </div>
            </div>

            <!-- Card para Categorías -->
            <div class="col-lg-4 mb-4">
                <div class="card shadow border-light rounded">
                    <img src="https://via.placeholder.com/500x300" class="card-img-top" alt="Categorías">
                    <div class="card-body">
                        <h5 class="card-title">Categorías</h5>
                        <p class="card-text">Encuentra productos organizados en categorías para facilitar tu búsqueda.</p>
                        <a href="categorias/listar.php" class="btn btn-primary">Ver Categorías</a>
                    </div>
                </div>
            </div>

            <!-- Card para Usuarios -->
            <div class="col-lg-4 mb-4">
                <div class="card shadow border-light rounded">
                    <img src="https://via.placeholder.com/500x300" class="card-img-top" alt="Usuarios">
                    <div class="card-body">
                        <h5 class="card-title">Usuarios</h5>
                        <p class="card-text">Gestiona y administra los usuarios del sistema de Bike Store.</p>
                        <a href="usuarios/listar.php" class="btn btn-primary">Ver Usuarios</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Agregar Bootstrap JS desde CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
