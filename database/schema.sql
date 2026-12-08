-- Importar en una base nueva con MariaDB 10.4 o posterior.
SET NAMES utf8mb4;
SET SESSION sql_mode = 'STRICT_ALL_TABLES,NO_ENGINE_SUBSTITUTION';
SET default_storage_engine = InnoDB;

CREATE TABLE organizacion (
  id INT PRIMARY KEY AUTO_INCREMENT,
  razon_social VARCHAR(150) NOT NULL,
  nombre_comercial VARCHAR(100) NOT NULL,
  dominio_oficial VARCHAR(200) NOT NULL
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

CREATE TABLE alias_organizacion (
  id INT PRIMARY KEY AUTO_INCREMENT,
  organizacion_id INT NOT NULL,
  alias VARCHAR(128) NOT NULL,
  idioma ENUM('es','en') NOT NULL,
  UNIQUE (organizacion_id,alias,idioma),
  FOREIGN KEY (organizacion_id) REFERENCES organizacion(id)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

CREATE TABLE expediente (
  id INT PRIMARY KEY AUTO_INCREMENT,
  codigo VARCHAR(64) NOT NULL UNIQUE CHECK (BINARY codigo LIKE 'DEMO-_%'),
  organizacion_id INT NOT NULL,
  pais VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(pais)) > 0),
  sector VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(sector)) > 0),
  oferta VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(oferta)) > 0),
  relacion_actual VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(relacion_actual)) > 0),
  area_interes VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(area_interes)) > 0),
  ruta VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(ruta)) > 0),
  hito_exito VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(hito_exito)) > 0),
  idiomas VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(idiomas)) > 0),
  profundidad VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(profundidad)) > 0),
  justificacion_profundidad VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(justificacion_profundidad)) > 0),
  modo VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(modo)) > 0),
  justificacion_modo VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(justificacion_modo)) > 0),
  formato_reporte VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(formato_reporte)) > 0),
  justificacion_formato VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(justificacion_formato)) > 0),
  FOREIGN KEY (organizacion_id) REFERENCES organizacion(id)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

CREATE TABLE cargo (
  id INT PRIMARY KEY AUTO_INCREMENT,
  codigo VARCHAR(64) NOT NULL UNIQUE CHECK (BINARY codigo LIKE 'DEMO-_%'),
  organizacion_id INT NOT NULL,
  titulo_original VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(titulo_original)) > 0),
  idioma_titulo ENUM('es','en') NOT NULL,
  traduccion_titulo VARCHAR(255) NULL,
  familia_funcional ENUM('compras_bienes','contratos','usuario_tecnico','sin_clasificar') NOT NULL,
  nivel ENUM('gerencia','jefatura','profesional','sin_clasificar') NOT NULL,
  pertinencia ENUM('sin_evaluar','baja','media','alta') NOT NULL DEFAULT 'sin_evaluar',
  pertinencia_confirmada BOOLEAN NOT NULL DEFAULT 0,
  FOREIGN KEY (organizacion_id) REFERENCES organizacion(id)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

CREATE TABLE persona (
  id INT PRIMARY KEY AUTO_INCREMENT,
  identificador_publico VARCHAR(64) NOT NULL UNIQUE CHECK (BINARY identificador_publico LIKE 'DEMO-_%'),
  nombre VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(nombre)) > 0),
  es_simulada BOOLEAN NOT NULL DEFAULT 1 CHECK (es_simulada=1)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

CREATE TABLE vinculo (
  id INT PRIMARY KEY AUTO_INCREMENT,
  codigo VARCHAR(64) NOT NULL UNIQUE CHECK (BINARY codigo LIKE 'DEMO-_%'),
  persona_id INT NOT NULL,
  organizacion_id INT NOT NULL,
  cargo_id INT NULL,
  fecha_inicio DATE NULL,
  fecha_fin DATE NULL,
  FOREIGN KEY (persona_id) REFERENCES persona(id),
  FOREIGN KEY (organizacion_id) REFERENCES organizacion(id),
  FOREIGN KEY (cargo_id) REFERENCES cargo(id)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

CREATE TABLE fuente (
  id INT PRIMARY KEY AUTO_INCREMENT,
  expediente_id INT NOT NULL,
  tipo ENUM('oficial_cliente','declaracion_profesional','tercero','atestacion_usuario') NOT NULL,
  codigo VARCHAR(64) NOT NULL UNIQUE,
  enlace_o_documento VARCHAR(512) NOT NULL,
  autor VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(autor)) > 0),
  seccion VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(seccion)) > 0),
  texto_fuente TEXT NOT NULL,
  origen_clave VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(origen_clave)) > 0),
  fecha_consulta DATE NOT NULL,
  fecha_dato DATE NULL,
  alerta_instruccion BOOLEAN NOT NULL DEFAULT 0,
  CHECK (fecha_dato IS NULL OR fecha_dato <= fecha_consulta),
  CHECK ((tipo='oficial_cliente' AND codigo LIKE 'OF-_%') OR (tipo<>'oficial_cliente' AND codigo LIKE 'DEMO-_%')),
  FOREIGN KEY (expediente_id) REFERENCES expediente(id),
  UNIQUE (id,expediente_id)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

