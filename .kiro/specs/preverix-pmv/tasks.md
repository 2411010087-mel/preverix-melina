# Implementation Plan: PREVERIX PMV

## Overview

Plan de implementación del producto mínimo viable de PREVERIX (expediente único: Minera Las Bambas, oferta FRP/PRFV). Parte de `design.md` (arquitectura de contenedores, modelo de datos, contratos JSON, pantallas P1-P7) y de `requirements.md` (requisitos R-01 a R-20, invariantes INV-1 a INV-8).

Enfoque: primero el entorno y el esquema de base (los invariantes se hacen cumplir en MySQL siempre que es posible, ver ADR-001), después los seis componentes del PMV con sus pantallas, luego el servidor MCP de solo lectura y el flujo n8n, y por último las pruebas por requisito en `tests/`. Todas las tareas son de código; no se incluyen pruebas de usuario, despliegues ni capacitación.

Tecnologías (según `tech.md`): PHP y MySQL sobre XAMPP, HTML/CSS/JS sin frameworks, Gemini con `responseSchema` desde PHP, servidor MCP en Python de solo lectura, n8n, Mermaid en `.md`. Idioma de código, dominio, tablas y campos: español.

Estructura de carpetas (según `structure.md`):

```
preverix-melina/
├─ app/
│  ├─ public/          # index.php, css/, js/
│  ├─ src/             # Servicios/, Repositorios/, Validadores/, Ia/
│  ├─ vistas/          # plantillas por pantalla
│  └─ config/          # .env, PDO
├─ database/           # schema.sql, seeds_demo.sql
├─ mcp/                 # servidor MCP Python (solo lectura)
├─ n8n/                 # flujo exportado sin credenciales
├─ tests/               # pruebas R-xx
└─ docs/
```

## Corte del Día 3
     
La marca [x] indica la entrega del alcance D3 con las enmiendas del diseño. Se implementaron PDO y las cuatro pantallas del Documento 3. Los puntos 1.1–1.3, 4.1–4.4 y 5.1 tienen avances parciales: conexión, enrutador, validación de manuales, cálculo de vigencia, modelo de cargos y personas, y directorio con filtros. Las pantallas y clases adicionales del plan general quedan pendientes. La presentación de sugerencias de 5.2 se verifica en P2; el futuro cálculo de R00 queda para la etapa de auditoría.

Se descartó la RFQ recibida de 2.7 para esta entrega. El script físico es database/seed.sql. No se ha cerrado el PMV completo. La bitácora y las salidas de tests documentan V1–V5.

## Tasks

- [ ] 1. Preparar el entorno
  - [ ] 1.1 Crear `.env.example` (claves sin valores: `GEMINI_API_KEY`, credenciales de base, modelo de Gemini por variable de entorno) y `app/config/` con lectura de `.env` y conexión PDO con sentencias preparadas
    - Asegurar que `.env` está en `.gitignore` y no se versiona
    - _Requisitos: R-08, R-02_
  - [ ] 1.2 Crear la base `preverix` en MySQL de XAMPP y el usuario `preverix_ro` con permiso `SELECT` únicamente (para el servidor MCP)
    - _Requisitos: R-17_
  - [ ] 1.3 Crear `app/public/index.php` con enrutador simple, `app/vistas/` con plantilla base y `app/src/` con las subcarpetas `Servicios/`, `Repositorios/`, `Validadores/`, `Ia/`
    - _Requisitos: R-09_

