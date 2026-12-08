-- Ejecutar en la base del caso después de importar la semilla. Debe fallar por fuente_id.
SET SESSION sql_mode='STRICT_ALL_TABLES,NO_ENGINE_SUBSTITUTION';
INSERT INTO afirmacion
  (codigo,expediente_id,sujeto_tipo,sujeto_id,atributo,valor,fuente_id,fragmento_literal,estado_evidencia,vigencia)
VALUES ('DEMO-PRUEBA-V1',1,'cargo',1,'función','Ensayo',NULL,'Ensayo','confirmado_cliente','vigencia_pendiente');
