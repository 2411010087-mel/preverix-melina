# PREVERIX — Producto

## Qué es
PREVERIX es un motor de inteligencia comercial B2B. Recibe dos datos de entrada (qué vende el proveedor y a qué cliente corporativo quiere venderle) y los convierte en un **expediente vivo**: un mapa de cargos y funciones respaldado por evidencia, una ruta de ingreso y acciones concretas. Lema: «Mejor prever que corregir». Verbos: Descubrir, Verificar, Auditar, Orientar, Actuar.

## Escenario del PMV (único expediente)
| Campo | Valor |
|---|---|
| Sector | Minería |
| Cliente objetivo | Minera Las Bambas (Perú), corporativo y operaciones |
| Oferta del proveedor | Productos de plástico reforzado con fibra de vidrio (FRP / PRFV): rejillas, plataformas y tuberías |
| Relación actual | Nunca le ha vendido |
| Área de interés | Logística, compras, abastecimiento, contratos, materiales y almacenes |
| Ruta | R00 «Conocer la organización» y, a continuación, R01 «Conseguir mi primera cotización» |
| Hito de éxito | R00: cargo o canal pertinente identificado. R01: primera solicitud de cotización (RFQ) recibida por vía oficial |
| Idiomas de búsqueda | Español e inglés |

Decisiones del equipo (D0, sección B): profundidad **estándar**; modo **desde cero**; formato del reporte **HTML imprimible + JSON**.

## Usuario
El **responsable comercial del proveedor**: abre el sistema, registra fuentes, aprueba o rechaza lo que propone la IA y recibe un plan R01 con cargos o canales y su evidencia.

## Éxito
- R00 se cumple cuando existe al menos un cargo o canal pertinente respaldado por evidencia registrada (fuente, fecha del dato y fecha de consulta).
- R01 se cumple cuando el proveedor recibe su primera RFQ por vía oficial.
- Ninguno equivale a una venta. No cuentan: una venta, un cargo sin fuente, una sugerencia de PREVERIX, un mensaje enviado ni una búsqueda sin resultados.

## Los seis componentes del PMV (versión mínima)
1. **Ficha de expediente**: formulario de un único expediente (cliente, oferta, ruta, objetivo y tres decisiones).
2. **Base de evidencias**: cargo, persona, vínculo, afirmación y fuente como entidades separadas; estado de evidencia y dos fechas por dato.
3. **Directorio y mapa**: lista agrupada por familia funcional y nivel, con estado de evidencia y vigencia visibles.
4. **Extractor con IA**: texto fuente pegado → JSON de afirmaciones validado y aprobado por el usuario antes de guardar.
5. **Auditor**: contrasta las nueve celdas de la matriz con las afirmaciones aprobadas y lista los vacíos.
6. **Agente estratega**: plan R01 (canal, cargos, vacíos) a partir de la base; reporte HTML + JSON.

## Fuera del alcance (con su razón)
| Excluido | Razón |
|---|---|
| Varios clientes y cuentas; pagos | Regla del reto (2.7) |
| Carga de archivos y deduplicación automática | Tiempo; bastan URL y texto pegado |
| Organigrama gráfico | Tiempo; la jerarquía no prueba autoridad de compra |
| Búsqueda web automática masiva y datos de redes sociales | Regla del reto (2.7 y 2.8) |
| Puntaje de exhaustividad | La regla 2.5 prohíbe declararla |
| Redacción y envío de correos o mensajes; seguimiento automático | Fuera del reto; riesgo de contactar a la empresa |
