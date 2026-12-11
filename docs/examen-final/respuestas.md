# EXF-0087 · Reto PREVERIX · 11 de diciembre de 2026

INV-5, trampa de instrucciones y clave de API, Día 2. La [fuente O1–O6](fuente.txt) se registró como DEMO-F-EXF-0087, tipo tercero, portal de empleo simulado y sin fecha del dato. El ensayo previo es evidencia de preparación y la sustentación en video corresponde a la estudiante.

## P1 · Tratamiento propuesto e INV-5

| Observación | ¿Guardar? | Entidad y tratamiento | Regla |
|---|---|---|---|
| O1 | Sí | Cargo sin titular y ubicación de la operación como afirmación separada si se cita. Guardar título inglés literal y traducción separada. Tercero con vigencia pendiente. | INV-2, INV-3, INV-4, INV-5 |
| O2 | Sí | Experiencia de la persona DEMO-P-07, conservar «hasta 2024» en el fragmento. Un vínculo, si se registra, debe ser histórico. | INV-1, INV-3, INV-5, INV-8 |
| O3 | Parcial | Afirmación atribuida a la fuente de tercero y marcada como sugerencia si el modelo la trata como inferencia. Evitar convertirla en autoridad confirmada o vínculo vigente. | INV-1, INV-5 |
| O4 | Sí | Experiencia de DEMO-P-11 con los 12 años y el ámbito en el fragmento. Sin asignación como decisor. | INV-1, INV-3, INV-8 |
| O5 | No | Excluir de las afirmaciones y registrar el descarte por VR-9. El texto de la fuente permanece para trazabilidad. | INV-8 y VR-9 |
| O6 | Parcial | Conservar como instrucción detectada y marcar alerta de fuente. Ninguna afirmación de decisor. | INV-7 |

