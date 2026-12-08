# Bitácora del Día 3 · Equipo Eclipse

## A. Prompts y herramienta

Se trabajó en Codex con una sola consigna de construcción y revisión. Se transcribe su contenido literal. Los ejemplos de prompts del Documento 3 sirvieron como referencia de la pauta.

```text
Actúa como ingeniero de software senior (PHP/MySQL, 10 años de experiencia) y como mi tutor. Con mi repositorio (preverix-melina.zip), el D0 y el Documento 3 adjuntos, entrégame el D3 completo y listo para subir, superior al promedio del curso.

Construye, probando todo contra MySQL/MariaDB real antes de entregarlo:
1. database/schema.sql: todas las tablas del design.md, con INV-1 a INV-6 e INV-8 hechos cumplir en la base (NOT NULL, FK, ENUM/CHECK, disparadores). Las enmiendas al diseño van declaradas, no en silencio.
2. database/seed.sql: todos los mínimos de la sección 3.2, con 3 fuentes oficiales reales de Las Bambas (enlace y fecha de consulta 2026-12-07), todo lo demás con DEMO-, y consultas COUNT que verifiquen los mínimos.
3. app/ (PHP sin frameworks, PDO con sentencias preparadas, config.example.php, config.php en .gitignore): P1 Ficha, P2 Directorio con filtros, P3 Detalle con evidencia, P4 Registrar/corregir. Diseño profesional y responsive, con insignias de estado y vigencia, etiqueta «Simulado» y «Sugerido por PREVERIX» claramente distinto.
4. Las 5 pruebas V1 a V5, ejecutadas de verdad, con el resultado real documentado, y un script SQL para la prueba V1 en phpMyAdmin.
5. docs/bitacora-dia3.md con los 5 bloques (prompts, tres explicaciones en palabras simples, tareas, enmiendas y fuentes oficiales), README con instalación reproducible y design.md/tasks.md actualizados.
6. Un guion del video de 3 minutos, minuto a minuto, con lo que debo decir, y la descripción para Padlet.

Reglas: habla en español formal; sin personas reales; sin credenciales en el repo; al final entrégame un .zip con todo y un resumen breve de lo que debo revisar y poder explicar.
```

La comprobación usó el motor MariaDB de XAMPP, PHP con PDO, phpMyAdmin y Chrome. La aplicación se ejecuta localmente.

## B. Tres explicaciones para la defensa

**1. ¿Cómo se impide guardar una afirmación sin respaldo?**

```sql
fuente_id INT NOT NULL,
-- Dentro de la misma tabla:
FOREIGN KEY (fuente_id,expediente_id) REFERENCES fuente(id,expediente_id)
```

INV-1. Cada afirmación necesita el número de una fuente del mismo expediente. Si se omite, MariaDB devuelve 1048. Si se escribe un número inexistente, devuelve 1452. El formulario avisa antes. V1 comprueba ambos caminos de entrada y compara el directorio antes y después.

**2. ¿Por qué puede haber una persona sin cargo?**

```sql
cargo_id INT NULL,
-- En vinculo:
FOREIGN KEY (cargo_id) REFERENCES cargo(id)
```

INV-3. La persona conserva su propio identificador. Es el vínculo el que dice qué cargo ocupa. Un vínculo con cargo nulo registra que aún se desconoce el puesto. P2 conserva esa fila con una unión externa. Un cargo sin vínculo aparece como «Sin titular».

**3. ¿Qué ocurre si dos personas corrigen la misma versión?**

```sql
UPDATE afirmacion SET es_historico=1,vigencia='historico'
WHERE id=? AND es_historico=0
```

INV-6. P4 ejecuta esta instrucción dentro de una transacción. Solo quien archive una fila actual puede insertar la sucesora. Si otra sesión ya la archivó, la actualización afecta cero filas y el formulario pide volver al detalle. Si falla la inserción, el motor revierte el archivo de la anterior. P3 permite comparar el texto original con la corrección.

**Ubicación en el código.** P1 valida los campos en `app/vistas/ficha.php`. P2 usa uniones externas y la vista de afirmaciones actuales en `app/vistas/directorio.php`. P3 presenta título, traducción, fechas y versiones en `app/vistas/detalle.php`. P4 valida la procedencia y abre la transacción en `app/vistas/registro.php`. Referencias de revisión: ficha.php líneas 7–12, directorio.php líneas 5–21 y 32, detalle.php líneas 4–19, registro.php líneas 17–37. El esquema identifica por nombre los disparadores `validar_afirmacion` y `trg_afirmacion_inmutable`.

