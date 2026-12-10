# PREVERIX · Equipo Eclipse · v1.0

[Ficha pública DEMO](https://chastise-mockup-operable.ngrok-free.dev/) · [Acta de aceptación](docs/acta-aceptacion.md) · [Despliegue](docs/despliegue.md) · [Pruebas finales](docs/bitacora-dia6.md). La ficha pública está disponible mientras la laptop y el túnel estén activos.

# PREVERIX · Agentes y orquestación (Día 5)

El equipo Eclipse utiliza la ruta B con Visual Studio Code y el servidor MCP. Sobre una base del Día 4 con el texto A procesado, importe `database/migracion-dia5.sql` con una cuenta administradora. Abra la aplicación con la configuración local del Día 4. La navegación incorpora Mapa, Importar plan y Reporte R01.

La aplicación necesita consultar las vistas del auditor y guardar planes, acciones e informes. El usuario MCP conserva solo permisos de lectura. En el mapa puede ejecutar el ensayo A2 en una transacción temporal. En VS Code reinicie el servidor PREVERIX para cargar las cuatro herramientas, seleccione el agente **Estratega PREVERIX** en el chat (o adjunte `prompts/estratega_v3.md` al modo agente y habilite las cuatro herramientas del servidor), formule las preguntas A3 y A4, solicite el plan en JSON y pegue la propuesta en Importar plan. Revise la vista previa antes de aceptar. Imprima el reporte aceptado desde el navegador.

Para n8n importe `n8n/flujo_auditoria.json`, seleccione su credencial Gemini y ejecute el flujo. Los informes aparecen en Reporte R01. Consulte los resultados observados en [las pruebas](docs/pruebas-dia5.md) y las decisiones en [la bitácora](docs/bitacora-dia5.md).

# PREVERIX · Día 4 · Motor de IA

**Equipo Eclipse.** El extractor procesa una fuente documental simulada con Gemini. El verificador en PHP contrasta las propuestas con el texto y registra las afirmaciones aceptadas y los motivos de descarte. El directorio permite consultar la evidencia. Desde Visual Studio Code, el servidor MCP ofrece las consultas `buscar_cargos` y `ver_afirmaciones`.

## Ejecutar el Día 4

1. Complete la instalación local descrita abajo. En una base de demostración con el esquema y la semilla del Día 3, importe una vez `database/migracion-dia4.sql`.
2. Copie `.env.example` como `.env` en la raíz y configure su clave de Gemini y el modelo. Git excluye la configuración privada.
3. Abra la aplicación local, elija **Extractor** y seleccione una fuente de prueba. El prompt usado y su versión anterior están en `prompts/`. El código del verificador está en `app/ia/verificador.php`.
4. Para usar MCP en Windows, cree el entorno con `py -m venv .venv`, instale las dependencias con `.\.venv\Scripts\python.exe -m pip install -r mcp/requirements.txt` y configure en `.env` un usuario de base de datos con permiso SELECT. Abra la carpeta del proyecto en Visual Studio Code e inicie el servidor definido en `.vscode/mcp.json`.

## Base del Día 3

**Día 3 · Equipo Eclipse.** Aplicación local en PHP para documentar el caso FRP/PRFV de Minera Las Bambas. P1 guarda la ficha, P2 filtra el directorio, P3 muestra la evidencia y P4 registra y corrige afirmaciones. La base incluye una ficha de ejemplo y ocho participantes ficticios.

## Instalación en Windows con XAMPP

Entorno verificado: PHP 8.2.12 con `pdo_mysql`, MariaDB 10.4.32, phpMyAdmin 5.2.1 y Chrome. Las pantallas se sirven con el PHP de XAMPP. No hay dependencias de Composer ni servicios de IA para el Día 3.

1. Extraiga el ZIP en una carpeta de trabajo. Para incorporar el avance a su repositorio, copie su contenido en la raíz de la copia local que ya usa. Incluya `.kiro` y `.gitignore`. Conserve el historial Git de esa copia.
2. Inicie **MySQL** y **Apache** en XAMPP. Abra [phpMyAdmin local](http://localhost/phpmyadmin/). Cree una **base vacía** llamada `preverix`, con cotejamiento `utf8mb4_bin`. Si ese nombre ya está ocupado, elija uno nuevo y ajuste el DSN del paso 4.
3. Seleccione la base en el panel izquierdo. En **Importar** ejecute primero `database/schema.sql` y después `database/seed.sql`, una sola vez y en ese orden. La semilla usa identificadores estables para reproducir las pruebas. Sus consultas finales cuentan las condiciones de la sección 3.2. Para repetir el ensayo, cree otra base vacía.
4. Desde PowerShell, en la raíz del proyecto, ejecute `Copy-Item app/config.example.php app/config.php`. Abra la copia y complete el DSN, usuario y contraseña de su cuenta local. La cuenta de la aplicación necesita lectura de las tablas y vistas, inserción en expediente, afirmación y rechazo, y actualización en expediente y afirmación. Use una cuenta con permisos de creación de tablas, vistas y disparadores para la importación.
5. Ejecute `C:\xampp\php\php.exe -S 127.0.0.1:8080 -t app/public` y abra [la aplicación](http://127.0.0.1:8080/). Sirva únicamente `app/public`. Detenga este servidor con Ctrl+C. Si cambia el puerto, ajuste también la dirección en el navegador.

En P1 verá el objetivo del caso y los tres enlaces documentales. En P2 pruebe **Compras de bienes** y **Jefatura / superintendencia**. Abra el título inglés y despliegue la fuente para cotejar la cita. La corrección de DEMO-C-06 ya cuenta con dos versiones en la semilla. DEMO-C-01 queda preparado para crear una segunda versión frente a cámara.

## Crear la ficha frente a cámara

La instalación completa ya contiene la ficha exigida por la rúbrica. Para mostrar su creación sin alterar la evidencia, use una segunda base vacía, por ejemplo `preverix_ficha`. Importe allí `database/schema.sql` y luego `tests/catalogo-para-grabacion.sql`. Este último carga únicamente el cliente y sus alias.

Copie la carpeta `app` a una carpeta temporal fuera del repositorio. En el `config.php` de esa copia cambie solo el nombre de la base a `preverix_ficha`. Desde la carpeta temporal que contiene esa copia, ejecute `C:\xampp\php\php.exe -S 127.0.0.1:8081 -t app/public`. Abra el puerto 8081 para crear la ficha y conserve el 8080 para mostrar el directorio sembrado. La plantilla de creación ya contiene las decisiones del D0. Seleccione el cliente y guarde.

## Pruebas y defensa

- [Guion de tres minutos y texto de Padlet](docs/video-y-padlet.md). Incluye la preparación, los filtros y el valor literal de la corrección.
- [Bitácora, enmiendas y fuentes oficiales](docs/bitacora-dia3.md).
- [V1 en phpMyAdmin](tests/V1-phpMyAdmin.sql). En la pestaña SQL de la base sembrada pegue el script completo. Se espera el error 1048 por la columna `fuente_id`.
- [Resultados de navegador](docs/resultados-D3.txt) y [rechazos reales de la base](docs/controles-SQL.txt). Para repetir los controles SQL sobre una copia sembrada, ejecute `C:\xampp\php\php.exe tests/invariantes.php` desde la raíz. Cada intento usa una transacción con reversión.
- [Pruebas de navegador](tests/navegador.cjs). Se ejecutaron con Playwright y Chrome como herramientas externas. V4 y el ensayo de alta escriben datos: utilice una copia recién sembrada. La versión entregada está limpia para la demostración.

Para automatizar el recorrido, instale Node.js y Playwright fuera del proyecto. En PowerShell configure `$env:PLAYWRIGHT` con la ruta absoluta del módulo instalado, `$env:CHROME` con la ruta de Chrome, `$env:APP_URL='http://127.0.0.1:8080/'` y `$env:ENSAYO_D3='1'`. Para incluir P1 defina `$env:FICHA_URL='http://127.0.0.1:8081/'`. Para incluir V1 por la interfaz SQL, defina `$env:PMA_URL='http://localhost/phpmyadmin/index.php'` y `$env:PMA_DB='preverix'`. El navegador de ensayo necesita acceso local a esa base en phpMyAdmin. Si su instalación solicita autenticación, ejecute V1 manualmente con su sesión local. Lance `node tests/navegador.cjs`.

## Diseño del caso

Consulte el [D0](docs/D0.pdf), los [requisitos](.kiro/specs/preverix-pmv/requirements.md), el [diseño y sus enmiendas](.kiro/specs/preverix-pmv/design.md), el [estado de tareas](.kiro/specs/preverix-pmv/tasks.md) y las [decisiones de arquitectura](docs/adr/). La prueba INV-7 corresponde al extractor del Día 4.

