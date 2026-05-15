<?php include 'includes/header.php'; ?>
<?php
include 'includes/conexion.php';

$planes = [];
if ($conexion) {
    $resultado = mysqli_query($conexion, "SELECT * FROM planes ORDER BY precio ASC");
    if ($resultado) {
        while ($plan = mysqli_fetch_assoc($resultado)) {
            $planes[] = $plan;
        }
        mysqli_free_result($resultado);
    }
}

if (empty($planes)) {
    $planes = [
        [
            'nombre' => 'Basic',
            'precio' => 29,
            'descripcion' => 'Tienda online completa con funciones esenciales para empezar a vender de inmediato.',
            'caracteristicas' => 'Productos ilimitados, Soporte 24/7, Dominio gratuito por 1 año, Herramientas de marketing, Tienda online',
        ],
        [
            'nombre' => 'Shopify',
            'precio' => 79,
            'descripcion' => 'Incluye más cuentas de personal, mejores tarifas y herramientas de crecimiento.',
            'caracteristicas' => 'Todo lo de Basic, Reportes profesionales, 5 cuentas de personal, Mejores tarifas de envío, Soporte prioritario',
        ],
        [
            'nombre' => 'Advanced',
            'precio' => 299,
            'descripcion' => 'Para tiendas con mayor volumen que necesitan informes avanzados y envíos personalizados.',
            'caracteristicas' => 'Todo lo de Shopify, 15 cuentas de personal, Informes avanzados, Calculadora de envíos avanzada, Tarifas reducidas',
        ],
        [
            'nombre' => 'Plus',
            'precio' => 2300,
            'descripcion' => 'Solución empresarial con soporte dedicado, API avanzada y comisión muy baja.',
            'caracteristicas' => 'Todo lo de Advanced, Cuentas ilimitadas, API avanzada, Gestión de cuentas dedicada, Soporte prioritario',
        ],
    ];
}
?>

<div class="hero text-center">
    <h1 class="display-4 fw-bold">Planes y precios de Shopify</h1>
    <p class="lead">Elige el plan que mejor se adapta a tu negocio y empieza a vender hoy mismo</p>
</div>

<section class="mb-5 text-center">
    <p class="fs-5">
        Shopify ofrece distintos planes de suscripción mensual pensados para cada tipo de negocio: 
        desde el emprendedor que da sus primeros pasos hasta la gran empresa con millones en ventas. 
        Todos incluyen una <strong>prueba gratuita de 3 días</strong> (y luego 3 meses por 1€/mes en promoción habitual).
    </p>
</section>

<!-- TARJETAS DE PLANES -->
<?php
// Iconos y colores por plan
$estilos = [
    'Basic'    => ['icono' => '🌱', 'badge' => '',               'borde' => '#8bc4b0'],
    'Shopify'  => ['icono' => '🚀', 'badge' => 'Más popular',    'borde' => '#008060'],
    'Advanced' => ['icono' => '⚡', 'badge' => '',               'borde' => '#005a44'],
    'Plus'     => ['icono' => '🏢', 'badge' => 'Empresarial',    'borde' => '#222'],
];
?>