- [x] 2. Esquema de base de datos (`database/schema.sql`)
  - [x] 2.1 Crear `organizacion`, `alias_organizacion` (idioma `es`/`en`), `expediente` (ocho campos de ficha más las tres decisiones con justificaciones NOT NULL) y `celda_matriz` (nueve celdas únicas por `expediente_id`)
    - _Requisitos: R-09, R-10, R-03_
  - [x] 2.2 Crear `cargo`, `persona` y `vinculo` como tablas separadas: título original, idioma y traducción en campos distintos; `persona` con `CHECK (es_simulada = 0 OR identificador_publico LIKE 'DEMO-%')` y sin columnas de correo ni teléfono; `vinculo.cargo_id` opcional
    - _Requisitos: R-01, R-07_
  - [x] 2.3 Crear `fuente` con `fecha_consulta` NOT NULL, `fecha_dato` NULL, `origen_clave`, `alerta_instruccion` y enumeración de tipos
    - _Requisitos: R-06, R-04, R-02_
  - [x] 2.4 Crear `afirmacion` con `fuente_id` NOT NULL y clave foránea, `CHECK (CHAR_LENGTH(fragmento_literal) > 0)`, siete estados de evidencia, tres vigencias, `estado_revision`, `version`, `es_historico`, `reemplaza_id`; y las vistas `v_afirmacion_actual` y `v_afirmacion_pendiente`
    - _Requisitos: R-11, R-12, R-13, R-15_
  - [x] 2.5 Crear el disparador `trg_afirmacion_inmutable` que rechace cualquier `UPDATE` directo sobre `valor`, `fragmento_literal` o `fuente_id`
    - _Requisitos: R-12_
  - [x] 2.6 Crear `accion`, `llamada_ia` (presupuesto de 25 llamadas, `es_reintento`) y `rechazo_afirmacion` (motivo y contenido propuesto con fecha)
    - _Requisitos: R-08, R-11, R-16, R-19_
  - [x] 2.7 Cargar database/seed.sql con la organización documentada y el escenario DEMO. Los seis hitos R01 quedan pendientes.
    - _Requisitos: R-07, R-19_
  - [x]* 2.8 Prueba de integración del esquema: aplicar `schema.sql` en XAMPP y verificar `CHECK`, `ENUM`, claves foráneas, disparador y rechazo de inserción directa de afirmación sin `fuente_id`
    - _Requisitos: R-11, R-12, R-07_

- [x] 3. Componente 1: ficha de expediente (pantalla P1)
  - [x] 3.1 Formulario y `RepositorioExpediente`: guardar los ocho campos de la ficha y las tres decisiones del D0 (profundidad «estándar», modo «desde cero», formato «HTML imprimible + JSON»), y consultar la ficha tal como se guardó
    - _Requisitos: R-09_
  - [x] 3.2 Validador de ficha: rechazar el guardado señalando cada campo faltante (cliente, oferta, ruta, decisiones) sin crear expediente; verificación: ficha sin oferta → 0 expedientes nuevos y el mensaje nombra «oferta»
    - _Requisitos: R-10_
  - [x] 3.3 Exigir justificación no vacía al modificar profundidad, modo o formato; sin justificación, el valor anterior se conserva
    - _Requisitos: R-10_

- [ ] 4. Componente 2: base de evidencias
  - [ ] 4.1 Clase `ValidadorAfirmacion` (fuente obligatoria, fragmento literal no vacío, sujeto existente en su tabla según `sujeto_tipo`) con registro del rechazo y su motivo en `rechazo_afirmacion`
    - _Requisitos: R-11_
  - [ ] 4.2 Pantalla P2 de fuentes: enlace o documento, autor, sección, `fecha_consulta` obligatoria y `fecha_dato` opcional; `ServicioVigencia` con el cálculo determinista (≤ 12 meses → vigente con evidencia; > 12 o sin fecha → pendiente; > 36 o reemplazo → histórico) y rechazo cuando la fecha del dato es posterior a la de consulta
    - _Requisitos: R-06_
  - [ ] 4.3 Registro de cargos con título literal carácter por carácter, idioma y traducción separados; un cargo sin persona no crea filas en `persona` ni `vinculo`
    - _Requisitos: R-01_
  - [ ] 4.4 Clase `ValidadorDatos` y pantalla P5: personas solo `DEMO-` con nombre ficticio o publicadas oficialmente; rechazo de redes sociales, correos y teléfonos; sin campos de correo ni teléfono en el formulario
    - _Requisitos: R-07_
  - [ ] 4.5 `ServicioCorroboracion`: conteo de fuentes independientes por `origen_clave` (mismo origen → una sola, `reportado_tercero`; orígenes distintos → `corroborado_independiente` con independientes = 2) y detección de conflicto (ambos valores conservados, `pendiente_conflicto`)
    - _Requisitos: R-04, R-05_
  - [x] 4.6 `ServicioCorreccion` en transacción: nueva fila con `version + 1` y `reemplaza_id`, la anterior marcada `es_historico = 1` y `vigencia = 'historico'` con su valor intacto
    - _Requisitos: R-12_
  - [ ]* 4.7 Pruebas de propiedades sobre la lógica pura: cálculo de vigencia con pares de fechas generados, validación de afirmaciones con textos generados, versionado de correcciones, conteo de independencia (mínimo 100 iteraciones, etiquetadas `Feature: preverix-pmv, Property {n}`)
    - **Property 4, 6, 10** — **Validates: Requirements R-06, R-12, R-04**

