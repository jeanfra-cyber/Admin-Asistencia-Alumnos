<?php
session_start();

$programas = [
    'todos' => 'Todos los programas',
    'farmacia' => 'Farmacia Técnica',
    'arquitectura' => 'Arquitectura de Plataformas y Servicios de TI',
    'electronica' => 'Electrónica Industrial',
    'enfermeria' => 'Enfermería Técnica',
    'administracion' => 'Asistencia Administrativa',
    'turismo' => 'Guía Oficial de Turismo',
    'mecatronica' => 'Mecatrónica Automotriz'
];

$periodos = ['Cepre I - 2026', 'Cepre II - 2026', 'Cepre I - 2027'];

$programa_sel = $_GET['programa'] ?? 'todos';
$periodo_sel = $_GET['periodo'] ?? 'Cepre I - 2027';
$fecha_sel = $_GET['fecha'] ?? date('Y-m-d');

$alumnos = [
    ['dni' => '12345678', 'nombre' => 'Juan Pérez', 'programa' => 'arquitectura', 'hora_ingreso' => '--:--', 'estado' => 'ausente', 'asistencia' => 95],
    ['dni' => '87654321', 'nombre' => 'María López', 'programa' => 'farmacia', 'hora_ingreso' => '--:--', 'estado' => 'ausente', 'asistencia' => 88],
    ['dni' => '98765432', 'nombre' => 'Carlos Ruiz', 'programa' => 'electronica', 'hora_ingreso' => '--:--', 'estado' => 'ausente', 'asistencia' => 72],
    ['dni' => '54321678', 'nombre' => 'Ana Torres', 'programa' => 'enfermeria', 'hora_ingreso' => '--:--', 'estado' => 'ausente', 'asistencia' => 45],
    ['dni' => '11223344', 'nombre' => 'Luis Fernández', 'programa' => 'administracion', 'hora_ingreso' => '--:--', 'estado' => 'ausente', 'asistencia' => 91],
    ['dni' => '55667788', 'nombre' => 'Carmen Rojas', 'programa' => 'turismo', 'hora_ingreso' => '--:--', 'estado' => 'ausente', 'asistencia' => 68],
    ['dni' => '99887766', 'nombre' => 'Roberto Sánchez', 'programa' => 'mecatronica', 'hora_ingreso' => '--:--', 'estado' => 'ausente', 'asistencia' => 93],
];

if ($programa_sel != 'todos') {
    $alumnos = array_filter($alumnos, fn($a) => $a['programa'] == $programa_sel);
}
$alumnos = array_values($alumnos);

