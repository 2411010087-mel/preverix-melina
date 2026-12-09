<?php
$clientes=consulta('SELECT id,razon_social FROM organizacion')->fetchAll(PDO::FETCH_KEY_PAIR);
$datos=$ficha?:$plantilla;
$cliente=$ficha['organizacion_id']??'';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $cliente=entrada('cliente');
 $faltan=isset($clientes[$cliente])?[]:['Cliente'];
 foreach ($campos as $k=>$etiqueta) {
   $datos[$k]=entrada($k);
   if ($datos[$k]==='') $faltan[]=$etiqueta;
 }
 if ($faltan) {$error='Complete los campos obligatorios: '.implode(', ',$faltan);http_response_code(422);}
 else {
   $valores=array_intersect_key($datos,$campos);
   // Las columnas se toman exclusivamente del catálogo interno.
   $valores=array_replace(array_fill_keys(array_keys($campos),''),$valores);
   if ($ficha) {
     $asignaciones=implode('=?, ',array_keys($campos)).'=?';
     consulta("UPDATE expediente SET organizacion_id=?, $asignaciones WHERE id=?",array_merge([$cliente],array_values($valores),[$ficha['id']]));
   } else {
     $columnas=implode(',',array_keys($campos));
     $marcas=implode(',',array_fill(0,count($campos),'?'));
     consulta("INSERT INTO expediente (id,codigo,organizacion_id,$columnas) VALUES (1,'DEMO-EXP-01',?,$marcas)",array_merge([$cliente],array_values($valores)));
   }
   ir('?p=ficha&guardado=1');
 }
}
?>
<form method="post" class="panel"><?php token() ?><div class="linea"><h2><?=$ficha?'Ficha del caso':'Crear expediente'?></h2><span class="badge sim">Simulado</span></div>
<?php if($error): ?><p class="error" role="alert"><?=h($error)?></p><?php endif ?>
<div class="grid"><label>Cliente<select name="cliente" required><option value="">Seleccione</option><?php opciones($clientes,$cliente)?></select></label>
<?php foreach($campos as $k=>$etiqueta): ?><label><?=h($etiqueta)?><input name="<?=h($k)?>" value="<?=h($datos[$k])?>" maxlength="255" required></label><?php endforeach ?></div>
<button><?=$ficha?'Guardar cambios':'Crear expediente'?></button></form>

<?php if($ficha):
$oficiales=consulta("SELECT a.atributo,a.valor,f.seccion,f.enlace_o_documento,f.fecha_consulta FROM v_afirmacion_actual a JOIN fuente f ON f.id=a.fuente_id WHERE a.expediente_id=? AND a.sujeto_tipo='organizacion' AND f.codigo LIKE 'OF-%' ORDER BY a.id",[$ficha['id']])->fetchAll();
if($oficiales): ?><section class="panel"><h2>Identidad documentada del cliente</h2>
<?php foreach($oficiales as $o): ?><p><b><?=h(['razon_social'=>'Razón social','alias_es'=>'Denominación en español','alias_en'=>'Denominación en inglés'][$o['atributo']]??$o['atributo'])?></b> · <?=h($o['valor'])?><br><a href="<?=h($o['enlace_o_documento'])?>" target="_blank" rel="noopener noreferrer"><?=h($o['seccion'])?></a> · Consulta <?=h($o['fecha_consulta'])?></p><?php endforeach ?></section><?php endif;endif ?>
