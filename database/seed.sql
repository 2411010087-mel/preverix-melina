SET NAMES utf8mb4;
START TRANSACTION;
INSERT INTO organizacion (id,razon_social,nombre_comercial,dominio_oficial) VALUES
  (1, 'Minera Las Bambas S.A.', 'Las Bambas', 'lasbambas.com');

INSERT INTO alias_organizacion (organizacion_id,alias,idioma) VALUES
  (1, 'Unidad Minera Las Bambas', 'es'),
  (1, 'Las Bambas site', 'en');

INSERT INTO expediente (id,codigo,organizacion_id,pais,sector,oferta,relacion_actual,area_interes,ruta,hito_exito,idiomas,profundidad,justificacion_profundidad,modo,justificacion_modo,formato_reporte,justificacion_formato) VALUES
  (1, 'DEMO-EXP-01', 1, 'Perú', 'Minería', 'FRP / PRFV: rejillas, plataformas y tuberías', 'Nunca le ha vendido', 'Logística, compras, abastecimiento, contratos, materiales y almacenes', 'R00 → R01', 'Identificar un cargo o canal pertinente y recibir la primera RFQ por vía oficial', 'Español e inglés', 'Estándar', 'Un cliente y seis días de investigación', 'Desde cero', 'Cada dato se registra con su primera fuente', 'HTML imprimible + JSON', 'El HTML permite imprimir la ficha y el JSON conserva los datos estructurados');

INSERT INTO cargo (codigo,organizacion_id,titulo_original,idioma_titulo,traduccion_titulo,familia_funcional,nivel) VALUES
  ('DEMO-C-01', 1, 'Procurement Superintendent', 'en', 'Superintendente de abastecimiento', 'compras_bienes', 'jefatura'),
  ('DEMO-C-02', 1, 'Maintenance Planner', 'en', 'Planificador de mantenimiento', 'usuario_tecnico', 'profesional'),
  ('DEMO-C-03', 1, 'Gerencia de compras', 'es', NULL, 'compras_bienes', 'gerencia'),
  ('DEMO-C-04', 1, 'Analista de contratos', 'es', NULL, 'contratos', 'profesional'),
  ('DEMO-C-05', 1, 'Jefatura de mantenimiento', 'es', NULL, 'usuario_tecnico', 'jefatura'),
  ('DEMO-C-06', 1, 'Responsable de almacén', 'es', NULL, 'compras_bienes', 'jefatura'),
  ('DEMO-C-07', 1, 'Especialista en materiales', 'es', NULL, 'compras_bienes', 'profesional'),
  ('DEMO-C-08', 1, 'Supervisión de planta', 'es', NULL, 'usuario_tecnico', 'jefatura'),
  ('DEMO-C-09', 1, 'Gerencia de contratos', 'es', NULL, 'contratos', 'gerencia'),
  ('DEMO-C-10', 1, 'Analista de compras', 'es', NULL, 'compras_bienes', 'profesional');

INSERT INTO persona (identificador_publico,nombre) VALUES
  ('DEMO-P-01', 'Participante Ámbar'),
  ('DEMO-P-02', 'Participante Basalto'),
  ('DEMO-P-03', 'Participante Cuarzo'),
  ('DEMO-P-04', 'Participante Duna'),
  ('DEMO-P-05', 'Participante Estela'),
  ('DEMO-P-06', 'Participante Faro'),
  ('DEMO-P-07', 'Participante Granito'),
  ('DEMO-P-08', 'Participante Horizonte');

INSERT INTO vinculo (codigo,persona_id,organizacion_id,cargo_id) VALUES
  ('DEMO-V-01', 1, 1, 1),
  ('DEMO-V-02', 2, 1, 2),
  ('DEMO-V-03', 3, 1, 3),
  ('DEMO-V-04', 4, 1, 4),
  ('DEMO-V-05', 5, 1, 5),
  ('DEMO-V-06', 6, 1, 6),
  ('DEMO-V-07', 7, 1, NULL),
  ('DEMO-V-08', 8, 1, NULL);

