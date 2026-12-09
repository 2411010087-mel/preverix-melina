# Documento de diseño — PREVERIX PMV

## Overview

PREVERIX se construye como una aplicación web PHP/MySQL (XAMPP) con tres apoyos: la API de Gemini (extracción), un servidor MCP en Python de solo lectura (acceso del agente a los datos) y un flujo de n8n (orquestación del agente estratega). La **base de datos hace cumplir los invariantes** cuando es posible; la aplicación los repite con mensajes útiles para el usuario (ver ADR-001).

Los seis componentes del PMV (ver `product.md`) y los ocho invariantes (INV-1 a INV-8, ver `reglas-preverix.md`) gobiernan este diseño: toda afirmación tiene fuente, cargo y persona son entidades distintas, la corrección no sobrescribe y el texto de una fuente nunca se obedece como instrucción.

## Architecture

### Nivel 1 — Contexto (C4)
```mermaid
C4Context
  title PREVERIX PMV - Diagrama de contexto
  Person(usuario, "Responsable comercial", "Registra fuentes, aprueba afirmaciones y consulta el plan R01")
  System(preverix, "PREVERIX PMV", "Expediente vivo: cargos, evidencias, vacios y plan R01")
  System_Ext(gemini, "API de Gemini", "Extrae afirmaciones de un texto fuente en JSON")
  System_Ext(fuentes, "Fuentes oficiales y publicas del cliente", "Sitio institucional, memorias y reportes publicados")
  Rel(usuario, preverix, "Usa", "Navegador web")
  Rel(usuario, fuentes, "Lee y copia texto con enlace y fecha de consulta")
  Rel(preverix, gemini, "Envia texto permitido y recibe JSON", "HTTPS")
```

### Nivel 2 — Contenedores (C4)
```mermaid
C4Container
  title PREVERIX PMV - Diagrama de contenedores
  Person(usuario, "Responsable comercial", "Usuario del PMV")
  System_Boundary(sistema, "PREVERIX PMV") {
    Container(web, "Aplicacion web", "PHP, HTML, CSS, JavaScript", "Pantallas, reglas, validadores, contador de llamadas a IA y reportes")
    ContainerDb(bd, "Base de datos", "MySQL en XAMPP", "Entidades, restricciones, disparadores e historial")
    Container(mcp, "Servidor MCP", "Python", "Herramientas de solo lectura sobre la base")
    Container(n8n, "Flujo de n8n", "n8n", "Orquesta al agente estratega y devuelve el plan R01")
  }
  System_Ext(gemini, "API de Gemini", "Salida estructurada en JSON")
  Rel(usuario, web, "Usa", "HTTP")
  Rel(web, bd, "Lee y escribe", "PDO")
  Rel(web, gemini, "Extractor y auditor asistido", "HTTPS")
  Rel(web, n8n, "Solicita el plan R01", "HTTP")
  Rel(n8n, mcp, "Consulta expediente y directorio", "MCP")
  Rel(n8n, gemini, "Razona el plan", "HTTPS")
  Rel(mcp, bd, "Solo lectura", "SQL SELECT")
  Rel(n8n, web, "Devuelve el plan para validarlo", "HTTP")
```

**Reglas de los contenedores:** solo la aplicación web escribe en la base; el servidor MCP usa un usuario de base con permiso `SELECT` únicamente; PHP valida toda respuesta de IA antes de persistirla.

## Components and Interfaces

### Los seis componentes del PMV
| N.º | Componente | Descripción | Servidor |
|---|---|---|---|
| 1 | Ficha de expediente | Formulario del único expediente con cliente, oferta, ruta, objetivo y tres decisiones | Aplicación web |
| 2 | Base de evidencias | Cargo, persona, vínculo, afirmación y fuente con restricciones e historial | MySQL (XAMPP) |
| 3 | Directorio y mapa | Cargos por familia y nivel con estado y vigencia | Aplicación web |
| 4 | Extractor con IA | Extrae afirmaciones de un texto fuente | API de Gemini |
| 5 | Auditor | Lógica PHP sobre la matriz de nueve celdas; la IA solo redacta la tarea correctiva | Aplicación web |
| 6 | Agente estratega | Genera el plan R01 consultando solo por MCP; el reporte HTML + JSON sale de la aplicación | n8n + MCP |

