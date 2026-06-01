<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Proyectos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #eef2ff, #f8fafc);
            min-height: 100vh;
        }

        .navbar {
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.18);
        }

        .hero {
            background: linear-gradient(135deg, #1e293b, #334155);
            color: white;
            border-radius: 22px;
            padding: 35px;
            margin-bottom: 30px;
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.18);
        }

        .card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            transition: 0.25s;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.16);
        }

        .table {
            border-radius: 16px;
            overflow: hidden;
        }

        .badge {
            padding: 8px 12px;
            border-radius: 20px;
        }

        .btn {
            border-radius: 20px;
            padding-left: 18px;
            padding-right: 18px;
        }

        .section-title {
            color: #1e293b;
            font-weight: 800;
        }

        .footer {
            margin-top: 40px;
            padding: 25px;
            text-align: center;
            color: #64748b;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/proyectos">Gestión Proyectos</a>

            <div class="navbar-nav">
                <a class="nav-link" href="/proyectos">Proyectos</a>
                <a class="nav-link" href="/tareas">Tareas</a>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <div class="footer">
        <p>Práctica Laravel con Blade, MySQL, Eloquent y Controladores</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>