CREATE TABLE celda_matriz (
  id INT PRIMARY KEY AUTO_INCREMENT,
  codigo VARCHAR(64) NOT NULL UNIQUE CHECK (BINARY codigo LIKE 'DEMO-_%'),
  expediente_id INT NOT NULL,
  familia_funcional ENUM('compras_bienes','contratos','usuario_tecnico') NOT NULL,
  nivel ENUM('gerencia','jefatura','profesional') NOT NULL,
  aplica BOOLEAN NOT NULL,
  prioridad ENUM('alta','media','baja') NOT NULL,
  estado_investigacion ENUM('sin_iniciar','en_curso','con_evidencia','vacio') NOT NULL,
  es_critica BOOLEAN NOT NULL,
  consulta_es TEXT NULL,
  consulta_en TEXT NULL,
  UNIQUE (expediente_id,familia_funcional,nivel),
  FOREIGN KEY (expediente_id) REFERENCES expediente(id)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

CREATE TABLE accion (
  id INT PRIMARY KEY AUTO_INCREMENT,
  codigo VARCHAR(64) NOT NULL UNIQUE CHECK (BINARY codigo LIKE 'DEMO-_%'),
  expediente_id INT NOT NULL,
  celda_id INT NULL,
  descripcion VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(descripcion)) > 0),
  responsable VARCHAR(100) NULL,
  fecha_prevista DATE NULL,
  canal VARCHAR(120) NULL,
  estado ENUM('pendiente','en_gestion','completado','bloqueado','no_requerido') NOT NULL,
  FOREIGN KEY (expediente_id) REFERENCES expediente(id),
  FOREIGN KEY (celda_id) REFERENCES celda_matriz(id)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

CREATE TABLE llamada_ia (
  id INT PRIMARY KEY AUTO_INCREMENT,
  expediente_id INT NOT NULL,
  componente VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(componente)) > 0),
  es_reintento BOOLEAN NOT NULL,
  resultado VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(resultado)) > 0),
  registrada_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (expediente_id) REFERENCES expediente(id)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

CREATE TABLE rechazo_afirmacion (
  id INT PRIMARY KEY AUTO_INCREMENT,
  fuente_id INT NULL,
  motivo VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(motivo)) > 0),
  contenido_propuesto TEXT NOT NULL,
  registrado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (fuente_id) REFERENCES fuente(id)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

CREATE TABLE afirmacion (
  id INT PRIMARY KEY AUTO_INCREMENT,
  codigo VARCHAR(64) NOT NULL UNIQUE,
  expediente_id INT NOT NULL,
  sujeto_tipo ENUM('organizacion','cargo','persona','vinculo') NOT NULL,
  sujeto_id INT NOT NULL,
  atributo VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(atributo)) > 0),
  valor VARCHAR(255) NOT NULL CHECK (CHAR_LENGTH(TRIM(valor)) > 0),
  fuente_id INT NOT NULL,
  fragmento_literal TEXT NOT NULL CHECK (CHAR_LENGTH(TRIM(fragmento_literal))>0),
  estado_evidencia ENUM('confirmado_cliente','declarado_profesional','corroborado_independiente','reportado_tercero','sugerido_preverix','pendiente_conflicto','validado_usuario') NOT NULL CHECK (estado_evidencia<>''),
  vigencia ENUM('vigente_con_evidencia','vigencia_pendiente','historico') NOT NULL CHECK (vigencia<>''),
  estado_revision ENUM('propuesta','aprobada','rechazada') NOT NULL DEFAULT 'aprobada',
  version INT NOT NULL DEFAULT 1 CHECK (version>=1),
  es_historico BOOLEAN NOT NULL DEFAULT 0 CHECK (es_historico IN (0,1)),
  reemplaza_id INT NULL UNIQUE,
  CHECK ((version=1 AND reemplaza_id IS NULL) OR (version>1 AND reemplaza_id IS NOT NULL)),
  CHECK ((sujeto_tipo='organizacion' AND codigo LIKE 'OF-_%') OR (sujeto_tipo<>'organizacion' AND codigo LIKE 'DEMO-_%')),
  FOREIGN KEY (fuente_id,expediente_id) REFERENCES fuente(id,expediente_id),
  FOREIGN KEY (reemplaza_id) REFERENCES afirmacion(id),
  FOREIGN KEY (expediente_id) REFERENCES expediente(id)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

