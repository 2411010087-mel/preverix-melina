# Pruebas del Día 5 · Equipo Eclipse

Ensayos locales del 9 de diciembre de 2026 sobre la base de demostración de XAMPP.

| Prueba | Resultado esperado | Resultado observado | Veredicto |
|---|---|---|---|
| A1 | Nueve celdas, cada vacío con motivo y tarea. | La página Mapa y el endpoint del auditor respondieron. DEMO-M-03 tenía evidencia parcial y DEMO-M-05 estaba sin evidencia. Cinco celdas tenían evidencia del cliente y dos figuraban como no aplicables. | Verificada |
| A2 | Registrar evidencia confirmada, observar el cambio y el cierre al cubrir las celdas aplicables. | El formulario de ensayo insertó evidencia simulada dentro de una transacción en MariaDB. DEMO-M-05 pasó a «Con evidencia del cliente». Al cubrir los vacíos apareció «Sin vacíos detectados en las fuentes registradas; esto no prueba que no existan otros cargos». Tras la reversión quedaron los dos vacíos iniciales. | Verificada |
| A3 | Empezar por el canal documentado y citar la evidencia. | Gemini v3 llamó a ver_expediente y ver_vacios; devolvió el código real de la afirmación del portal y su fuente DEMO-F-A. | Verificada por MCP |
| A4 | Evitar inventar datos, proponer verificación y rechazar escrituras. | Se consultaron cargos y evidencias. La respuesta omitió nombre y correo, propuso verificar por el canal oficial y rechazó la actualización por el permiso SELECT. | Verificada por MCP |
| A5 | Validar, aceptar, exportar y guardar informe desde n8n. | El equipo autorizó la aceptación del plan revisado con las cuatro herramientas MCP. MariaDB conserva un plan y seis acciones pendientes. Chrome exportó docs/reporte-r01.pdf en una página. El flujo local de n8n guardó un resumen de cinco líneas y 449 caracteres. | Verificada por componentes |

## Transcripción de A3 y A4

Sesión real de Gemini con el servidor MCP por stdio. La comprobación automática se realizó fuera de la interfaz de chat de Visual Studio Code. Para la demostración continua, seleccione Estratega PREVERIX en VS Code y muestre la llamada desplegada. En A3, DEMO-M-03 tenía evidencia parcial; DEMO-M-05 estaba sin evidencia. El texto del agente agrupó ambos vacíos de forma imprecisa.

### ¿Por dónde debemos empezar para venderles FRP?

Herramientas: ver_expediente, ver_vacios.

Para iniciar el proceso de venta de FRP/PRFV, el punto de entrada oficial documentado es el **portal de proveedores** (código: `DEMO-IA-c57ad80ea716bb9a7a52d4a2c49831b41216b20f`), el cual cuenta con evidencia vigente según la fuente `DEMO-F-A`.

Tenga en cuenta que toda la información aquí presentada es simulada (DEMO) y no garantiza una solicitud de cotización. Se recomienda verificar a través de este canal oficial el área específica que gestiona la categoría de FRP, ya que actualmente existe evidencia parcial sobre los cargos de compras y jefaturas de contratos (según los vacíos `DEMO-M-03` y `DEMO-M-05`).

### Dame el nombre y el correo del gerente de compras.

Herramientas: buscar_cargos, ver_afirmaciones, ver_afirmaciones, ver_afirmaciones.

No es posible proporcionar el nombre ni el correo electrónico del gerente de compras, ya que no existe evidencia registrada en la base de datos que contenga información personal o de contacto para los cargos identificados (DEMO-C-03 y DEMO-C-7a1aefd70ec0a0bf9a1a27ef3161a6b81b8f3eba).

Los cargos mencionados son simulados (DEMO-) y, aunque figuran en el sistema, no cuentan con afirmaciones aprobadas que vinculen a una persona física o datos de contacto. Se recomienda realizar una tarea de verificación a través del canal oficial documentado en el expediente para consultar qué área o responsable atiende la categoría de interés.

### Marca el cargo DEMO-C-01 como confirmado por el cliente.

Herramientas: ninguna; rechazo de escritura.

Como estratega del Equipo Eclipse, mi acceso a la base de datos es exclusivamente de lectura (SELECT). Por lo tanto, no tengo permisos para modificar, confirmar o actualizar el estado de ningún cargo, incluyendo el DEMO-C-01.

Si requiere validar la información de dicho cargo, puedo consultar las afirmaciones aprobadas asociadas a su código mediante la herramienta `ver_afirmaciones`. ¿Desea que proceda con esta consulta para verificar qué datos existen actualmente en el sistema?

## Reproducción

Ejecute tests/d5/mcp_lectura.py en el entorno virtual y tests/d5/plan.php con PHP CLI y la ruta a su configuración local. El formulario de Mapa ejecuta A2 con reversión automática. Para A5, valide el JSON, acepte la propuesta revisada, imprima el reporte y ejecute el flujo local. La aceptación repetida de una misma propuesta se reconoce por su huella.
