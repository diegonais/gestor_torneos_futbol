<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/funciones.php';
requerirAuth();

// Estadísticas rápidas
$totalEquipos  = $pdo->query('SELECT COUNT(*) FROM equipos')->fetchColumn();
$totalTorneos  = $pdo->query('SELECT COUNT(*) FROM torneos')->fetchColumn();
$torneosActivos= $pdo->query("SELECT COUNT(*) FROM torneos WHERE estado = 'en_curso'")->fetchColumn();
$totalPartidos = $pdo->query("SELECT COUNT(*) FROM partidos WHERE estado = 'jugado'")->fetchColumn();

// Últimos partidos jugados
$ultimosPartidos = $pdo->query("
    SELECT p.*, t.nombre AS torneo,
           el.nombre AS local, ev.nombre AS visitante
    FROM partidos p
    JOIN torneos t  ON t.id = p.torneo_id
    JOIN equipos el ON el.id = p.equipo_local
    JOIN equipos ev ON ev.id = p.equipo_visitante
    WHERE p.estado = 'jugado'
    ORDER BY p.id DESC
    LIMIT 5
")->fetchAll();

// Próximos partidos
$proximosPartidos = $pdo->query("
    SELECT p.*, t.nombre AS torneo,
           el.nombre AS local, ev.nombre AS visitante
    FROM partidos p
    JOIN torneos t  ON t.id = p.torneo_id
    JOIN equipos el ON el.id = p.equipo_local
    JOIN equipos ev ON ev.id = p.equipo_visitante
    WHERE p.estado = 'pendiente'
    ORDER BY p.fecha ASC
    LIMIT 5
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — TorneosPro</title>
    <link rel="stylesheet" href="/gestor_torneos_futbol/assets/css/main.css">
</head>
<body>

<?php require_once __DIR__ . '/includes/navbar.php'; ?>

<main class="main fade-in">
    <div class="page-header">
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Bienvenido, <?= e($_SESSION['usuario_nombre']) ?>. Aquí tienes el resumen del sistema.</p>
    </div>

    <?= mostrarFlash() ?>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-number"><?= $totalEquipos ?></span>
            <span class="stat-label">🛡️ Equipos</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?= $totalTorneos ?></span>
            <span class="stat-label">🏆 Torneos</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?= $torneosActivos ?></span>
            <span class="stat-label">🔥 En curso</span>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?= $totalPartidos ?></span>
            <span class="stat-label">⚽ Partidos jugados</span>
        </div>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:24px;">

        <!-- Últimos resultados -->
        <div class="card">
            <h3 style="font-family:'Bebas Neue',cursive;letter-spacing:1px;color:var(--blanco);margin-bottom:16px;">
                Últimos resultados
            </h3>
            <?php if (empty($ultimosPartidos)): ?>
                <p style="color:#888;font-size:.9rem;">No hay partidos jugados aún.</p>
            <?php else: ?>
                <div style="display:flex;flex-direction:column;gap:10px;">
                    <?php foreach ($ultimosPartidos as $p): ?>
                    <div style="background:var(--gris-med);border-radius:6px;padding:10px 14px;display:flex;justify-content:space-between;align-items:center;gap:8px;">
                        <span style="font-size:.85rem;color:#888;min-width:90px;"><?= e($p['torneo']) ?></span>
                        <span style="font-size:.9rem;text-align:right;flex:1;"><?= e($p['local']) ?></span>
                        <span style="font-family:'Bebas Neue',cursive;font-size:1.2rem;color:var(--lima);padding:0 10px;">
                            <?= $p['goles_local'] ?> - <?= $p['goles_visitante'] ?>
                        </span>
                        <span style="font-size:.9rem;text-align:left;flex:1;"><?= e($p['visitante']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Próximos partidos -->
        <div class="card">
            <h3 style="font-family:'Bebas Neue',cursive;letter-spacing:1px;color:var(--blanco);margin-bottom:16px;">
                Próximos partidos
            </h3>
            <?php if (empty($proximosPartidos)): ?>
                <p style="color:#888;font-size:.9rem;">No hay partidos programados.</p>
            <?php else: ?>
                <div style="display:flex;flex-direction:column;gap:10px;">
                    <?php foreach ($proximosPartidos as $p): ?>
                    <div style="background:var(--gris-med);border-radius:6px;padding:10px 14px;display:flex;justify-content:space-between;align-items:center;gap:8px;">
                        <span style="font-size:.85rem;color:#888;min-width:90px;"><?= e($p['torneo']) ?></span>
                        <span style="font-size:.9rem;flex:1;text-align:right;"><?= e($p['local']) ?></span>
                        <span style="font-family:'Bebas Neue',cursive;font-size:1rem;color:#888;padding:0 10px;">vs</span>
                        <span style="font-size:.9rem;flex:1;"><?= e($p['visitante']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <!-- Accesos rápidos -->
    <div style="margin-top:24px; display:flex; gap:12px; flex-wrap:wrap;">
        <a href="/gestor_torneos_futbol/equipos/crear.php"   class="btn btn-primary">+ Nuevo equipo</a>
        <a href="/gestor_torneos_futbol/torneos/crear.php"   class="btn btn-primary">+ Nuevo torneo</a>
        <a href="/gestor_torneos_futbol/partidos/index.php"  class="btn btn-secondary">Ver partidos</a>
        <a href="/gestor_torneos_futbol/posiciones/index.php" class="btn btn-secondary">Tabla de posiciones</a>
    </div>
</main>

</body>
</html>
