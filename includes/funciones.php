<?php

/**
 * Genera el fixture round-robin para formato liga.
 * Recibe un array de IDs de equipos, retorna array de jornadas con partidos.
 */
function generarFixtureLiga(array $equipos): array {
    $n = count($equipos);
    if ($n % 2 !== 0) {
        $equipos[] = null; // bye
        $n++;
    }

    $jornadas = [];
    $mitad    = $n / 2;

    for ($j = 0; $j < $n - 1; $j++) {
        $jornada = [];
        for ($i = 0; $i < $mitad; $i++) {
            $local     = $equipos[$i];
            $visitante = $equipos[$n - 1 - $i];
            if ($local !== null && $visitante !== null) {
                $jornada[] = [$local, $visitante];
            }
        }
        $jornadas[] = $jornada;

        // Rotar excepto el primer elemento
        $ultimo = array_pop($equipos);
        array_splice($equipos, 1, 0, [$ultimo]);
    }

    return $jornadas;
}

/**
 * Genera llaves de eliminación directa a partir de un array de IDs.
 * Devuelve los partidos de la primera ronda.
 */
function generarLlaves(array $equipos): array {
    shuffle($equipos);
    $partidos = [];
    $total    = count($equipos);

    for ($i = 0; $i < $total; $i += 2) {
        if (isset($equipos[$i + 1])) {
            $partidos[] = [$equipos[$i], $equipos[$i + 1]];
        }
    }
    return $partidos;
}

/**
 * Retorna el nombre legible de una fase eliminatoria según el número de equipos restantes.
 */
function nombreFase(int $equiposRestantes): string {
    return match ($equiposRestantes) {
        2  => 'Final',
        4  => 'Semifinal',
        8  => 'Cuartos de final',
        16 => 'Octavos de final',
        32 => 'Dieciseisavos de final',
        default => "Ronda de $equiposRestantes"
    };
}

/**
 * Escapa output HTML para prevenir XSS.
 */
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirige a una URL.
 */
function redirigir(string $url): void {
    header("Location: $url");
    exit;
}

/**
 * Guarda un mensaje flash en sesión.
 */
function flashMensaje(string $tipo, string $mensaje): void {
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

/**
 * Muestra y limpia el mensaje flash si existe.
 */
function mostrarFlash(): string {
    if (!isset($_SESSION['flash'])) return '';
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $clase = $flash['tipo'] === 'exito' ? 'alert-success' : 'alert-error';
    return '<div class="alert ' . $clase . '">' . e($flash['mensaje']) . '</div>';
}