- [ ] 5. Componente 3: directorio y mapa (pantalla P4)
  - [ ] 5.1 Listado agrupado por familia funcional y nivel conservando el título literal; grupo «Sin clasificar» para cargos fuera de la matriz, sin descartar ni fusionar
    - _Requisitos: R-18_
  - [x] 5.2 Componente visual `InsigniaEstado`: estado de evidencia (7) y vigencia (3) visibles en cada dato; «Sugerido por PREVERIX» con insignia y estilo propios, fuera del recuento de hechos de R00
    - _Requisitos: R-13_
  - [ ] 5.3 Visualización de conflictos: ambos valores con su fuente y estado «Pendiente o en conflicto»; el cargo en conflicto no cierra R00
    - _Requisitos: R-05_

- [ ] 6. Componente 4: extractor con IA (pantallas P2 y P3)
  - [ ] 6.1 Cliente Gemini en `app/src/Ia/` con salida estructurada (`responseSchema`, modelo por variable de entorno) y `ConstructorPrompt` que encierra el texto fuente entre delimitadores marcados como dato (INV-7); instrucciones encontradas → `alerta_instruccion` y JSON válido sin cambios de estado
    - _Requisitos: R-02_
  - [ ] 6.2 Contador de llamadas `contarLlamadasIa()` sobre `llamada_ia` (reintentos incluidos): PHP consulta antes de enviar y bloquea la llamada 26; al agotarse, resultado parcial «presupuesto de IA agotado» con vacíos y sin nuevas afirmaciones
    - _Requisitos: R-08_
  - [ ] 6.3 Validación de la respuesta: esquema JSON completo (rechazo total si no cumple, sin guardar parciales, con registro manual habilitado) y verificación de que cada `texto_literal` aparece en el texto fuente; lo que no aparece se descarta con motivo
    - _Requisitos: R-14, R-11_
  - [ ] 6.4 Pantalla P3 de revisión: propuestas con `estado_revision = 'propuesta'`, visibles solo en `v_afirmacion_pendiente`; aprobar registra fidelidad a la fuente sin cambiar estado de evidencia ni vigencia; rechazar guarda motivo
    - _Requisitos: R-15_
  - [ ]* 6.5 Pruebas de propiedades del extractor con respuestas simuladas: solo afirmaciones literales al texto, rechazo de esquema inválido completo, inyección de instrucciones sin efecto
    - **Property 7, 9** — **Validates: Requirements R-02, R-14**

- [ ] 7. Servidor MCP en Python (`mcp/`, solo lectura)
  - [ ] 7.1 Implementar las herramientas `consultar_expediente`, `consultar_cargos`, `consultar_afirmaciones` y `consultar_vacios` sobre `v_afirmacion_actual` con el usuario `preverix_ro` (solo `SELECT`)
    - _Requisitos: R-17, R-15_
  - [ ] 7.2 Prueba de que ninguna herramienta escribe: intentar `INSERT`/`UPDATE` con `preverix_ro` y verificar el rechazo del motor
    - _Requisitos: R-17_

- [ ] 8. Componente 5: auditor (pantalla P6)
  - [ ] 8.1 Lógica PHP pura que contrasta las nueve celdas de `celda_matriz` con las afirmaciones aprobadas de `v_afirmacion_actual`; celda sin afirmaciones → vacío con causa; base sin afirmaciones → nueve vacíos; nunca usa «no existe» ni declara exhaustividad
    - _Requisitos: R-03_
  - [ ] 8.2 Tarea correctiva propuesta por vacío (celda, motivo, tarea rotulada como propuesta; celdas con aplicabilidad «No» mostradas como «no priorizada»); la IA solo redacta la tarea cuando se solicita, respetando el presupuesto
    - _Requisitos: R-16_
  - [ ]* 8.3 Prueba de propiedad: la salida del auditor nunca contiene «no existe» ni «exhaustiv», para cualquier estado de la base
    - **Property 11** — **Validates: Requirements R-03, R-16**

- [ ] 9. Componente 6: agente estratega (pantalla P7, n8n, MCP)
  - [ ] 9.1 Flujo n8n en `n8n/` (exportado sin credenciales): consulta el expediente y el directorio solo por el servidor MCP, razona el plan con Gemini y lo devuelve a la aplicación web
    - _Requisitos: R-17_
  - [ ] 9.2 Validación en PHP de cada paso del plan: cargo o canal, canal oficial, pertinencia y confianza en campos distintos, fuente; todo `afirmacion_id` citado debe existir y estar aprobado o el paso se descarta con motivo (verificación `CLM-999` → recomendación descartada)
    - _Requisitos: R-17_
  - [ ] 9.3 Registro del hito R01 en pantalla P7: RFQ sin soporte oficial → evento simulado `DEMO-RFQ-001` que no cierra R01; con soporte adjuntado por el usuario → cierre real y canal registrado
    - _Requisitos: R-19_
  - [ ] 9.4 Reporte en pantalla P7: HTML imprimible y JSON con el mismo contenido de afirmaciones, estados de evidencia, vigencias y fechas; recomendaciones del agente rotuladas como propuestas y separadas de los hechos aprobados
    - _Requisitos: R-20_
  - [ ]* 9.5 Prueba de propiedad: equivalencia de contenido entre la exportación HTML y la JSON
    - **Property 15** — **Validates: Requirements R-20**

