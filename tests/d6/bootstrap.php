<?php
declare(strict_types=1);
global $estados;
require __DIR__.'/../../app/base.php';
require __DIR__.'/../../app/ia/verificador.php';
require __DIR__.'/../../app/dia5/auditor.php';
require __DIR__.'/../../app/dia5/plan.php';

function baseDeEnsayo(): PDO {
    global $pdo;
    $pdo = new PDO('sqlite::memory:', null, null, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    $pdo->exec("CREATE TABLE fuente(id INTEGER, tipo TEXT);
        CREATE TABLE cargo(id INTEGER, codigo TEXT, organizacion_id INTEGER, familia_funcional TEXT, nivel TEXT);
        CREATE TABLE expediente(id INTEGER, organizacion_id INTEGER);
        CREATE TABLE celda_matriz(id INTEGER, codigo TEXT, expediente_id INTEGER, familia_funcional TEXT, nivel TEXT, aplica INTEGER, consulta_es TEXT, consulta_en TEXT);
        CREATE TABLE afirmacion(id INTEGER PRIMARY KEY, codigo TEXT UNIQUE, expediente_id INTEGER, sujeto_tipo TEXT, sujeto_id INTEGER, atributo TEXT, valor TEXT, fuente_id INTEGER, fragmento_literal TEXT, estado_evidencia TEXT, vigencia TEXT);
        CREATE VIEW v_afirmacion_actual AS SELECT * FROM afirmacion;
        CREATE TABLE rechazo_afirmacion(fuente_id INTEGER, motivo TEXT, contenido_propuesto TEXT)");
    return $pdo;
}
