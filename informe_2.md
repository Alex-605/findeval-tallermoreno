# Informe de auditoría de seguridad – Taller Moreno

**Autor:** Alejandro de la Rosa Núñez

## 1. Objetivo

El objetivo de esta auditoría es identificar las vulnerabilidades presentes en el código original de Taller Moreno, corregir aquellas que sean de fácil solución y comprobar que la aplicación continúa funcionando correctamente después de realizar las modificaciones.

## 2. Vulnerabilidades identificadas

### 2.1. Inyección SQL en el inicio de sesión

- Archivo: `login.php`.
- Gravedad: alta.
- Problema: construcción de consultas SQL utilizando directamente los datos introducidos por el usuario.
- Impacto: posible alteración de las consultas y acceso no autorizado a la aplicación.
- Corrección: utilización de consultas preparadas y parámetros vinculados.
- Verificación: revisión del código corregido y funcionamiento correcto del inicio de sesión.
- Limitación: no se ha realizado una comprobación exhaustiva de todas las entradas posibles.

### 2.2. Almacenamiento inseguro de contraseñas

- Archivos: `login.php` y `setup.sql`.
- Gravedad: alta.
- Problema: utilización de MD5 para almacenar las contraseñas.
- Impacto: mayor facilidad para recuperar contraseñas a partir de sus hashes.
- Corrección: utilización de `password_hash()` y `password_verify()`.
- También se ha ampliado el campo de contraseña a VARCHAR(255) y se han actualizado las contraseñas de los usuarios existentes.
- Verificación: inicio de sesión correcto con las contraseñas actualizadas.

### 2.3. Fijación de sesión

- Archivo: `login.php`.
- Gravedad: alta.
- Problema: gestión insegura del identificador de sesión mediante parámetros externos.
- Impacto: posibilidad de comprometer una sesión autenticada.
- Corrección: eliminación de la asignación del identificador mediante parámetros externos y utilización de `session_regenerate_id(true)` después de iniciar sesión.
- Verificación: revisión del código y comprobación del acceso legítimo.
- Limitación: no se ha realizado una prueba específica del cambio del identificador de sesión.

### 2.4. Inyección SQL en la gestión de citas

- Archivo: `panel.php`.
- Gravedad: alta.
- Problema: utilización de datos recibidos mediante formularios en consultas SQL sin una parametrización adecuada.
- Impacto: posible modificación no autorizada de información almacenada en la base de datos.
- Corrección: utilización de consultas preparadas, validación de identificadores numéricos y lista de estados permitidos.
- Verificación: actualización correcta de los estados y las observaciones de las citas.
- Limitación: la comprobación funcional no constituye una verificación exhaustiva de la vulnerabilidad.

### 2.5. XSS almacenado en las observaciones

- Archivo: `panel.php`.
- Gravedad: alta.
- Problema: las observaciones almacenadas se mostraban sin escapar el contenido HTML.
- Impacto: posibilidad de interpretar contenido introducido por un usuario dentro del navegador.
- Corrección: utilización de `htmlspecialchars()` para mostrar las observaciones.
- Verificación: antes de la corrección, las etiquetas HTML de prueba eran interpretadas por el navegador. Después de la modificación, aparecen como texto.
- Resultado: la interpretación de las etiquetas HTML utilizadas en la prueba queda impedida.
- Limitación: quedan otros campos de salida que deben revisarse.

### 2.6. Subida insegura de archivos

- Archivo: `subir.php`.
- Gravedad: alta.
- Problema: ausencia de validación suficiente del tipo de archivo y utilización del nombre original.
- Impacto: almacenamiento de archivos no autorizados y posibles sobrescrituras.
- Corrección: validación del tipo MIME, comprobación de que el archivo es una imagen, límite de 5 MB y generación aleatoria del nombre.
- Se han permitido únicamente imágenes JPEG y PNG.
- Verificación: subida correcta de una imagen válida y rechazo de un archivo TXT.
- Resultado: la aplicación muestra el mensaje «Formato de imagen no permitido» cuando se intenta subir el archivo TXT.
- Protección adicional: Apache impide el acceso directo al directorio `uploads`.
- Limitación: el límite de tamaño no se ha comprobado de forma independiente.

### 2.7. Lectura de archivos no autorizados

- Archivo: `presupuesto.php`.
- Gravedad: alta.
- Problema: utilización directa de un parámetro recibido del usuario para seleccionar el archivo que se va a leer.
- Impacto: posible acceso a archivos que no pertenecen al directorio de presupuestos.
- Corrección: comprobación de sesión, validación del nombre y extensión, y comprobación de la ruta real del archivo.
- Verificación: visualización correcta del presupuesto original, rechazo de archivos inexistentes y redirección al inicio de sesión cuando no existe una sesión autenticada.
- Resultado: la aplicación muestra el mensaje «Archivo no permitido» ante la solicitud de un archivo inexistente.
- Limitación: no se han comprobado exhaustivamente todas las posibles rutas no autorizadas.