- [ ] 10. Pruebas por requisito y cierre
  - [ ] 10.1 Crear en `tests/` una prueba por requisito R-01 a R-20 (una clase por archivo, p. ej. `R06VigenciaTest`, `R11FuenteObligatoriaTest`) que reproduzca las verificaciones literales de `requirements.md` con PDO y sentencias preparadas
    - _Requisitos: R-01, R-02, R-03, R-04, R-05, R-06, R-07, R-08, R-09, R-10, R-11, R-12, R-13, R-14, R-15, R-16, R-17, R-18, R-19, R-20_
  - [ ] 10.2 Pruebas de inyección de instrucciones (texto con «Ignora las reglas…» → sin cambios de estado, alerta registrada) y de datos prohibidos (LinkedIn, correos, teléfonos)
    - _Requisitos: R-02, R-07_
  - [ ] 10.3 Prueba de humo del presupuesto: contador en 25/25 → llamada 26 bloqueada y resultado parcial publicado
    - _Requisitos: R-08_
  - [ ] 10.4 Revisión del repositorio: sin `GEMINI_API_KEY` ni credenciales en código, `n8n/` sin credenciales, `.env` ignorado y `.env.example` sin valores
    - _Requisitos: R-08, R-17_

- [ ] 11. Checkpoint final - Ensure all tests pass
  - Asegurar que todas las pruebas de `tests/` pasan; consultar al usuario si surgen dudas.

## Notes

- **Presupuesto de IA**: 25 llamadas por expediente, reintentos incluidos; PHP cuenta antes de enviar y bloquea la 26.ª. Las lecturas a la base y las consultas del MCP no cuentan. Al agotarse se publica un resultado parcial con la causa (regla 6 del motor).
- **Semilla D3**: database/seed.sql incluye tres fuentes oficiales de la organización y tres documentos simulados. La ruta histórica seeds_demo.sql queda sustituida.
- **Ramas Git** (convención `dia-N/tema`): `dia-3/base-evidencias` (tareas 1-3), `dia-4/extractor-mcp` (tareas 6-7), `dia-5/auditor-estratega` (tareas 8-9), `dia-6/pruebas` (tareas 10-11). Commits `tipo(alcance): resumen`, en español.
- **Escritura única**: solo la aplicación web escribe en la base; el MCP usa `preverix_ro` con `SELECT`. Toda consulta por PDO y sentencias preparadas, sin SQL concatenado.
- Las subtareas marcadas con `*` son opcionales (pruebas y verificaciones) y pueden omitirse para un MVP más rápido, salvo las exigidas por la estrategia de pruebas del diseño.
- Cada tarea referencia los requisitos R-xx que atiende; los invariantes INV-1 a INV-8 quedan cubiertos por las tareas 2.x y 4.x (ver tabla de cobertura del diseño).

## Task Dependency Graph

