<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        :root {
            --brand: #2563eb;
            --ink: #0f172a;
        }
        body {
            min-height: 100vh;
            display: flex;
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #f1f5f9;
        }
        .side-panel {
            background: var(--ink);
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 4rem;
        }
        .side-panel h1 {
            font-weight: 700;
            font-size: 2.2rem;
        }
        .side-panel p {
            color: #94a3b8;
            max-width: 320px;
        }
        .side-panel i {
            font-size: 2.5rem;
            color: var(--brand);
        }
        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .form-card {
            width: 100%;
            max-width: 380px;
        }
        .form-card h2 {
            font-weight: 700;
            color: var(--ink);
        }
        .form-card .text-muted {
            margin-bottom: 2rem;
        }
        .form-control {
            padding: 0.7rem 1rem;
        }
        .form-control:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
        }
        .btn-primary {
            background: var(--brand);
            border: none;
            padding: 0.7rem;
            font-weight: 600;
        }
        .btn-primary:hover {
            background: #1d4ed8;
        }
        @media (max-width: 768px) {
            .side-panel { display: none; }
        }
    </style>
</head>
<body>

    <div class="side-panel col-lg-6">
        <i class="bi bi-shield-lock-fill mb-3"></i>
        <h1>Sistema de Sesiones</h1>
        <p>Plataforma interna de gestión y control de acceso.</p>
    </div>

    <div class="form-panel col-lg-6">
        <div class="form-card">
            <h2>Bienvenido</h2>
            <p class="text-muted">Ingresa tus credenciales para continuar</p>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger d-flex align-items-center py-2" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <div>Usuario o contraseña incorrectos.</div>
                </div>
            <?php endif; ?>

            <form action="index.php?action=validar" method="post">
                <div class="mb-3">
                    <label class="form-label">Usuario</label>
                    <input type="text" name="usuario" class="form-control" placeholder="Ingresa tu usuario" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control" placeholder="Ingresa tu contraseña" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Ingresar</button>
            </form>

            <p class="text-center text-muted mt-4 mb-0" style="font-size: 0.85rem;">
                &copy; <?= date('Y') ?> Sistema de Sesiones
            </p>
        </div>
    </div>

</body>
</html>