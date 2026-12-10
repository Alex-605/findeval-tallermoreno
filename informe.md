# Informe de auditoría de seguridad – Taller Moreno

**Autor:** Alejandro de la Rosa Núñez

## 1. Objetivo

El objetivo de esta auditoría es identificar vulnerabilidades en el código original de Taller Moreno, corregir aquellas que sean de fácil solución y comprobar que la aplicación continúa funcionando correctamente.

## 2. Vulnerabilidades identificadas

### 2.1. Inyección SQL en el inicio de sesión

- Archivo: `login.php`.
- Gravedad: alta.
- Problema: construcción de consultas SQL utilizando datos introducidos por el usuario.
- Impacto: posible alteración de las consultas y acceso no autorizado.
- Corrección: utilización de consultas preparadas y parámetros vinculados.
- Verificación: revisión del código corregido y funcionamiento del inicio de sesión.

### 2.2. Almacenamiento inseguro de contraseñas

- Archivos: `login.php` y `setup.sql`.
- Gravedad: alta.
- Problema: utilización de MD5 para almacenar contraseñas.
- Corrección: utilización de `password_hash()` y `password_verify()`.
- También se ha ampliado el campo de contraseña a VARCHAR(255).
- Verificación: inicio de sesión correcto con las contraseñas actualizadas.

### 2.3. Fijación de sesión

- Archivo: `login.php`.
- Gravedad: alta.
- Problema: gestión insegura del identificador de sesión.
- Corrección: eliminación de la asignación del identificador mediante parámetros externos y regeneración de la sesión después de iniciar sesión.
- Verificación: revisión del código y comprobación del acceso legítimo.

### 2.4. Inyección SQL en la gestión de citas

- Archivo: `panel.php`.
- Gravedad: alta.
- Problema: utilización de datos recibidos mediante formularios en consultas SQL sin una parametrización adecuada.
- Corrección: consultas preparadas, validación de identificadores y lista de estados permitidos.
- Verificación: actualización correcta de estados y observaciones.
- Limitación: la comprobación funcional no constituye una verificación exhaustiva de la vulnerabilidad.

### 2.5. XSS almacenado en las observaciones

- Archivo: `panel.php`.
- Gravedad: alta.
- Problema: las observaciones almacenadas se mostraban sin escapar el contenido HTML.
- Corrección: utilización de `htmlspecialchars()`.
- Verificación: las etiquetas HTML introducidas como prueba aparecen como texto en el navegador.
- Limitación: la corrección comprobada corresponde al campo de observaciones.

### 2.6. Subida insegura de archivos

- Archivo: `subir.php`.
- Gravedad: alta.
- Problema: ausencia de validación suficiente del tipo de archivo y utilización del nombre original.
- Corrección: validación del tipo MIME, comprobación de imagen, límite de 5 MB y generación aleatoria del nombre.
- Verificación: subida correcta de una imagen y rechazo de un archivo TXT.
- Limitación: el límite de tamaño no se ha comprobado de forma independiente.

### 2.7. Lectura de archivos no autorizados

- Archivo: `presupuesto.php`.
- Gravedad: alta.
- Problema: utilización directa de un parámetro recibido del usuario para seleccionar el archivo que se va a leer.
- Corrección: comprobación de sesión, validación del nombre y extensión, y comprobación de la ruta real del archivo.
- Verificación: visualización correcta del presupuesto original.
- Pendiente: comprobación específica del rechazo de archivos no autorizados.

### 2.8. Exposición de información del servidor

- Archivo: `info.php`.
- Gravedad: media.
- Problema: utilización de `phpinfo()`, que muestra información interna del servidor.
- Corrección: sustitución por un mensaje de estado y comprobación de sesión.
- Verificación: el navegador muestra únicamente el mensaje de funcionamiento del servidor.

### 2.9. Exposición de errores PHP

- Archivo: `db.php`.
- Gravedad: media.
- Problema: visualización de errores internos de PHP.
- Corrección: desactivación de `display_errors` y activación de `log_errors` antes de establecer la conexión.
- Verificación: funcionamiento correcto del panel después del despliegue.
- Pendiente: comprobación específica del registro de errores.

## 3. Pruebas realizadas

Para comprobar el funcionamiento de la aplicación se ha utilizado PHPUnit 9.6.17.

| Tipo de prueba | Resultado |
|---|---|
| Pruebas unitarias | 8 superadas |
| Pruebas de integración | 3 superadas |
| Total de pruebas | 11 superadas |
| Aserciones | 14 |
| Fallos | 0 |

Después de aplicar las últimas correcciones se ha ejecutado nuevamente la suite de pruebas, obteniendo el mismo resultado satisfactorio.

Las pruebas unitarias comprueban las funciones de cálculo de tarifas. Las pruebas de integración comprueban operaciones relacionadas con la base de datos.

Estas pruebas no cubren la totalidad del código ni garantizan la ausencia de otras vulnerabilidades.

## 4. Control de versiones

Las modificaciones se han realizado en un fork del repositorio original, utilizando la rama `seguridad-login`.

- Commit `198d496`: correcciones de seguridad y pruebas unitarias e integración.
- Commit `9db6a9f`: correcciones de subida de archivos y exposición de información.

Repositorio:

https://github.com/Alex-605/findeval-tallermoreno/tree/seguridad-login

## 5. Conclusiones

Se han identificado y corregido diferentes problemas de seguridad presentes en la aplicación original.

Las modificaciones mantienen las principales funcionalidades del taller y reducen los riesgos relacionados con la autenticación, las consultas SQL, la gestión de archivos y la exposición de información.

Las pruebas realizadas han obtenido resultados satisfactorios. No obstante, quedan comprobaciones específicas pendientes y la auditoría no garantiza la ausencia de otras vulnerabilidades.
