# PREVERIX — Especificación del PMV (Día 2)

**Equipo:** N (Equipo N)
**Integrantes:** Huaman Huaraca, María Melina — responsable de todos los archivos del repositorio (integrante único).
**Curso:** IA y Sistemas Expertos · VI ciclo · 2026-II · Universidad Nacional de Cañete
**Docente:** Dra. Amanda Durán Carhuamaca

## Descripción del PMV (cinco líneas)
1. PREVERIX ayuda a un proveedor de FRP/PRFV (rejillas, plataformas y tuberías) que nunca vendió a Minera Las Bambas a entender a quién acudir y por qué canal.
2. Convierte lo que vende el proveedor y el cliente objetivo en un expediente con cargos, evidencias, vigencia y acciones.
3. Cada dato lleva fuente, fecha del dato, fecha de consulta, estado de evidencia y vigencia; lo inferido se muestra como «Sugerido por PREVERIX».
4. Seis componentes: ficha, base de evidencias, directorio y mapa, extractor con IA, auditor de vacíos y agente estratega (plan R01).
5. Stack: PHP + MySQL en XAMPP, API de Gemini, servidor MCP de solo lectura en Python y n8n. Personas solo simuladas (`DEMO-`) o publicadas oficialmente.

## Documentos del repositorio
| Documento | Enlace |
|---|---|
| Producto | [.kiro/steering/product.md](.kiro/steering/product.md) |
| Stack | [.kiro/steering/tech.md](.kiro/steering/tech.md) |
| Estructura y convenciones | [.kiro/steering/structure.md](.kiro/steering/structure.md) |
| Reglas e invariantes | [.kiro/steering/reglas-preverix.md](.kiro/steering/reglas-preverix.md) |
| Requisitos | [.kiro/specs/preverix-pmv/requirements.md](.kiro/specs/preverix-pmv/requirements.md) |
| Diseño | [.kiro/specs/preverix-pmv/design.md](.kiro/specs/preverix-pmv/design.md) |
| Tareas | [.kiro/specs/preverix-pmv/tasks.md](.kiro/specs/preverix-pmv/tasks.md) |
| D0 (Día 1) | [docs/D0.pdf](docs/D0.pdf) |
| Validación | [docs/validacion.md](docs/validacion.md) |
| ADR-001 | [docs/adr/ADR-001-aplicacion-invariante-fuente-obligatoria.md](docs/adr/ADR-001-aplicacion-invariante-fuente-obligatoria.md) |
| ADR-002 | [docs/adr/ADR-002-historial-sin-sobrescritura.md](docs/adr/ADR-002-historial-sin-sobrescritura.md) |

## Seguridad
El repositorio no contiene claves de API. `.env` está en `.gitignore`.
