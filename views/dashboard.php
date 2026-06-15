<?php
date_default_timezone_set('America/Lima');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - <?= htmlspecialchars($_SESSION['nombre']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        .small-box .icon {
            display: flex;
            align-items: center;
            justify-content: center;
            top: 0;
            bottom: 0;
            right: 15px;
            height: 100%;
        }
        .small-box .icon > i {
            font-size: 4rem;
        }
        .main-sidebar .brand-link {
            background-color: #343a40 !important;
            border-bottom: 1px solid #4b545c;
        }
        .main-sidebar .brand-link .brand-text {
            color: #fff !important;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="bi bi-list"></i>
                </a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="index.php?action=dashboard" class="nav-link">Inicio</a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="#" class="brand-link text-center">
            <span class="brand-text fw-bold">Sistema Sesiones</span>
        </a>
        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nombre']) ?>&background=0d6efd&color=fff&size=68&bold=true"
                         class="img-circle elevation-2" alt="Avatar" style="width: 34px; height: 34px;">
                </div>
                <div class="info">
                    <a href="#" class="d-block"><?= htmlspecialchars($_SESSION['nombre']) ?></a>
                </div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <li class="nav-item">
                        <a href="index.php?action=dashboard" class="nav-link active">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="logout.php" class="nav-link">
                            <i class="nav-icon bi bi-box-arrow-right"></i>
                            <p>Cerrar Sesión</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">
                            <i class="bi bi-person-circle me-2"></i>
                            Bienvenido, <?= htmlspecialchars($_SESSION['nombre']) ?>
                        </h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="content">
            <div class="container-fluid">
                <div class="row">

                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3><?= htmlspecialchars($_SESSION['usuario']) ?></h3>
                                <p>Usuario</p>
                            </div>
                            <div class="icon">
                                <i class="bi bi-person-badge"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3><?= htmlspecialchars($_SESSION['rol']) ?></h3>
                                <p>Rol</p>
                            </div>
                            <div class="icon">
                                <i class="bi bi-shield-check"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>Activa</h3>
                                <p>Sesión</p>
                            </div>
                            <div class="icon">
                                <i class="bi bi-check-circle"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3 id="reloj"><?= date('h:i:s A') ?></h3>
                                <p id="fecha"><?= date('d/m/Y') ?> &middot; Lima, Perú</p>
                            </div>
                            <div class="icon">
                                <i class="bi bi-clock"></i>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card card-primary card-outline shadow-sm">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="bi bi-person-vcard me-2"></i>Información del Usuario
                                </h3>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="fw-bold" style="width: 120px;">Usuario:</td>
                                        <td><?= htmlspecialchars($_SESSION['usuario']) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Nombre:</td>
                                        <td><?= htmlspecialchars($_SESSION['nombre']) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Rol:</td>
                                        <td>
                                            <span class="badge bg-primary fs-6">
                                                <?= htmlspecialchars($_SESSION['rol']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="main-footer">
        <div class="float-right d-none d-sm-inline">
            Sistema de Sesiones
        </div>
        <strong>&copy; <?= date('Y') ?> Giancarlos. Todos los derechos reservados.</strong>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
<script src="assets/js/adminlte.js"></script>
<script>
    function actualizarReloj() {
        const ahora = new Date().toLocaleString('es-PE', {
            timeZone: 'America/Lima',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        });
        const fecha = new Date().toLocaleDateString('es-PE', {
            timeZone: 'America/Lima',
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        });
        document.getElementById('reloj').textContent = ahora;
        document.getElementById('fecha').textContent = fecha + ' · Lima, Perú';
    }
    actualizarReloj();
    setInterval(actualizarReloj, 1000);
</script>
</body>
</html>