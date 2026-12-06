# Plan de implementación — PREVERIX PMV

Lista de tareas generada a partir de `design.md`. Hoy no se ejecuta ninguna; es el insumo de los Días 3 a 6.

- [ ] 1. Preparar el entorno
  - [ ] 1.1 Crear `.env.example` (sin valores) y la configuración PDO en `app/config/`
    - _Requisitos: R-08_
  - [ ] 1.2 Crear la base `preverix` en XAMPP y el usuario de solo lectura `preverix_ro` con permiso `SELECT`
    - _Requisitos: R-17_

- [ ] 2. Esquema de base de datos (`database/schema.sql`)
  - [ ] 2.1 Crear `organizacion`, `alias_organizacion`, `expediente` y `celda_matriz`
    - _Requisitos: R-09, R-10, R-03_
  - [ ] 2.2 Crear `cargo`, `persona` y `vinculo` como tablas separadas, con `CHECK` de `DEMO-` y sin columnas de correo ni teléfono
    - _Requisitos: R-01, R-07_
  - [ ] 2.3 Crear `fuente` con `fecha_consulta` NOT NULL y `fecha_dato` NULL
    - _Requisitos: R-06_
  - [ ] 2.4 Crear `afirmacion` con `fuente_id` NOT NULL, estados, versión e histórico, y las vistas `v_afirmacion_actual` y `v_afirmacion_pendiente`
    - _Requisitos: R-11, R-12, R-13_
  - [ ] 2.5 Crear el disparador `trg_afirmacion_inmutable`
    - _Requisitos: R-12_
  - [ ] 2.6 Crear `accion`, `llamada_ia` y `rechazo_afirmacion`
    - _Requisitos: R-08, R-11, R-19_
  - [ ] 2.7 Crear `database/seeds_demo.sql` con personas `DEMO-` y datos ficticios marcados
    - _Requisitos: R-07_

- [ ] 3. Componente 1: ficha de expediente
  - [ ] 3.1 Formulario P1 con validación de campos y de las tres decisiones
    - _Requisitos: R-09, R-10_
  - [ ] 3.2 Exigir justificación al modificar profundidad, modo o formato del reporte
    - _Requisitos: R-10_

- [ ] 4. Componente 2: base de evidencias
  - [ ] 4.1 Clase `ValidadorAfirmacion` (fuente, fragmento y existencia del sujeto) y registro en `rechazo_afirmacion`
    - _Requisitos: R-11_
  - [ ] 4.2 Pantalla P2 de fuentes: fechas separadas y cálculo de vigencia a 12 y 36 meses
    - _Requisitos: R-06_
  - [ ] 4.3 Registro de cargos con título literal, idioma y traducción separados
    - _Requisitos: R-01_
  - [ ] 4.4 Clase `ValidadorDatos` y pantalla P5 de personas `DEMO-`
    - _Requisitos: R-07_
  - [ ] 4.5 Cálculo de corroboración por `origen_clave`
    - _Requisitos: R-04_
  - [ ] 4.6 `ServicioCorreccion`: nueva versión y marca de histórico en una transacción
    - _Requisitos: R-12_

- [ ] 5. Componente 3: directorio y mapa
  - [ ] 5.1 Pantalla P4 agrupada por familia y nivel, con «Sin clasificar»
    - _Requisitos: R-18_
  - [ ] 5.2 Componente `InsigniaEstado` con estilo propio para «Sugerido por PREVERIX»
    - _Requisitos: R-13_
  - [ ] 5.3 Detección y visualización de conflictos entre fuentes
    - _Requisitos: R-05_

- [ ] 6. Componente 4: extractor con IA (Día 4)
  - [ ] 6.1 Cliente Gemini con salida estructurada y `ConstructorPrompt` (texto como dato)
    - _Requisitos: R-02_
  - [ ] 6.2 Contador de llamadas en `llamada_ia` y bloqueo de la llamada 26
    - _Requisitos: R-08_
  - [ ] 6.3 Validación de esquema y verificación de `texto_literal` contra el texto fuente
    - _Requisitos: R-14_
  - [ ] 6.4 Pantalla P3: aprobar o rechazar propuestas
    - _Requisitos: R-15_
  - [ ] 6.5 Biblioteca de instrucciones versionada del extractor
    - _Requisitos: R-02, R-14_

- [ ] 7. Servidor MCP (Día 4)
  - [ ] 7.1 Herramientas de solo lectura: `consultar_expediente`, `consultar_cargos`, `consultar_afirmaciones`, `consultar_vacios`
    - _Requisitos: R-17_
  - [ ] 7.2 Prueba de que ninguna herramienta escribe en la base
    - _Requisitos: R-17_

- [ ] 8. Componente 5: auditor (Día 5)
  - [ ] 8.1 Lógica PHP que compara las nueve celdas con afirmaciones aprobadas
    - _Requisitos: R-03_
  - [ ] 8.2 Tarea correctiva propuesta y estado «no priorizada»
    - _Requisitos: R-16_

- [ ] 9. Componente 6: agente estratega (Día 5)
  - [ ] 9.1 Flujo n8n con Gemini y cliente MCP
    - _Requisitos: R-17_
  - [ ] 9.2 Validación en PHP de que cada identificador citado existe y está aprobado
    - _Requisitos: R-17_
  - [ ] 9.3 Registro del hito R01: evento `DEMO-RFQ-001` y cierre con soporte oficial
    - _Requisitos: R-19_
  - [ ] 9.4 Reporte HTML imprimible y exportación JSON
    - _Requisitos: R-20_

- [ ] 10. Calidad y seguridad (Día 6)
  - [ ] 10.1 Pruebas de aceptación de R-01 a R-20 en `tests/`
    - _Requisitos: R-01 a R-20_
  - [ ] 10.2 Pruebas de inyección de instrucciones y de datos prohibidos (correos, teléfonos, redes sociales)
    - _Requisitos: R-02, R-07_
  - [ ] 10.3 Revisión de que el repositorio no contenga claves
    - _Requisitos: R-08_
