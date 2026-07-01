-- Base de Datos DOMPLA CAMPO
-- Crear tablas iniciales

-- Tabla de Roles
CREATE TABLE roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion TEXT,
    permisos JSON,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Usuarios
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre_completo VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    contraseña VARCHAR(255) NOT NULL,
    rol_id INT NOT NULL,
    estado ENUM('Activo', 'Inactivo') DEFAULT 'Activo',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ultima_sesion DATETIME NULL,
    FOREIGN KEY (rol_id) REFERENCES roles(id)
);

-- Tabla de Categorías de Productos
CREATE TABLE categorias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Proveedores
CREATE TABLE proveedores (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    ruc_nit VARCHAR(20),
    email VARCHAR(100),
    telefono VARCHAR(20),
    contacto_principal VARCHAR(100),
    direccion TEXT,
    ciudad VARCHAR(50),
    terminos_pago VARCHAR(100),
    estado ENUM('Activo', 'Inactivo') DEFAULT 'Activo',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Productos
CREATE TABLE productos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    codigo_barras VARCHAR(50) UNIQUE,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    categoria_id INT,
    precio_base DECIMAL(10, 2) NOT NULL,
    porcentaje_iva DECIMAL(5, 2) DEFAULT 0,
    precio_venta DECIMAL(10, 2) NOT NULL,
    costo_compra DECIMAL(10, 2),
    margen_ganancia DECIMAL(5, 2),
    stock_actual INT DEFAULT 0,
    stock_minimo INT DEFAULT 10,
    stock_maximo INT DEFAULT 100,
    unidad_medida VARCHAR(20),
    ubicacion VARCHAR(100),
    proveedor_id INT,
    fecha_vencimiento DATE,
    numero_lote VARCHAR(50),
    imagen VARCHAR(255),
    tipo_ubicacion_stock VARCHAR(50) DEFAULT 'oficina',
    activo BOOLEAN DEFAULT true,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id),
    FOREIGN KEY (proveedor_id) REFERENCES proveedores(id),
    INDEX idx_codigo (codigo_barras),
    INDEX idx_nombre (nombre)
);

-- Tabla de Clientes
CREATE TABLE clientes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre_completo VARCHAR(100) NOT NULL,
    ruc_nit VARCHAR(20) UNIQUE,
    email VARCHAR(100),
    telefono VARCHAR(20),
    tipo_cliente ENUM('Mayorista', 'Minorista', 'Distribuidor') DEFAULT 'Minorista',
    limite_credito DECIMAL(12, 2) DEFAULT 0,
    telefono_alternativo VARCHAR(20),
    direccion TEXT,
    ciudad VARCHAR(50),
    estado ENUM('Activo', 'Suspendido', 'Inactivo') DEFAULT 'Activo',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ultima_compra DATE,
    INDEX idx_ruc (ruc_nit),
    INDEX idx_email (email)
);

-- Tabla de Facturas
CREATE TABLE facturas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    numero_factura VARCHAR(50) UNIQUE NOT NULL,
    cliente_id INT NOT NULL,
    fecha_factura DATE NOT NULL,
    subtotal DECIMAL(12, 2),
    total_iva DECIMAL(12, 2),
    total DECIMAL(12, 2) NOT NULL,
    metodo_pago ENUM('Efectivo', 'Credito', 'Transferencia', 'Cheque') DEFAULT 'Efectivo',
    estado ENUM('Pendiente', 'Pagada', 'Anulada') DEFAULT 'Pendiente',
    usuario_id INT,
    numero_control VARCHAR(50),
    descuento DECIMAL(12, 2) DEFAULT 0,
    recargo DECIMAL(12, 2) DEFAULT 0,
    total_exento DECIMAL(12, 2) DEFAULT 0,
    base_imponible DECIMAL(12, 2) DEFAULT 0,
    tipo_documento ENUM('Factura', 'Nota de Entrega') DEFAULT 'Factura',
    observaciones TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    INDEX idx_numero (numero_factura),
    INDEX idx_cliente (cliente_id),
    INDEX idx_fecha (fecha_factura)
);

-- Tabla de Detalle Facturas
CREATE TABLE detalle_facturas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    factura_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10, 2),
    porcentaje_iva DECIMAL(5, 2) DEFAULT 0,
    subtotal DECIMAL(12, 2),
    FOREIGN KEY (factura_id) REFERENCES facturas(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);

