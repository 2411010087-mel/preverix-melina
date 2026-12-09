SET NAMES utf8mb4;
CREATE OR REPLACE SQL SECURITY INVOKER VIEW v_mapa_d5 AS
SELECT t.*, CASE WHEN aplica=0 THEN 'No aplica' WHEN afirmaciones=0 THEN 'Sin evidencia'
 WHEN confirmadas>0 THEN 'Con evidencia del cliente' WHEN parciales>0 THEN 'Evidencia parcial'
 ELSE 'Solo sugerida' END AS estado
FROM (
 SELECT m.id,m.codigo,m.expediente_id,m.familia_funcional,m.nivel,m.aplica,m.consulta_es,m.consulta_en,
 COUNT(DISTINCT c.id) cargos,COUNT(a.id) afirmaciones,
 COUNT(CASE WHEN a.estado_evidencia IN ('confirmado_cliente','corroborado_independiente') AND a.vigencia='vigente_con_evidencia' THEN 1 END) confirmadas,
 COUNT(CASE WHEN a.estado_evidencia NOT IN ('sugerido_preverix','pendiente_conflicto') THEN 1 END) parciales
 FROM celda_matriz m JOIN expediente e ON e.id=m.expediente_id
 LEFT JOIN cargo c ON c.organizacion_id=e.organizacion_id AND c.familia_funcional=m.familia_funcional AND c.nivel=m.nivel
 LEFT JOIN v_afirmacion_actual a ON a.sujeto_tipo='cargo' AND a.sujeto_id=c.id AND a.expediente_id=m.expediente_id AND a.vigencia<>'historico'
 GROUP BY m.id,m.codigo,m.expediente_id,m.familia_funcional,m.nivel,m.aplica,m.consulta_es,m.consulta_en
) t;

CREATE OR REPLACE SQL SECURITY INVOKER VIEW v_vacios_d5 AS
SELECT m.*,CASE estado WHEN 'Sin evidencia' THEN 'Ninguna afirmación actual respalda un cargo de esta celda.'
 WHEN 'Solo sugerida' THEN 'Solo hay sugerencias o afirmaciones en conflicto.'
 ELSE 'Falta confirmación vigente del cliente o corroboración independiente vigente.' END motivo,
 CONCAT('Verificar en las fuentes oficiales del cliente el área y el cargo de ',familia_funcional,' / ',nivel,'. ',
 CONCAT_WS(' | ',consulta_es,consulta_en)) tarea FROM v_mapa_d5 m
 WHERE estado IN ('Sin evidencia','Solo sugerida','Evidencia parcial');

CREATE TABLE IF NOT EXISTS plan_r01 (
 id INT AUTO_INCREMENT PRIMARY KEY, expediente_id INT NOT NULL, contenido LONGTEXT NOT NULL CHECK(JSON_VALID(contenido)),
 huella CHAR(64) NOT NULL, fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE(expediente_id,huella), FOREIGN KEY(expediente_id) REFERENCES expediente(id));
CREATE TABLE IF NOT EXISTS informe_auditoria (
 id INT AUTO_INCREMENT PRIMARY KEY, expediente_id INT NOT NULL, resumen VARCHAR(1000) NOT NULL,
 fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(expediente_id) REFERENCES expediente(id));
