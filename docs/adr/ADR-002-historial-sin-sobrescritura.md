# ADR-002 · Cómo se implementa el historial que no sobrescribe (INV-6)

- **Estado:** aceptada
- **Fecha:** 05/12/2026

## Contexto
Los cargos y canales cambian con el tiempo y las fuentes se corrigen. INV-6 exige que una corrección cree una nueva versión y que la anterior pase a histórico, para poder auditar qué se creía y cuándo. El auditor, el directorio y el agente estratega solo deben ver la versión vigente, mientras que el reporte debe poder reconstruir el historial (R-12).

## Decisión
**Versionado por fila en la misma tabla `afirmacion`:** cada corrección inserta una fila con `version = anterior + 1` y `reemplaza_id` apuntando a la anterior; la fila anterior pasa a `es_historico = 1` y `vigencia = 'historico'`, todo en una transacción gestionada por `ServicioCorreccion`. Un disparador `trg_afirmacion_inmutable` rechaza cambios sobre `valor`, `fuente_id` y `fragmento_literal` en filas existentes. Las vistas actuales filtran `es_historico = 0` y `estado_revision = 'aprobada'`.

## Alternativas descartadas
| Alternativa | Por qué se descartó |
|---|---|
| Tabla separada `afirmacion_historial` con copia de la fila anterior | Obliga a mantener dos esquemas iguales y a copiar datos; el servidor MCP y el auditor tendrían que consultar dos tablas. |
| Actualizar la fila y guardar el valor anterior en un campo JSON | Es una sobrescritura con registro, no una nueva versión; viola INV-6 y dificulta consultar versiones. |
| Borrado lógico (`eliminado = 1`) sin versiones | Pierde el encadenamiento entre versión anterior y nueva y no muestra qué cambió. |

## Consecuencias
- (+) El historial es consultable con una sola tabla y una cadena `reemplaza_id`.
- (+) El disparador protege la inmutabilidad aunque otro código intente actualizar.
- (−) La tabla crece con cada corrección; en el PMV (un expediente) el volumen es pequeño.
- (−) Todas las consultas de lectura deben recordar el filtro `es_historico = 0`; se centraliza en vistas (`v_afirmacion_actual`) y el servidor MCP usa solo esas vistas.
