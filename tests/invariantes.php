<?php
// Ensayos negativos. Cada intento termina en ROLLBACK, incluso cuando falla la aserción.
declare(strict_types=1);
if(PHP_SAPI!=='cli') exit(1);
$c=require __DIR__.'/../app/config.php';
$bd=new PDO($c['dsn'],$c['usuario'],$c['clave'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);
$bd->exec("SET SESSION sql_mode='STRICT_ALL_TABLES,NO_ENGINE_SUBSTITUTION'");
$alta="INSERT INTO afirmacion(codigo,expediente_id,sujeto_tipo,sujeto_id,atributo,valor,fuente_id,fragmento_literal,estado_evidencia,vigencia)
 VALUES ('DEMO-CONTROL',1,'cargo',1,'función','Ensayo',?,?,?,'vigencia_pendiente')";
$casos=[
 ['INV-1 · fuente ausente',$alta,[null,'Ensayo','confirmado_cliente'],1048],
 ['INV-1 · fuente inexistente',$alta,[999999,'Ensayo','confirmado_cliente'],1452],
 ['INV-2 · idioma obligatorio','UPDATE cargo SET idioma_titulo=NULL WHERE id=1',[],1048],
 ['INV-3 · cargo desconocido por el catálogo','UPDATE vinculo SET cargo_id=999999 WHERE id=1',[],1452],
 ['INV-4 · consulta obligatoria','UPDATE fuente SET fecha_consulta=NULL WHERE id=4',[],1048],
 ['INV-5 · estado ajeno al catálogo',$alta,[4,'Coordina el registro de categorías','inventado'],1265],
 ['INV-5 · vigencia ajena al catálogo',str_replace("'vigencia_pendiente')","'inválida')",$alta),[4,'Coordina el registro de categorías','confirmado_cliente'],1265],
 ['INV-6 · valor protegido',"UPDATE afirmacion SET valor='Otro' WHERE id=4",[],1644],
 ['INV-6 · historial protegido','DELETE FROM afirmacion WHERE id=9',[],1644],
 ['INV-8 · código sin prefijo',"INSERT INTO persona(identificador_publico,nombre) VALUES ('P-0','Participante ficticio')",[],4025],
 ['INV-8 · atribución simulada a fuente oficial',$alta,[1,'Minera Las Bambas S.A.','confirmado_cliente'],1644],
];
echo 'Motor: '.$bd->getAttribute(PDO::ATTR_SERVER_VERSION).PHP_EOL;
foreach($casos as [$nombre,$sql,$params,$esperado]){
 $bd->beginTransaction();
 try{
  $bd->prepare($sql)->execute($params);
  throw new RuntimeException('El motor aceptó: '.$nombre);
 }catch(PDOException $e){
  $codigo=(int)$e->errorInfo[1];
  if($codigo!==$esperado) throw $e;
  echo $nombre.' · rechazo '.$codigo.PHP_EOL;
 }finally{$bd->rollBack();}
}

