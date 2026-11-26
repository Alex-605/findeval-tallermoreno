# Taller Moreno — gestión de cita previa del taller mecánico

> **Material de laboratorio para la práctica de fin de evaluación (Módulo 5023).** Contiene
> vulnerabilidades **deliberadas**. Ejecutar SOLO en `localhost`/redes del laboratorio.
> Nunca desplegarlo en producción ni usarlo fuera de clase.

## Qué es esto

Aplicación interna de **Taller Moreno S.L.** (taller mecánico de Getafe): los clientes piden cita
previa y el personal del taller gestiona citas, notas, presupuestos y fotos de los vehículos.
Es un **monolito PHP típico de hace 10 años**: formularios que recargan la página, sesiones del
propio PHP y base de datos única. Sin framework, sin API y sin tests (así están las cosas en el negocio).

## Stack

| Pieza | Tecnología |
|---|---|
| Backend | PHP 8 (procedural, sin framework) |
| Servidor | Apache (XAMPP local, Apache en Ubuntu cuando se despliegue) |
| Base de datos | MariaDB / MySQL 8 |

## Puesta en marcha (entorno de desarrollo)

```powershell
# 1. XAMPP con Apache + MySQL arrancados
# 2. Importar la base de datos:
C:\xampp\mysql\bin\mysql.exe -u root < setup.sql
# 3. Copiar la carpeta a htdocs:
Copy-Item -Recurse "<ruta\de\este\repo>" "C:\xampp\htdocs\tallermoreno"
# 4. Entrar en http://localhost/tallermoreno/login.php
```

Usuarios del panel: `jefe@tallermoreno.es` / `123456` y `mecanico@tallermoreno.es` / `taller2026`.

## Superficie de la aplicación

| Método | Ruta | Descripción |
|---|---|---|
| GET/POST | `/login.php?sid=` | Acceso al panel (el terminal del mostrador reutiliza sesiones) |
| GET | `/panel.php` | Citas de la semana, cambio de estado, notas |
| POST | `/panel.php` | Cambiar estado de cita · Añadir nota a cita |
| GET | `/presupuesto.php?f=` | Descargar presupuesto generado |
| GET/POST | `/subir.php` | Guardar la foto del vehículo |
| GET | `/info.php` | Estado del servidor (para el soporte) |
| GET | `/tarifas.php` | Módulo de tarifas (lo usa panel.php) |

## Notas técnicas

- La aplicación NO incluye tests, docker-compose ni scripts de despliegue: eso lo decide cada
  equipo como parte del trabajo (realismo: tal y como está la empresa).
- La carpeta `presupuestos/` contiene los presupuestos en texto plano; `uploads/` se crea al usar
  la subida de fotos.
- `deploy/` no existe: en la corrección se pide cómo lo habéis desplegado y bastionado.
