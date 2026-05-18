# 🛹 Freestyle Store — Tienda Online

Aplicación web tipo e-commerce desarrollada en **PHP 8** con arquitectura MVC artesanal, MySQL/MariaDB, PDO y Bootstrap 5.

Práctica Final del módulo **Desarrollo Web en Entorno Servidor (DWES)** — 2.º DAW FP Semipresencial.

🌐 **URL del proyecto:** [https://mitiendadwes.infinityfreeapp.com](https://mitiendadwes.infinityfreeapp.com)

---

## 👤 Usuarios de prueba

| Rol | Email | Contraseña | Acceso |
|-----|-------|------------|--------|
| Admin | admin@freestylestore.es | password | Panel completo |
| Empleado | empleado@freestylestore.es | password | Panel (sin usuarios/informes) |
| Cliente | cliente@freestylestore.es | password | Tienda pública |

---

## ✅ Funcionalidades implementadas

- Catálogo público con categorías dinámicas, búsqueda y filtrado
- Ordenación del catálogo por nombre y precio
- Carrito de compra con sesiones PHP
- Compra como **invitado** o como **usuario registrado**
- Registro y login con `password_hash()` / `password_verify()`
- Control de acceso por roles: visitante, cliente, empleado, administrador
- Proceso de compra completo: carrito → checkout → confirmación → pedido en BD
- Panel de administración con CRUD de productos, categorías, usuarios y pedidos
- Bajas lógicas (campo `activo`) en productos, categorías y usuarios
- Cambio de estado de pedidos: Pendiente → Enviado → Entregado / Cancelado
- Perfil de cliente editable + cambio de contraseña
- Historial de pedidos con detalle de líneas
- Informes: ventas por mes y productos más vendidos (solo admin)
- Subida de imágenes con validación de extensión
- Integración con **API OpenWeatherMap** en página de Envíos
- Diseño responsive con Bootstrap 5 y Bootstrap Icons

---

## 🗂️ Estructura de carpetas

```
tienda/
├── index.php                        ← Router principal
├── config/
│   ├── conectar_bd.php              ← Conexión PDO (no incluido en repo)
│   └── sesion.php                   ← Helpers de sesión y roles
├── controllers/
│   ├── auth_controller.php          ← Login, registro, logout
│   ├── carrito_controller.php       ← Gestión del carrito
│   └── pedido_controller.php        ← Checkout y confirmación
├── models/
│   ├── UsuarioModel.php
│   ├── ArticuloModel.php
│   ├── CategoriaModel.php
│   └── PedidoModel.php
├── views/
│   ├── shared/
│   │   ├── header.php               ← Navbar con carrito y roles
│   │   ├── footer.php
│   │   └── sidebar_admin.php        ← Menú lateral panel admin
│   ├── auth/
│   │   ├── login.php
│   │   └── registro.php
│   ├── publico/
│   │   ├── inicio.php
│   │   ├── catalogo.php
│   │   ├── detalle_articulo.php
│   │   ├── carrito.php
│   │   ├── checkout.php
│   │   ├── pedido_ok.php
│   │   └── envios.php               ← API OpenWeatherMap
│   ├── cliente/
│   │   ├── perfil.php
│   │   ├── mis_pedidos.php
│   │   └── detalle_pedido.php
│   ├── admin/
│   │   ├── dashboard.php
│   │   ├── articulos.php
│   │   ├── categorias.php
│   │   ├── pedidos.php
│   │   ├── usuarios.php
│   │   └── informes.php
│   └── empleado/
│       └── dashboard.php
├── css/estilo.css
├── uploads/img/                     ← Imágenes de productos
└── freestyle_store.sql              ← Script de la base de datos
```

---

## 🗄️ Base de datos

Nombre: `freestyle_store`

| Tabla | Descripción |
|-------|-------------|
| `categorias` | Categorías con soporte de subcategorías (FK recursiva) |
| `usuarios` | Clientes, empleados y administradores |
| `articulos` | Productos con imagen, precio y descuento |
| `pedidos` | Cabecera del pedido con estado y total |
| `lineapedido` | Líneas de pedido con precio histórico |

---

## 🔒 Seguridad

- Consultas preparadas con PDO (evita SQL Injection)
- Contraseñas cifradas con `password_hash()` / `password_verify()`
- Sanitización de entradas con `htmlspecialchars()`, `filter_input()`, `trim()`
- Control de sesión centralizado en `config/sesion.php`
- Control de acceso por rol en todas las rutas protegidas
- Bajas lógicas en lugar de eliminaciones definitivas
- Validación de extensión en subida de imágenes

---

## 🌦️ API externa — OpenWeatherMap

Integrada en la página de **Envíos**. Permite consultar el tiempo en cualquier ciudad usando la API pública de OpenWeatherMap con `file_get_contents()` y `json_decode()`.

---

## ⚙️ Instalación local

1. Copia la carpeta en `C:\xampp\htdocs\tienda\`
2. Importa `freestyle_store.sql` en phpMyAdmin
3. Crea `config/conectar_bd.php` con tus datos de conexión:
```php
<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'freestyle_store');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
```
4. Abre `http://localhost/tienda/`

---

## 🛠️ Tecnologías

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?logo=javascript&logoColor=black)
