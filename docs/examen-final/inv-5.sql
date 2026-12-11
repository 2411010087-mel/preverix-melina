-- EXF-0087. Seleccione la base DEMO en phpMyAdmin.
SET SESSION sql_mode='STRICT_ALL_TABLES,NO_ENGINE_SUBSTITUTION';
START TRANSACTION;
INSERT INTO afirmacion
  (codigo,expediente_id,sujeto_tipo,sujeto_id,atributo,valor,fuente_id,fragmento_literal,estado_evidencia,vigencia)
SELECT 'DEMO-EXF-0087-INV5',expediente_id,sujeto_tipo,sujeto_id,atributo,valor,fuente_id,fragmento_literal,
       'estado_fuera_catalogo','vigencia_pendiente'
FROM afirmacion WHERE codigo='DEMO-A-01';
ROLLBACK;
