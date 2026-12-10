<?php
$catalogos=['familia_funcional'=>$familias,'nivel'=>$niveles,'estado_evidencia'=>$estados,'vigencia'=>$vigencias];
$rotulos=['familia_funcional'=>'Familia','nivel'=>'Nivel','estado_evidencia'=>'Estado de evidencia','vigencia'=>'Vigencia'];
$filtros=[];$params=[$ficha['id']??0];
$orgD4=$d4?" UNION ALL SELECT 'organizacion',o.id,e.codigo,o.nombre_comercial,'sin_clasificar','sin_clasificar','Organización del caso simulado' FROM organizacion o JOIN expediente e ON e.organizacion_id=o.id":'';
$sql="SELECT d.*,f.codigo AS fuente_codigo, a.atributo,a.valor,a.estado_evidencia,a.vigencia FROM (
 SELECT 'cargo' AS tipo,c.id,c.codigo,c.titulo_original AS nombre,c.familia_funcional,c.nivel,
 COALESCE(GROUP_CONCAT(p.nombre ORDER BY p.id SEPARATOR ', '),'Sin titular') AS relacion
 FROM cargo c LEFT JOIN vinculo v ON v.cargo_id=c.id LEFT JOIN persona p ON p.id=v.persona_id
 GROUP BY c.id,c.codigo,c.titulo_original,c.familia_funcional,c.nivel
 UNION ALL
 SELECT DISTINCT 'persona',p.id,p.identificador_publico,p.nombre,
 COALESCE(c.familia_funcional,'sin_clasificar'),COALESCE(c.nivel,'sin_clasificar'),COALESCE(c.titulo_original,'Sin cargo conocido')
 FROM persona p LEFT JOIN vinculo v ON p.id=v.persona_id LEFT JOIN cargo c ON c.id=v.cargo_id
 $orgD4 ) d LEFT JOIN v_afirmacion_actual a ON a.sujeto_tipo=d.tipo AND a.sujeto_id=d.id AND a.expediente_id=? LEFT JOIN fuente f ON f.id=a.fuente_id WHERE (d.tipo<>'organizacion' OR a.codigo LIKE 'DEMO-%')";
foreach($catalogos as $k=>$cat){
 $v=$_GET[$k]??'';
 if($v!=='' && (!is_string($v) || !isset($cat[$v]))){
   http_response_code(422);
   echo '<p role="alert">Seleccione un filtro del catálogo.</p><a href="?p=directorio">Limpiar filtros</a>';
   return;
 }
 if(is_string($v) && isset($cat[$v])){
   $filtros[$k]=$v;
   $sql.=' AND '.(in_array($k,['nivel','familia_funcional'],true)?'d.':'a.').$k.'=?';
   $params[]=$v;
 }
}
$filas=consulta($sql.' ORDER BY d.familia_funcional,d.nivel,d.tipo,d.id,a.atributo',$params)->fetchAll();
?>
<form class="panel filtros"><input type="hidden" name="p" value="directorio">
<?php foreach($catalogos as $k=>$cat): ?><label><?=h($rotulos[$k])?><select name="<?=$k?>"><option value="">Todos</option><?php opciones($cat,$filtros[$k]??'')?></select></label><?php endforeach ?>
<button>Filtrar</button><a href="?p=directorio">Limpiar</a></form>
<p class="recuento"><?=count($filas)?> resultados</p><div class="tarjetas">
<?php foreach($filas as $r): ?><article class="panel"><div class="linea"><small><?=h(strtoupper($r['tipo']).' · '.$r['codigo'])?></small><span class="badge sim">Simulado</span></div>
<h2><a href="?p=detalle&amp;tipo=<?=h($r['tipo'])?>&amp;id=<?=(int)$r['id']?>"><?=h($r['nombre'])?></a></h2>
<p><?=h($familias[$r['familia_funcional']].' · '.$niveles[$r['nivel']])?></p><p><strong>Vínculo</strong> · <?=h($r['relacion'])?></p>
<?php if($r['atributo']!==null): ?><hr><small><?=h($r['atributo'])?></small><p><?=h($r['valor'])?></p><?php insignias($r); if($d4): ?><p>Fuente · <?=h($r['fuente_codigo'])?></p><?php endif; else: ?><p>Sin evidencia aprobada.</p><?php endif ?></article><?php endforeach ?></div>
<?php if(!$filas): ?><p class="panel">Ningún dato coincide con estos filtros. <a href="?p=directorio">Ver todo el directorio</a></p><?php endif ?>