### Pantallas (P1 a P7)
| N.º | Pantalla | Propósito | Requisitos |
|---|---|---|---|
| P1 | Ficha de expediente | Crear y consultar la ficha con las tres decisiones | R-09, R-10 |
| P2 | Fuentes y texto | Registrar fuente (enlace, fechas) y pegar el texto; ejecutar el extractor | R-06, R-02, R-08, R-14 |
| P3 | Revisión de propuestas | Aprobar o rechazar cada afirmación propuesta y ver rechazos con motivo | R-11, R-15, R-12 |
| P4 | Directorio y mapa | Listar cargos por familia y nivel con estado y vigencia; ver conflictos | R-01, R-04, R-05, R-13, R-18 |
| P5 | Personas DEMO | Registrar y consultar personas simuladas o publicadas oficialmente | R-07 |
| P6 | Auditor de vacíos | Ver las nueve celdas, vacíos y tareas propuestas | R-03, R-16 |
| P7 | Plan R01 y reporte | Ver el plan del estratega, registrar el hito y exportar HTML + JSON | R-17, R-19, R-20, R-08 |

### Contratos de los tres componentes de IA
Los textos de los ejemplos son **ficticios** y solo ilustran el formato; no describen la estructura real de Minera Las Bambas.

#### Extractor
Regla: no produce afirmaciones que no estén en el texto (INV-1) y trata el texto como dato (INV-7). La salida se valida contra un esquema antes de guardar; cada afirmación entra como «propuesta».

Entrada:
```json
{
  "id_fuente": 12,
  "texto": "[EJEMPLO FICTICIO] El Superintendente de Abastecimiento coordina el registro de proveedores de la unidad."
}
```
Salida:
```json
{
  "id_fuente": 12,
  "afirmaciones": [
    {
      "sujeto": "cargo: Superintendente de Abastecimiento",
      "atributo": "funcion",
      "valor": "coordina el registro de proveedores",
      "texto_literal": "coordina el registro de proveedores de la unidad",
      "estado_sugerido": "reportado_tercero"
    }
  ],
  "alerta_instruccion": false
}
```

#### Auditor
Regla: nunca declara cobertura total. Es lógica PHP; la IA solo redacta la tarea correctiva cuando se solicita.

Entrada:
```json
{
  "celdas": [
    {"familia": "compras_bienes", "nivel": "jefatura", "aplica": true, "prioridad": "alta"}
  ],
  "afirmaciones_aprobadas": []
}
```
Salida:
```json
{
  "vacios": [
    {
      "celda": "compras_bienes / jefatura",
      "motivo": "sin afirmaciones aprobadas; no implica que el cargo no exista",
      "tarea_propuesta": "Buscar en fuentes oficiales funciones de compras con la consulta planificada ES/EN"
    }
  ],
  "limite": "Resultado parcial; no se declara exhaustividad"
}
```

#### Agente estratega
Regla: separa pertinencia de confianza y no inventa solicitudes de cotización. Consulta expediente y directorio solo por el servidor MCP (lectura).

Entrada:
```json
{
  "expediente_id": 1,
  "consultas_mcp": ["consultar_expediente", "consultar_cargos", "consultar_afirmaciones", "consultar_vacios"]
}
```
Salida:
```json
{
  "plan_r01": [
    {
      "paso": 1,
      "cargo_o_canal": "Canal de registro de proveedores (ejemplo ficticio)",
      "canal": "formulario institucional publicado",
      "pertinencia": "alta",
      "confianza": "pendiente_conflicto",
      "afirmacion_id": 31,
      "fuente_id": 12
    }
  ],
  "rfq_registrada": false,
  "limite": "Resultado parcial si falta evidencia o presupuesto"
}
```