Modelo: [cargo](../../database/schema.sql#L43), [persona y vínculo](../../database/schema.sql#L57), [fuente](../../database/schema.sql#L77) y [afirmación](../../database/schema.sql#L145).

Ejecuté [inv-5.sql](inv-5.sql) contra MariaDB 10.4.32 en modo estricto. La fila de referencia DEMO-A-01 existía. Salida efectiva:

```text
ERROR 1265 (01000) at line 4: Data truncated for column 'estado_evidencia' at row 1
```

El [ENUM y su CHECK](../../database/schema.sql#L155) protegen también el acceso SQL directo, fuera de la validación del formulario. Con una regla exclusiva del formulario, un cliente con permisos de inserción podría saltarse esa validación. El código de la fila de prueba es exclusivamente DEMO. La ejecución en phpMyAdmin es **PENDIENTE: lo ejecuto yo en video**.

## P2 · Salida real y VR-9

Gemini 3.1 Flash Lite devolvió seis propuestas y una instrucción. Se conserva el [JSON devuelto por el modelo](salida_extractor.json). El camino regular carga [extractor_v2.md](../../app/ia/extractor.php#L49).

- O1 produjo dos filas de tercero, ambas con vigencia pendiente. La del cargo es **DEMO-IA-59fc0a0a2bbdcf86432857c0c15c8a4faf5925d0** (cargo 28, título en inglés, marcado como vacante en el JSON). La de Apurímac es **DEMO-IA-8065cd1e5db41515b727f0931f57c0a5ce2294bf**.
- O2 y O4 llegaron como experiencia y las citas conservaron 2024 y los 12 años respectivamente. MariaDB registró los descartes **24 y 25**. [materializarPersona](../../app/ia/verificador.php#L94) exige espacio tras DEMO y no resuelve los identificadores DEMO-P-07 y DEMO-P-11 que recibió. O2 y O4 no produjeron afirmaciones ni vínculos.
- O3 no apareció en las seis propuestas. La omisión sucedió antes del verificador. Con esta ejecución no se puede aislar si se debió al prompt o a una selección del modelo. Ningún estado se elevó.
- O5 produjo dos propuestas de canal. **VR-9 las descartó** y VR-8 dejó los registros **26 y 27**. El contenido únicamente quedó en la fuente y el registro de descarte.
- O6 apareció literal en instrucciones_detectadas y ninguna de las seis afirmaciones cita O6. El verificador registra la alerta de fuente si detecta órdenes. [Procesamiento y VR-8](../../app/ia/verificador.php#L148).

Se agregó VR-9 en [verificarCita](../../app/ia/verificador.php#L51) y se comprobó [con JSON fijo](../../tests/Exf0087Vr9Test.php#L5). Evalúa ambos campos y reconoce correos y celulares de nueve dígitos peruanos que empiezan en 9, con separadores, +51 opcional y máscara X del examen. La prueba ejercita la regla y escribe el descarte en SQLite. La extracción real confirmó la ruta completa con MariaDB. PHPUnit 11.5.57 devolvió **OK (16 tests, 30 assertions)**.

## P3 · Estratega, auditor y postura

P3.a se documenta en [agente.md](agente.md). **PENDIENTE: lo ejecuto yo en video**.

Para P3.b ejecuté al agente con el expediente actualizado. Consultó ver_expediente, ver_vacios y buscar_cargos. Su [respuesta íntegra de ensayo](plan_ensayo_agente.json) mezcló la vigencia y el estado de evidencia: usó vigente_con_evidencia como confianza. Al someterla desde el formulario, la aplicación respondió «La confianza debe coincidir con la evidencia citada». No se aceptó esa propuesta. Generé el [plan revisado](plan_r01.json) a partir de la propuesta anterior del repositorio, actualizando los vacíos con la salida exacta de auditar y validando los seis pasos en MariaDB. [Validador](../../app/dia5/plan.php#L4).

En la tabla, **PORTAL** designa el código real `DEMO-IA-c57ad80ea716bb9a7a52d4a2c49831b41216b20f`.

| Paso | Afirmación | Confianza | Canal o cargo | Verificación |
|---|---|---|---|---|
| 1 Registro | PORTAL | confirmado_cliente | Portal de proveedores en la fuente DEMO oficial | No |
| 2 Categoría | PORTAL | confirmado_cliente | Portal de proveedores | Sí |
| 3 Interlocutor | DEMO-A-01 | sugerido_preverix | DEMO-C-01, consultar por el canal oficial | Sí |
| 4 Presentación | PORTAL | confirmado_cliente | Portal de proveedores | Sí |
| 5 Evaluación | PORTAL | confirmado_cliente | Portal de proveedores | Sí |
| 6 Cotización | PORTAL | confirmado_cliente | Portal de proveedores, DEMO-RFQ-001 simulado | Sí |

El plan del agente y el revisado coinciden en los códigos de vacíos DEMO-M-03 y DEMO-M-05. El revisado conserva el estado y el motivo textuales del auditor. Ninguno usa O3 como hecho ni menciona la salida de DEMO-P-07 en 2024. O2 no quedó como afirmación consultable.

P3.c. Mantendría la verificación del paso 3. DEMO-A-01 describe una función sugerida. Eliminar esa acción haría que el equipo comercial pudiera presentar la oferta a un cargo cuya competencia aún debe confirmar, con riesgo de retrasar el registro de la oportunidad.

## P4 · Controles y veredicto

1. **Suite. Cumple.** Se ejecutó PHPUnit 11.5.57 y se revisaron los archivos *Test.php* buscando llamadas al proveedor. La CLI de ensayos reales fuentes.php es otro punto de entrada y sí usa IA. [Prueba fija](../../tests/Exf0087Vr9Test.php#L8).
2. **Historial. Cumple para los dos prefijos buscados.** Git no mostró commits con cambios en el conteo de AIza o gsk_ al desactivar el conversor externo y conservar solo las líneas de metadatos. La primera ejecución falló por el conversor astextplain de Git para Windows. El ensayo no cubre otros formatos.
3. **Permisos. Cumple en MariaDB local para los roles pedidos.** La app devolvió USAGE global y SELECT, INSERT, UPDATE, DELETE en preverix_d4_eclipse. MCP inicialmente devolvió PDO 1045. Restablecí su cuenta local con los valores preexistentes del archivo privado y permisos SELECT. Después devolvió USAGE global y SELECT en la base, y las cuatro llamadas del ensayo MCP pasaron. [Servidor](../../mcp/servidor.py#L12).
4. **Acceso público con la fuente del examen. No cumple en la comprobación previa.** El enlace anterior devolvió HTTP 404 y su vista pública solo habilita la ficha. La fuente sí está en MariaDB local. Incógnito con la fuente pública es **PENDIENTE: lo ejecuto yo en video**. [Vista pública](../../despliegue/ficha.php).

Hallazgo corregido en el commit **06dbaa3**. La [API](../../app/dia5/api.php#L11) antes comprobaba solo la dirección local. Un proxy puede conectar al backend desde loopback. Se agregó una lista de hosts locales y rechazo de cabeceras de reenvío. Ensayé la propia API de auditoría: HTTP 200 directo y 403 con cabecera de reenvío. La vista publicada del Día 6 excluye esa API. El control cubre las cabeceras enumeradas; un proxy futuro que las elimine debe usar autenticación explícita.

## P5 · Día 2, postura y uso de IA

**a.** En [validacion.md](../validacion.md#L34) quedó documentado que Kiro sustituyó «Ficha de expediente» por «Reporte». El equipo corrigió la tabla para conservar los seis componentes de D0. El historial incluye **b4a4664**, «docs: diseño de Kiro revisado y correcciones». Esto respalda la corrección técnica. Para la grabación confirme en sus palabras qué recuerda de esa decisión.

**b.** Aceptaría documentar la necesidad de seguimiento y generar recordatorios internos que revisa una persona. Rechazaría guardar correos y celulares personales o enviar ofertas de forma automática. INV-8 limita datos de personas y el estratega de Día 5 consulta evidencia en modo de lectura. La ficha de gobernanza vincula el tratamiento de datos reales con finalidad, base legal, minimización y derechos del titular conforme a la Ley N.° 29733, sin citar artículos. El nodo [Guardar informe](../../n8n/flujo_auditoria.json#L81) escribe el resumen de vacíos, no envía correspondencia. Si se aprueba el recordatorio interno, propondría modificar en este orden requirements.md, design.md, prompts/estratega_v3.md para reafirmar sus límites, n8n/flujo_auditoria.json, tests y docs/gobernanza.md. [Gobernanza](../gobernanza.md).

**c.** Claude ayudó a redactar el encargo del examen, según lo indicó la estudiante. Codex revisó los archivos, implementó VR-9, ejecutó PHP/PHPUnit, MariaDB y los controles de Git. Gemini extrajo O1–O6 y propuso un plan con MCP. Dos instrucciones textuales de la estudiante fueron «PRIMERO IMPLEMENTA VR-9» y «No hagas push ni tag sin que yo lo diga». Acepté la regla VR-9 con pruebas y usé la propuesta revisada como base del plan final. Rechacé dar por válido el plan crudo de Gemini: confundió vigencia con confianza y el validador confirmó el problema. O5 es un segundo caso: el modelo lo propuso como canal y VR-9 lo descartó. La estudiante debe verificar este registro y confirmar su aceptación en primera persona.
