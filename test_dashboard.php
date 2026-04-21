<?php
define('BASE_PATH', __DIR__);
define('APP_PATH', BASE_PATH . '/app');
define('CONFIG_PATH', BASE_PATH . '/config');

// Cargar .env
$_envFile = BASE_PATH . '/.env';
if (file_exists($_envFile)) {
    foreach (file($_envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $_line) {
        if ($_line[0] !== '#' && strpos($_line, '=') !== false) {
            [$_k, $_v] = explode('=', $_line, 2);
            $_k = trim($_k);
            $_v = trim($_v);
            putenv("$_k=$_v");
            $_ENV[$_k] = $_v;
            $_SERVER[$_k] = $_v;
        }
    }
}

// Config
require_once CONFIG_PATH . '/database.php';
require_once APP_PATH . '/helpers/Database.php';
require_once APP_PATH . '/models/Factura.php';
require_once APP_PATH . '/models/Cliente.php';
require_once APP_PATH . '/models/Producto.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Testing Dashboard Queries</h1>";

try {
    echo "1. Factura::ventasMes()... ";
    $res = Factura::ventasMes();
    print_r($res);
    echo "<br>";

    echo "2. Factura::ventasMesAnterior()... ";
    $res = Factura::ventasMesAnterior();
    echo "$res<br>";

    echo "3. Factura::pendientesCobro()... ";
    $res = Factura::pendientesCobro();
    print_r($res);
    echo "<br>";

    echo "4. Cliente::totalActivos()... ";
    $res = Cliente::totalActivos();
    echo "$res<br>";

    echo "5. Producto::stockCritico()... ";
    $res = Producto::stockCritico();
    echo "$res<br>";

    echo "6. Factura::ultimasFacturas(6)... ";
    $res = Factura::ultimasFacturas(6);
    echo "Count: " . count($res) . "<br>";

    echo "7. Testing Sidebar inclusion... ";
    $_SESSION['user_name'] = 'Admin Test';
    $_SESSION['user_role'] = 1;
    $pageTitle = 'Debug Test';
    $ventas_mes = ['total' => 0, 'cantidad' => 0];
    $pct_ventas = 0;
    $pendientes_cobro = ['total' => 0, 'cantidad' => 0];
    $stock_critico = 0;
    $clientes_activos = 0;
    $chart_labels = [];
    $chart_data = [];
    $chart_counts = [];
    $ultimas_facturas = [];
    $productos_criticos = [];
    $ventas_6meses = [];

    // Bypass sidebar script logic if it depends on specific URI
    $_SERVER['REQUEST_URI'] = '/dashboard';

    include APP_PATH . '/views/layout/sidebar.php';
    echo " Sidebar OK<br>";

    echo "8. Testing Footer inclusion... ";
    include APP_PATH . '/views/layout/footer.php';
    echo " Footer OK<br>";

} catch (Error $e) { // Catch Errors as well as Exceptions
    echo "<h2>FATAL ERROR: " . $e->getMessage() . "</h2>";
    echo "File: " . $e->getFile() . " Line: " . $e->getLine() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
} catch (Exception $e) {
    echo "<h2>EXCEPTION: " . $e->getMessage() . "</h2>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
?>
