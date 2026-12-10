# Instalación y acceso

**Estado:** demostración local comprobada. Publicación y F4 pendientes.

La [aplicación local](http://127.0.0.1/preverix-d4-eclipse/) atiende las pantallas Ficha, Extraer, Mapa, Importar plan y Reporte R01. Apache sirve un directorio que contiene el punto de entrada y la hoja de estilos. La configuración PHP y el archivo .env están fuera de ese directorio. La aplicación usa una cuenta distinta de root. El servidor MCP se ejecuta localmente. El equipo también configuró el flujo de auditoría en n8n Cloud.

El despliegue del curso requiere el panel PHP/MySQL del equipo o una cuenta de ngrok configurada para la contingencia. La instancia local limita el acceso a loopback. La instancia de n8n aloja el flujo, no las pantallas PHP.

## Comprobación pendiente con el hosting

1. Crear una base DEMO y una cuenta para la aplicación. Importar el esquema, la semilla y las migraciones del Día 4 y Día 5 en el orden del README. Verificar también la fuente y las citas del plan antes de intentar F5.
2. Configurar PDO y la API fuera de la raíz pública. Servir únicamente el contenido público de la aplicación. Comprobar que la cuenta de ejecución carece de privilegios administrativos.
3. Registrar aquí la URL efectiva, probarla desde otro equipo y abrir una sesión privada sin cookies previas. Verificar la ficha, los datos DEMO, el recorrido y el reporte antes de grabar.
