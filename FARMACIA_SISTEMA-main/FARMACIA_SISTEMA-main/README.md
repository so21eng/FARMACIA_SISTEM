# Sistema de Gestión de Farmacia (`FARMACIA_SISTEMA`)

Sistema web desarrollado en **Laravel** para la gestión de una farmacia.

### Requisitos previos
* Tener **PHP** y **Composer** instalados.
* Contar con una base de datos (SQLite por defecto o MySQL).

### Cómo ejecutar el proyecto en local

1. **Entra a la carpeta raíz del proyecto** (donde se encuentra el archivo `artisan`):
   * Si descargaste y extrajiste el ZIP desde GitHub, entra con:
     ```bash
     cd FARMACIA_SISTEM-main\FARMACIA_SISTEMA-main\FARMACIA_SISTEMA-main
     ```
   * *(O abre directamente la carpeta interna donde aparece `artisan` desde Visual Studio Code).*

2. **Configura el entorno e instala dependencias** (solo la primera vez):
   ```bash
   copy .env.example .env
   composer install
   php artisan key:generate
   ```

3. **Crea las tablas de la base de datos y carga los datos iniciales** (si usa SQLite y pregunta si deseas crear la base de datos, escribe `yes` y presiona **Enter**):
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Inicia el servidor local:**
   ```bash
   php artisan serve
   ```

### Acceso al sistema
Abre en tu navegador la dirección local: `http://127.0.0.1:8000` (o `http://127.0.0.1:8000/login`).

**Credenciales de ADMINISTRADOR**
* **Correo:** `admin@admin.com`
* **Contraseña:** `12345678`

**Credenciales de VENDEDOR**
* **Correo:** `empleado0001@farmacia.test`
* **Contraseña:** `EMP-DEMO-0001`