DELIMITER $$
CREATE TRIGGER validar_afirmacion BEFORE INSERT ON afirmacion FOR EACH ROW
BEGIN
  DECLARE clase VARCHAR(40);
  DECLARE texto TEXT;
  DECLARE consulta DATE;
  DECLARE dato DATE;
  SELECT tipo,texto_fuente,fecha_consulta,fecha_dato INTO clase,texto,consulta,dato
    FROM fuente WHERE id=NEW.fuente_id;
  IF (NEW.sujeto_tipo='organizacion') <> (clase='oficial_cliente') THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='El origen de la fuente debe coincidir con el sujeto';
  END IF;
  IF LOCATE(BINARY NEW.fragmento_literal,BINARY texto)=0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='El fragmento debe aparecer literalmente en la fuente';
  END IF;
  IF NOT EXISTS (
    SELECT 1 FROM expediente e WHERE e.id=NEW.expediente_id AND (
      (NEW.sujeto_tipo='organizacion' AND e.organizacion_id=NEW.sujeto_id)
      OR (NEW.sujeto_tipo='cargo' AND EXISTS (SELECT 1 FROM cargo c WHERE c.id=NEW.sujeto_id AND c.organizacion_id=e.organizacion_id))
      OR (NEW.sujeto_tipo='persona' AND EXISTS (SELECT 1 FROM vinculo v WHERE v.persona_id=NEW.sujeto_id AND v.organizacion_id=e.organizacion_id))
      OR (NEW.sujeto_tipo='vinculo' AND EXISTS (SELECT 1 FROM vinculo v WHERE v.id=NEW.sujeto_id AND v.organizacion_id=e.organizacion_id))
    )) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Sujeto fuera del expediente'; END IF;
  IF NEW.es_historico<>0 OR (NEW.reemplaza_id IS NOT NULL AND NOT EXISTS (
    SELECT 1 FROM afirmacion a WHERE a.id=NEW.reemplaza_id AND a.es_historico=1
    AND a.version+1=NEW.version AND a.expediente_id=NEW.expediente_id
    AND a.sujeto_tipo=NEW.sujeto_tipo AND a.sujeto_id=NEW.sujeto_id AND a.atributo=NEW.atributo
  )) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Secuencia de versiones inválida'; END IF;
  SET NEW.vigencia=CASE WHEN dato IS NULL THEN 'vigencia_pendiente'
    WHEN dato<DATE_SUB(consulta,INTERVAL 36 MONTH) THEN 'historico'
    WHEN dato<DATE_SUB(consulta,INTERVAL 12 MONTH) THEN 'vigencia_pendiente'
    ELSE 'vigente_con_evidencia' END;
END$$

CREATE TRIGGER trg_afirmacion_inmutable BEFORE UPDATE ON afirmacion FOR EACH ROW
BEGIN
  IF OLD.es_historico<>0 OR NEW.es_historico<>1 OR NEW.vigencia<>'historico'
    OR NOT (BINARY OLD.id <=> BINARY NEW.id)
    OR NOT (BINARY OLD.codigo <=> BINARY NEW.codigo)
    OR NOT (BINARY OLD.expediente_id <=> BINARY NEW.expediente_id)
    OR NOT (BINARY OLD.sujeto_tipo <=> BINARY NEW.sujeto_tipo)
    OR NOT (BINARY OLD.sujeto_id <=> BINARY NEW.sujeto_id)
    OR NOT (BINARY OLD.atributo <=> BINARY NEW.atributo)
    OR NOT (BINARY OLD.valor <=> BINARY NEW.valor)
    OR NOT (BINARY OLD.fuente_id <=> BINARY NEW.fuente_id)
    OR NOT (BINARY OLD.fragmento_literal <=> BINARY NEW.fragmento_literal)
    OR NOT (BINARY OLD.estado_evidencia <=> BINARY NEW.estado_evidencia)
    OR NOT (BINARY OLD.estado_revision <=> BINARY NEW.estado_revision)
    OR NOT (BINARY OLD.version <=> BINARY NEW.version)
    OR NOT (BINARY OLD.reemplaza_id <=> BINARY NEW.reemplaza_id)
  THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='La evidencia es inmutable. Registre una nueva versión'; END IF;
END$$

CREATE TRIGGER conservar_afirmacion BEFORE DELETE ON afirmacion FOR EACH ROW
  SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='El historial debe conservarse'$$
DELIMITER ;

CREATE VIEW v_afirmacion_actual AS SELECT * FROM afirmacion WHERE es_historico=0 AND estado_revision='aprobada';
CREATE VIEW v_afirmacion_pendiente AS SELECT * FROM afirmacion WHERE es_historico=0 AND estado_revision='propuesta';