-- Tabla de Movimientos de Caja
CREATE TABLE movimientos_caja (
    id INT PRIMARY KEY AUTO_INCREMENT,
    fecha DATE NOT NULL,
    tipo ENUM('Ingreso', 'Egreso') NOT NULL,
    concepto VARCHAR(255),
    monto DECIMAL(12, 2) NOT NULL,
    factura_id INT,
    usuario_id INT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (factura_id) REFERENCES facturas(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    INDEX idx_fecha (fecha),
    INDEX idx_tipo (tipo)
);

-- Tabla de Cuentas por Cobrar
CREATE TABLE cuentas_por_cobrar (
    id INT PRIMARY KEY AUTO_INCREMENT,
    factura_id INT NOT NULL,
    cliente_id INT NOT NULL,
    monto_total DECIMAL(12, 2),
    monto_pagado DECIMAL(12, 2) DEFAULT 0,
    monto_pendiente DECIMAL(12, 2),
    fecha_vencimiento DATE,
    dias_mora INT DEFAULT 0,
    interes_mora DECIMAL(12, 2) DEFAULT 0,
    estado ENUM('Pendiente', 'Parcial', 'Pagada') DEFAULT 'Pendiente',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (factura_id) REFERENCES facturas(id),
    FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    INDEX idx_estado (estado),
    INDEX idx_vencimiento (fecha_vencimiento)
);

-- Tabla de Categorías de Gastos
CREATE TABLE categorias_gasto (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion TEXT,
    presupuesto_mensual DECIMAL(12, 2),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Gastos Operativos
CREATE TABLE gastos_operativos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    categoria_gasto_id INT NOT NULL,
    descripcion VARCHAR(255),
    monto DECIMAL(12, 2),
    proveedor_id INT,
    fecha_gasto DATE,
    numero_factura VARCHAR(50),
    aprobado_por INT,
    estado ENUM('Pendiente', 'Aprobado', 'Pagado') DEFAULT 'Pendiente',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_gasto_id) REFERENCES categorias_gasto(id),
    FOREIGN KEY (proveedor_id) REFERENCES proveedores(id),
    FOREIGN KEY (aprobado_por) REFERENCES usuarios(id),
    INDEX idx_estado (estado),
    INDEX idx_fecha (fecha_gasto)
);

-- Tabla de Empleados
CREATE TABLE empleados (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre_completo VARCHAR(100) NOT NULL,
    cedula VARCHAR(20) UNIQUE NOT NULL,
    cargo VARCHAR(50),
    sueldo_base DECIMAL(12, 2),
    bono_produccion DECIMAL(12, 2) DEFAULT 0,
    porcentaje_isapol DECIMAL(5, 2) DEFAULT 4.27,
    porcentaje_afp DECIMAL(5, 2) DEFAULT 10,
    descuentos_otros DECIMAL(12, 2) DEFAULT 0,
    fecha_ingreso DATE,
    estado ENUM('Activo', 'Inactivo') DEFAULT 'Activo',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Nómina
CREATE TABLE nomina (
    id INT PRIMARY KEY AUTO_INCREMENT,
    empleado_id INT NOT NULL,
    periodo VARCHAR(7), -- YYYY-MM
    sueldo_base DECIMAL(12, 2),
    bono_produccion DECIMAL(12, 2),
    sueldo_bruto DECIMAL(12, 2),
    descuento_isapol DECIMAL(12, 2),
    descuento_afp DECIMAL(12, 2),
    otros_descuentos DECIMAL(12, 2),
    total_descuentos DECIMAL(12, 2),
    sueldo_neto DECIMAL(12, 2),
    fecha_pago DATE,
    estado ENUM('Pagado', 'Pendiente') DEFAULT 'Pendiente',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (empleado_id) REFERENCES empleados(id),
    INDEX idx_periodo (periodo),
    INDEX idx_estado (estado)
);

-- Tabla de Auditoría (Logs)
CREATE TABLE auditoria (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT,
    tabla VARCHAR(100),
    accion ENUM('INSERT', 'UPDATE', 'DELETE'),
    registro_id INT,
    datos_anterior JSON,
    datos_nuevo JSON,
    ip_address VARCHAR(45),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    INDEX idx_tabla (tabla),
    INDEX idx_accion (accion),
    INDEX idx_fecha (fecha_creacion)
);

-- Índices adicionales
ALTER TABLE productos ADD FULLTEXT INDEX idx_busqueda (nombre, descripcion);
ALTER TABLE clientes ADD FULLTEXT INDEX idx_busqueda_cliente (nombre_completo, ruc_nit);
