<?php
// 1. CONSTANTES Y CONFIGURACIÓN DEL SISTEMA
const VELOCIDAD_LUZ = 300000; // km/s
const AÑO_ACTUAL = 2026;

// 2. BASE DE DATOS DE PLANETAS (Array multidimensional para recorrer con loops)
$planetas = [
    [
        "nombre" => "Mercurio",
        "tipo" => "Rocoso",
        "temperatura" => 167, // Promedio en °C
        "distancia_sol" => 57.9, // Millones de km
        "habitabilidad" => false,
        "satelites" => []
    ],
    [
        "nombre" => "Tierra",
        "tipo" => "Rocoso",
        "temperatura" => 15,
        "distancia_sol" => 149.6,
        "habitabilidad" => true,
        "satelites" => ["Luna"]
    ],
    [
        "nombre" => "Marte",
        "tipo" => "Rocoso",
        "temperatura" => -65,
        "distancia_sol" => 227.9,
        "habitabilidad" => false, // No sin trajes especiales
        "satelites" => ["Fobos", "Deimos"]
    ],
    [
        "nombre" => "Júpiter",
        "tipo" => "Gaseoso",
        "temperatura" => -110,
        "distancia_sol" => 778.5,
        "habitabilidad" => false,
        "satelites" => ["Ío", "Europa", "Ganímedes", "Calisto"]
    ],
    [
        "nombre" => "Gliese 581g",
        "tipo" => "Exoplaneta (Supertierra)",
        "temperatura" => -20,
        "distancia_sol" => 19000000, // Muy lejano
        "habitabilidad" => true, // Teóricamente en zona habitable
        "satelites" => ["Desconocido"]
    ]
];

// 3. FUNCIONES DE APOYO
function inyectarEstilos() {
    echo "
    <style>
        body {
            background-color: #0b0f19;
            color: #e2e8f0;
            font-family: 'Courier New', Courier, monospace;
            padding: 30px;
        }
        h1, h2 {
            color: #38bdf8;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .contenedor-sistema {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            margin-top: 30px;
        }
        .tarjeta-planeta {
            background: #1e293b;
            border: 1px solid #475569;
            border-radius: 12px;
            padding: 20px;
            width: 280px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
        }
        .tarjeta-planeta h3 {
            color: #f1f5f9;
            border-bottom: 2px solid #38bdf8;
            padding-bottom: 5px;
            margin-top: 0;
        }
        .alerta-habitable {
            background-color: #065f46;
            color: #34d399;
            padding: 5px;
            text-align: center;
            font-weight: bold;
            border-radius: 4px;
            margin-top: 10px;
        }
        .alerta-hostil {
            background-color: #991b1b;
            color: #fca5a5;
            padding: 5px;
            text-align: center;
            font-weight: bold;
            border-radius: 4px;
            margin-top: 10px;
        }
        .badge {
            background: #0f172a;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 12px;
        }
        .bitacora {
            background: #111827;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            max-width: 800px;
            margin: 40px auto;
            border-radius: 0 8px 8px 0;
        }
    </style>
    ";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Federación Interplanetaria - Terminal</title>
    <?php editarEstilos(); // Inyectamos el CSS dinámicamente desde PHP ?>
</head>
<body>

    <h1>🛰️ Sistema de Monitoreo Interplanetario 🛰️</h1>
    <p style="text-align: center;">Año del registro de datos: <strong><?php echo AÑO_ACTUAL; ?></strong></p>

    <div class="bitacora">
        <h2>Simulación de Radar Cuántico (Bucle FOR)</h2>
        <p>Enviando pulsos de sincronización a las balizas espaciales...</p>
        <ul>
            <?php 
            // Usamos un ciclo FOR clásico para contar los pulsos de sincronización de datos
            for ($pulso = 1; $pulso <= 5; $pulso++) {
                echo "<li>[OK] Pulso de datos espacial #$pulso enviado exitosamente.</li>";
            }
            ?>
        </ul>
    </div>

    <h2>Catálogo de Cuerpos Celestes Detectados</h2>
    
    <div class="contenedor-sistema">
        <?php 
        // Contamos cuántos planetas hay en nuestro array para usar en el ciclo FOR
        $totalPlanetas = count($planetas);

        for ($i = 0; $i < $totalPlanetas; $i++) {
            $p = $planetas[$i]; // Obtenemos el planeta actual de la iteración
            ?>
            <div class="tarjeta-planeta">
                <h3><?php echo $p['nombre']; ?></h3>
                <p><strong>Tipo:</strong> <?php echo $p['tipo']; ?></p>
                <p><strong>Distancia al Sol:</strong> <?php echo $p['distancia_sol']; ?> M de km</p>
                <p><strong>Temperatura:</strong> <?php echo $p['temperatura']; ?>°C</p>
                
                <p><strong>Estado Climático:</strong> 
                    <?php 
                    if ($p['temperatura'] > 100) {
                        echo "<span style='color: #ef4444;'>Infierno Térmico</span>";
                    } elseif ($p['temperatura'] < -50) {
                        echo "<span style='color: #60a5fa;'>Glaciación Extrema</span>";
                    } else {
                        echo "<span style='color: #34d399;'>Rango Templado</span>";
                    }
                    ?>
                </p>

                <p><strong>Satélites conocidos:</strong><br>
                    <?php 
                    $cantidadSatelites = count($p['satelites']);
                    
                    if ($cantidadSatelites === 0) {
                        echo "<small>Ninguno detectado.</small>";
                    } else {
                        // Recorremos los satélites dentro de la tarjeta
                        for ($j = 0; $j < $cantidadSatelites; $j++) {
                            echo "<span class='badge'>" . $p['satelites'][$j] . "</span> ";
                        }
                    }
                    ?>
                </p>

                <?php if ($p['habitability'] === true): ?>
                    <div class="alerta-habitable">Apto para Colonización</div>
                <?php else: ?>
                    <div class="alerta-hostil">Requiere Terraformación</div>
                <?php endif; ?>

            </div>
            <?php
        }
        ?>
    </div>

    <?php
    // Una pequeña trampa intencional para verificar si se copió bien la función del CSS anterior
    function editarEstilos() {
        inyectarEstilos();
    }
    ?>
</body>
</html>