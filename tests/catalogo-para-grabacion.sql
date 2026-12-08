SET NAMES utf8mb4;
START TRANSACTION;
INSERT INTO organizacion (id,razon_social,nombre_comercial,dominio_oficial) VALUES
  (1, 'Minera Las Bambas S.A.', 'Las Bambas', 'lasbambas.com');

INSERT INTO alias_organizacion (organizacion_id,alias,idioma) VALUES
  (1, 'Unidad Minera Las Bambas', 'es'),
  (1, 'Las Bambas site', 'en');

COMMIT;