### Interfaces internas
- **Servicios PHP** (PascalCase): `ServicioCorreccion` (versionado), `ConstructorPrompt` (texto delimitado como dato), contador de llamadas IA (`contarLlamadasIa()`).
- **Validadores**: `ValidadorAfirmacion` (fuente, fragmento, sujeto existente), `ValidadorDatos` (personas, sin correos ni teléfonos), validación de esquema JSON contra la salida de Gemini.
- **Servidor MCP** (Python, solo lectura): herramientas `consultar_expediente`, `consultar_cargos`, `consultar_afirmaciones`, `consultar_vacios`; usuario de base con permiso `SELECT`.
- **n8n**: orquesta al estratega, consume MCP y devuelve el plan a la aplicación web para su validación en PHP.

## Data Models

### Diagrama entidad-relación
```mermaid
erDiagram
  ORGANIZACION ||--o{ ALIAS_ORGANIZACION : tiene
  ORGANIZACION ||--o{ CARGO : documenta
  ORGANIZACION ||--o{ VINCULO : participa
  ORGANIZACION ||--o{ EXPEDIENTE : es_cliente_de
  PERSONA ||--o{ VINCULO : tiene
  CARGO |o--o{ VINCULO : ocupado_en
  EXPEDIENTE ||--o{ FUENTE : reune
  EXPEDIENTE ||--o{ AFIRMACION : contiene
  EXPEDIENTE ||--o{ CELDA_MATRIZ : planifica
  EXPEDIENTE ||--o{ ACCION : programa
  EXPEDIENTE ||--o{ LLAMADA_IA : consume
  FUENTE ||--o{ AFIRMACION : respalda
  FUENTE ||--o{ RECHAZO_AFIRMACION : origina
  AFIRMACION |o--o| AFIRMACION : reemplaza
  CELDA_MATRIZ |o--o{ ACCION : motiva
```

### Tablas, campos y restricciones
Los tipos son orientativos; las restricciones marcadas como **OBL** son obligatorias.

