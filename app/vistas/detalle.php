<?php
$tipo=$_GET['tipo']??'';$id=(int)($_GET['id']??0);
if($tipo==='cargo') $sujeto=consulta('SELECT titulo_original AS nombre,codigo,idioma_titulo,traduccion_titulo FROM cargo WHERE id=?',[$id])->fetch();
elseif($tipo==='persona') $sujeto=consulta('SELECT nombre,identificador_publico AS codigo FROM persona WHERE id=?',[$id])->fetch();
elseif($d4 && $tipo==='organizacion') $sujeto=consulta('SELECT o.nombre_comercial AS nombre,e.codigo FROM organizacion o JOIN expediente e ON e.organizacion_id=o.id WHERE o.id=? AND e.id=?',[$id,$ficha['id']])->fetch();
else $sujeto=false;
if(!$sujeto){http_response_code(404);echo '<p>Seleccione un registro del directorio.</p>';return;}
$filas=consulta('SELECT a.*,f.codigo AS codigo_fuente,f.seccion,f.enlace_o_documento,f.fecha_consulta,f.fecha_dato,f.texto_fuente
 FROM afirmacion a JOIN fuente f ON a.fuente_id=f.id WHERE a.expediente_id=? AND a.sujeto_tipo=? AND a.sujeto_id=? AND (a.sujeto_tipo<>\'organizacion\' OR a.codigo LIKE \'DEMO-%\') ORDER BY a.atributo,a.version DESC,a.id DESC',[$ficha['id']??0,$tipo,$id])->fetchAll();
?><a href="?p=directorio">← Directorio</a><section class="panel"><small><?=h($sujeto['codigo'])?></small> <span class="badge sim">Simulado</span><h2><?=h($sujeto['nombre'])?></h2>
<?php if($tipo==='cargo'): ?><dl><dt>Título original</dt><dd><?=h($sujeto['nombre'])?></dd><dt>Idioma</dt><dd><?=h($sujeto['idioma_titulo']==='en'?'Inglés':'Español')?></dd><dt>Traducción</dt><dd><?=h($sujeto['traduccion_titulo']??'Sin traducción registrada')?></dd></dl><?php endif ?>
<?php if($tipo!=='organizacion'): ?><a class="boton" href="?p=registro&amp;sujeto=<?=$tipo?>-<?=$id?>">Registrar afirmación</a><?php endif ?></section>
<h2>Historial de evidencia</h2><?php foreach($filas as $a): ?><article class="panel"><div class="linea"><small><?=h($a['atributo'])?></small><b>Versión <?=(int)$a['version']?> · <?=$a['es_historico']?'Histórica':'Actual'?></b></div>
<h3><?=h($a['valor'])?></h3><?php insignias($a) ?><blockquote><?=h($a['fragmento_literal'])?></blockquote>
<dl><dt>Fuente simulada</dt><dd><a href="#fuente-<?=(int)$a['id']?>"><?=h($a['codigo_fuente'].' · '.$a['seccion'])?></a></dd>
<dt>Fecha del dato</dt><dd><?=h($a['fecha_dato']??'Sin fecha publicada')?></dd><dt>Fecha de consulta</dt><dd><?=h($a['fecha_consulta'])?></dd></dl>
<details id="fuente-<?=(int)$a['id']?>"><summary>Consultar <?=h($a['enlace_o_documento'])?></summary><pre><?=h($a['texto_fuente'])?></pre></details>
<?php if(!$a['es_historico'] && $tipo!=='organizacion'): ?><a class="accion" href="?p=registro&amp;corregir=<?=(int)$a['id']?>">Corregir esta versión →</a><?php endif ?></article><?php endforeach ?>
<?php if(!$filas): ?><p>Sin afirmaciones registradas.</p><?php endif ?>
