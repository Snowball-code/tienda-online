<?php
// views/publico/envios.php
// Página de información de envíos + clima en tiempo real (OpenWeatherMap API)
require_once __DIR__ . '/../../config/sesion.php';
require_once __DIR__ . '/../../config/conectar_bd.php';

$base_url = '../../';
require __DIR__ . '/../shared/header.php';

// --- Configuración API OpenWeatherMap ---
$api_key  = '32e9e9440309398a1e1af04dff55a58c';
$ciudad   = isset($_GET['ciudad']) ? htmlspecialchars(trim($_GET['ciudad'])) : 'Elche';
$url      = "https://api.openweathermap.org/data/2.5/weather?q=" . urlencode($ciudad)
          . "&appid={$api_key}&units=metric&lang=es";

// --- Llamada a la API con file_get_contents (sin Guzzle, funciona en XAMPP) ---
$clima        = null;
$error_clima  = null;

//$contexto = stream_context_create(['http' => ['timeout' => 5]]);
$contexto = stream_context_create([
    'ssl' => [
        'verify_peer'      => false,
        'verify_peer_name' => false,
    ],
    'http' => [
        'timeout' => 5
    ]
]);
$respuesta = @file_get_contents($url, false, $contexto);

if ($respuesta === false) {
    $error_clima = "No se pudo conectar con el servicio meteorológico.";
} else {
    $datos = json_decode($respuesta, true);
    if (isset($datos['cod']) && $datos['cod'] == 200) {
        $clima = $datos;
    } elseif (isset($datos['message'])) {
        $error_clima = "Ciudad no encontrada: <strong>" . htmlspecialchars($ciudad) . "</strong>";
    }
}

// Icono del tiempo
$icono_url = $clima ? "https://openweathermap.org/img/wn/" . $clima['weather'][0]['icon'] . "@2x.png" : null;
?>

<div class="container my-5">
    <h2 class="mb-1"><i class="bi bi-truck"></i> Información de Envíos</h2>
    <p class="text-muted mb-4">Consulta el estado del tiempo en tu ciudad para estimar los plazos de entrega.</p>

    <div class="row g-4">

        <!-- Columna izquierda: info envíos -->
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-dark text-white">
                    <i class="bi bi-box-seam"></i> Condiciones de envío
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            Envío gratuito en pedidos superiores a <strong>50 €</strong>
                        </li>
                        <li class="list-group-item">
                            <i class="bi bi-clock me-2 text-primary"></i>
                            Plazo estándar: <strong>3-5 días laborables</strong>
                        </li>
                        <li class="list-group-item">
                            <i class="bi bi-lightning-fill text-warning me-2"></i>
                            Envío express disponible: <strong>24-48 h</strong> (+4,99 €)
                        </li>
                        <li class="list-group-item">
                            <i class="bi bi-globe me-2 text-info"></i>
                            Envíos a toda <strong>España peninsular e islas</strong>
                        </li>
                        <li class="list-group-item">
                            <i class="bi bi-arrow-return-left me-2 text-danger"></i>
                            Devoluciones gratuitas en <strong>30 días</strong>
                        </li>
                        <li class="list-group-item">
                            <i class="bi bi-shield-check me-2 text-success"></i>
                            Todos los pedidos van <strong>asegurados</strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Columna derecha: widget del tiempo -->
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-dark text-white">
                    <i class="bi bi-cloud-sun"></i> Estado del tiempo en tu zona
                </div>
                <div class="card-body">
                    <!-- Formulario búsqueda ciudad -->
                    <form method="GET" action="" class="d-flex gap-2 mb-4">
                        <input type="hidden" name="accion" value="">
                        <input type="text" name="ciudad" class="form-control"
                               placeholder="Escribe una ciudad..." value="<?= htmlspecialchars($ciudad) ?>">
                        <button type="submit" class="btn btn-dark">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>

                    <?php if ($error_clima): ?>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i><?= $error_clima ?>
                        </div>
                    <?php elseif ($clima): ?>
                        <div class="text-center">
                            <img src="<?= $icono_url ?>" alt="<?= htmlspecialchars($clima['weather'][0]['description']) ?>"
                                 width="80" class="mb-2">
                            <h3 class="fw-bold mb-0"><?= htmlspecialchars($clima['name']) ?>, <?= $clima['sys']['country'] ?></h3>
                            <p class="text-muted text-capitalize mb-3"><?= htmlspecialchars($clima['weather'][0]['description']) ?></p>

                            <div class="row text-center g-2">
                                <div class="col-6">
                                    <div class="border rounded p-3">
                                        <div class="fs-2 fw-bold text-danger"><?= round($clima['main']['temp']) ?>°C</div>
                                        <small class="text-muted">Temperatura</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="border rounded p-3">
                                        <div class="fs-2 fw-bold text-primary"><?= $clima['main']['humidity'] ?>%</div>
                                        <small class="text-muted">Humedad</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="border rounded p-3">
                                        <div class="fs-4 fw-bold text-success"><?= round($clima['wind']['speed'] * 3.6) ?> km/h</div>
                                        <small class="text-muted">Viento</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="border rounded p-3">
                                        <div class="fs-4 fw-bold text-secondary"><?= round($clima['main']['feels_like']) ?>°C</div>
                                        <small class="text-muted">Sensación</small>
                                    </div>
                                </div>
                            </div>

                            <p class="text-muted mt-3 small">
                                <i class="bi bi-info-circle me-1"></i>
                                Las condiciones meteorológicas adversas pueden afectar los plazos de entrega.
                            </p>
                        </div>
                    <?php else: ?>
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-cloud fs-1"></i>
                            <p class="mt-2">Introduce una ciudad para ver el tiempo.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div><!-- /row -->
</div>

<?php require __DIR__ . '/../shared/footer.php'; ?>