<div class="row g-4 mb-5">
    <?php foreach ($planes as $plan):
        $nombre = $plan['nombre'];
        $icono  = $estilos[$nombre]['icono']  ?? '📦';
        $badge  = $estilos[$nombre]['badge']  ?? '';
        $borde  = $estilos[$nombre]['borde']  ?? '#008060';
        $esPrincipal = ($nombre === 'Shopify');
    ?>
    <div class="col-md-6 col-lg-3">
        <div class="card h-100 p-4 border-0 shadow-sm position-relative" 
             style="border-top: 4px solid <?= $borde ?> !important; border-top-style: solid !important;">

            <?php if ($badge): ?>
                <span class="badge position-absolute top-0 start-50 translate-middle"
                      style="background-color: <?= $borde ?>; font-size: 0.75rem; padding: 6px 12px;">
                    <?= htmlspecialchars($badge) ?>
                </span>
            <?php endif; ?>

            <div class="text-center mb-3 mt-2">
                <span style="font-size: 2.5rem;"><?= $icono ?></span>
                <h3 class="mt-2 mb-0" style="color: <?= $borde ?>;"><?= htmlspecialchars($nombre) ?></h3>
            </div>

            <div class="text-center mb-3">
                <span class="precio" style="font-size: 2.8rem;">
                    <?= number_format($plan['precio'], 0, ',', '.') ?>€
                </span>
                <span class="text-muted">/mes</span>
            </div>

            <p class="text-center text-muted mb-4" style="font-size: 0.95rem;">
                <?= htmlspecialchars($plan['descripcion']) ?>
            </p>

            <hr>

            <p style="font-size: 0.9rem; line-height: 1.7;">
                <?php
                // Muestra las características con checkmarks, separadas por coma o punto y coma
                $items = preg_split('/[,;]+/', $plan['caracteristicas']);
                foreach ($items as $item):
                    $item = trim($item);
                    if ($item):
                ?>
                    <span style="display:block;">
                        <i class="bi bi-check-circle-fill" style="color: <?= $borde ?>;"></i>
                        <?= htmlspecialchars($item) ?>
                    </span>
                <?php endif; endforeach; ?>
            </p>

            <div class="text-center mt-auto pt-3">
                <a href="https://www.shopify.com/es/precios" 
                   target="_blank"
                   class="btn btn-lg w-100"
                   style="background-color: <?= $borde ?>; color: white; border: none;">
                    Empezar con <?= htmlspecialchars($nombre) ?>
                </a>
            </div>

        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- TABLA COMPARATIVA -->
<section class="mb-5">
    <h2 class="mb-4 text-center"><i class="bi bi-table" style="color:#008060;"></i> Comparativa rápida</h2>
    <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
            <thead style="background-color: #008060; color: white;">
                <tr>
                    <th class="text-start">Característica</th>
                    <th>Basic</th>
                    <th>Shopify</th>
                    <th>Advanced</th>
                    <th>Plus</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-start fw-semibold">Precio mensual</td>
                    <td>29 €</td>
                    <td>79 €</td>
                    <td>299 €</td>
                    <td>2.300 €</td>
                </tr>
                <tr>
                    <td class="text-start fw-semibold">Cuentas de personal</td>
                    <td>2</td>
                    <td>5</td>
                    <td>15</td>
                    <td>Ilimitadas</td>
                </tr>
                <tr>
                    <td class="text-start fw-semibold">Ubicaciones de inventario</td>
                    <td>4</td>
                    <td>5</td>
                    <td>8</td>
                    <td>20</td>
                </tr>
                <tr>
                    <td class="text-start fw-semibold">Comisión por transacción</td>
                    <td>2%</td>
                    <td>1%</td>
                    <td>0,5%</td>
                    <td>0,25%</td>
                </tr>
                <tr>
                    <td class="text-start fw-semibold">Informes profesionales</td>
                    <td><i class="bi bi-x-circle-fill text-danger"></i></td>
                    <td><i class="bi bi-check-circle-fill" style="color:#008060;"></i></td>
                    <td><i class="bi bi-check-circle-fill" style="color:#008060;"></i></td>
                    <td><i class="bi bi-check-circle-fill" style="color:#008060;"></i></td>
                </tr>
                <tr>
                    <td class="text-start fw-semibold">Calculadora de envíos avanzada</td>
                    <td><i class="bi bi-x-circle-fill text-danger"></i></td>
                    <td><i class="bi bi-x-circle-fill text-danger"></i></td>
                    <td><i class="bi bi-check-circle-fill" style="color:#008060;"></i></td>
                    <td><i class="bi bi-check-circle-fill" style="color:#008060;"></i></td>
                </tr>
                <tr>
                    <td class="text-start fw-semibold">API avanzada y soporte prioritario</td>
                    <td><i class="bi bi-x-circle-fill text-danger"></i></td>
                    <td><i class="bi bi-x-circle-fill text-danger"></i></td>
                    <td><i class="bi bi-x-circle-fill text-danger"></i></td>
                    <td><i class="bi bi-check-circle-fill" style="color:#008060;"></i></td>
                </tr>
                <tr>
                    <td class="text-start fw-semibold">SSL y hosting incluidos</td>
                    <td colspan="4"><i class="bi bi-check-circle-fill" style="color:#008060;"></i> Todos los planes</td>
                </tr>
                <tr>
                    <td class="text-start fw-semibold">Soporte 24/7</td>
                    <td colspan="4"><i class="bi bi-check-circle-fill" style="color:#008060;"></i> Todos los planes</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>

