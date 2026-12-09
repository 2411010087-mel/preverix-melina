# Bitácora del Día 5 · Equipo Eclipse

## Ruta y configuración

Ruta B. El chat de Visual Studio Code consulta las cuatro herramientas por MCP sobre stdio. Todas abren una conexión con la misma cuenta de lectura configurada en el entorno privado. La aplicación PHP recibe la propuesta JSON. Para registrar acciones se necesita validación y aceptación explícita.

## Reglas y enmiendas

- La clasificación del auditor está en las vistas de `database/migracion-dia5.sql`. `app/dia5/auditor.php::auditar` exige las nueve celdas y devuelve el diagnóstico. PHP y MCP leen las mismas vistas. El motivo y la tarea proceden del código y las búsquedas ES/EN del D0.
- El campo «actual» usa la vista aprobada del D3. Se excluyen evidencias históricas. Una confirmación de vigencia pendiente o una validación del usuario se clasifica como parcial mientras falte confirmación vigente del cliente o corroboración vigente.
- `app/dia5/plan.php::validarPlan` comprueba el formato, hitos, códigos, vigencia, confianza y simulación. `guardarPlan` revalida y guarda los pasos pendientes en una transacción; la misma propuesta tiene una huella única por expediente.
- El ensayo A2 usa fuentes y evidencia simuladas y ejecuta ROLLBACK al terminar.
- La versión 1 de prompts/estratega_v1.md conserva el borrador del equipo en tres párrafos. El contrato técnico identifica el ID como código público de afirmación, exige citar el canal documentado y trata DEMO-RFQ-001 como escenario hipotético. La consulta ver_afirmaciones filtra las versiones aprobadas.

## n8n

Se utilizó la instalación local existente, con disparador manual y HTTP a XAMPP. La rama con vacíos llama a Gemini con la credencial ya configurada en n8n, y guarda el resumen en MariaDB. La rama sin vacíos termina con el mensaje del auditor. El JSON del repositorio omite la asociación privada de credenciales. Al importarlo en otra instancia, seleccione su credencial Gemini en «Resumir con Gemini» y ajuste ambas URL a su instalación.

## Solicitudes al agente de código

«AHORA TENEMOS QUE HACER ESTO VV» con el Documento 5 adjunto; después «CONTINUA». Se implementaron y probaron las vistas, pantallas, herramientas MCP, validación e integración n8n. Las observaciones de las pruebas constan en `pruebas-dia5.md`.

## Ensayo del prompt

El equipo entregó un borrador propio. Se conservó en la versión 1 y se añadió el contrato de salida. En A3 la primera versión agregó un plan no solicitado con citas vacías. La versión 2 limita el JSON a pedidos explícitos y exige comprobar las citas antes de responder. El servidor filtra las afirmaciones por estado de revisión aprobado. La propuesta se valida en PHP y requiere aceptación humana por separado.


## Revisión final y decisión humana

La pregunta A3 se reprodujo con la versión 2: el modelo llegó a inventar DEMO-PORTAL-001 sin llamar a una herramienta. La versión 3 exige consultar el expediente en cada turno relevante y copiar la afirmación y la fuente literal. En la prueba posterior se observaron llamadas a ver_expediente y ver_vacios. El agente personalizado de VS Code usa ese prompt y las herramientas del MCP. La búsqueda reconoce «Compras» como alias de compras_bienes y rechaza familias desconocidas.

El validador de la aplicación comprueba además el canal oficial vigente en el primer paso y detecta identificadores sin respaldo en el texto de la acción. Se probó el caso DEMO-PORTAL-001. El equipo delegó expresamente la aceptación del plan después de revisar sus seis hitos. La propuesta revisada con evidencia del MCP (docs/propuesta-r01.json) quedó aceptada en la aplicación; se verificaron seis acciones pendientes. El reporte se exportó desde Chrome en una sola página. Registro, categoría y las demás acciones son tareas futuras.

El flujo se conserva en la instalación local de n8n. Su ejecución con Gemini guardó el informe de cinco líneas en XAMPP. La caducidad de una cuenta de n8n Cloud no afecta esa ejecución local. Para repetirla en el editor hay que iniciar sesión con la cuenta de la instancia local.
