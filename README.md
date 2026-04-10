# Sistema de Gestión de Lotes y Vendedores

Este proyecto es una aplicación web diseñada para la administración de lotes de terreno y la gestión de vendedores asignados, desarrollada como parte de una prueba técnica. La aplicación permite el control total de los registros (CRUD) con una interfaz moderna, reactiva y protegida por autenticación.

## 🛠️ Stack Tecnológico
* **Backend:** PHP 8.1+ (Laravel 10).
* **Frontend:** Vue 3 (Composition API) con Inertia.js y Vite.
* **Estilos:** Tailwind CSS.
* **Base de Datos:** MariaDB / MySQL.
* **Infraestructura:** Docker & Docker Compose.

---

## 🚀 Instalación Paso a Paso (Entorno Docker + WSL)

Sigue estas instrucciones al pie de la letra para levantar el proyecto desde cero en tu computadora.

### 1. Clonar y Preparar el Entorno
Abre tu terminal (se recomienda usar Ubuntu en WSL2 si estás en Windows) y ejecuta:
```bash
git clone <tu-repositorio-aqui>
cd nombre-del-proyecto
###Copia el archivo de configuración de variables de entorno:
cp .env.example .env
#IMPORTANTE: Abre el archivo .env y asegúrate de que la conexión a la base de datos apunte a tu contenedor. Generalmente DB_HOST=mariadb o el nombre que tenga tu servicio de base de datos en el archivo docker-compose.yml.
###2. Levantar la Infraestructura (Contenedores)
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php84-composer:latest \
    composer install --ignore-platform-reqs
Si utilizaste Laravel Sail, te sugiero simplificar las instrucciones, ya que Sail es precisamente un "wrapper" para que el usuario no tenga que escribir comandos largos de Docker ni entrar manualmente a los contenedores.

Tu archivo actual funcionaría, pero es un poco "manual". Aquí te dejo una versión optimizada y más profesional para el README, aprovechando que usas Sail:

🚀 Instalación y Configuración (con Laravel Sail)
Este proyecto utiliza Laravel Sail, lo que facilita el levantamiento del entorno mediante Docker sin configurar servicios manualmente.

###1. Clonar y Preparar el Entorno
#Abre tu terminal (se recomienda Ubuntu en WSL2) y ejecuta:
git clone <tu-repositorio-aqui>
cd nombre-del-proyecto
cp .env.example .env
###2. Levantar la Infraestructura
#La primera vez, instalaremos las dependencias de PHP para que Sail pueda arrancar:
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php84-composer:latest \
    composer install --ignore-platform-reqs

##Despues, levantar los contenedores en segundo plano:
./vendor/bin/sail up -d
### 3. Configuración del Proyecto
#Ejecuta los siguientes comandos a través de Sail para configurar la base de datos y las llaves:
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
###4. Frontend (Vue.js + Vite)
#Instala las dependencias de Node y arranca el servidor de desarrollo:
./vendor/bin/sail npm install
./vendor/bin/sail npm run dev
#Una vez corriendo, dejar la terminal sin cerrar y dirigirte a http://localhost/register, crear un usuario y hacer pruebas
## 📖 Documentación del Sistema

$Toda la documentación técnica, manuales de usuario y diagramas de arquitectura se encuentran en la carpeta raíz del proyecto:

🔗 **[Ver Documentación del Sistema](./docs/CODE_DOCUMENTATION.md)**

### Contenido de la carpeta:
* **Manuales:** Guías de configuración y uso.
* **Arquitectura:** Detalles sobre la estructura de la base de datos y flujos de trabajo.
* **API:** Referencias de endpoints y servicios externos.