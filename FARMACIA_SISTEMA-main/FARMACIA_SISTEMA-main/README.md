# Sistema de Gestión de Farmacia (`FARMACIA_SISTEMA`)

Sistema web desarrollado en **Laravel** para la gestión de una farmacia.

### Requisitos previos
* Tener **PHP** y **Composer** instalados.
* Contar con una base de datos (SQLite por defecto o MySQL).

### Cómo ejecutar el proyecto en local
1. Entra a la carpeta del proyecto:
   ```bash
   cd FARMACIA_SISTEMA-main
   ```
2. Crea/actualiza las tablas de la base de datos y carga los datos iniciales:
   ```bash
   php artisan migrate:fresh --seed
   ```
3. Inicia el servidor local:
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