INSERT INTO fuente (expediente_id,tipo,codigo,enlace_o_documento,autor,seccion,texto_fuente,origen_clave,fecha_consulta,fecha_dato) VALUES
  (1, 'oficial_cliente', 'OF-1', 'https://www.lasbambas.com/politica-de-cookies', 'Las Bambas', 'Política de cookies', 'Minera Las Bambas S.A.', 'Las Bambas', '2026-12-07', '2020-08-20'),
  (1, 'oficial_cliente', 'OF-2', 'https://www.lasbambas.com/seccion-acerca-de-las-bambas-conociendo-a-las-bambas', 'Las Bambas', 'Conociendo Las Bambas', 'Unidad Minera Las Bambas', 'Las Bambas', '2026-12-07', NULL),
  (1, 'oficial_cliente', 'OF-3', 'https://www.lasbambas.com/index.php/menu-principal-2-about-las-bambas-las-bambas-overview', 'Las Bambas', 'Las Bambas Overview', 'The Las Bambas site', 'Las Bambas', '2026-12-07', NULL),
  (1, 'atestacion_usuario', 'DEMO-F-01', 'DEMO-DOC-01', 'Equipo simulado', 'Cuaderno de funciones', 'DEMO-C-01 · Coordina el registro de categorías.
DEMO-C-02 · Revisa el plan de mantenimiento.
DEMO-C-03 · Define criterios de compra.
DEMO-C-04 · Revisa cláusulas técnicas.
DEMO-C-05 · Programa inspecciones de planta.
DEMO-C-06 · Clasifica materiales recibidos.
DEMO-C-07 · Evalúa fichas de materiales.
DEMO-C-08 · Revisa el alcance de planta.
DEMO-C-09 · Coordina la revisión contractual.
DEMO-P-07 · Participante Granito.
DEMO-P-08 · Participante Horizonte.
DEMO-C-01 · Procurement Superintendent.
DEMO-C-02 · Maintenance Planner.
DEMO-C-03 · Gerencia de compras.
DEMO-C-04 · Analista de contratos.
DEMO-C-05 · Jefatura de mantenimiento.
DEMO-C-06 · Responsable de almacén.
DEMO-C-01 · Coordina la revisión de categorías.', 'DEMO-ORIGEN-01', '2026-12-07', '2026-11-18'),
  (1, 'tercero', 'DEMO-F-02', 'DEMO-DOC-02', 'Equipo simulado', 'Directorio de práctica', 'DEMO-C-10 · Compara especificaciones de compra.
DEMO-P-01 · Participante Ámbar.
DEMO-P-02 · Participante Basalto.
DEMO-P-03 · Participante Cuarzo.
DEMO-P-04 · Participante Duna.
DEMO-P-05 · Participante Estela.
DEMO-P-06 · Participante Faro.', 'DEMO-ORIGEN-02', '2026-12-07', NULL),
  (1, 'declaracion_profesional', 'DEMO-F-03', 'DEMO-DOC-03', 'Equipo simulado', 'Acta de corrección', 'DEMO-C-06 · Verifica materiales recibidos.', 'DEMO-ORIGEN-03', '2026-12-07', '2026-12-01');

INSERT INTO afirmacion (codigo,expediente_id,sujeto_tipo,sujeto_id,atributo,valor,fuente_id,fragmento_literal,estado_evidencia,vigencia) VALUES
  ('OF-A-1', 1, 'organizacion', 1, 'razon_social', 'Minera Las Bambas S.A.', 1, 'Minera Las Bambas S.A.', 'confirmado_cliente', 'vigencia_pendiente'),
  ('OF-A-2', 1, 'organizacion', 1, 'alias_es', 'Unidad Minera Las Bambas', 2, 'Unidad Minera Las Bambas', 'confirmado_cliente', 'vigencia_pendiente'),
  ('OF-A-3', 1, 'organizacion', 1, 'alias_en', 'Las Bambas site', 3, 'The Las Bambas site', 'confirmado_cliente', 'vigencia_pendiente'),
  ('DEMO-A-01', 1, 'cargo', 1, 'función', 'Coordina el registro de categorías', 4, 'Coordina el registro de categorías', 'sugerido_preverix', 'vigencia_pendiente'),
  ('DEMO-A-02', 1, 'cargo', 2, 'función', 'Revisa el plan de mantenimiento', 4, 'Revisa el plan de mantenimiento', 'sugerido_preverix', 'vigencia_pendiente'),
  ('DEMO-A-03', 1, 'cargo', 3, 'función', 'Define criterios de compra', 4, 'Define criterios de compra', 'corroborado_independiente', 'vigencia_pendiente'),
  ('DEMO-A-04', 1, 'cargo', 4, 'función', 'Revisa cláusulas técnicas', 4, 'Revisa cláusulas técnicas', 'reportado_tercero', 'vigencia_pendiente'),
  ('DEMO-A-05', 1, 'cargo', 5, 'función', 'Programa inspecciones de planta', 4, 'Programa inspecciones de planta', 'sugerido_preverix', 'vigencia_pendiente'),
  ('DEMO-A-06', 1, 'cargo', 6, 'función', 'Clasifica materiales recibidos', 4, 'Clasifica materiales recibidos', 'pendiente_conflicto', 'vigencia_pendiente'),
  ('DEMO-A-07', 1, 'cargo', 7, 'función', 'Evalúa fichas de materiales', 4, 'Evalúa fichas de materiales', 'validado_usuario', 'vigencia_pendiente'),
  ('DEMO-A-08', 1, 'cargo', 8, 'función', 'Revisa el alcance de planta', 4, 'Revisa el alcance de planta', 'confirmado_cliente', 'vigencia_pendiente'),
  ('DEMO-A-09', 1, 'cargo', 9, 'función', 'Coordina la revisión contractual', 4, 'Coordina la revisión contractual', 'confirmado_cliente', 'vigencia_pendiente'),
  ('DEMO-A-10', 1, 'cargo', 10, 'función', 'Compara especificaciones de compra', 5, 'Compara especificaciones de compra', 'sugerido_preverix', 'vigencia_pendiente'),
  ('DEMO-A-11', 1, 'persona', 1, 'identificación', 'Participante Ámbar', 5, 'Participante Ámbar', 'confirmado_cliente', 'vigencia_pendiente'),
  ('DEMO-A-12', 1, 'persona', 2, 'identificación', 'Participante Basalto', 5, 'Participante Basalto', 'declarado_profesional', 'vigencia_pendiente'),
  ('DEMO-A-13', 1, 'persona', 3, 'identificación', 'Participante Cuarzo', 5, 'Participante Cuarzo', 'corroborado_independiente', 'vigencia_pendiente'),
  ('DEMO-A-14', 1, 'persona', 4, 'identificación', 'Participante Duna', 5, 'Participante Duna', 'reportado_tercero', 'vigencia_pendiente'),
  ('DEMO-A-15', 1, 'persona', 5, 'identificación', 'Participante Estela', 5, 'Participante Estela', 'sugerido_preverix', 'vigencia_pendiente'),
  ('DEMO-A-16', 1, 'persona', 6, 'identificación', 'Participante Faro', 5, 'Participante Faro', 'pendiente_conflicto', 'vigencia_pendiente'),
  ('DEMO-A-17', 1, 'persona', 7, 'identificación', 'Participante Granito', 4, 'Participante Granito', 'validado_usuario', 'vigencia_pendiente'),
  ('DEMO-A-18', 1, 'persona', 8, 'identificación', 'Participante Horizonte', 4, 'Participante Horizonte', 'confirmado_cliente', 'vigencia_pendiente'),
  ('DEMO-A-19', 1, 'cargo', 1, 'título documentado', 'Procurement Superintendent', 4, 'Procurement Superintendent', 'confirmado_cliente', 'vigencia_pendiente'),
  ('DEMO-A-20', 1, 'cargo', 2, 'título documentado', 'Maintenance Planner', 4, 'Maintenance Planner', 'confirmado_cliente', 'vigencia_pendiente'),
  ('DEMO-A-21', 1, 'cargo', 3, 'título documentado', 'Gerencia de compras', 4, 'Gerencia de compras', 'confirmado_cliente', 'vigencia_pendiente'),
  ('DEMO-A-22', 1, 'cargo', 4, 'título documentado', 'Analista de contratos', 4, 'Analista de contratos', 'confirmado_cliente', 'vigencia_pendiente'),
  ('DEMO-A-23', 1, 'cargo', 5, 'título documentado', 'Jefatura de mantenimiento', 4, 'Jefatura de mantenimiento', 'confirmado_cliente', 'vigencia_pendiente'),
  ('DEMO-A-24', 1, 'cargo', 6, 'título documentado', 'Responsable de almacén', 4, 'Responsable de almacén', 'confirmado_cliente', 'vigencia_pendiente');

UPDATE afirmacion SET es_historico=1,vigencia='historico' WHERE id=9;
INSERT INTO afirmacion (codigo,expediente_id,sujeto_tipo,sujeto_id,atributo,valor,fuente_id,fragmento_literal,estado_evidencia,vigencia,version,reemplaza_id) VALUES
  ('DEMO-A-25', 1, 'cargo', 6, 'función', 'Verifica materiales recibidos', 6, 'Verifica materiales recibidos', 'validado_usuario', 'vigencia_pendiente', 2, 9);

INSERT INTO celda_matriz (codigo,expediente_id,familia_funcional,nivel,aplica,prioridad,estado_investigacion,es_critica,consulta_es,consulta_en) VALUES
  ('DEMO-M-01', 1, 'compras_bienes', 'gerencia', 1, 'media', 'sin_iniciar', 0, NULL, NULL),
  ('DEMO-M-02', 1, 'compras_bienes', 'jefatura', 1, 'alta', 'sin_iniciar', 1, '"Minera Las Bambas" jefe compras superintendente abastecimiento', '"Minera Las Bambas" head purchasing procurement superintendent'),
  ('DEMO-M-03', 1, 'compras_bienes', 'profesional', 1, 'alta', 'sin_iniciar', 1, '"Minera Las Bambas" comprador analista compras especialista', '"Minera Las Bambas" buyer purchasing analyst specialist'),
  ('DEMO-M-04', 1, 'contratos', 'gerencia', 0, 'baja', 'sin_iniciar', 0, NULL, NULL),
  ('DEMO-M-05', 1, 'contratos', 'jefatura', 1, 'media', 'sin_iniciar', 0, NULL, NULL),
  ('DEMO-M-06', 1, 'contratos', 'profesional', 1, 'baja', 'sin_iniciar', 0, NULL, NULL),
  ('DEMO-M-07', 1, 'usuario_tecnico', 'gerencia', 0, 'baja', 'sin_iniciar', 0, NULL, NULL),
  ('DEMO-M-08', 1, 'usuario_tecnico', 'jefatura', 1, 'alta', 'sin_iniciar', 1, '"Minera Las Bambas" jefe mantenimiento superintendente planta', '"Minera Las Bambas" maintenance superintendent plant head'),
  ('DEMO-M-09', 1, 'usuario_tecnico', 'profesional', 1, 'media', 'sin_iniciar', 0, NULL, NULL);

INSERT INTO accion (codigo,expediente_id,descripcion,estado) VALUES
  ('DEMO-R01-01', 1, 'Registro', 'pendiente'),
  ('DEMO-R01-02', 1, 'Categoría', 'pendiente'),
  ('DEMO-R01-03', 1, 'Interlocutor', 'pendiente'),
  ('DEMO-R01-04', 1, 'Presentación', 'pendiente'),
  ('DEMO-R01-05', 1, 'Evaluación', 'pendiente'),
  ('DEMO-R01-06', 1, 'Solicitud de cotización', 'pendiente');

COMMIT;

SELECT 'organizaciones' AS indicador, COUNT(*) AS total FROM organizacion
UNION ALL
SELECT 'alias_es_en' AS indicador, COUNT(DISTINCT idioma) AS total FROM alias_organizacion
UNION ALL
SELECT 'fuentes_oficiales' AS indicador, COUNT(*) AS total FROM fuente WHERE tipo='oficial_cliente'
UNION ALL
SELECT 'fuentes_simuladas' AS indicador, COUNT(*) AS total FROM fuente WHERE codigo LIKE 'DEMO-%'
UNION ALL
SELECT 'cargos' AS indicador, COUNT(*) AS total FROM cargo
UNION ALL
SELECT 'familias' AS indicador, COUNT(DISTINCT familia_funcional) AS total FROM cargo
UNION ALL
SELECT 'niveles' AS indicador, COUNT(DISTINCT nivel) AS total FROM cargo
UNION ALL
SELECT 'cargos_en_traducidos' AS indicador, COUNT(*) AS total FROM cargo WHERE idioma_titulo='en' AND traduccion_titulo IS NOT NULL
UNION ALL
SELECT 'sin_titular' AS indicador, COUNT(*) AS total FROM cargo c WHERE NOT EXISTS (SELECT 1 FROM vinculo v WHERE c.id=v.cargo_id)
UNION ALL
SELECT 'personas_demo' AS indicador, COUNT(*) AS total FROM persona WHERE es_simulada=1 AND identificador_publico LIKE 'DEMO-%'
UNION ALL
SELECT 'vinculos_con_cargo' AS indicador, COUNT(*) AS total FROM vinculo WHERE cargo_id IS NOT NULL
UNION ALL
SELECT 'personas_sin_cargo' AS indicador, COUNT(DISTINCT persona_id) AS total FROM vinculo WHERE cargo_id IS NULL
UNION ALL
SELECT 'afirmaciones' AS indicador, COUNT(*) AS total FROM afirmacion
UNION ALL
SELECT 'estados' AS indicador, COUNT(DISTINCT estado_evidencia) AS total FROM afirmacion
UNION ALL
SELECT 'vigencias' AS indicador, COUNT(DISTINCT vigencia) AS total FROM afirmacion
UNION ALL
SELECT 'datos_oficiales' AS indicador, COUNT(*) AS total FROM afirmacion WHERE sujeto_tipo='organizacion'
UNION ALL
SELECT 'segundas_versiones' AS indicador, COUNT(*) AS total FROM afirmacion WHERE version=2
UNION ALL
SELECT 'celdas' AS indicador, COUNT(*) AS total FROM celda_matriz
UNION ALL
SELECT 'expedientes' AS indicador, COUNT(*) AS total FROM expediente
UNION ALL
SELECT 'hitos_pendientes' AS indicador, COUNT(*) AS total FROM accion WHERE estado='pendiente';