### 2.8. Exposición de información del servidor

- Archivo: `info.php`.
- Gravedad: media.
- Problema: utilización de `phpinfo()`, que muestra información interna del servidor.
- Impacto: exposición de versiones, módulos y parámetros de configuración de PHP.
- Corrección: sustitución de `phpinfo()` por un mensaje de estado y comprobación de sesión.
- Verificación: el navegador muestra únicamente el mensaje «Servidor del Taller Moreno operativo».
- Resultado: se mantiene la función de comprobación del estado del servidor sin mostrar información interna de PHP.

### 2.9. Exposición de errores PHP

- Archivo: `db.php`.
- Gravedad: media.
- Problema: visualización de errores internos de PHP.
- Impacto: posible exposición de rutas, consultas y detalles internos de la aplicación.
- Corrección: desactivación de `display_errors` y activación de `log_errors` antes de establecer la conexión con la base de datos.
- Verificación: funcionamiento correcto del panel después del despliegue y revisión de la configuración global de PHP.
- Se ha comprobado que `display_errors` está configurado como Off y `log_errors` como On.
- También se ha revisado el registro de errores de Apache.
- Limitación: no se ha provocado un error PHP específico para comprobar su registro efectivo.

## 3. Pruebas realizadas

Para comprobar el funcionamiento de la aplicación se ha utilizado PHPUnit 9.6.17.

Las pruebas se han organizado en dos directorios:

- `tests/Unit/`
- `tests/Integracion/`

### 3.1. Pruebas unitarias

Las pruebas unitarias se han realizado sobre las funciones de cálculo de tarifas de `tarifas.php`.

Archivo utilizado: `tests/Unit/TarifasTest.php`.

Se han realizado ocho pruebas unitarias, obteniendo un resultado satisfactorio en todas ellas.

### 3.2. Pruebas de integración

Las pruebas de integración se han realizado utilizando la base de datos MariaDB de Taller Moreno.

Archivo utilizado: `tests/Integracion/DatabaseTest.php`.

Se ha comprobado que las tablas utilizan el motor InnoDB, que permite trabajar con transacciones.

Se han realizado tres pruebas de integración, obteniendo un resultado satisfactorio en todas ellas.

### 3.3. Resultados

| Tipo de prueba | Resultado |
|---|---|
| Pruebas unitarias | 8 superadas |
| Pruebas de integración | 3 superadas |
| Total de pruebas | 11 superadas |
| Aserciones | 14 |
| Fallos | 0 |
| Errores | 0 |

Comando utilizado:

`phpunit tests/`

Resultado obtenido:

`OK (11 tests, 14 assertions)`

### 3.4. Pruebas de regresión

Después de aplicar las últimas correcciones de seguridad se ha ejecutado nuevamente la suite completa de pruebas.

Se ha obtenido el mismo resultado, con las 11 pruebas y las 14 aserciones superadas.

También se ha comprobado manualmente el funcionamiento del inicio de sesión, la visualización de citas, la subida de fotografías, la consulta de presupuestos y el estado del servidor.

### 3.5. Limitaciones de las pruebas

Las pruebas realizadas no cubren la totalidad del código de la aplicación.

El porcentaje del 100 % mostrado por PHPUnit corresponde a las pruebas ejecutadas correctamente, no al porcentaje de cobertura del código.

## 4. Revisión final del código

Se ha comprobado la sintaxis de los siguientes archivos mediante el comando `php -l`:

- `login.php`
- `panel.php`
- `subir.php`
- `presupuesto.php`
- `info.php`
- `db.php`

Todos los archivos han devuelto el mensaje:

`No syntax errors detected`

También se han revisado las diferencias entre la rama original y la rama modificada mediante Git.

El resultado obtenido ha sido:

- 9 archivos modificados o añadidos.
- 216 líneas añadidas.
- 43 líneas eliminadas.

La comprobación de sintaxis permite detectar errores en el código PHP, pero no garantiza la ausencia de vulnerabilidades.

## 5. Comprobaciones de seguridad del servidor

Después de aplicar las modificaciones se ha revisado nuevamente la configuración del servidor.

### 5.1. Cortafuegos

Se ha comprobado el estado de UFW mediante:

`sudo ufw status verbose`

Resultados:

- Cortafuegos activo.
- Registro de eventos habilitado.
- Política de entrada denegada por defecto.
- SSH y panel HTTPS restringidos a la subred de gestión, con una excepción de denegación explícita.

### 5.2. Puertos y servicios

Se han comprobado los servicios activos mediante:

`sudo ss -tulnp`