<!-- NOTA SOBRE COMISIONES -->
<section class="mb-5 p-4 rounded" style="background-color: #fff8e1; border-left: 4px solid #f59e0b;">
    <h5><i class="bi bi-info-circle-fill" style="color:#f59e0b;"></i> Sobre las comisiones por transacción</h5>
    <p class="mb-0">
        Shopify cobra una comisión adicional por cada venta <strong>si no utilizas Shopify Payments</strong> 
        como pasarela de pago. Si activas Shopify Payments (disponible en España y otros países), 
        esta comisión desaparece completamente. Los porcentajes indicados en la tabla corresponden 
        al uso de pasarelas externas como PayPal o Stripe.
    </p>
</section>

<!-- PREGUNTAS FRECUENTES -->
<section class="mb-5 p-5 rounded" style="background-color: #e8f5f0;">
    <h2 class="mb-4"><i class="bi bi-question-circle-fill" style="color:#008060;"></i> Preguntas frecuentes sobre los planes</h2>
    <div class="accordion" id="faqPlanes">

        <div class="accordion-item border-0 mb-2 shadow-sm">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                    ¿Puedo cambiar de plan en cualquier momento?
                </button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqPlanes">
                <div class="accordion-body">
                    Sí. Puedes subir o bajar de plan cuando quieras desde el panel de administración. 
                    El cambio se aplica de forma inmediata y el cobro se ajusta proporcionalmente 
                    al tiempo restante del ciclo de facturación.
                </div>
            </div>
        </div>

        <div class="accordion-item border-0 mb-2 shadow-sm">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                    ¿Hay prueba gratuita?
                </button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqPlanes">
                <div class="accordion-body">
                    Shopify ofrece habitualmente una prueba gratuita de <strong>3 días</strong> sin 
                    necesidad de tarjeta de crédito. Después suele haber una promoción de 
                    <strong>3 meses por 1€/mes</strong> para nuevos usuarios.
                </div>
            </div>
        </div>

        <div class="accordion-item border-0 mb-2 shadow-sm">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                    ¿Qué plan recomiendan para empezar?
                </button>
            </h2>
            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqPlanes">
                <div class="accordion-body">
                    Para la mayoría de negocios que empiezan, el plan <strong>Basic</strong> es más que 
                    suficiente. Incluye todas las funciones esenciales para vender online. 
                    Cuando el volumen de ventas crezca, siempre puedes escalar al plan Shopify o Advanced.
                </div>
            </div>
        </div>

        <div class="accordion-item border-0 shadow-sm">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                    ¿El plan Plus merece la pena?
                </button>
            </h2>
            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqPlanes">
                <div class="accordion-body">
                    El plan <strong>Plus</strong> está pensado para empresas que facturan más de 
                    500.000€ al año. Ofrece acceso a la API avanzada, flujos de automatización 
                    (Shopify Flow), soporte prioritario con un gestor de cuenta dedicado y 
                    condiciones de comisión mucho más bajas.
                </div>
            </div>
        </div>

    </div>
</section>

<section class="text-center my-5">
    <h2>¿Quieres conocer las ventajas e inconvenientes?</h2>
    <p class="fs-5">Descubre en qué situaciones Shopify es la mejor opción y cuándo puede no serlo.</p>
    <a href="ventajas.php" class="btn btn-contacto btn-lg">
        Ver ventajas e inconvenientes <i class="bi bi-arrow-right ms-1"></i>
    </a>
</section>

<?php include 'includes/footer.php'; ?>