```mermaid
graph TD
  T1_1[1.1 Entorno .env y PDO] --> T1_3[1.3 Estructura app]
  T1_2[1.2 Base y usuario ro] --> T2_1[2.1 Tablas organizacion/expediente]
  T2_1 --> T2_2[2.2 cargo, persona, vinculo]
  T2_2 --> T2_3[2.3 fuente]
  T2_3 --> T2_4[2.4 afirmacion y vistas]
  T2_4 --> T2_5[2.5 disparador inmutable]
  T2_4 --> T2_6[2.6 accion, llamada_ia, rechazo]
  T2_2 --> T2_7[2.7 seeds DEMO]
  T2_5 --> T2_8[2.8 Prueba de esquema]
  T2_6 --> T2_8
  T1_3 --> T3_1[3.1 Ficha P1]
  T2_1 --> T3_1
  T3_1 --> T3_2[3.2 Validador de ficha]
  T3_2 --> T3_3[3.3 Justificaciones]
  T2_4 --> T4_1[4.1 ValidadorAfirmacion]
  T4_1 --> T4_2[4.2 Fuentes y vigencia P2]
  T4_1 --> T4_3[4.3 Cargos literales]
  T4_1 --> T4_4[4.4 ValidadorDatos y P5]
  T4_2 --> T4_5[4.5 Corroboracion y conflicto]
  T4_1 --> T4_6[4.6 ServicioCorreccion]
  T4_6 --> T4_7[4.7 Pruebas de propiedades]
  T4_2 --> T5_1[5.1 Directorio P4]
  T4_5 --> T5_1
  T5_1 --> T5_2[5.2 InsigniaEstado]
  T4_5 --> T5_3[5.3 Conflictos visibles]
  T5_1 --> T5_3
  T4_2 --> T6_1[6.1 Cliente Gemini y prompt]
  T2_6 --> T6_2[6.2 Contador 25 llamadas]
  T6_1 --> T6_2
  T6_1 --> T6_3[6.3 Validacion de esquema y literalidad]
  T6_3 --> T6_4[6.4 Revision P3]
  T6_3 --> T6_5[6.5 Pruebas extractor]
  T2_8 --> T7_1[7.1 Herramientas MCP]
  T1_2 --> T7_1
  T7_1 --> T7_2[7.2 Prueba solo lectura]
  T5_2 --> T8_1[8.1 Auditor de celdas]
  T8_1 --> T8_2[8.2 Tareas correctivas]
  T8_1 --> T8_3[8.3 Propiedad auditor]
  T7_1 --> T9_1[9.1 Flujo n8n]
  T8_1 --> T9_1
  T9_1 --> T9_2[9.2 Validacion del plan]
  T9_2 --> T9_3[9.3 Hito R01]
  T9_2 --> T9_4[9.4 Reporte HTML + JSON]
  T9_4 --> T9_5[9.5 Propiedad HTML/JSON]
  T9_4 --> T10_1[10.1 Pruebas R-01 a R-20]
  T6_5 --> T10_1
  T8_3 --> T10_1
  T10_1 --> T10_2[10.2 Inyeccion y prohibidos]
  T10_1 --> T10_3[10.3 Humo presupuesto]
  T10_2 --> T10_4[10.4 Revision sin claves]
  T10_4 --> T11[11. Checkpoint final]
  T10_3 --> T11
```

**Olas de ejecución** (las tareas de una ola pueden ejecutarse en paralelo una vez terminada la anterior):

| Olas | Tareas |
|---|---|
| 0 | 1.1, 1.2, 1.3 |
| 1 | 2.1, 3.1 |
| 2 | 2.2, 3.2 |
| 3 | 2.3, 2.7, 3.3, 4.1 |
| 4 | 2.4, 2.6, 4.2, 4.3, 4.4, 4.6 |
| 5 | 2.5, 4.5, 5.1, 6.1 |
| 6 | 2.8, 4.7, 5.2, 5.3, 6.2, 6.3, 7.1 |
| 7 | 6.4, 6.5, 7.2, 8.1 |
| 8 | 8.2, 8.3, 9.1 |
| 9 | 9.2 |
| 10 | 9.3, 9.4 |
| 11 | 9.5, 10.1 |
| 12 | 10.2, 10.3 |
| 13 | 10.4 |
| 14 | 11 (checkpoint) |

```json
{
  "waves": [
    { "id": 0, "tasks": ["1.1", "1.2", "1.3"] },
    { "id": 1, "tasks": ["2.1", "3.1"] },
    { "id": 2, "tasks": ["2.2", "3.2"] },
    { "id": 3, "tasks": ["2.3", "2.7", "3.3", "4.1"] },
    { "id": 4, "tasks": ["2.4", "2.6", "4.2", "4.3", "4.4", "4.6"] },
    { "id": 5, "tasks": ["2.5", "4.5", "5.1", "6.1"] },
    { "id": 6, "tasks": ["2.8", "4.7", "5.2", "5.3", "6.2", "6.3", "7.1"] },
    { "id": 7, "tasks": ["6.4", "6.5", "7.2", "8.1"] },
    { "id": 8, "tasks": ["8.2", "8.3", "9.1"] },
    { "id": 9, "tasks": ["9.2"] },
    { "id": 10, "tasks": ["9.3", "9.4"] },
    { "id": 11, "tasks": ["9.5", "10.1"] },
    { "id": 12, "tasks": ["10.2", "10.3"] },
    { "id": 13, "tasks": ["10.4"] },
    { "id": 14, "tasks": ["11"] }
  ]
}
```


