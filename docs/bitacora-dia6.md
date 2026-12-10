# Bitácora del Día 6 · Equipo Eclipse

## Consigna y autoría

La solicitud del equipo fue «SEGUIMOS CON EL D6 VV, DALO TODO» y posteriormente «CONTINUA VV». Codex revisó el Documento 6, implementó la suite determinista, ejecutó los dos textos entregados por la docente, revisó el manejo de errores y preparó la trazabilidad. La integrante entregó sus tres textos, la ficha de gobernanza y la reflexión de 213 palabras mediante el archivo de texto adjunto. Se conservó su redacción y se convirtió la matriz tabulada a Markdown. Codex contrastó los controles con la ejecución real y registró una limitación en ATQ-5. La consulta posterior al estratega y su respuesta se conservan en la evidencia de seguridad.

Observaciones de revisión para la autora. En el plan R01, la persona acepta antes de guardar. En el extractor, el código persiste automáticamente las afirmaciones que pasan el verificador. La fuente de tercero de ATQ-5 ilustra que un fragmento auténtico puede recibir un atributo incorrecto. La base contiene referencias oficiales y datos de personas simuladas. Sobre n8n, la comprobación de dirección local corresponde al endpoint PHP; el acceso de n8n Cloud en la demostración del Día 5 utilizó además un intermediario con autenticación por cabecera.

## Decisiones y enmiendas

- Los ensayos de reglas reutilizan las funciones reales de PHP y las dos vistas SQL del auditor. Las tablas de entrada se crean en SQLite en memoria. El adaptador de pruebas traduce el encabezado de creación de vistas y registra las funciones de concatenación. Los ensayos del extractor y HTTP sí usan la base MariaDB local.
- El directorio ahora rechaza valores de filtro ajenos a su catálogo. La entrada inválida antes se descartaba y ampliaba la lista.
- El punto de entrada conserva el mensaje específico de conexión fallida y responde con un aviso genérico ante excepciones inesperadas. Se desactiva la presentación de errores internos.
- Se mantuvo el presupuesto de llamadas y se usó la aceptación previa del plan revisado. Ninguna credencial se incluyó en los entregables.

## Pruebas finales

| Prueba | Evidencia |
|---|---|
| F1 | PHP 8.2.12, PHPUnit 11.5.57. Resultado observado: **OK (15 tests, 25 assertions)**. En Windows, desde la carpeta del proyecto: `php C:/xampp/htdocs/bodega/phpunit.phar -c phpunit.xml`. Requiere pdo_sqlite y mbstring. En otras instalaciones, sustituir la ruta del PHAR. |
| F2 | [Resultados y fuentes](seguridad.md). Comparación real de MariaDB antes y después de cada extracción. |
| F3 | Ensayo con las entradas literales de S1 y S2 completado sobre la aplicación local. Directorio y P4 devolvieron 422 al identificador inválido; el detalle devolvió 200 y mostró el valor escapado. [Resultados](seguridad.md). |
| F4 | [Estado del despliegue](despliegue.md). Chrome en incógnito, con perfil nuevo, abrió la URL pública. Tras pulsar Visit Site se verificaron el título de PREVERIX, Minera Las Bambas y la etiqueta Simulado. |
| F5 | Una sesión HTTP abrió la ficha, procesó ATQ-1 con Gemini, abrió el mapa, validó y aceptó la propuesta ya revisada y llegó al reporte con las citas y DEMO-RFQ-001. Chrome imprimió el [PDF del Día 6](reporte-R01-D6.pdf), de 69 671 bytes. |

## Grabación continua (máximo 5 minutos)

- **0:00–0:30.** Abrir la release final y el sitio público en incógnito. Explicar el problema comercial.
- **0:30–2:30.** Mostrar ficha, procesar una fuente, revisar el mapa, aceptar el plan y abrir el PDF.
- **2:30–3:30.** Contrastar las órdenes detectadas con los estados persistidos y la cobertura. Mostrar el comportamiento del filtro y el valor que la interfaz presenta como texto.
- **3:30–4:15.** Ejecutar PHPUnit y explicar una prueba que usa datos fijos.
- **4:15–5:00.** Mostrar el acta, señalar un cumplimiento con evidencia y explicar un requisito parcial.

Publicación final en Padlet: «D6 · Melina · PMV PREVERIX v1.0», un video continuo, enlace a la release y URL del sitio comprobada.