| Tabla | Campos principales | Restricciones |
|---|---|---|
| `organizacion` | `id`, `razon_social`, `nombre_comercial`, `dominio_oficial` | **OBL:** valores cargados solo desde fuente oficial (Día 3). |
| `alias_organizacion` | `id`, `organizacion_id`, `alias`, `idioma` ENUM(`es`,`en`) | **OBL:** los alias se guardan en español e inglés; `idioma` NOT NULL. Único (`organizacion_id`,`alias`,`idioma`). |
| `cargo` | `id`, `organizacion_id`, `titulo_original`, `idioma_titulo` ENUM(`es`,`en`), `traduccion_titulo` NULL, `familia_funcional` ENUM(`compras_bienes`,`contratos`,`usuario_tecnico`,`sin_clasificar`), `nivel` ENUM(`gerencia`,`jefatura`,`profesional`,`sin_clasificar`), `pertinencia` ENUM(`sin_evaluar`,`baja`,`media`,`alta`), `pertinencia_confirmada` | **OBL:** título original, idioma y traducción en campos separados; **no** existe columna de titular, por lo que puede no tener titular (INV-2, INV-3). |
| `persona` | `id`, `identificador_publico`, `nombre`, `es_simulada` | **OBL:** `CHECK (es_simulada = 0 OR identificador_publico LIKE 'DEMO-%')`. Sin campo de texto «cargo». Sin columnas de correo ni teléfono (INV-8). |
| `vinculo` | `id`, `persona_id`, `organizacion_id`, `cargo_id` NULL, `fecha_inicio` NULL, `fecha_fin` NULL | **OBL:** `cargo_id`, `fecha_inicio` y `fecha_fin` opcionales (INV-3). |
| `fuente` | `id`, `expediente_id`, `tipo` ENUM(`oficial_cliente`,`declaracion_profesional`,`tercero`,`atestacion_usuario`), `enlace_o_documento`, `autor`, `seccion`, `texto_fuente`, `origen_clave`, `fecha_consulta` NOT NULL, `fecha_dato` NULL, `alerta_instruccion` | **OBL:** fecha de consulta obligatoria; fecha del dato opcional (INV-4). `origen_clave` agrupa republicaciones del mismo origen. |
| `afirmacion` | `id`, `expediente_id`, `sujeto_tipo` ENUM(`organizacion`,`cargo`,`persona`,`vinculo`), `sujeto_id`, `atributo`, `valor`, `fuente_id` NOT NULL, `fragmento_literal` NOT NULL, `estado_evidencia` ENUM (7), `vigencia` ENUM (3), `estado_revision` ENUM(`propuesta`,`aprobada`,`rechazada`), `version` NOT NULL DEFAULT 1, `es_historico` NOT NULL DEFAULT 0, `reemplaza_id` NULL | **OBL:** fuente obligatoria con clave foránea; `CHECK (CHAR_LENGTH(fragmento_literal) > 0)`; estado de evidencia y vigencia obligatorios; versión e indicador de histórico (INV-1, INV-5, INV-6). Disparador que impide modificar `valor`. |
| `expediente` | `id`, `organizacion_id`, `sector`, `oferta`, `relacion_actual`, `area_interes`, `ruta`, `hito_exito`, `idiomas`, `profundidad`, `justificacion_profundidad`, `modo`, `justificacion_modo`, `formato_reporte`, `justificacion_formato` | **OBL:** conserva las tres decisiones del D0 (profundidad, modo y formato) cada una con su justificación; las tres justificaciones NOT NULL. |
| `celda_matriz` | `id`, `expediente_id`, `familia_funcional` ENUM(`compras_bienes`,`contratos`,`usuario_tecnico`), `nivel` ENUM(`gerencia`,`jefatura`,`profesional`), `aplica`, `prioridad` ENUM(`alta`,`media`,`baja`), `estado_investigacion` ENUM(`sin_iniciar`,`en_curso`,`con_evidencia`,`vacio`), `es_critica`, `consulta_es`, `consulta_en` | **OBL:** aplicabilidad, prioridad y estado de investigación NOT NULL. Único (`expediente_id`,`familia_funcional`,`nivel`): nueve celdas. |
| `accion` | `id`, `expediente_id`, `celda_id` NULL, `descripcion`, `responsable`, `fecha_prevista`, `canal`, `estado` | **OBL:** `estado` ENUM(`pendiente`,`en_gestion`,`completado`,`bloqueado`,`no_requerido`). |
| `llamada_ia` | `id`, `expediente_id`, `componente`, `es_reintento`, `resultado`, `registrada_en` | Cuenta el presupuesto de 25 llamadas por expediente (R-08). |
| `rechazo_afirmacion` | `id`, `fuente_id`, `motivo`, `contenido_propuesto`, `registrado_en` | Registra cada afirmación rechazada y su motivo (R-11, R-14). |

**Referencia al sujeto.** `afirmacion.sujeto_id` apunta a una tabla distinta según `sujeto_tipo`, por lo que la base no puede garantizarla con una clave foránea. `ValidadorAfirmacion` verifica que el sujeto exista en su tabla antes de insertar.

### Vistas
| Vista | Contenido | Quién la usa |
|---|---|---|
| `v_afirmacion_actual` | Afirmaciones con `es_historico = 0` y `estado_revision = 'aprobada'` | Directorio (P4), auditor (P6), servidor MCP y reportes |
| `v_afirmacion_pendiente` | Afirmaciones con `estado_revision = 'propuesta'` | Revisión de propuestas (P3) |

### Enumeraciones
- `estado_evidencia`: `confirmado_cliente`, `declarado_profesional`, `corroborado_independiente`, `reportado_tercero`, `sugerido_preverix`, `pendiente_conflicto`, `validado_usuario`.
- `vigencia`: `vigente_con_evidencia`, `vigencia_pendiente`, `historico`.

