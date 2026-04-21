# Plan de Implementación: Sistema Insumos Dompla

Este documento detalla el cronograma y las tareas técnicas para convertir los diseños de Stitch y la propuesta comercial en una aplicación funcional de gestión de insumos agrícolas con automatización de ventas por WhatsApp.

## 🎨 Sistema de Diseño: "Deep Earth"
Basado en el proyecto Stitch [DOMPLA Campo Admin Web](https://stitch.withgoogle.com/projects/8375033300882734819).

- **Colores Primarios:** `#173901` (Deep Earth), `#2D5016` (Primary Container).
- **Colores Acento:** `#3B6A00` (Growth), `#695F00` (Harvest).
- **Tipografía:** Manrope (Títulos) / Inter (Cuerpo).
- **Estética:** Premium, sombreados ambientales, sin líneas de borde pesadas, uso de superficies tonales.

---

## 🗓️ Cronograma de Desarrollo

### 🟢 Fase 1: Cimientos y Auth (Semana 1)
- [ ] **1.1. Configuración de Estilos Globales:** Crear `public/css/style.css` con variables de color y tokens de diseño.
- [ ] **1.2. Layout Maestro:** Implementar el Sidebar lateral y el Header con el perfil de usuario.
- [ ] **1.3. Pantalla de Login:** Replicar el diseño de Stitch con fondo fotográfico y efectos de desenfoque.
- [ ] **1.4. Conexión a Base de Datos:** Verificar y asegurar la persistencia con `Database.php`.

### 🟡 Fase 2: Catálogo e Inventario (Semana 2)
- [ ] **2.1. Módulo de Productos:** Crear el modelo `Producto.php` y controlador.
- [ ] **2.2. Gestión de Existencias:** Vista de inventario con alertas de stock bajo.
- [ ] **2.3. Catálogo Público/Interno:** Vista de cuadrícula de productos para consulta rápida.

### 🟠 Fase 3: Integración de Ventas y WhatsApp (Semana 3)
- [ ] **3.1. API de WhatsApp (Evolution API):** Conectar el sistema para recibir notificaciones de mensajes.
- [ ] **3.2. Asistente IA:** Implementar lógica de recomendación (OpenAI/Claude) basada en el catálogo cargado.
- [ ] **3.3. Carrito/Pedido:** Selección de insumos desde el dashboard para generar links de pago.

### 🔴 Fase 4: Pagos y Reportes (Semana 4)
- [ ] **4.1. Pasarela de Pago:** Integración con MercadoPago (Webhook para confirmación automática).
- [ ] **4.2. Módulo de Facturación:** Generación de recibos simples para el cliente.
- [ ] **4.3. Dashboard de KPIs:** Gráficos de ventas, cobros pendientes y estadísticas de conversión.

---

## 🛠️ Stack Técnico Seleccionado
- **Backend:** PHP 8.1+ (MVC Puro para ligereza en el hosting).
- **Frontend:** Vanilla JS / CSS Moderno (Variables CSS + Flexbox/Grid).
- **Base de Datos:** MySQL / MariaDB.
- **APIs:** Evolution API (WA), OpenAI (IA), MercadoPago (Pagos).

## 🚩 Próximos Pasos (Hoy)
1. Crear el archivo `public/css/style.css` con el sistema de tokens.
2. Actualizar el Sidebar en la vista del Dashboard.
3. Ajustar el Login para igualar el nivel visual de Stitch.