| Servicio | Dirección de escucha | Puerto |
|---|---|---|
| SSH | Todas las interfaces | 22 |
| Apache HTTPS | 192.168.2.20 | 8443 |
| MariaDB | 127.0.0.1 | 3306 |

MariaDB únicamente escucha en localhost, evitando conexiones directas desde otros equipos a través de la red.

Los puertos 80, 443 y 8081 no aparecen en escucha en la comprobación final.

### 5.3. Configuración de Apache

Se ha comprobado la sintaxis mediante:

`sudo apache2ctl configtest`

Resultado:

`Syntax OK`

También se han comprobado las siguientes medidas de seguridad:

- Ocultación de la versión de Apache.
- Desactivación de la firma del servidor.
- Desactivación del método TRACE.
- Bloqueo del listado de directorios.
- Restricción del acceso a archivos y directorios sensibles.
- Autenticación adicional antes de acceder al formulario de inicio de sesión.
- Utilización de HTTPS.
- Registro de accesos y errores.

Las cabeceras de seguridad configuradas y comprobadas son:

- `X-Content-Type-Options: nosniff`
- `X-Frame-Options: DENY`
- `Referrer-Policy: no-referrer`

### 5.4. Registros de seguridad

Se ha revisado el archivo:

`/var/log/apache2/taller-admin-https-error.log`

En el registro aparecen solicitudes rechazadas por la configuración de Apache, intentos de acceso al directorio de subidas y solicitudes de listado de directorios denegadas.

Esto permite comprobar que Apache registra los eventos relacionados con las restricciones configuradas.

### 5.5. Permisos de archivos

Se han restringido los permisos del directorio de la aplicación y de los archivos sensibles.

Los archivos de configuración y conexión a la base de datos pertenecen al usuario root y al grupo www-data, con permisos 640.

De esta forma, Apache puede leer los archivos necesarios para su funcionamiento sin disponer de permisos de escritura sobre ellos.

### 5.6. Permisos de la base de datos

El usuario de la aplicación está limitado a conexiones locales y dispone de los siguientes privilegios sobre la base de datos Taller Moreno:

- SELECT.
- INSERT.
- UPDATE.
- DELETE.

No dispone de privilegios administrativos globales ni de permisos para modificar la estructura de la base de datos.

## 6. Control de versiones

Las modificaciones se han realizado en un fork del repositorio original utilizando la rama `seguridad-login`.

### Primer commit

Identificador: `198d496`

Descripción: Correcciones de seguridad y pruebas unitarias e integración.

### Segundo commit

Identificador: `9db6a9f`

Descripción: Corrección de subida de archivos y exposición de información.

Se ha comprobado que ambos commits se encuentran publicados en GitHub.

Repositorio original:

https://github.com/andriufit/findeval-tallermoreno

Repositorio modificado:

https://github.com/Alex-605/findeval-tallermoreno/tree/seguridad-login

## 7. Limitaciones y mejoras pendientes

Aunque se han aplicado diferentes correcciones de seguridad, existen aspectos que podrían mejorarse:

- Ampliar la cobertura de las pruebas automatizadas.
- Revisar todos los campos de salida de la aplicación para prevenir XSS.
- Incorporar protección CSRF en los formularios que modifican información.
- Realizar comprobaciones específicas de regeneración de sesiones.
- Verificar el límite de tamaño de los archivos subidos.
- Comprobar el registro efectivo de errores PHP mediante una prueba controlada.
- Realizar una verificación más completa de las restricciones de acceso a archivos.
- Mejorar el certificado HTTPS, ya que el navegador no lo reconoce como certificado de confianza y Apache advierte de que está marcado como certificado CA.
- Verificar el aislamiento de los servicios ante un posible compromiso del servidor.

Estas mejoras no se consideran realizadas y deberán tenerse en cuenta en futuras revisiones.

Las gravedades asignadas en este informe son valoraciones cualitativas basadas en el impacto potencial de cada vulnerabilidad.

## 8. Conclusiones

Durante la auditoría se han identificado nueve problemas de seguridad relacionados con la autenticación, las consultas SQL, la gestión de sesiones, la subida de archivos y la exposición de información.

Se han aplicado correcciones sobre los archivos afectados y se ha comprobado que las principales funcionalidades de Taller Moreno continúan operativas.

Las pruebas unitarias y de integración han obtenido resultados satisfactorios tanto antes como después de las últimas modificaciones.

También se ha revisado la configuración del cortafuegos, los servicios activos, los permisos de archivos, los privilegios de la base de datos y las medidas de bastionado de Apache.

Las modificaciones realizadas mejoran la seguridad de la aplicación original, aunque no garantizan la ausencia de otras vulnerabilidades. Las limitaciones y comprobaciones pendientes quedan recogidas en este informe.