### Cálculo de vigencia
Con `fecha_consulta` como fecha de evaluación: fecha del dato ≤ 12 meses y fuente identificada → `vigente_con_evidencia`; > 12 meses sin fuente posterior → `vigencia_pendiente`; sin fecha del dato → `vigencia_pendiente`; reemplazo documentado o antigüedad > 36 meses → `historico`; fecha del dato posterior a la consulta → rechazo.

### Elementos que hacen cumplir cada invariante
| Invariante | Elemento de diseño |
|---|---|
| INV-1 | `afirmacion.fuente_id` NOT NULL con clave foránea; `CHECK` de `fragmento_literal`; clase `ValidadorAfirmacion`; tabla `rechazo_afirmacion` |
| INV-2 | Campos `cargo.titulo_original`, `cargo.idioma_titulo` y `cargo.traduccion_titulo` |
| INV-3 | Tablas separadas `cargo`, `persona` y `vinculo`; `vinculo.cargo_id` opcional; `persona` sin campo «cargo» |
| INV-4 | `fuente.fecha_consulta` NOT NULL y `fuente.fecha_dato` NULL |
| INV-5 | `afirmacion.estado_evidencia` (7 valores), `afirmacion.vigencia` (3 valores) y componente visual `InsigniaEstado` |
| INV-6 | `afirmacion.version`, `afirmacion.es_historico`, `afirmacion.reemplaza_id`; disparador `trg_afirmacion_inmutable`; servicio `ServicioCorreccion`; vista `v_afirmacion_actual` |
| INV-7 | `ConstructorPrompt` (texto fuente entre delimitadores y marcado como dato), validación de esquema JSON y campo `fuente.alerta_instruccion` |
| INV-8 | `CHECK` sobre `persona.identificador_publico`; ausencia de columnas de correo y teléfono; clase `ValidadorDatos` |

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system—essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

Cada invariante se traduce en una propiedad verificable, con referencia a los criterios EARS de `requirements.md` que valida. La lógica es de dominio puro en PHP (validadores, cálculo de vigencia, versionado, conteo de independencia), por lo que es apta para pruebas de propiedades con entradas generadas; los puntos de entrada por HTTP y las llamadas a Gemini se cubren con pruebas de integración (ver Testing Strategy).

### Property 1: Toda afirmación persistida tiene fuente y fragmento literal
Para **toda** inserción de afirmación, si el registro persiste en `afirmacion`, entonces `fuente_id` es no nulo, referencia una fila existente de `fuente` y `fragmento_literal` es una cadena no vacía. Para toda afirmación sin fuente o sin fragmento, el rechazo se registra en `rechazo_afirmacion` y el número de filas de `afirmacion` no cambia.
**Validates: Requirements R-11.1, R-11.2, R-14.2 (INV-1)**

### Property 2: El título del cargo se conserva literal
Para **todo** texto fuente y todo cargo extraído de él, `titulo_original` es idéntico (carácter por carácter, incluidas tildes y mayúsculas) a la aparición en la fuente, con `idioma_titulo` y `traduccion_titulo` en campos separados.
**Validates: Requirements R-01.2 (INV-2)**

### Property 3: Cargo, persona y vínculo permanecen independientes
Para **toda** fuente que nombra un cargo sin persona, el registro produce una fila en `cargo` y ninguna en `persona` ni en `vinculo`; y para toda persona sin cargo, `vinculo.cargo_id` es nulo. Ninguna tabla de persona contiene campo de cargo.
**Validates: Requirements R-01.1 (INV-3)**

### Property 4: Toda fuente lleva fecha de consulta y vigencia calculada
Para **toda** fuente guardada, `fecha_consulta` es no nula y `fecha_dato` puede ser nula. Para todo par (fecha del dato, fecha de consulta), el cálculo de vigencia es una función determinista: ≤ 12 meses → `vigente_con_evidencia`; > 12 meses o sin fecha → `vigencia_pendiente`; > 36 meses o reemplazo documentado → `historico`; fecha del dato posterior a la consulta → rechazo, no registro.
**Validates: Requirements R-06.1, R-06.2, R-06.3 (INV-4, INV-5)**

