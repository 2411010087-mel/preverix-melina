# ADR-001 · Dónde se hace cumplir INV-1 (afirmación sin fuente no se guarda)

- **Estado:** aceptada
- **Fecha:** 05/12/2026

## Contexto
INV-1 es la regla más importante del motor: «no inventar». Las afirmaciones llegan por dos caminos: el extractor de IA (cuya salida puede ser incorrecta o manipulada por texto hostil, INV-7) y el registro manual del usuario. En el Día 3 y siguientes, código generado con ayuda de IA escribirá en la base; un descuido en cualquier ruta podría guardar un dato sin fuente. El caso exige además que el usuario entienda por qué se rechaza algo.

## Decisión
INV-1 se hace cumplir **en ambas capas**:
1. **Base de datos (garantía):** `afirmacion.fuente_id` NOT NULL con clave foránea a `fuente`, y `CHECK (CHAR_LENGTH(fragmento_literal) > 0)`. Una inserción sin fuente falla aunque la aplicación tenga un error.
2. **Aplicación (experiencia):** `ValidadorAfirmacion` revisa antes de insertar, devuelve el motivo y lo registra en `rechazo_afirmacion` con fecha.

## Alternativas descartadas
| Alternativa | Por qué se descartó |
|---|---|
| Solo en la base de datos | Garantiza la regla, pero el usuario recibe errores técnicos y no queda un registro entendible del rechazo (R-11, criterio 1). |
| Solo en la aplicación | Cualquier ruta nueva de código (por ejemplo, un script de carga) podría saltarse la validación; no cumple R-11, criterio 2. |
| Validar solo en el esquema JSON del extractor | Protege únicamente la ruta de IA; el registro manual y futuras rutas quedarían sin control. |

## Consecuencias
- (+) La regla se cumple aunque falle una capa; las pruebas del Día 6 pueden probar ambas.
- (+) El usuario recibe mensajes claros y existe un rastro de rechazos.
- (−) La lógica se duplica: hay que mantener sincronizadas las reglas del validador y las restricciones SQL; cada cambio se prueba en las dos.
- (−) Las restricciones `CHECK` dependen de la versión de MySQL/MariaDB de XAMPP; se verifica en el Día 3 y, si no se aplican, se refuerzan con disparadores.
