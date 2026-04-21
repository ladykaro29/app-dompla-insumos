<?php
require_once APP_PATH . '/models/Factura.php';
require_once APP_PATH . '/models/Cliente.php';
require_once APP_PATH . '/models/Producto.php';

class DashboardController {
    public static function index() {
        // Stats principales
        $ventas_mes        = Factura::ventasMes();
        $ventas_mes_ant    = Factura::ventasMesAnterior();
        $pendientes_cobro  = Factura::pendientesCobro();
        $clientes_activos  = Cliente::totalActivos();
        $stock_critico     = Producto::stockCritico();
        $ultimas_facturas  = Factura::ultimasFacturas(6);

        // Calcular % cambio ventas
        $pct_ventas = 0;
        if ($ventas_mes_ant > 0) {
            $pct_ventas = round((($ventas_mes['total'] - $ventas_mes_ant) / $ventas_mes_ant) * 100, 1);
        }

        // Productos con stock crítico
        $productos_criticos = Producto::todos('', '', true);

        // Datos para gráfico de ventas (últimos 6 meses)
        $ventas_6meses = Factura::ventasUltimos6Meses();

        include APP_PATH . '/views/dashboard/index.php';
    }
}
?>