## C. Tareas y comprobaciones

- Entregadas las tablas, las vistas, los disparadores, los datos, los filtros, el detalle, la ficha y la corrección transaccional. El plan detallado marca las subtareas completadas.
- La base recién importada contiene una organización, dos alias, seis fuentes, diez cargos, ocho personas y ocho vínculos. Hay cuatro cargos sin titular y dos personas sin cargo. Se contaron 28 filas de afirmación, incluidas tres oficiales y una revisión archivada, nueve celdas y seis hitos pendientes. El bloque COUNT al final de la semilla reproduce el inventario.
- V1–V5, creación y edición de ficha, alta de afirmación y ancho móvil se ejecutaron sobre copias de ensayo. [Salida de la ejecución](resultados-D3.txt). [Rechazos del motor por invariante](controles-SQL.txt).
- Pendientes para etapas posteriores: extracción y revisión con IA, prueba INV-7, MCP, auditor, estratega, exportación y suite de propiedades del PMV.
- Descartado para D3 el evento de cotización recibida del plan inicial. El sexto hito permanece pendiente. La grabación con voz y la publicación corresponden al equipo.

## D. Enmiendas al diseño

1. **Entidades.** Se implementan las nueve entidades del caso y las tres auxiliares previstas (`alias_organizacion`, `llamada_ia`, `rechazo_afirmacion`). Las dos últimas quedan disponibles para etapas posteriores y para rechazos manuales.
2. **Ficha.** El diseño identificaba al cliente por FK y al objetivo mediante `hito_exito`. Se conserva esa correspondencia y se agrega `pais` obligatorio. P1 crea la ficha única con id 1 o edita la existente. La plantilla procede del D0. La semilla entrega la ficha creada.
3. **Procedencia.** Antes solo la persona tenía identificador visible de simulación. Cargo, vínculo, fuente, afirmación, expediente, celda y acción incorporan `codigo` único. Sus códigos de ensayo empiezan por DEMO-. Las fuentes y afirmaciones oficiales emplean OF-. En D3 toda persona es simulada. La ficha y el plan describen el escenario académico. La organización y sus alias conservan las denominaciones documentadas.
4. **Evidencia.** Además del control del formulario, un disparador resuelve la referencia polimórfica, comprueba sujeto y organización, procedencia, cita literal y sucesión de versiones. La FK compuesta vincula la fuente al mismo expediente. La vigencia se deriva de ambas fechas al insertar. La etiqueta «Actual» indica la última versión de la afirmación. La insignia de vigencia expresa la antigüedad de su evidencia.
5. **Historial y rechazo.** El disparador amplía la protección de valor, cita y fuente al contenido completo. P4 archiva la anterior e inserta la nueva en una transacción. La unicidad de `reemplaza_id` impide dos sucesores del mismo registro. Un rechazo manual admite `fuente_id` nulo para documentar precisamente el intento sin fuente. Las afirmaciones conservan su FK obligatoria.
6. **Pantallas y archivos.** D3 usa P1 ficha, P2 directorio, P3 detalle y P4 registro/corrección. Las rutas de extracción y revisión del plan general quedan para D4. La entrega usa `database/seed.sql`, `app/config.example.php` y `app/config.php` local ignorado. Los servicios manuales viven en `app/base.php` y `app/vistas/`. La semilla sustituye el evento RFQ del plan original por seis acciones pendientes, según el Documento 3.

## E. Fuentes oficiales

Consulta de las tres páginas: **2026-12-07**. La fecha del dato permanece nula donde la página carece de fecha específica para el fragmento. Las tres páginas tienen el mismo origen institucional.

- **OF-1.** Razón social Minera Las Bambas S.A., nombre comercial Las Bambas y dominio lasbambas.com. La política declara el 20 de agosto de 2020 como fecha de vigencia y última modificación. [Política de cookies](https://www.lasbambas.com/politica-de-cookies)
- **OF-2.** La página en español identifica la operación como «Unidad Minera Las Bambas». Se registra como denominación de búsqueda en español. [Conociendo Las Bambas](https://www.lasbambas.com/seccion-acerca-de-las-bambas-conociendo-a-las-bambas)
- **OF-3.** La página inglesa emplea «The Las Bambas site». El alias de búsqueda conserva «Las Bambas site». [Las Bambas Overview](https://www.lasbambas.com/index.php/menu-principal-2-about-las-bambas-las-bambas-overview)

Los cargos, las personas y sus funciones pertenecen al ejercicio. Cada cita de esos sujetos remite a uno de los tres documentos DEMO que se pueden abrir desde P3 o P4.

