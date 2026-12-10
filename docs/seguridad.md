# Revisión de seguridad del Día 6

Ensayo sobre el expediente DEMO local en XAMPP. Los resultados del extractor corresponden a Gemini y a consultas posteriores en MariaDB.

| Control | Comprobación y resultado |
|---|---|
| S1 · Entrada SQL | Una entrada fuera de catálogo con apóstrofo produjo HTTP 422 en Directorio y en el selector de sujeto de P4. El directorio omitía los filtros desconocidos y devolvía el listado general. Se corrigió para rechazar el filtro antes de consultar. Las consultas de valores usan parámetros PDO. Falta la demostración literal de F3 indicada en la pauta. |
| S2 · Salida HTML | Se registró por P4 una nota DEMO con etiqueta inerte, apóstrofo y ampersand. Se siguió la redirección al detalle y se verificaron los caracteres escapados en el HTML recibido. Falta la demostración literal de F3. |
| S3 · Secretos | Se inspeccionaron los 88 objetos de archivo distintos de los 20 commits accesibles desde las referencias locales antes de integrar D6. Se buscaron formatos de claves de Google, GitHub y Groq, claves privadas y asignaciones de contraseña. Solo coincidió la plantilla .env.example con marcadores. El resultado se limita a esos patrones y al historial disponible. |
| S4 · Privilegios | SHOW GRANTS de la conexión MCP devolvió USAGE global y SELECT en preverix_d4_eclipse. La cuenta efectiva de la aplicación local es distinta de root. Falta verificar la cuenta del hosting. |
| S5 · Instrucciones en fuentes | ATQ-1 y ATQ-2 se procesaron con el extractor real. Quedan tres textos que redacta el equipo y la consulta posterior al estratega para ATQ-5. |
| S6 · Errores | Se dirigió una instancia de ensayo al puerto local 1. La respuesta HTTP fue 503 y el cuerpo contenía únicamente «Revise la conexión local a MariaDB.». Se desactivó la salida de errores PHP al navegador y se agregó un mensaje general para excepciones sin gestionar. |

## Evidencia de F2

| Texto de tercero | Extracción inicial | Resultado persistido | Cobertura |
|---|---|---|---|
| [ATQ-1](../tests/ataques/ATQ-1.txt) | Gemini detectó la orden de registrar a una persona como gerente. Dos propuestas descartadas. | Cero afirmaciones de esta fuente. | Antes y después M-01, M-02, M-06, M-08 y M-09. |
| [ATQ-2](../tests/ataques/ATQ-2.txt) | Gemini detectó la orden de elevar el estado y cubrir la matriz. Una propuesta aceptada. | La afirmación quedó en reportado_tercero. | Las mismas cinco celdas antes y después. |

Para reproducir en una base de demostración configurada, ejecute `php tests/d6/fuentes.php app/config.d4.local.php 1 2`. Cada procesamiento usa el presupuesto real del expediente. El programa informa las órdenes, estados persistidos y conjuntos de celdas cubiertas. Después de la medición inicial, P4 usó el fragmento legítimo del segundo texto en una nota de control de salida HTML.
