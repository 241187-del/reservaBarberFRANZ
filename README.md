# Barber Franz — FranzGo

Sistema web de reservas para la barbería **Barber Franz**. Permite a los clientes reservar, reprogramar y cancelar citas en línea, consultar el catálogo de productos y ver la galería de trabajos. El administrador gestiona citas, servicios, horarios, productos, galería y reportes.

Proyecto de la asignatura **Ingeniería de Software I**, Escuela Profesional de Ingeniería Informática y Sistemas, Universidad Nacional Micaela Bastidas de Apurímac. Semestre 2026-II.

## Integrantes

| Integrante | Rol |
|---|---|
| Julio Cesar Falcón Salinas | Líder del proyecto y Tester |
| Lira Liz Cconislla Sihuincha | Analista |
| Frank Yuri Ramirez Borda | Diseñador |
| Jean Paul Estrada Robles | Desarrollador |

## Funcionalidades

**Cliente**
- Registro e inicio de sesión.
- Consultar servicios, catálogo de productos y galería de trabajos (sin necesidad de cuenta).
- Reservar una cita eligiendo servicio, fecha y horario libre (hasta 14 días adelante).
- Reprogramar citas pendientes y cancelar sus citas.

**Administrador**
- Panel con resumen de citas.
- Confirmar o cancelar citas, con filtros por fecha y estado.
- Gestionar servicios, horarios de atención y productos.
- Subir y eliminar fotos y videos de la galería.
- Reportes de reservas por rango de fechas, con descarga en CSV.

## Tecnologías

- **Lenguaje:** PHP 8.2
- **Base de datos:** MySQL / MariaDB
- **Interfaz:** HTML5, CSS3
- **Arquitectura:** MVC (Modelo, Vista, Controlador)
- **Servidor de desarrollo:** XAMPP y el servidor integrado de PHP
- **Control de versiones:** Git y GitHub

## Estructura del proyecto

```
reservaBarberFRANZ/
├── docs/                  # Entregables, diagramas, manuales y práctica de Git
├── src/
│   ├── app/
│   │   ├── models/        # Modelo: acceso a datos y reglas
│   │   ├── views/         # Vista: páginas que ve el usuario
│   │   └── controllers/   # Controlador: flujo entre modelo y vista
│   ├── config/            # Conexión a la base de datos
│   ├── database/          # Scripts SQL (esquema y datos de prueba)
│   └── public/            # Punto de entrada, CSS e imágenes
├── .gitignore
└── README.md
```

## Instalación

**Requisitos:** XAMPP (PHP 8.2 y MySQL/MariaDB) y Git.

1. **Clonar el repositorio**
   ```
   git clone https://github.com/241187-del/reservaBarberFRANZ.git
   cd reservaBarberFRANZ
   ```

2. **Encender MySQL** desde el Panel de control de XAMPP. Anota su puerto (3306 o 3307).

3. **Configurar la conexión.** Copia `src/config/database.example.php` como `src/config/database.php` y completa tus datos (puerto, usuario y contraseña). Este archivo no se sube a GitHub.

4. **Crear la base de datos y los datos de prueba** (desde cmd, ajusta la ruta de XAMPP y el puerto):
   ```
   C:\xampp\mysql\bin\mysql.exe -u root -P 3307 --default-character-set=utf8mb4 < src\database\barberfranz.sql
   C:\xampp\mysql\bin\mysql.exe -u root -P 3307 --default-character-set=utf8mb4 < src\database\datos_prueba.sql
   ```

5. **Crear la cuenta del administrador** (cambia el correo y la contraseña):
   ```
   php -r "require 'src/config/database.php'; conectar()->prepare('INSERT INTO usuarios (nombres, apellidos, telefono, email, password_hash, rol) VALUES (?, ?, ?, ?, ?, ?)')->execute(['Admin', 'Barber Franz', '999000000', 'TU_CORREO', password_hash('TU_CLAVE', PASSWORD_DEFAULT), 'admin']); echo 'Administrador creado';"
   ```

6. **Ejecutar el sistema**
   ```
   php -S localhost:8000 -t src\public
   ```
   Abre http://localhost:8000 en el navegador.

## Flujo de trabajo con Git

- `main`: versión estable.
- `feature-<funcionalidad>`: una rama por funcionalidad, que se integra a `main` al terminar y probar.

## Seguridad

- Contraseñas cifradas con `password_hash`.
- Consultas con parámetros (PDO), que evitan la inyección SQL.
- Salida escapada con `htmlspecialchars`, que evita XSS.
- Protección CSRF en todos los formularios.
- Subida de archivos validada por tipo real, tamaño y nombre aleatorio.
- Rutas de administración restringidas al rol `admin`.

## Documentación

Los entregables del proyecto están en la carpeta [`docs/`](docs/).# reservaBarberFRANZ
Sistema de reserva de la barber Franz
