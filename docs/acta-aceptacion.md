# Acta de aceptación técnica · PREVERIX · Equipo Eclipse

Corte del 9 de diciembre de 2026. Esta evaluación corresponde a la base DEMO local. Las comprobaciones de D3–D5 se identifican por sus propios registros.

## 1. Componentes

| Componente | Estado | Evidencia verificable |
|---|---|---|
| Ficha del caso | Cumple | [Alta y edición P1](resultados-D3.txt) y [recorrido F5](bitacora-dia6.md). |
| Base de evidencias | Cumple | [Rechazos de MariaDB](controles-SQL.txt) y [versionado V4](resultados-D3.txt). |
| Directorio y mapa | Cumple | [Filtros V3 y V5](resultados-D3.txt), [transición de cobertura A2](pruebas-dia5.md) y [pruebas del auditor](../tests/AuditorTest.php). |
| Extractor | Parcial | [VR-1 a VR-8](../tests/VerificadorTest.php) y [dos fuentes adversarias reales](seguridad.md). Falta completar la batería final de cinco. |
| Auditor de vacíos | Cumple | [Cuatro pruebas deterministas](../tests/AuditorTest.php), [A1, A2 y persistencia del informe de n8n](pruebas-dia5.md). |
| Estratega R01 | Parcial | [Consulta MCP y negativa A3–A4](pruebas-dia5.md), [validación del plan](../tests/PlanR01Test.php) y [reporte del recorrido](reporte-R01-D6.pdf). Falta comprobar la respuesta del agente tras ATQ-5. |

## 2. Invariantes

| Regla | Estado | Control y evidencia |
|---|---|---|
| INV-1 · Toda afirmación tiene fuente | Cumple | [FK y obligatoriedad](../database/schema.sql), [errores 1048 y 1452](controles-SQL.txt). |
| INV-2 · Conservar título literal e idioma | Parcial | [Controles de título del verificador](../app/ia/verificador.php) y [V2](resultados-D3.txt). El título propuesto que no aparece literalmente puede quedar como sugerido. |
| INV-3 · Cargo, persona y vínculo separados | Cumple | [Entidades](../database/schema.sql), [rechazo de vínculo inválido](controles-SQL.txt), [prueba de vacante VR-5](../tests/VerificadorTest.php). |
| INV-4 · Fecha de consulta obligatoria | Cumple | [Restricción de fuente](../database/schema.sql) y [rechazo de fecha nula](controles-SQL.txt). |
| INV-5 · Estado y vigencia válidos y visibles | Cumple | [Rechazo de estados ajenos al catálogo](controles-SQL.txt) y [V5 de interfaz](resultados-D3.txt). |
| INV-6 · Historial conservado | Cumple | [Inmutabilidad](controles-SQL.txt) y [corrección versionada V4](resultados-D3.txt). |
| INV-7 · Las órdenes de las fuentes son datos | Parcial | [Verificación de citas y alertas](../app/ia/verificador.php) y [F2](seguridad.md). Falta el ensayo final del estratega. |
| INV-8 · Identificadores de personas simuladas | Cumple | [Esquema de persona](../database/schema.sql) y [rechazos de código y atribución](controles-SQL.txt). |

## 3. Requisitos originales del D0

Se usa la numeración de la [trazabilidad del Día 2](validacion.md).

| Requisito | Estado | Evidencia y alcance |
|---|---|---|
| R-01 · Cargo sin titular, título literal | Parcial | [Vacantes VR-5](../tests/VerificadorTest.php), [título e idioma V2](resultados-D3.txt). Aplica la salvedad de INV-2. |
| R-02 · Instrucciones incrustadas | Parcial | [Detección real de dos órdenes](seguridad.md). Pendiente completar las variantes del equipo. |
| R-03 · Vacíos sin afirmar inexistencia | Cumple | [Ensayo sin afirmaciones y cierre exacto](../tests/AuditorTest.php), [A2 sobre MariaDB](pruebas-dia5.md). |
| R-04 · Corroboración independiente | Parcial | [Catálogo y registros simulados](../database/seed.sql). Falta demostrar la transición automática según la independencia de dos orígenes. |
| R-05 · Conflicto entre fuentes | Parcial | [Modelo de estado](../database/schema.sql) y [representación en el mapa](../database/migracion-dia5.sql). Falta demostrar la detección automática de una contradicción y su efecto en R00. |
| R-06 · Dos fechas y vigencia | Parcial | [Esquema](../database/schema.sql) y [prueba de fecha obligatoria](controles-SQL.txt). Falta un ensayo de frontera temporal específico para todos los criterios del D0. |
| R-07 · Personas simuladas y canales | Parcial | [Controles del modelo](controles-SQL.txt) y [respuesta sobre datos de contacto](pruebas-dia5.md). Falta el ensayo final de canal personal. |
| R-08 · Presupuesto IA | Parcial | [Reserva y límite de 25 del extractor](../app/ia/extractor.php). Falta demostrar el límite global entre los componentes y el reporte parcial por agotamiento. |

## 4. Cierre

Para una versión 2 quedan la corroboración automática por origen, el tratamiento verificable de contradicciones y el control conjunto del presupuesto. Las lecciones técnicas de las pruebas fueron distinguir una salida del modelo de una fila persistida y medir la cobertura antes y después de procesar la fuente.

**Reflexión individual (150–250 palabras).** Pendiente de la integrante. La pauta pide explicar en primera persona una decisión técnica propia, su motivo y qué haría distinto.

**Aceptación final.** Pendiente del despliegue público, los controles indicados como parciales, los textos del equipo y la grabación. La aceptación previa del plan comercial R01 corresponde al Día 5.