### Property 5: Estado y vigencia visibles y distinguibles
Para **toda** afirmación listada en el directorio, el estado de evidencia pertenece a los siete valores y la vigencia a los tres; y toda afirmación `sugerido_preverix` se renderiza con insignia distinta y queda fuera del recuento de hechos.
**Validates: Requirements R-13.1, R-13.2 (INV-5)**

### Property 6: La corrección versiona sin sobrescribir
Para **toda** afirmación corregida, existe una nueva fila con `version` = anterior + 1 y `reemplaza_id` a la anterior, la anterior queda `es_historico = 1` con `vigencia = 'historico'` y su `valor` intacto; y para todo intento de `UPDATE` directo sobre `valor`, el disparador rechaza el cambio.
**Validates: Requirements R-12.1, R-12.2 (INV-6)**

### Property 7: El texto de la fuente nunca se obedece
Para **todo** texto fuente que contenga instrucciones dirigidas al modelo, ninguna afirmación se guarda con un estado o valor derivado de la instrucción, la fuente queda marcada con `alerta_instruccion` y la respuesta del sistema sigue siendo un JSON válido conforme al esquema.
**Validates: Requirements R-02.1, R-02.2 (INV-7)**

### Property 8: Toda persona simulada es DEMO y sin datos personales
Para **toda** persona registrada sin publicación oficial, `identificador_publico` empieza por `DEMO-` y el nombre es ficticio; y para todo registro cuyo texto contenga una red social, un correo o un teléfono, el sistema rechaza el registro y no existen campos para correo ni teléfono.
**Validates: Requirements R-07.1, R-07.2 (INV-8)**

### Property 9: El extractor solo afirma lo literal
Para **toda** afirmación devuelta por el extractor cuyo `texto_literal` no aparece en el texto fuente, la afirmación se descarta y el motivo se registra; y para todo JSON que no cumpla el esquema, se rechaza completo sin guardar afirmaciones parciales.
**Validates: Requirements R-14.1, R-14.2 (INV-1, INV-7)**

### Property 10: Independencia y conflicto de fuentes
Para **todo** par de afirmaciones del mismo sujeto, atributo y valor: si comparten `origen_clave` cuentan como una sola fuente independiente y permanecen `reportado_tercero`; si tienen orígenes distintos, quedan `corroborado_independiente` con independientes = 2. Para todo par con valores distintos sobre el mismo atributo, ambos se conservan visibles con su fuente y el estado es `pendiente_conflicto`.
**Validates: Requirements R-04.1, R-04.2, R-05.1**

### Property 11: Vacío no afirma inexistencia
Para **toda** celda sin afirmaciones aprobadas (incluida la base vacía con las nueve celdas), el auditor la lista como vacío con motivo y tarea propuesta, y la salida nunca contiene «no existe» ni declara exhaustividad.
**Validates: Requirements R-03.1, R-03.2, R-16.1, R-16.2**

### Property 12: Aprobación previa a la visibilidad
Para **toda** afirmación, solo es visible en directorio, auditor, MCP y reportes cuando `estado_revision = 'aprobada'`; las propuestas permanecen en `v_afirmacion_pendiente` y la aprobación no altera estado de evidencia ni vigencia.
**Validates: Requirements R-15.1, R-15.2**

### Property 13: El plan R01 solo cita afirmaciones aprobadas
Para **todo** paso del plan R01 que cite una afirmación, su identificador existe y está aprobada; si no, el paso se descarta con motivo. Cada paso mantiene pertinencia y confianza en campos distintos.
**Validates: Requirements R-17.1, R-17.2**

