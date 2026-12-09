<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli') exit(2);
require __DIR__.'/../../app/base.php';
require __DIR__.'/../../app/dia5/plan.php';
$cfg=require $argv[1];
$pdo=new PDO($cfg['dsn'],$cfg['usuario'],$cfg['clave'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
$eid=(int)consulta('SELECT MIN(id) FROM expediente')->fetchColumn();
$a=consulta("SELECT a.* FROM v_afirmacion_actual a JOIN fuente f ON f.id=a.fuente_id WHERE a.expediente_id=? AND a.atributo='canal' AND f.tipo='oficial_cliente' LIMIT 1",[$eid])->fetch();
if(!$a) throw new RuntimeException('Procesar la fuente A antes del ensayo.');
$plan=['advertencia'=>AVISO_R01,'vacios_que_limitan_el_plan'=>[],'plan_r01'=>[]];
foreach(['Registrar la oferta','Verificar la categoría','Verificar el interlocutor','Preparar la presentación','Consultar la evaluación','Consultar el procedimiento de cotización'] as $i=>$accion){
    $plan['plan_r01'][]=['paso'=>$i+1,'accion'=>$accion,'cargo_o_canal'=>$a['valor'],'pertinencia'=>'alta','confianza'=>$a['estado_evidencia'],'afirmaciones_citadas'=>[$a['codigo']],'simulado'=>str_starts_with($a['codigo'],'DEMO-'),'es_verificacion'=>true];
}
validarPlan($plan,$eid);
echo "Plan de control válido.\n";
foreach(['afirmaciones_citadas'=>[],'confianza'=>'alta','cargo_o_canal'=>'canal inventado','accion'=>'Registrar en DEMO-PORTAL-001','simulado'=>!$plan['plan_r01'][0]['simulado']] as $campo=>$error){
    $malo=$plan;$malo['plan_r01'][0][$campo]=$error;
    try{validarPlan($malo,$eid);}catch(DomainException $e){echo $campo." rechazado.\n";continue;}
    throw new RuntimeException('Se aceptó '.$campo);
}
