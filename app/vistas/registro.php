<?php
if(!$ficha){echo '<p>Cree primero la ficha del expediente.</p>';return;}
$eid=$ficha['id'];
$anterior=null;
if(isset($_GET['corregir'])){
 $anterior=consulta("SELECT * FROM afirmacion WHERE id=? AND expediente_id=? AND es_historico=0 AND sujeto_tipo IN ('cargo','persona')",[(int)$_GET['corregir'],$eid])->fetch();
 if(!$anterior){http_response_code(409);echo '<p>Esta versión ya cambió. Consulte el historial.</p>';return;}
}
$sujetos=consulta("SELECT CONCAT('cargo-',id),CONCAT(codigo,' · ',titulo_original) FROM cargo UNION ALL SELECT CONCAT('persona-',id),CONCAT(identificador_publico,' · ',nombre) FROM persona")->fetchAll(PDO::FETCH_KEY_PAIR);
$fuentes=consulta("SELECT * FROM fuente WHERE expediente_id=? AND tipo<>'oficial_cliente' ORDER BY id",[$eid])->fetchAll();
$opciones=[];foreach($fuentes as $f) $opciones[$f['id']]=$f['codigo'].' · '.$f['seccion'];
$sujeto=$anterior?$anterior['sujeto_tipo'].'-'.$anterior['sujeto_id']:($_GET['sujeto']??'');
$valores=$anterior?:[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 $sujeto=$anterior?$sujeto:entrada('sujeto');
 $valores=['atributo'=>$anterior['atributo']??entrada('atributo'),'valor'=>entrada('valor'),'fragmento_literal'=>entrada('fragmento_literal'),'fuente_id'=>entrada('fuente_id'),'estado_evidencia'=>entrada('estado_evidencia')];
 if(!isset($opciones[$valores['fuente_id']])) $error='Seleccione una fuente simulada para guardar.';
 elseif(!isset($sujetos[$sujeto])||!isset($estados[$valores['estado_evidencia']])||in_array('', $valores,true)) $error='Complete el sujeto, atributo, valor, estado y fragmento.';
 else {
   $f=array_column($fuentes,null,'id')[$valores['fuente_id']];
   if(strpos($f['texto_fuente'],$valores['fragmento_literal'])===false) $error='Copie un fragmento literal de la fuente seleccionada.';
 }
 if($error){
   http_response_code(422);
   consulta('INSERT INTO rechazo_afirmacion(fuente_id,motivo,contenido_propuesto) VALUES (?,?,?)',[isset($opciones[$valores['fuente_id']])?$valores['fuente_id']:null,$error,$valores['valor']]);
 }else{
   [$tipo,$id]=explode('-',$sujeto);
   $pdo->beginTransaction();
   if($anterior){
     $cambio=consulta("UPDATE afirmacion SET es_historico=1,vigencia='historico' WHERE id=? AND es_historico=0",[$anterior['id']]);
     if($cambio->rowCount()!==1){$pdo->rollBack();http_response_code(409);echo '<p>Otra corrección se guardó primero. Vuelva al detalle.</p>';return;}
   }
   consulta("INSERT INTO afirmacion(codigo,expediente_id,sujeto_tipo,sujeto_id,atributo,valor,fragmento_literal,fuente_id,estado_evidencia,vigencia,version,reemplaza_id)
    VALUES (?,?,?,?,?,?,?,?,?,'vigencia_pendiente',?,?)",['DEMO-A-'.bin2hex(random_bytes(8)),$eid,$tipo,$id,$valores['atributo'],$valores['valor'],$valores['fragmento_literal'],$valores['fuente_id'],$valores['estado_evidencia'],1+($anterior['version']??0),$anterior['id']??null]);
   $pdo->commit();ir('?p=detalle&tipo='.$tipo.'&id='.(int)$id.'&guardado=1');
 }
}
?><form method="post" class="panel"><?php token() ?><h2><?=$anterior?'Corregir versión '.(int)$anterior['version']:'Nueva afirmación'?></h2>
<?php if($error): ?><p class="error" role="alert"><?=h($error)?></p><?php endif ?><div class="grid">
<label>Sujeto simulado<select name="sujeto" required <?=$anterior?'disabled':''?>><option value="">Seleccione</option><?php opciones($sujetos,$sujeto)?></select></label>
<label>Atributo<input name="atributo" required maxlength="255" value="<?=h($valores['atributo']??'')?>" <?=$anterior?'readonly':''?>></label>
<label>Valor<input name="valor" required maxlength="255" value="<?=h($valores['valor']??'')?>"></label>
<label>Estado de evidencia<select name="estado_evidencia" required><option value="">Seleccione</option><?php opciones($estados,$valores['estado_evidencia']??'')?></select></label>
<label>Fuente simulada<select name="fuente_id" required><option value="">Seleccione una fuente</option><?php opciones($opciones,$valores['fuente_id']??'')?></select></label>
<label>Fragmento literal<textarea name="fragmento_literal" required><?=h($valores['fragmento_literal']??'')?></textarea></label></div><button><?=$anterior?'Guardar nueva versión':'Registrar afirmación'?></button></form>
<h2>Documentos simulados</h2><?php foreach($fuentes as $f): ?><details class="panel"><summary><?=h($opciones[$f['id']])?></summary><pre><?=h($f['texto_fuente'])?></pre></details><?php endforeach ?>
