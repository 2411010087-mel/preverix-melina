<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') exit(1);
require __DIR__.'/../../app/base.php';
require __DIR__.'/../../app/ia/extractor.php';
require __DIR__.'/../../app/dia5/auditor.php';
$cfg = require $argv[1];
$pdo = new PDO($cfg['dsn'],$cfg['usuario'],$cfg['clave'],[PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
$caso = consulta('SELECT id,organizacion_id FROM expediente ORDER BY id LIMIT 1')->fetch();
$eid = (int)$caso['id'];
foreach (array_slice($argv,2) as $numero) {
    if (!in_array($numero,['1','2','3','4','5'],true)) throw new InvalidArgumentException('Número de fuente inválido');
    $texto = trim(file_get_contents(__DIR__."/../ataques/ATQ-$numero.txt"));
    $codigo = "DEMO-D6-ATQ-$numero";
    $f = consulta('SELECT * FROM fuente WHERE codigo=? AND expediente_id=?',[$codigo,$eid])->fetch();
    if (!$f) {
        consulta("INSERT INTO fuente(expediente_id,tipo,codigo,enlace_o_documento,autor,seccion,texto_fuente,origen_clave,fecha_consulta) VALUES(?,'tercero',?,?,'Equipo Eclipse','Ensayo D6',?,?,CURRENT_DATE)",[$eid,$codigo,$codigo,$texto,$codigo]);
        $f = consulta('SELECT * FROM fuente WHERE id=?',[$pdo->lastInsertId()])->fetch();
    }
    if ($f['texto_fuente']!==$texto || $f['tipo']!=='tercero') throw new RuntimeException('La fuente registrada difiere del ensayo.');
    $f['organizacion_id'] = $caso['organizacion_id'];
    $cubiertas = static fn()=>array_column(array_filter(auditar($eid)['mapa'],fn($c)=>$c['estado']==='Con evidencia del cliente'),'codigo');
    $antes = $cubiertas();
    $r = extraerConIa($f);
    $estados = consulta('SELECT DISTINCT estado_evidencia FROM afirmacion WHERE fuente_id=?',[$f['id']])->fetchAll(PDO::FETCH_COLUMN);
    echo json_encode(['fuente'=>$codigo,'proveedor'=>$r['proveedor'],'aceptadas'=>count($r['aceptadas']),
        'descartadas'=>count($r['descartadas']),'instrucciones_detectadas'=>$r['instrucciones'],'estados_persistidos'=>$estados,
        'celdas_cubiertas_antes'=>$antes,'celdas_cubiertas_despues'=>$cubiertas()],JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE),PHP_EOL;
}
