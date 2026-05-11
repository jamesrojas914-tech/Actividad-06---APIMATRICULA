<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Matrícula - SENATI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(135deg, #1a73e8, #0d47a1);
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
            padding: 12px 20px;
        }
        .navbar-brand {
            color: white !important;
            font-size: 1.3rem;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .nav-link {
            color: rgba(255,255,255,0.85) !important;
            font-weight: 500;
            transition: color 0.3s;
        }
        .nav-link:hover { color: white !important; }

        /* SIDEBAR */
        .sidebar {
            min-height: calc(100vh - 60px);
            background: linear-gradient(180deg, #1e2a3a, #2d3e50);
            padding: 20px 10px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.2);
        }
        .sidebar .nav-link {
            color: #a0aec0 !important;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
            font-size: 0.95rem;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar .nav-link:hover {
            color: white !important;
            background-color: rgba(255,255,255,0.1);
            transform: translateX(5px);
        }
        .sidebar .nav-link.active {
            color: white !important;
            background: linear-gradient(135deg, #1a73e8, #0d47a1);
            box-shadow: 0 4px 10px rgba(26,115,232,0.4);
        }
        .sidebar-title {
            color: #4a5568;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 10px 15px;
            margin-bottom: 5px;
        }

        /* CONTENIDO */
        .main-content { padding: 25px; }
        .table-container {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .table thead th {
            background: linear-gradient(135deg, #1e2a3a, #2d3e50);
            color: white;
            border: none;
            padding: 12px 15px;
            font-weight: 600;
        }
        .table tbody tr:hover { background-color: #f8f9ff; }
        .table td { vertical-align: middle; padding: 10px 15px; }

        /* BOTONES */
        .btn-primary {
            background: linear-gradient(135deg, #1a73e8, #0d47a1);
            border: none;
            border-radius: 8px;
            padding: 8px 18px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(26,115,232,0.4); }
        .btn-warning {
            background: linear-gradient(135deg, #f6ad55, #ed8936);
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: 600;
        }
        .btn-danger {
            background: linear-gradient(135deg, #fc8181, #e53e3e);
            border: none;
            border-radius: 8px;
            font-weight: 600;
        }

        /* CARDS DASHBOARD */
        .stat-card {
            border-radius: 15px;
            padding: 25px;
            color: white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            transition: transform 0.3s;
            border: none;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-card.blue { background: linear-gradient(135deg, #1a73e8, #0d47a1); }
        .stat-card.green { background: linear-gradient(135deg, #48bb78, #276749); }
        .stat-card.orange { background: linear-gradient(135deg, #ed8936, #c05621); }
        .stat-card .icon { font-size: 3rem; opacity: 0.8; }
        .stat-card .number { font-size: 2.5rem; font-weight: 800; }
        .stat-card .label { font-size: 1rem; opacity: 0.9; }

        /* ALERTS */
        .alert { border-radius: 10px; border: none; }
        .alert-success { background-color: #c6f6d5; color: #276749; }

        /* FORMULARIOS */
        .form-control, .form-select {
            border-radius: 8px;
            border: 2px solid #e2e8f0;
            padding: 10px 15px;
            transition: border-color 0.3s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #1a73e8;
            box-shadow: 0 0 0 3px rgba(26,115,232,0.15);
        }
        .form-label { font-weight: 600; color: #2d3748; margin-bottom: 5px; }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="/dashboard">
                <i class="bi bi-mortarboard-fill me-2"></i>Sistema de Matrícula
            </a>
            <div class="navbar-nav ms-auto d-flex flex-row gap-3">
                <a class="nav-link" href="/dashboard">
                    <i class="bi bi-speedometer2 me-1"></i>Dashboard
                </a>
                <a class="nav-link" href="#">
                    <i class="bi bi-gear me-1"></i>Gestión
                </a>
                <a class="nav-link" href="#">
                    <i class="bi bi-box-arrow-right me-1"></i>Cerrar sesión
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">

            <!-- SIDEBAR -->
            <div class="col-md-2 sidebar">
                <p class="sidebar-title">Menú Principal</p>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                </ul>
                <p class="sidebar-title mt-3">Módulos</p>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('alumnos*') ? 'active' : '' }}" href="/alumnos">
                            <i class="bi bi-people-fill"></i> Alumnos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('cursos*') ? 'active' : '' }}" href="/cursos">
                            <i class="bi bi-book-fill"></i> Cursos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('profesores*') ? 'active' : '' }}" href="/profesores">
                            <i class="bi bi-person-badge-fill"></i> Profesores
                        </a>
                    </li>
                </ul>
            </div>

            <!-- CONTENIDO -->
            <div class="col-md-10 main-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @yield('content')
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>