# Stación 79 - Sistema de Comandas Digitales

**Stación 79** es un sistema web integral (MVC) desarrollado en Laravel para la gestión en tiempo real de un Restobar. Está diseñado con una arquitectura robusta orientada a funcionar bajo red local (LAN), garantizando estabilidad operativa sin depender de conexión a Internet externa.

## Características Principales
- **Arquitectura Local (LAN):** 100% independiente de CDNs o APIs externas. Activos estáticos gestionados y compilados con Vite.
- **Módulo de Mesero (Móvil):** Experiencia "App-like" con Bottom Navigation, gestor rápido de mesas, carrito de compras asíncrono con AlpineJS y modal de pagos integrados.
- **Módulo de Cocina (Live):** Dashboard visual interactivo ("Crimson Glass UI") que utiliza Auto-Polling (Fetch API) para recargar las comandas pendientes cada 5 segundos sin recargar la página entera.
- **Módulo de Administración:** CRUDs centralizados de Menú, Usuarios, control en tiempo real de ocupación y gráficos/KPIs calculados al vuelo desde la base de datos (Ingresos Diarios, Mensuales, Top Ventas).
- **Facturación POS Integrada:** Generador de boletas en PDF descargables (DomPDF) y soporte para tiqueteras térmicas (80/58mm) en POS.

## Interfaz "Crimson Glass"
El sistema maneja de forma global una estética oscura inmersiva con acentos rojo profundo (Deep Red / #8b001a) y tipografía combinada de Google (Montserrat e Inter).

---

## 🚀 Credenciales de Prueba

Una vez levantado el entorno local (ej. `php artisan serve` e ir a `http://localhost:8000/login`), puedes acceder al sistema con los siguientes usuarios pre-configurados:

| Rol de Usuario | Correo Electrónico | Contraseña |
| :--- | :--- | :--- |
| **Administrador** | `admin@stacion79.com` | `password123` |
| **Mesero** | `mesero@stacion79.com` | `password123` |
| **Cocina** | `cocina@stacion79.com` | `password123` |

*(Nota: En producción, se exige cambiar las contraseñas tras el primer inicio).*

---

## Requisitos Técnicos
- PHP 8.2+
- Composer
- MySQL 8+ / MariaDB
- Node.js & npm (Para Vite build)
- Extensión GD de PHP (Para la librería de PDF)

## Instalación y Arranque Rápido
1. Clonar o descargar el repositorio.
2. Copiar `.env.example` a `.env` y configurar la conexión a la base de datos MySQL local.
3. Instalar dependencias backend: `composer install`
4. Instalar dependencias frontend: `npm install`
5. Generar key, migrar e inyectar usuarios semilla:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   ```
6. Compilar assets locales para producción: `npm run build`

## Pruebas de Calidad (Testing)
El sistema incluye un conjunto de pruebas automatizadas (Feature Tests) escritas en **Pest PHP** para garantizar la integridad de los módulos de Administrador, Mesero, Cocina y la Autenticación.
Para ejecutar la suite de pruebas localmente:
```bash
php artisan test
```
7. Levantar el servidor: `php artisan serve`

¡A disfrutar el sistema! 🍽️
