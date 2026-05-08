<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopify - Proyecto Didáctico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<!-- Barra superior con info de contacto -->
<div class="top-bar py-2">
    <div class="container d-flex justify-content-between align-items-center flex-wrap">
        <small class="text-white">
            <i class="bi bi-envelope-fill me-1"></i> info@proyectoshopify.com
            <span class="mx-2">|</span>
            <i class="bi bi-telephone-fill me-1"></i> +34 601 075 409
        </small>
        <small class="text-white">
            <i class="bi bi-globe me-1"></i> Proyecto Didáctico · DAW
        </small>
    </div>
</div>

<!-- Navbar principal -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
            <span class="logo-icon me-2">
                <i class="bi bi-bag-heart-fill"></i>
            </span>
            <span class="logo-text">Shopify<span class="logo-accent">Info</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-house-door me-1"></i>Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="que-es.php"><i class="bi bi-info-circle me-1"></i>¿Qué es?</a></li>
                <li class="nav-item"><a class="nav-link" href="caracteristicas.php"><i class="bi bi-stars me-1"></i>Características</a></li>
                <li class="nav-item"><a class="nav-link" href="planes.php"><i class="bi bi-tag me-1"></i>Planes</a></li>
                <li class="nav-item"><a class="nav-link" href="ventajas.php"><i class="bi bi-check-circle me-1"></i>Ventajas</a></li>
                <li class="nav-item ms-lg-2">
                    <a class="btn btn-contacto" href="contacto.php">
                        <i class="bi bi-chat-dots me-1"></i>Contacto
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container my-5">