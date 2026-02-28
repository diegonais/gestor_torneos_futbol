<?php if (!estaAutenticado()) return; ?>
<nav class="sidebar">
    <div class="sidebar-brand">
        <span class="brand-icon">⚽</span>
        <span class="brand-text">TorneosPro</span>
    </div>
    <ul class="sidebar-nav">
        <li>
            <a href="/gestor_torneos_futbol/dashboard.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>">
                <span class="nav-icon">🏠</span> Dashboard
            </a>
        </li>
        <li>
            <a href="/gestor_torneos_futbol/equipos/index.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/equipos/') !== false ? 'active' : '' ?>">
                <span class="nav-icon">🛡️</span> Equipos
            </a>
        </li>
        <li>
            <a href="/gestor_torneos_futbol/torneos/index.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/torneos/') !== false ? 'active' : '' ?>">
                <span class="nav-icon">🏆</span> Torneos
            </a>
        </li>
        <li>
            <a href="/gestor_torneos_futbol/partidos/index.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/partidos/') !== false ? 'active' : '' ?>">
                <span class="nav-icon">⚽</span> Partidos
            </a>
        </li>
        <li>
            <a href="/gestor_torneos_futbol/posiciones/index.php" class="nav-link <?= strpos($_SERVER['PHP_SELF'], '/posiciones/') !== false ? 'active' : '' ?>">
                <span class="nav-icon">📊</span> Posiciones
            </a>
        </li>
    </ul>
    <div class="sidebar-footer">
        <span class="user-name">👤 <?= e($_SESSION['usuario_nombre']) ?></span>
        <a href="/gestor_torneos_futbol/logout.php" class="btn-logout">Cerrar sesión</a>
    </div>
</nav>

