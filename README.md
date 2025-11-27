UrbanizaPro - Sistema de Gestión de UrbanizaciónEste proyecto es una plataforma web desarrollada con Laravel 12 y Tailwind CSS, diseñada para la publicación y administración de Terrenos, Casas, Financiamiento y Noticias para una urbanización.

🚀 1. Configuración del EntornoEl proyecto fue desarrollado utilizando PostgreSQL como base de datos.

Requisitos PreviosPHP: >= 8.2Composer: Última versión.Node.js & npm: Para compilar los assets de Tailwind.PostgreSQL: Servidor de base de datos operativo.1.1 Clonación y DependenciasAbre tu terminal y ejecuta los siguientes comandos:

Bash# 1. Clonar el repositorio
git clone [URL_DEL_REPOSITORIO] UrbanizaPro
cd UrbanizaPro

# 2. Instalar las dependencias de PHP
composer install

# 3. Instalar dependencias de frontend (Tailwind CSS)
npm install

# 4. Compilar los assets de frontend (Tailwind/Vite)
npm run dev
# O para producción: npm run build

1.2 Configuración de PostgreSQLCrea la Base de Datos: Crea una base de datos vacía en PostgreSQL (ej., urbanizapro_db).
Configura .env: Copia el archivo de ejemplo y configura las credenciales:Bashcp .env.example .env
Abre el archivo .env y ajusta:Fragmento de códigoDB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=urbanizapro_db
DB_USERNAME=your_pgsql_user
DB_PASSWORD=your_pgsql_password
Generar Clave de Aplicación:Bashphp artisan key:generate

💾 2. Inicialización de Base de Datos y SeedersEste paso creará todas las tablas y poblará la base de datos con el usuario Administrador Principal.
Bash# Ejecuta las migraciones (estructura de tablas) y el seeder (datos iniciales)
php artisan migrate:fresh --seed
Credenciales del Administrador:UsuarioEmailContraseñaAdmin Principaladmin@urbanizapro.compassword

🌐 3. Ejecución del ProyectoPara ejecutar la aplicación localmente, usa el servidor de desarrollo de PHP o configura Nginx (como se hizo en Fedora).
Opción 1: Servidor de Desarrollo de PHP (Más simple)Bashphp artisan serve
Accede a la aplicación en tu navegador: http://127.0.0.1:8000
Opción 2: Nginx/Servidor WebSi utilizas Nginx, asegúrate de que el Virtual Host apunte al directorio public de la aplicación. 
Además, para que las fotos funcionen, debes recrear el enlace simbólico del storage:Bashphp artisan storage:link

🔒 4. Flujo de Uso y Módulos PrincipalesInicio de Sesión y Acceso AdminNavega a http://127.0.0.1:8000/login.Inicia sesión con las credenciales del Administrador.
Serás redirigido automáticamente al Panel de Administración (/admin/dashboard).
Gestión de Contenido Dinámico (CRUD)El Administrador tiene acceso a los siguientes módulos, todos protegidos por el AdminMiddleware (Auth::id() === 1):

A. Módulo Noticias (Fase 1)Propósito: Publicar novedades al público.Acceso: Menú Noticias (/admin/noticias).
Controlador: NoticiaController.php.
Vista Pública: http://127.0.0.1:8000/noticias (muestra la lista con diseño responsive).

B. Módulo Financiamiento (Fase 2)Propósito: Gestionar tasas de interés y planes de préstamo.
Acceso: Menú Financiamiento (/admin/financiamiento).
Controlador: FinanciamientoController.php.
Vista Pública: http://127.0.0.1:8000/financiamiento (Muestra la calculadora y los planes).

C. Módulo Terrenos y Casas (Fase 3)
Propósito: Administrar inventario de propiedades e imágenes.
Terrenos: Maneja Manzana, Lote, Area (m²), Precio/m², e Imagen Principal.
Casas: Maneja Cuartos, Baños, Área de Construcción, y Galería de Fotos (Múltiples).
Publicación: Se incluye la funcionalidad de Publicar Terrenos/Casas directamente a la sección de Noticias.

🛠️ 5. Estructura de Desarrollo y Convenciones
Framework: Laravel 12 (Estructura simplificada).
Frontend: Blade + Tailwind CSS (Diseño Mobile-First/Responsive).
Middlewares: Uso de admin middleware registrado en bootstrap/app.php.
Clave de Modelo: Las propiedades de modelo utilizan el trait HasFactory y la protección $fillable para evitar la MassAssignmentException.
Imágenes: Las rutas se gestionan a través del disco public de Laravel (Storage::disk('public')) y se accede a ellas en las vistas vía {{ asset('storage/' . $ruta) }}.