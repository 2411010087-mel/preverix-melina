# Validación de la especificación — PREVERIX PMV

Fecha: 05/12/2026 · Insumo: D0 del Día 1 (`docs/D0.pdf`).

## A. Del D0 a la especificación
| N.º | Requisito del D0 | ID en `requirements.md` | Corrección aplicada al pasar a la especificación |
|---|---|---|---|
| 1 | Cargo con título literal y sin persona | R-01 | Se separa en dos criterios EARS (cargo sin persona; título carácter por carácter) y se vincula a INV-2 e INV-3. |
| 2 | Instrucciones dentro de la fuente | R-02 | Se agrega como criterio la alerta en la fuente y el JSON válido (INV-7). |
| 3 | Vacíos sin afirmar inexistencia | R-03 | Se añade el criterio de las nueve celdas con base vacía y la búsqueda de «no existe» y «exhaustiv». |
| 4 | Corroboración por independencia | R-04 | Se compara por sujeto, atributo y valor (el D0 decía solo «mismo atributo»). |
| 5 | Conflicto entre fuentes | R-05 | La condición de que el cargo no cierra R00 pasa de la verificación a un criterio EARS. |
| 6 | Dos fechas y vigencia a 12 meses | R-06 | Se separan la fecha de consulta obligatoria (INV-4) y el rechazo de fecha futura como criterios propios. |
| 7 | Personas DEMO- | R-07 | Se agrupa el rechazo de redes sociales, correos y teléfonos en el criterio 2 (INV-8). |
| 8 | Presupuesto de 25 llamadas | R-08 | Se mantiene el tope; la verificación del reporte parcial pasa al criterio 2. |

## B. Trazabilidad de invariantes
| Invariante | Requisito que lo cubre | Elemento de `design.md` que lo hace cumplir |
|---|---|---|
| INV-1 | R-11, R-14 | `afirmacion.fuente_id` NOT NULL con clave foránea; `ValidadorAfirmacion`; tabla `rechazo_afirmacion` |
| INV-2 | R-01 | Campos `cargo.titulo_original`, `cargo.idioma_titulo`, `cargo.traduccion_titulo` |
| INV-3 | R-01 | Tablas separadas `cargo`, `persona`, `vinculo`; `vinculo.cargo_id` opcional |
| INV-4 | R-06 | `fuente.fecha_consulta` NOT NULL y `fuente.fecha_dato` NULL |
| INV-5 | R-06, R-13 | `afirmacion.estado_evidencia`, `afirmacion.vigencia` e `InsigniaEstado` |
| INV-6 | R-12 | `afirmacion.version`, `afirmacion.es_historico`, `afirmacion.reemplaza_id`, `trg_afirmacion_inmutable`, `ServicioCorreccion` |
| INV-7 | R-02 | `ConstructorPrompt`, validación de esquema JSON y `fuente.alerta_instruccion` |
| INV-8 | R-07 | `CHECK` de `persona.identificador_publico`, ausencia de columnas de correo y teléfono, `ValidadorDatos` |

## C. Cinco correcciones
Herramienta que generó el borrador: **Claude** (chat). No se usó Kiro en esta entrega; ver el bloque D. Las correcciones salen de contrastar el borrador con las secciones 3 a 7 del Documento 2 y de verificar que lo citado en un archivo exista en los demás.

| N.º | Qué generó la herramienta | Por qué era incorrecto o insuficiente | Cómo quedó |
|---|---|---|---|
| 1 | R-10 incluía un criterio que bloqueaba crear un segundo expediente. | Es un requisito sobre cuentas de varios clientes, que quedó fuera del alcance; la rúbrica penaliza requisitos de lo excluido. | Se eliminó; R-10.2 exige justificación al modificar las decisiones de la ficha; tarea 3.2 actualizada. |
| 2 | R-19 mezclaba el hito R01 con la exportación del reporte. | Dos responsabilidades en un requisito dificultan comprobarlo y dejaban el componente 6 sin un requisito propio de exportación. | R-19 queda solo con el hito R01; nuevo R-20 para la exportación; P7 y tarea 9.4 apuntan a R-20. |
| 3 | `afirmacion.sujeto_id` apuntaba a cargo, persona o vínculo sin clave foránea posible. | Una referencia sin integridad permitía afirmaciones sobre sujetos inexistentes, lo que debilita INV-1. | Nota en el diseño (3.2) y `ValidadorAfirmacion` verifica que el sujeto exista; tarea 4.1 actualizada. |
| 4 | `ADR-002` citaba la vista `v_afirmacion_actual`, que `design.md` no definía. | La trazabilidad exige que lo citado exista en los archivos. | Sección 3.3 de `design.md` define las vistas `v_afirmacion_actual` y `v_afirmacion_pendiente`; se añade a INV-6 y a la tarea 2.4. |
| 5 | Familia funcional y nivel eran texto libre en `cargo` y `celda_matriz`. | Texto libre permite variantes («Compras» / «compras de bienes») que rompen la agrupación y el auditor de nueve celdas. | Listas cerradas (`ENUM`) en ambas tablas; solo `cargo` admite `sin_clasificar` para atender R-18. |

## D. Registro de uso de IA
Herramientas: **Kiro** (spec de requisitos y validación de formato) y **Claude** (Anthropic, chat: borrador inicial de los archivos y guía de pasos).

| N.º | Herramienta | Finalidad | Prompt literal | Resultado |
|---|---|---|---|---|
| 1 | Claude | Generar el borrador inicial de los archivos del repositorio a partir del Documento 2 y del D0 | «SUBÍ ESE DEL D1 Y TUVE 18, AHORA TENGO QUE HACER ESE DE DÍA 2, AYUDAME A REALIZARLO» (con el Documento 2 y el D0 adjuntos) | Borrador de steering, requirements, design, tasks, dos ADR, README y validacion.md |
| 2 | Claude | Guía de pasos para trabajar con Kiro, GitHub y Git | «DAME SINO PARA HACERLO YO, PERO FAST VV, PASO A PASO» y «DAME PARA HACERLO DESDE CERO PORFA AVER» | Pasos y comandos |
| 3 | Kiro | Generar la spec «preverix-pmv» con flujo Requisitos primero | Crea la especificación «preverix-pmv» siguiendo los archivos de steering. El producto es PREVERIX, un motor de inteligencia comercial B2B que ayuda a un proveedor de FRP/PRFV (rejillas, plataformas y tuberías) que nunca ha vendido a Minera Las Bambas a saber a quién acudir y por qué canal. [prompt completo del Documento 2 con alcance, exclusiones, requisitos R-01 a R-08 e invariantes] | Kiro validó el formato de requirements.md y reescribió sus encabezados a su plantilla; el contenido de los 20 requisitos se conservó |

Los ejemplos de JSON de design.md usan texto ficticio y no describen la estructura real de Minera Las Bambas.