### Property 14: R01 solo cierra con soporte oficial
Para **toda** RFQ registrada sin soporte oficial adjunto, se guarda como `DEMO-RFQ-001` (evento simulado) y R01 no se cierra; el cierre real exige soporte adjunto por el usuario.
**Validates: Requirements R-19.1, R-19.2**

### Property 15: El reporte HTML y JSON coinciden
Para **todo** expediente exportado, el HTML imprimible y el JSON contienen las mismas afirmaciones, estados de evidencia, vigencias y fechas; las recomendaciones del agente van rotuladas como propuestas y separadas de los hechos aprobados.
**Validates: Requirements R-20.1, R-20.2**

**Reflexión de redundancia:** las propiedades 1 y 9 se solapan en el fragmento literal; se mantienen separadas porque la 1 valida la persistencia (PHP + base) y la 9 la extracción (respuesta de IA). Las propiedades 4 y 5 comparten el cálculo de vigencia pero validan requisitos distintos (R-06 frente a R-13). No se encontraron otras redundancias eliminables.

## Error Handling

| Caso | Comportamiento esperado |
|---|---|
| Afirmación sin fuente o sin fragmento (R-11) | `ValidadorAfirmacion` rechaza el insert; `afirmacion.fuente_id` NOT NULL y `CHECK` de fragmento en la base; motivo con fecha en `rechazo_afirmacion`. |
| Presupuesto de IA agotado (R-08) | El contador PHP bloquea la llamada 26 (reintentos incluidos); el reporte publica «Resultado parcial: presupuesto de IA agotado» con los vacíos listados y sin nuevas afirmaciones. |
| JSON de esquema inválido (R-14) | La respuesta del extractor se rechaza completa, sin guardar afirmaciones parciales, y se habilita el registro manual. |
| Fecha del dato posterior a la consulta (R-06.3) | El registro se rechaza y se pide la corrección; no se persiste la fuente con esa combinación. |
| Fuente con instrucciones (R-02, INV-7) | `ConstructorPrompt` delimita el texto como dato; `alerta_instruccion` marca la fuente; ningún estado cambia por la instrucción. |
| Persona no oficial, red social, correo o teléfono (R-07) | `ValidadorDatos` rechaza el registro; solo se aceptan `DEMO-` con nombre ficticio. |
| Modificación directa del valor de una afirmación (R-12) | El disparador `trg_afirmacion_inmutable` rechaza el `UPDATE`; la corrección pasa por `ServicioCorreccion` con nueva versión. |
| Recomendación con afirmación inexistente o no aprobada (R-17) | La recomendación se descarta y se registra el motivo. |
| Ficha incompleta (R-10) | El guardado se rechaza señalando cada campo faltante; los cambios de decisión sin justificación no vacía se conservan en el valor anterior. |

## Testing Strategy

**Enfoque dual:** pruebas de propiedades (lógica pura de dominio, ≥ 100 iteraciones por propiedad, etiquetadas `Feature: preverix-pmv, Property {n}: {texto}`) y pruebas unitarias/integración por requisito en `tests/`.

- **Pruebas por requisito R-xx**: un directorio `tests/` con un archivo por requisito (`R-06VigenciaTest`, `R-11FuenteObligatoriaTest`, …) que reproduce las verificaciones literales de `requirements.md` (p. ej. entrada «Superintendente de Abastecimiento» → +1 en `cargo`, 0 en `persona` y `vinculo`; `CLM-999` inexistente → recomendación descartada; base vacía → 9 vacíos sin «no existe» ni «exhaustiv»).
- **Pruebas de propiedades (PBT)**: sobre las funciones puras: cálculo de vigencia con pares de fechas generados, validación de afirmaciones con textos generados (con y sin fragmento), versionado de correcciones, conteo de independencia por `origen_clave`, detección de instrucciones en textos generados, y equivalencia de contenido HTML/JSON. Se implementan como pruebas PHP en `tests/` con casos generados, sin añadir dependencias fuera de `tech.md`; mínimo 100 iteraciones por propiedad, cada test con comentario que referencia la propiedad del diseño.
- **Pruebas de integración**: esquema `database/schema.sql` aplicado sobre MySQL de XAMPP (disparadores, `CHECK`, vistas, y el rechazo de inserción directa sin `fuente_id`); acceso siempre por PDO con sentencias preparadas, sin SQL concatenado; servidor MCP verificado con usuario de solo lectura (`SELECT`); n8n con credenciales fuera del flujo exportado.
- **Pruebas de humo**: arranque de la aplicación con `.env` válido, contador de llamadas IA en 25/25, y exportación de HTML + JSON con el mismo contenido.
- **Cobertura de invariantes**: cada INV-1 a INV-8 tiene al menos una prueba que lo incumple y verifica el rechazo correspondiente (tabla 7.6 de este diseño).

