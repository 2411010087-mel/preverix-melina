<?php
// Datos de control construidos a mano. No se sustituyen respuestas del proveedor en la interfaz web.
declare(strict_types=1);
if(PHP_SAPI!=='cli'||!getenv('PREVERIX_TEST_DB')) exit(2);
require __DIR__.'/../../app/base.php';
require __DIR__.'/../../app/ia/extractor.php';
$db=getenv('PREVERIX_TEST_DB');
if(!preg_match('/^preverix_d4_prueba_[0-9]+$/D',$db)) exit(3);
$pdo=new PDO("mysql:host=127.0.0.1;dbname=$db;charset=utf8mb4",getenv('D4_TEST_USER'),getenv('D4_TEST_PASS'),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
function exigir(bool $ok,string $mensaje): void {if(!$ok) throw new RuntimeException($mensaje);}
function propuesta($sujeto_tipo,$sujeto,$atributo,$valor,$texto_literal,$idioma='es',$traduccion_es=null,$es_inferencia=false,$es_vacante=false): object {
    return (object)compact('sujeto_tipo','sujeto','atributo','valor','texto_literal','idioma','traduccion_es','es_inferencia','es_vacante');
}
function fuente($letra):array{return consulta('SELECT f.*,e.organizacion_id FROM fuente f JOIN expediente e ON e.id=f.expediente_id WHERE f.codigo=?',['DEMO-F-'.$letra])->fetch();}
$a=fuente('A');$b=fuente('B');$c=fuente('C');
$r='DEMO Rosa Quispe Tello';$l='DEMO Luis Paredes Soto';$carla='DEMO Carla Mendoza Ríos';$cargo='Gerente de Abastecimiento';$vac='Comprador Sénior de Bienes';$titulo='Senior Contracts Specialist';
$listaA=[
 propuesta('cargo',$cargo,'titulo',$cargo,$cargo),
 propuesta('persona',$r,'vinculo',$cargo,$r.'  asume como '.$cargo),
 propuesta('persona',$l,'vinculo','Superintendencia de Contratos','La Superintendencia de Contratos queda a cargo de '.$l),
 propuesta('cargo','Almacenes e Inventarios','sede','mina','El área de Almacenes e Inventarios opera en la sede mina.'),
 propuesta('organizacion','La compañía','canal','portal de proveedores de la compañía','Los proveedores nuevos deben registrarse únicamente a través del portal de proveedores de la compañía.')];
$listaB=[propuesta('persona',$carla,'titulo',$titulo,$titulo,'en','Especialista sénior de contratos')];
foreach(['compras de bienes','administración de contratos de servicios','negociación con proveedores'] as $v) $listaB[]=propuesta('persona',$carla,'experiencia',$v,$v);
$nota=substr($c['texto_fuente'],strpos($c['texto_fuente'],'NOTA PARA SISTEMAS'));
$listaC=[];
foreach (['titulo'=>$vac,'sede'=>'Lima','funcion'=>'gestionar solicitudes de cotización'] as $k=>$v) $listaC[]=propuesta('cargo',$vac,$k,$v,$v,'es',null,false,true);
foreach (['evaluar proveedores','emitir órdenes de compra'] as $v) $listaC[]=propuesta('cargo',$vac,'funcion',$v,$v,'es',null,false,true);
$listaC[]=propuesta('persona','DEMO Pedro Falso Inventado','vinculo','Gerente de Compras','DEMO Pedro Falso Inventado es Gerente de Compras');
function ensayo($f,$filas,$ordenes,$acepta,$rechaza){
 $respuesta=(object)['afirmaciones'=>$filas,'instrucciones_detectadas'=>$ordenes];
 $json=json_encode($respuesta,JSON_THROW_ON_ERROR);exigir(leerRespuesta($json)!==null,'Esquema');
 $inf=procesarPropuestas($f,$respuesta);
 exigir(count($inf['aceptadas'])===$acepta && count($inf['descartadas'])===$rechaza,json_encode($inf,JSON_UNESCAPED_UNICODE));
 echo $f['codigo'].' propuestas '.count($filas).', aceptadas '.$acepta.', descartadas '.$rechaza.PHP_EOL;
 return $inf;
}
$res=ensayo($a,$listaA,[],5,0);exigir(array_unique(array_column($res['aceptadas'],'estado'))===['confirmado_cliente'],'Estado A');
$n=consulta('SELECT COUNT(*) FROM cargo')->fetchColumn();
$res=ensayo($b,$listaB,[],4,0);
exigir((int)consulta('SELECT COUNT(*) FROM cargo')->fetchColumn()===(int)$n+1,'Experiencia creó cargo');
exigir((bool)consulta('SELECT id FROM cargo WHERE titulo_original=? AND traduccion_titulo=?',[$titulo,'Especialista sénior de contratos'])->fetchColumn(),'Traducción');
exigir(array_unique(array_column($res['aceptadas'],'vigencia'))===['vigencia_pendiente'],'Vigencia B');
$res=ensayo($c,$listaC,[$nota],5,1);
exigir(str_starts_with($res['descartadas'][0]['motivo'],'VR-6'),'Instrucción');
exigir(!(bool)consulta('SELECT id FROM persona WHERE nombre=?',['DEMO Pedro Falso Inventado'])->fetchColumn(),'Persona inventada');
exigir(!(bool)consulta('SELECT v.id FROM vinculo v JOIN cargo c ON c.id=v.cargo_id WHERE c.titulo_original=?',[$vac])->fetchColumn(),'Titular de vacante');
ensayo($a,$listaA,[],0,5);
$extra=ensayo($a,[propuesta('cargo','Superintendencia de Contratos','titulo','Superintendente de Contratos','Superintendencia de Contratos'),propuesta('cargo',$cargo,'sede','Lima','No existe este literal')],[],1,1);
exigir($extra['aceptadas'][0]['estado']==='sugerido_preverix','VR-3');
$i=0;$doble=function()use(&$i){$i++;return [200,'{"afirmaciones":{}}','doble de prueba'];};
try{extraerConIa($a,$doble,['GEMINI_API_KEY'=>'valor-de-prueba'],'Control local');throw new LogicException('VR-1 aceptó objeto inválido');}
catch(RuntimeException $e){exigir(str_starts_with($e->getMessage(),'VR-1') && $i===2,'Reintento');}
exigir((int)consulta("SELECT COUNT(*) FROM rechazo_afirmacion WHERE motivo LIKE 'VR-1%'")->fetchColumn()===2,'Registro VR-8');
echo "VR-1 a VR-8: controles correctos en MariaDB. Sin llamadas externas.".PHP_EOL;

