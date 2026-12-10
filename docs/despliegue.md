# Despliegue del Día 6

La [ficha DEMO pública de PREVERIX](https://chastise-mockup-operable.ngrok-free.dev/) muestra el expediente de Minera Las Bambas S.A., la etiqueta «Simulado» y tres referencias oficiales. El 10 de diciembre se abrió el enlace, se pulsó «Visit Site» y se comprobó el contenido de la ficha. La prueba se repitió en Chrome en incógnito, con perfil nuevo, y se verificaron el título de PREVERIX, el nombre del cliente y la etiqueta Simulado.

## Opción utilizada

XAMPP y ngrok, opción de contingencia del Documento 6. Apache y MariaDB sirven la [aplicación completa en la laptop](http://127.0.0.1/preverix-d4-eclipse/). Para el recorrido F5 se utiliza esa dirección. La publicación autorizada expone únicamente la ficha de consulta. El servidor MCP sigue siendo local y n8n Cloud aloja el flujo de auditoría.

## Configuración y comprobaciones

1. Arrancar MariaDB y Apache y verificar la ficha. La aplicación utiliza una cuenta propia. Tras un cierre inesperado de MariaDB se restableció esa cuenta y sus permisos originales sobre la base DEMO.
2. Desde la raíz, ejecutar `php -S 127.0.0.1:19865 despliegue/ficha.php`. Esta consulta la ficha del caso y presenta sus valores como texto. La configuración de PDO y las claves permanecen fuera de la vista.
3. Conectar el agente ngrok al puerto 19865. La credencial se suministró en la laptop. Mantener los servicios activos y la laptop encendida y conectada durante la evaluación.
4. Comprobación pública por HTTPS: ficha y estilos 200, rutas de phpMyAdmin y registro 404, solicitud POST 405.