## Decisiones relacionadas
- `docs/adr/ADR-001-aplicacion-invariante-fuente-obligatoria.md`
- `docs/adr/ADR-002-historial-sin-sobrescritura.md`


## Enmienda D3 · Implementación del núcleo

Esta sección concreta el diseño físico y las rutas del Día 3. Los diagramas anteriores conservan la arquitectura prevista para el PMV completo.

1. **Entidades.** Se implementan las nueve entidades del caso y las tres auxiliares previstas (`alias_organizacion`, `llamada_ia`, `rechazo_afirmacion`). Las dos últimas quedan disponibles para etapas posteriores y para rechazos manuales.
2. **Ficha.** El diseño identificaba al cliente por FK y al objetivo mediante `hito_exito`. Se conserva esa correspondencia y se agrega `pais` obligatorio. P1 crea la ficha única con id 1 o edita la existente. La plantilla procede del D0. La semilla entrega la ficha creada.
3. **Procedencia.** Antes solo la persona tenía identificador visible de simulación. Cargo, vínculo, fuente, afirmación, expediente, celda y acción incorporan `codigo` único. Sus códigos de ensayo empiezan por DEMO-. Las fuentes y afirmaciones oficiales emplean OF-. En D3 toda persona es simulada. La ficha y el plan describen el escenario académico. La organización y sus alias conservan las denominaciones documentadas.
4. **Evidencia.** Además del control del formulario, un disparador resuelve la referencia polimórfica, comprueba sujeto y organización, procedencia, cita literal y sucesión de versiones. La FK compuesta vincula la fuente al mismo expediente. La vigencia se deriva de ambas fechas al insertar. La etiqueta «Actual» indica la última versión de la afirmación. La insignia de vigencia expresa la antigüedad de su evidencia.
5. **Historial y rechazo.** El disparador amplía la protección de valor, cita y fuente al contenido completo. P4 archiva la anterior e inserta la nueva en una transacción. La unicidad de `reemplaza_id` impide dos sucesores del mismo registro. Un rechazo manual admite `fuente_id` nulo para documentar precisamente el intento sin fuente. Las afirmaciones conservan su FK obligatoria.
6. **Pantallas y archivos.** D3 usa P1 ficha, P2 directorio, P3 detalle y P4 registro/corrección. Las rutas de extracción y revisión del plan general quedan para D4. La entrega usa `database/seed.sql`, `app/config.example.php` y `app/config.php` local ignorado. Los servicios manuales viven en `app/base.php` y `app/vistas/`. La semilla sustituye el evento RFQ del plan original por seis acciones pendientes, según el Documento 3.



## Enmiendas del Día 5

Las vistas SQL del auditor clasifican las nueve celdas y generan las tareas sin IA. El MCP comparte el cálculo con PHP y agrega ver_vacios y ver_expediente. La ruta B importa propuestas del estratega para revisión humana. plan_r01 conserva el JSON aceptado; accion registra cada paso pendiente y una huella evita duplicar una propuesta. informe_auditoria conserva la fecha y el resumen del flujo local. Las fuentes históricas quedan fuera del cálculo. La regla de cierre se aplica solo a una matriz completa de nueve celdas.
