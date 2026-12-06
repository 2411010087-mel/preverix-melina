# Documento de diseño — PREVERIX PMV

## 1. Visión general
PREVERIX se construye como una aplicación web PHP/MySQL (XAMPP) con tres apoyos: la API de Gemini (extracción), un servidor MCP en Python de solo lectura (acceso del agente a los datos) y un flujo de n8n (orquestación del agente estratega). La **base de datos hace cumplir los invariantes** cuando es posible; la aplicación los repite con mensajes útiles para el usuario (ver ADR-001).

## 2. Arquitectura (C4)

### 2.1 Nivel 1 — Contexto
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

### 2.2 Nivel 2 — Contenedores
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

## 3. Modelo de datos

### 3.1 Diagrama entidad-relación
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

### 3.2 Tablas, campos y restricciones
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

### 3.3 Vistas
| Vista | Contenido | Quién la usa |
|---|---|---|
| `v_afirmacion_actual` | Afirmaciones con `es_historico = 0` y `estado_revision = 'aprobada'` | Directorio (P4), auditor (P6), servidor MCP y reportes |
| `v_afirmacion_pendiente` | Afirmaciones con `estado_revision = 'propuesta'` | Revisión de propuestas (P3) |

### 3.4 Enumeraciones
- `estado_evidencia`: `confirmado_cliente`, `declarado_profesional`, `corroborado_independiente`, `reportado_tercero`, `sugerido_preverix`, `pendiente_conflicto`, `validado_usuario`.
- `vigencia`: `vigente_con_evidencia`, `vigencia_pendiente`, `historico`.

### 3.5 Elementos que hacen cumplir cada invariante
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

### 3.6 Cálculo de vigencia
Con `fecha_consulta` como fecha de evaluación: fecha del dato ≤ 12 meses y fuente identificada → `vigente_con_evidencia`; > 12 meses sin fuente posterior → `vigencia_pendiente`; sin fecha del dato → `vigencia_pendiente`; reemplazo documentado o antigüedad > 36 meses → `historico`; fecha del dato posterior a la consulta → rechazo.

## 4. Contratos de los tres componentes de IA
Los textos de los ejemplos son **ficticios** y solo ilustran el formato; no describen la estructura real de Minera Las Bambas.

### 4.1 Extractor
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

### 4.2 Auditor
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

### 4.3 Agente estratega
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

## 5. Pantallas
| N.º | Pantalla | Propósito | Requisitos |
|---|---|---|---|
| P1 | Ficha de expediente | Crear y consultar la ficha con las tres decisiones | R-09, R-10 |
| P2 | Fuentes y texto | Registrar fuente (enlace, fechas) y pegar el texto; ejecutar el extractor | R-06, R-02, R-08, R-14 |
| P3 | Revisión de propuestas | Aprobar o rechazar cada afirmación propuesta y ver rechazos con motivo | R-11, R-15, R-12 |
| P4 | Directorio y mapa | Listar cargos por familia y nivel con estado y vigencia; ver conflictos | R-01, R-04, R-05, R-13, R-18 |
| P5 | Personas DEMO | Registrar y consultar personas simuladas o publicadas oficialmente | R-07 |
| P6 | Auditor de vacíos | Ver las nueve celdas, vacíos y tareas propuestas | R-03, R-16 |
| P7 | Plan R01 y reporte | Ver el plan del estratega, registrar el hito y exportar HTML + JSON | R-17, R-19, R-20, R-08 |

## 6. Decisiones relacionadas
- `docs/adr/ADR-001-aplicacion-invariante-fuente-obligatoria.md`
- `docs/adr/ADR-002-historial-sin-sobrescritura.md`