$total = count($alumnos);
$presentes = count(array_filter($alumnos, fn($a) => $a['estado'] == 'presente'));
$tarde = count(array_filter($alumnos, fn($a) => $a['estado'] == 'tarde'));
$ausentes = count(array_filter($alumnos, fn($a) => $a['estado'] == 'ausente'));
$justificados = count(array_filter($alumnos, fn($a) => $a['estado'] == 'justificado'));
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asistencia - CEPRETEC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
        }

        /* Dashboard Container */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: #1a3a5c;
            color: white;
            padding: 20px 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar h2 {
            padding: 0 20px 20px;
            margin: 0;
            font-size: 1.3rem;
            border-bottom: 1px solid rgba(255,255,255,0.15);
            font-weight: 600;
        }

        .sidebar ul {
            list-style: none;
            padding: 20px 0;
            margin: 0;
        }

        .sidebar ul li a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 20px;
            color: #d4e0f0;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 14px;
        }

        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background: #0d2b44;
            color: white;
            border-left: 3px solid #4a90e2;
            padding-left: 17px;
        }

        .sidebar ul li a i {
            width: 20px;
        }

        /* Main Content */
        .content {
            flex: 1;
            margin-left: 260px;
            padding: 25px 30px;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .header-section h1 {
            margin: 0;
            color: #1a3a5c;
            font-size: 24px;
            font-weight: 600;
        }

        .current-date {
            background: white;
            padding: 8px 18px;
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            font-weight: 500;
            color: #1a3a5c;
            font-size: 14px;
            border: 1px solid #e0e4e8;
        }

        /* Panel de información de horario */
        .info-horario-panel {
            background: white;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border: 1px solid #e0e4e8;
        }

        .hora-actual {
            font-size: 20px;
            font-weight: bold;
            color: #1a3a5c;
            font-family: monospace;
        }

        .turno-selector {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .turno-btn {
            padding: 6px 14px;
            border: 1px solid #cbd5e0;
            background: white;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 13px;
        }

        .turno-btn.activo {
            background: #1a3a5c;
            color: white;
            border-color: #1a3a5c;
        }

        .tolerancia-info {
            font-size: 13px;
            color: #4a5568;
        }

        /* Filtros */
        .filtros-asistencia {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            align-items: flex-end;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border: 1px solid #e0e4e8;
        }

        .filtro-group {
            flex: 1;
            min-width: 150px;
        }

        .filtro-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #4a5568;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .filtro-group select,
        .filtro-group input {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #cbd5e0;
            border-radius: 6px;
            font-size: 14px;
            background: white;
        }

        .filtro-actions {
            display: flex;
            gap: 10px;
        }

        .btn-consultar, .btn-reporte {
            padding: 8px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            font-size: 13px;
            transition: all 0.3s;
        }

        .btn-consultar {
            background: #1a3a5c;
            color: white;
        }

        .btn-consultar:hover {
            background: #0d2b44;
        }

        .btn-reporte {
            background: #48bb78;
            color: white;
        }

        .btn-reporte:hover {
            background: #38a169;
        }

        /* Tarjetas Resumen */
        .resumen-asistencia {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .resumen-card {
            background: white;
            padding: 16px 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            transition: all 0.3s;
            border-left: 4px solid;
        }

        .resumen-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .card-icon {
            width: 45px;
            height: 45px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .resumen-card.total { border-left-color: #1a3a5c; }
        .resumen-card.total .card-icon { background: #e8f0f8; color: #1a3a5c; }
        .resumen-card.presentes { border-left-color: #48bb78; }
        .resumen-card.presentes .card-icon { background: #e6f7e6; color: #48bb78; }
        .resumen-card.tarde { border-left-color: #ed8936; }
        .resumen-card.tarde .card-icon { background: #fff3e6; color: #ed8936; }
        .resumen-card.ausentes { border-left-color: #e53e3e; }
        .resumen-card.ausentes .card-icon { background: #fee; color: #e53e3e; }
        .resumen-card.justificados { border-left-color: #4299e1; }
        .resumen-card.justificados .card-icon { background: #e6f0ff; color: #4299e1; }

        .card-info .numero {
            font-size: 26px;
            font-weight: bold;
            color: #2d3748;
            line-height: 1.2;
        }

        .card-info .label {
            color: #718096;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Tabla */
        .table-container {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border: 1px solid #e0e4e8;
        }

        .table-header {
            padding: 15px 20px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fafbfc;
        }

        .table-header h3 {
            margin: 0;
            color: #1a3a5c;
            font-size: 16px;
            font-weight: 600;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            padding: 12px 15px;
            text-align: left;
            background: #f7fafc;
            font-weight: 600;
            color: #4a5568;
            font-size: 13px;
            border-bottom: 1px solid #e2e8f0;
        }

        table td {
            padding: 12px 15px;
            border-bottom: 1px solid #edf2f7;
            vertical-align: middle;
            font-size: 13px;
        }

        table tbody tr:hover {
            background: #f7fafc;
        }

        .estado-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .estado-badge.presente { background: #e6f7e6; color: #2f855a; }
        .estado-badge.tarde { background: #fff3e6; color: #c05621; }
        .estado-badge.ausente { background: #fee; color: #c53030; }
        .estado-badge.justificado { background: #e6f0ff; color: #2b6cb0; }

        .progress-bar {
            width: 80px;
            height: 4px;
            background: #e2e8f0;
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 4px;
        }

        .progress-fill {
            height: 100%;
            background: #1a3a5c;
            transition: width 0.3s;
        }

        .acciones {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .btn-asistencia {
            padding: 4px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 11px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.2s;
        }

        .btn-asistencia:hover {
            transform: translateY(-1px);
        }

        .btn-marcar { background: #1a3a5c; color: white; }
        .btn-marcar:hover { background: #0d2b44; }
        .btn-presente-forzado { background: #48bb78; color: white; }
        .btn-presente-forzado:hover { background: #38a169; }
        .btn-marcar-tarde { background: #ed8936; color: white; }
        .btn-marcar-tarde:hover { background: #dd6b20; }
        .btn-justificar { background: #4299e1; color: white; }
        .btn-justificar:hover { background: #3182ce; }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
            z-index: 99999;
        }

        .modal-content {
            background: white;
            border-radius: 8px;
            width: 100%;
            max-width: 480px;
            animation: slideIn 0.3s;
        }

        @keyframes slideIn {
            from { transform: translateY(-30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .modal-header {
            padding: 15px 20px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f7fafc;
            border-radius: 8px 8px 0 0;
        }

        .modal-header h3 {
            margin: 0;
            color: #1a3a5c;
            font-size: 16px;
        }

        .modal-close {
            font-size: 24px;
            cursor: pointer;
            color: #a0aec0;
        }

        .modal-close:hover {
            color: #4a5568;
        }

        .modal-body {
            padding: 20px;
        }

        .info-alumno {
            background: #f7fafc;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #e2e8f0;
        }

        .info-alumno p {
            margin: 4px 0;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #4a5568;
            font-size: 12px;
        }

        .form-control {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #cbd5e0;
            border-radius: 6px;
            font-size: 13px;
        }

        .form-control:focus {
            outline: none;
            border-color: #1a3a5c;
        }

        textarea.form-control {
            resize: vertical;
        }

        .modal-footer {
            padding: 15px 20px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            background: #fafbfc;
            border-radius: 0 0 8px 8px;
        }

        .btn-cancelar {
            padding: 8px 16px;
            background: #e2e8f0;
            color: #4a5568;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-guardar {
            padding: 8px 16px;
            background: #48bb78;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
        }

        .toast-notification {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 10px 20px;
            background: #2d3748;
            color: white;
            border-radius: 6px;
            z-index: 10000;
            display: none;
            font-size: 13px;
            animation: slideInRight 0.3s;
        }

        @keyframes slideInRight {
            from { transform: translateX(100%); }
            to { transform: translateX(0); }
        }

        .toast-notification.show { display: block; }
        .toast-notification.success { background: #48bb78; }
        .toast-notification.error { background: #e53e3e; }
        .toast-notification.warning { background: #ed8936; }

        /* Estilos para impresión PDF */
        @media print {
            .sidebar, .filtros-asistencia, .info-horario-panel, .btn-reporte, .btn-excel, .acciones, .table-header button, .modal, .toast-notification, .btn-info-horario {
                display: none !important;
            }
            .content {
                margin-left: 0 !important;
                padding: 0 !important;
            }
            .dashboard-container {
                display: block !important;
            }
            .resumen-asistencia {
                page-break-inside: avoid;
            }
            table {
                page-break-inside: avoid;
            }
            .estado-badge {
                border: 1px solid #ccc;
                background: #f0f0f0 !important;
                color: black !important;
            }
            .progress-bar {
                border: 1px solid #ccc;
                background: #eee;
            }
            .progress-fill {
                background: #1a3a5c !important;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <aside class="sidebar">
        <h2><i class="fas fa-graduation-cap"></i> CEPRETEC</h2>
        <ul>
            <li><a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a></li>
            <li><a href="alumnos.php"><i class="fas fa-users"></i> Alumnos</a></li>
            <li><a href="matriculas.php"><i class="fas fa-file-signature"></i> Matrículas</a></li>
            <li><a href="asistencia.php" class="active"><i class="fas fa-check-circle"></i> Asistencia</a></li>
            <li><a href="notas.php"><i class="fas fa-star"></i> Notas</a></li>
            <li><a href="ranking.php"><i class="fas fa-trophy"></i> Ranking</a></li>
            <li><a href="programas.php"><i class="fas fa-book"></i> Programas</a></li>
            <li><a href="reportes.php"><i class="fas fa-file-alt"></i> Reportes</a></li>
            <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a></li>
        </ul>
    </aside>

    <main class="content">
        <div class="header-section">
            <h1><i class="fas fa-check-double"></i> Control de Asistencia</h1>
            <div class="current-date">
                <i class="fas fa-calendar-alt"></i> <?php echo date('d/m/Y'); ?>
            </div>
        </div>

        <div class="info-horario-panel">
            <div>
                <i class="fas fa-clock"></i> <strong>Hora actual del sistema:</strong>
                <span class="hora-actual" id="horaActualDisplay">--:--:--</span>
            </div>
            <div class="turno-selector">
                <span><i class="fas fa-calendar-alt"></i> Turno:</span>
                <button class="turno-btn" id="btnManana" onclick="cambiarTurno('manana')">🌅 Mañana</button>
                <button class="turno-btn" id="btnTarde" onclick="cambiarTurno('tarde')">🌙 Tarde</button>
                <button class="turno-btn" id="btnNoche" onclick="cambiarTurno('noche')">🌃 Noche</button>
            </div>
            <div class="tolerancia-info" id="toleranciaInfo">
                <i class="fas fa-info-circle"></i> Tolerancia: <strong id="horaTolerancia">8:15 AM</strong>
            </div>
        </div>

        <form method="GET" class="filtros-asistencia" id="filtrosForm">
            <div class="filtro-group">
                <label><i class="fas fa-layer-group"></i> Programa</label>
                <select name="programa" onchange="this.form.submit()">
                    <?php foreach($programas as $key => $nombre): ?>
                        <option value="<?php echo $key; ?>" <?php echo $programa_sel == $key ? 'selected' : ''; ?>>
                            <?php echo $nombre; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filtro-group">
                <label><i class="fas fa-calendar-week"></i> Periodo</label>
                <select name="periodo" onchange="this.form.submit()">
                    <?php foreach($periodos as $periodo): ?>
                        <option value="<?php echo $periodo; ?>" <?php echo $periodo_sel == $periodo ? 'selected' : ''; ?>>
                            <?php echo $periodo; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filtro-group">
                <label><i class="fas fa-calendar-day"></i> Fecha</label>
                <input type="date" name="fecha" value="<?php echo $fecha_sel; ?>" onchange="this.form.submit()">
            </div>
            <div class="filtro-actions">
                <button type="submit" class="btn-consultar"><i class="fas fa-search"></i> Consultar</button>
                <button type="button" class="btn-reporte" onclick="generarReportePDF()"><i class="fas fa-file-pdf"></i> Generar Reporte PDF</button>
            </div>
        </form>

        <div class="resumen-asistencia">
            <div class="resumen-card total">
                <div class="card-icon"><i class="fas fa-users"></i></div>
                <div class="card-info">
                    <div class="numero" id="num-total"><?php echo $total; ?></div>
                    <div class="label">Total Alumnos</div>
                </div>
            </div>
            <div class="resumen-card presentes">
                <div class="card-icon"><i class="fas fa-user-check"></i></div>
                <div class="card-info">
                    <div class="numero" id="num-presentes"><?php echo $presentes; ?></div>
                    <div class="label">Presentes</div>
                </div>
            </div>
            <div class="resumen-card tarde">
                <div class="card-icon"><i class="fas fa-clock"></i></div>
                <div class="card-info">
                    <div class="numero" id="num-tarde"><?php echo $tarde; ?></div>
                    <div class="label">Tarde</div>
                </div>
            </div>
            <div class="resumen-card ausentes">
                <div class="card-icon"><i class="fas fa-user-slash"></i></div>
                <div class="card-info">
                    <div class="numero" id="num-ausentes"><?php echo $ausentes; ?></div>
                    <div class="label">Ausentes</div>
                </div>
            </div>
            <div class="resumen-card justificados">
                <div class="card-icon"><i class="fas fa-file-alt"></i></div>
                <div class="card-info">
                    <div class="numero" id="num-justificados"><?php echo $justificados; ?></div>
                    <div class="label">Justificados</div>
                </div>
            </div>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h3><i class="fas fa-table"></i> Registro de Asistencia</h3>
                <button onclick="exportarExcel()" style="padding: 8px 16px; background: #10b981; color: white; border: none; border-radius: 6px; cursor: pointer;">
                    <i class="fas fa-file-excel"></i> Exportar Excel
                </button>
            </div>
            <div class="table-responsive">
                <table id="tablaAsistencia">
                    <thead>
                        <tr><th>DNI</th><th>Alumno</th><th>Programa</th><th>Hora Ingreso</th><th>Estado</th><th>% Asistencia</th><th>Acciones</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($alumnos as $alumno): ?>
                        <tr data-dni="<?php echo $alumno['dni']; ?>" data-estado="<?php echo $alumno['estado']; ?>">
                            <td><?php echo $alumno['dni']; ?></td>
                            <td><strong><?php echo $alumno['nombre']; ?></strong></td>
                            <td><?php echo $programas[$alumno['programa']]; ?></td>
                            <td class="hora-ingreso"><?php echo $alumno['hora_ingreso']; ?></td>
                            <td class="estado-cell">
                                <span class="estado-badge <?php echo $alumno['estado']; ?>">
                                    <?php if($alumno['estado'] == 'presente'): ?>
                                        <i class="fas fa-check-circle"></i> Presente
                                    <?php elseif($alumno['estado'] == 'tarde'): ?>
                                        <i class="fas fa-clock"></i> Tarde
                                    <?php elseif($alumno['estado'] == 'ausente'): ?>
                                        <i class="fas fa-times-circle"></i> Ausente
                                    <?php else: ?>
                                        <i class="fas fa-file-alt"></i> Justificado
                                    <?php endif; ?>
                                </span>
                            </td>
                            <td>
                                <div class="progress-bar"><div class="progress-fill" style="width: <?php echo $alumno['asistencia']; ?>%"></div></div>
                                <small><?php echo $alumno['asistencia']; ?>%</small>
                            </td>
                            <td class="acciones">
                                <button class="btn-asistencia btn-marcar" onclick="marcarAsistencia(this, 'auto')"><i class="fas fa-fingerprint"></i> Marcar</button>
                                <button class="btn-asistencia btn-presente-forzado" onclick="marcarAsistencia(this, 'presente')"><i class="fas fa-check"></i> Presente</button>
                                <button class="btn-asistencia btn-marcar-tarde" onclick="marcarAsistencia(this, 'tarde')"><i class="fas fa-clock"></i> Tarde</button>
                                <button class="btn-asistencia btn-justificar" onclick="abrirModalJustificar(this)"><i class="fas fa-edit"></i> Justificar</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<div id="modalJustificacion" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-file-signature"></i> Registrar Justificación</h3>
            <span class="modal-close" onclick="cerrarModalJustificar()">&times;</span>
        </div>
        <div class="modal-body">
            <div class="info-alumno">
                <p><strong><i class="fas fa-user"></i> Alumno:</strong> <span id="txtNombreAlumno"></span></p>
                <p><strong><i class="fas fa-id-card"></i> DNI:</strong> <span id="txtDniAlumno"></span></p>
            </div>
            <div class="form-group">
                <label><i class="fas fa-calendar-day"></i> Fecha de ausencia:</label>
                <input type="date" id="fechaAusencia" class="form-control">
            </div>
            <div class="form-group">
                <label><i class="fas fa-tag"></i> Tipo de justificación:</label>
                <select id="tipoJustificacion" class="form-control">
                    <option value="medico">📋 Médico</option>
                    <option value="personal">🏠 Personal</option>
                    <option value="laboral">💼 Laboral</option>
                    <option value="otros">📝 Otros</option>
                </select>
            </div>
            <div class="form-group">
                <label><i class="fas fa-comment"></i> Motivo:</label>
                <textarea id="txtMotivoJustificado" rows="4" class="form-control" placeholder="Describa el motivo detalladamente..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-cancelar" onclick="cerrarModalJustificar()"><i class="fas fa-times"></i> Cancelar</button>
            <button class="btn-guardar" onclick="procesarGuardadoJustificacion()"><i class="fas fa-save"></i> Guardar</button>
        </div>
    </div>
</div>

<div id="toastNotification" class="toast-notification"></div>

<script>
    let filaSeleccionada = null;
    let toastTimeout = null;
    let turnoActual = localStorage.getItem('turnoAsistencia') || 'manana';
    
    const tolerancias = {
        manana: { nombre: 'Mañana', hora: '8:15 AM', limiteMinutos: 8 * 60 + 15 },
        tarde: { nombre: 'Tarde', hora: '2:15 PM', limiteMinutos: 14 * 60 + 15 },
        noche: { nombre: 'Noche', hora: '7:15 PM', limiteMinutos: 19 * 60 + 15 }
    };
    
    function mostrarNotificacion(mensaje, tipo = 'success') {
        const toast = document.getElementById('toastNotification');
        toast.textContent = mensaje;
        toast.className = `toast-notification ${tipo} show`;
        if (toastTimeout) clearTimeout(toastTimeout);
        toastTimeout = setTimeout(() => toast.classList.remove('show'), 3000);
    }
    
    function actualizarHoraActual() {
        const ahora = new Date();
        const horaString = ahora.toLocaleTimeString('es-PE', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
        document.getElementById('horaActualDisplay').textContent = horaString;
    }
    
    function cambiarTurno(turno) {
        turnoActual = turno;
        localStorage.setItem('turnoAsistencia', turno);
        
        document.getElementById('btnManana').classList.remove('activo');
        document.getElementById('btnTarde').classList.remove('activo');
        document.getElementById('btnNoche').classList.remove('activo');
        
        if (turno === 'manana') document.getElementById('btnManana').classList.add('activo');
        if (turno === 'tarde') document.getElementById('btnTarde').classList.add('activo');
        if (turno === 'noche') document.getElementById('btnNoche').classList.add('activo');
        
        document.getElementById('horaTolerancia').textContent = tolerancias[turno].hora;
        mostrarNotificacion(`Turno cambiado a ${tolerancias[turno].nombre} - Tolerancia: ${tolerancias[turno].hora}`, 'success');
    }
    
    function marcarAsistencia(boton, tipo) {
        const fila = boton.closest('tr');
        const nombre = fila.querySelector('td:nth-child(2) strong').textContent;
        const celdaHora = fila.querySelector('.hora-ingreso');
        const celdaEstado = fila.querySelector('.estado-cell');
        
        const ahora = new Date();
        const horaString = ahora.toLocaleTimeString('es-PE', { hour: '2-digit', minute: '2-digit', hour12: true });
        
        let nuevoEstado = '';
        let estadoTexto = '';
        let mensaje = '';
        
        if (tipo === 'presente') {
            nuevoEstado = 'presente';
            estadoTexto = '<i class="fas fa-check-circle"></i> Presente';
            mensaje = `✅ ${nombre} marcado como PRESENTE (Forzado) - ${horaString}`;
            mostrarNotificacion(mensaje, 'success');
        } 
        else if (tipo === 'tarde') {
            nuevoEstado = 'tarde';
            estadoTexto = '<i class="fas fa-clock"></i> Tarde';
            mensaje = `⚠️ ${nombre} marcado como TARDE (Forzado) - ${horaString}`;
            mostrarNotificacion(mensaje, 'warning');
        }
        else {
            const horas = ahora.getHours();
            const minutos = ahora.getMinutes();
            const horaActualEnMinutos = horas * 60 + minutos;
            const horaLimite = tolerancias[turnoActual].limiteMinutos;
            
            if (horaActualEnMinutos <= horaLimite) {
                nuevoEstado = 'presente';
                estadoTexto = '<i class="fas fa-check-circle"></i> Presente';
                mensaje = `✅ ${nombre} marcó asistencia a tiempo (${horaString})`;
                mostrarNotificacion(mensaje, 'success');
            } else {
                nuevoEstado = 'tarde';
                estadoTexto = '<i class="fas fa-clock"></i> Tarde';
                mensaje = `⚠️ ${nombre} marcó TARDE (${horaString} - después de ${tolerancias[turnoActual].hora})`;
                mostrarNotificacion(mensaje, 'warning');
            }
        }
        
        celdaHora.textContent = horaString;
        celdaEstado.innerHTML = `<span class="estado-badge ${nuevoEstado}">${estadoTexto}</span>`;
        fila.dataset.estado = nuevoEstado;
        
        actualizarContadores();
    }
    
    function abrirModalJustificar(boton) {
        filaSeleccionada = boton.closest('tr');
        const nombre = filaSeleccionada.querySelector('td:nth-child(2) strong').textContent;
        const dni = filaSeleccionada.dataset.dni;
        
        document.getElementById('txtNombreAlumno').textContent = nombre;
        document.getElementById('txtDniAlumno').textContent = dni;
        document.getElementById('txtMotivoJustificado').value = '';
        document.getElementById('fechaAusencia').value = new Date().toISOString().split('T')[0];
        document.getElementById('tipoJustificacion').value = 'medico';
        
        document.getElementById('modalJustificacion').style.display = 'flex';
    }
    
    function cerrarModalJustificar() {
        document.getElementById('modalJustificacion').style.display = 'none';
        filaSeleccionada = null;
    }
    
    function procesarGuardadoJustificacion() {
        const motivo = document.getElementById('txtMotivoJustificado').value;
        const tipo = document.getElementById('tipoJustificacion').value;
        const nombre = document.getElementById('txtNombreAlumno').textContent;
        
        if (motivo.trim() === '') {
            mostrarNotificacion('Debe ingresar un motivo para la justificación', 'error');
            return;
        }
        
        if (filaSeleccionada) {
            const celdaEstado = filaSeleccionada.querySelector('.estado-cell');
            const celdaHora = filaSeleccionada.querySelector('.hora-ingreso');
            
            celdaEstado.innerHTML = '<span class="estado-badge justificado"><i class="fas fa-file-alt"></i> Justificado</span>';
            celdaHora.textContent = '--:--';
            filaSeleccionada.dataset.estado = 'justificado';
        }
        
        mostrarNotificacion(`✅ Justificación guardada para ${nombre}\nTipo: ${tipo}`, 'success');
        cerrarModalJustificar();
        actualizarContadores();
    }
    
    function actualizarContadores() {
        const filas = document.querySelectorAll('#tablaAsistencia tbody tr');
        let presentes = 0, tarde = 0, ausentes = 0, justificados = 0;
        
        filas.forEach(fila => {
            const estado = fila.dataset.estado;
            if (estado === 'presente') presentes++;
            else if (estado === 'tarde') tarde++;
            else if (estado === 'ausente') ausentes++;
            else if (estado === 'justificado') justificados++;
        });
        
        document.getElementById('num-presentes').textContent = presentes;
        document.getElementById('num-tarde').textContent = tarde;
        document.getElementById('num-ausentes').textContent = ausentes;
        document.getElementById('num-justificados').textContent = justificados;
    }
    
    // NUEVA FUNCIÓN: Generar reporte PDF (usando impresión)
    function generarReportePDF() {
        const fecha = document.querySelector('input[name="fecha"]').value;
        const programaSelect = document.querySelector('select[name="programa"]');
        const programa = programaSelect.options[programaSelect.selectedIndex].text;
        const periodo = document.querySelector('select[name="periodo"]').value;
        const turno = tolerancias[turnoActual].nombre;
        
        const presentes = document.getElementById('num-presentes').textContent;
        const tarde = document.getElementById('num-tarde').textContent;
        const ausentes = document.getElementById('num-ausentes').textContent;
        const justificados = document.getElementById('num-justificados').textContent;
        
        // Crear contenido para el reporte
        const contenidoReporte = `
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <title>Reporte Asistencia CEPRETEC</title>
                <style>
                    body {
                        font-family: 'Segoe UI', Arial, sans-serif;
                        padding: 40px;
                        color: #333;
                    }
                    .header {
                        text-align: center;
                        margin-bottom: 30px;
                        border-bottom: 2px solid #1a3a5c;
                        padding-bottom: 20px;
                    }
                    .header h1 {
                        color: #1a3a5c;
                        margin: 0;
                        font-size: 24px;
                    }
                    .header h2 {
                        color: #666;
                        margin: 5px 0 0;
                        font-size: 16px;
                        font-weight: normal;
                    }
                    .info-reporte {
                        background: #f5f5f5;
                        padding: 15px;
                        border-radius: 8px;
                        margin-bottom: 25px;
                    }
                    .info-reporte p {
                        margin: 5px 0;
                        font-size: 14px;
                    }
                    .resumen {
                        display: flex;
                        gap: 15px;
                        margin-bottom: 25px;
                        flex-wrap: wrap;
                    }
                    .resumen-item {
                        flex: 1;
                        background: #f9f9f9;
                        padding: 12px;
                        text-align: center;
                        border-radius: 8px;
                        border-left: 4px solid;
                    }
                    .resumen-item.total { border-left-color: #1a3a5c; }
                    .resumen-item.presentes { border-left-color: #48bb78; }
                    .resumen-item.tarde { border-left-color: #ed8936; }
                    .resumen-item.ausentes { border-left-color: #e53e3e; }
                    .resumen-item.justificados { border-left-color: #4299e1; }
                    .resumen-numero {
                        font-size: 28px;
                        font-weight: bold;
                        color: #2d3748;
                    }
                    .resumen-label {
                        font-size: 12px;
                        color: #718096;
                        text-transform: uppercase;
                    }
                    table {
                        width: 100%;
                        border-collapse: collapse;
                        margin-top: 20px;
                    }
                    th {
                        background: #1a3a5c;
                        color: white;
                        padding: 10px;
                        text-align: left;
                        font-size: 12px;
                    }
                    td {
                        padding: 8px 10px;
                        border-bottom: 1px solid #e2e8f0;
                        font-size: 12px;
                    }
                    .footer {
                        margin-top: 30px;
                        text-align: center;
                        font-size: 11px;
                        color: #999;
                        border-top: 1px solid #ddd;
                        padding-top: 20px;
                    }
                    .estado-badge {
                        padding: 3px 8px;
                        border-radius: 12px;
                        font-size: 11px;
                    }
                </style>
            </head>
            <body>
                <div class="header">
                    <h1>CEPRETEC</h1>
                    <h2>Reporte de Control de Asistencia</h2>
                </div>
                
                <div class="info-reporte">
                    <p><strong>📅 Fecha:</strong> ${new Date(fecha).toLocaleDateString('es-PE')}</p>
                    <p><strong>🎓 Programa:</strong> ${programa}</p>
                    <p><strong>📚 Periodo:</strong> ${periodo}</p>
                    <p><strong>⏰ Turno:</strong> ${turno} (Tolerancia: ${tolerancias[turnoActual].hora})</p>
                    <p><strong>🕐 Generado:</strong> ${new Date().toLocaleString('es-PE')}</p>
                </div>
                
                <div class="resumen">
                    <div class="resumen-item total">
                        <div class="resumen-numero">${document.getElementById('num-total').textContent}</div>
                        <div class="resumen-label">Total Alumnos</div>
                    </div>
                    <div class="resumen-item presentes">
                        <div class="resumen-numero">${presentes}</div>
                        <div class="resumen-label">Presentes</div>
                    </div>
                    <div class="resumen-item tarde">
                        <div class="resumen-numero">${tarde}</div>
                        <div class="resumen-label">Tarde</div>
                    </div>
                    <div class="resumen-item ausentes">
                        <div class="resumen-numero">${ausentes}</div>
                        <div class="resumen-label">Ausentes</div>
                    </div>
                    <div class="resumen-item justificados">
                        <div class="resumen-numero">${justificados}</div>
                        <div class="resumen-label">Justificados</div>
                    </div>
                </div>
                
                <table>
                    <thead>
                        <tr><th>DNI</th><th>Alumno</th><th>Programa</th><th>Hora Ingreso</th><th>Estado</th><th>% Asistencia</th></tr>
                    </thead>
                    <tbody>
                        ${Array.from(document.querySelectorAll('#tablaAsistencia tbody tr')).map(row => `
                            <tr>
                                <td>${row.cells[0].textContent}</td>
                                <td>${row.cells[1].textContent}</td>
                                <td>${row.cells[2].textContent}</td>
                                <td>${row.cells[3].textContent}</td>
                                <td>${row.cells[4].textContent.trim()}</td>
                                <td>${row.cells[5].textContent.trim()}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
                
                <div class="footer">
                    <p>Reporte generado por el Sistema de Asistencia CEPRETEC</p>
                    <p>Este documento es válido como registro oficial de asistencia</p>
                </div>
            </body>
            </html>
        `;
        
        // Abrir ventana para imprimir/guardar como PDF
        const ventanaReporte = window.open('', '_blank');
        ventanaReporte.document.write(contenidoReporte);
        ventanaReporte.document.close();
        
        setTimeout(() => {
            ventanaReporte.print();
        }, 500);
        
        mostrarNotificacion('📄 Generando reporte PDF...', 'success');
    }
    
    function exportarExcel() {
        mostrarNotificacion('📎 Exportando a Excel...', 'success');
        const tabla = document.getElementById('tablaAsistencia');
        const fecha = document.querySelector('input[name="fecha"]').value;
        
        const html = `<html><head><meta charset="UTF-8"><title>Reporte Asistencia ${fecha}</title></head><body><h2>Reporte de Asistencia - CEPRETEC</h2><p>Fecha: ${fecha}</p>${tabla.outerHTML}</body></html>`;
        const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = `asistencia_${fecha}.xls`;
        link.click();
        URL.revokeObjectURL(link.href);
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        actualizarHoraActual();
        setInterval(actualizarHoraActual, 1000);
        cambiarTurno(turnoActual);
        actualizarContadores();
        
        console.log('=== SISTEMA DE ASISTENCIA CEPRETEC ===');
        console.log('✅ Reporte PDF: Click en "Generar Reporte PDF"');
        console.log('✅ Se abrirá una ventana para guardar/imprimir como PDF');
    });
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') cerrarModalJustificar();
    });
    
    const modal = document.getElementById('modalJustificacion');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === this) cerrarModalJustificar();
        });
    }
</script>

</body>
</html>