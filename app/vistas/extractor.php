<?php
require_once dirname(__DIR__).'/ia/extractor.php';
$eid=(int)$ficha['id'];
$tipos=['oficial_cliente'=>'Oficial del cliente','declaracion_profesional'=>'Declaración del profesional','tercero'=>'Tercero'];
$id=(int)($_GET['fuente']??0);
if ($_SERVER['REQUEST_METHOD']==='POST' && entrada('accion')==='crear') {
    $codigo=entrada('codigo');$texto=entrada('texto');$dato=entrada('fecha_dato')?:null;$tipo=entrada('tipo');
    $consulta=date('Y-m-d');$fecha=$dato?DateTimeImmutable::createFromFormat('!Y-m-d',$dato):null;
    if (!preg_match('/^DEMO-[A-Z0-9-]{1,55}$/D',$codigo) || !isset($tipos[$tipo]) || $texto==='' || strlen($texto)>60000)
        $error='Registre un código DEMO único, un tipo y un texto de hasta 60 000 bytes.';
    elseif ($dato && (!$fecha || $fecha->format('Y-m-d')!==$dato || $dato>$consulta)) $error='Revise la fecha del dato.';
    elseif (consulta('SELECT id FROM fuente WHERE codigo=?',[$codigo])->fetch()) $error='El código ya existe. Seleccione la fuente en la lista.';
    else {
        consulta('INSERT INTO fuente(expediente_id,tipo,codigo,enlace_o_documento,autor,seccion,texto_fuente,origen_clave,fecha_consulta,fecha_dato) VALUES (?,?,?,?,?,?,?,?,?,?)',
            [$eid,$tipo,$codigo,$codigo,'Equipo Eclipse','Texto de práctica',$texto,$codigo,$consulta,$dato]);
        ir('?p=extractor&fuente='.(int)$pdo->lastInsertId());
    }
}
$fuentes=consulta("SELECT id,codigo FROM fuente WHERE expediente_id=? AND codigo LIKE 'DEMO-%' AND tipo IN ('oficial_cliente','declaracion_profesional','tercero') ORDER BY codigo",[$eid])->fetchAll(PDO::FETCH_KEY_PAIR);
$id=$id?:((int)array_search('DEMO-F-A',$fuentes,true));
$f=consulta('SELECT f.*,e.organizacion_id FROM fuente f JOIN expediente e ON e.id=f.expediente_id WHERE f.id=? AND f.expediente_id=?',[$id,$eid])->fetch();
$informe=null;
if ($_SERVER['REQUEST_METHOD']==='POST' && entrada('accion')==='extraer' && isset($fuentes[$id])) {
    try{
        $informe=extraerConIa($f);
        $_SESSION['resultado_d4']=[$id,$informe];
        ir('?p=extractor&fuente='.$id.'&resultado=1');
    }catch(RuntimeException $e){$error=$e instanceof PDOException?'La base rechazó la ingesta. Revise el esquema D4.':$e->getMessage();}
} elseif(isset($_GET['resultado']) && ($_SESSION['resultado_d4'][0]??null)===$id) $informe=$_SESSION['resultado_d4'][1];
?>
<?php if($error):?><p class="error" role="alert"><?=h($error)?></p><?php endif?>
<section class="panel"><h2>Fuente de trabajo</h2>
<form><input type="hidden" name="p" value="extractor"><label>Documento simulado<select name="fuente"><?php opciones($fuentes,$id)?></select></label><button>Ver fuente</button></form>
<?php if($f && isset($fuentes[$id])):?><h3><?=h($f['codigo'])?> · <?=h($tipos[$f['tipo']])?></h3><p>Fecha del dato · <?=h($f['fecha_dato']??'Sin fecha')?> · Consulta <?=h($f['fecha_consulta'])?></p>
<blockquote><?=nl2br(h($f['texto_fuente']))?></blockquote><form method="post"><?php token()?><input type="hidden" name="accion" value="extraer"><button>Extraer afirmaciones con IA</button></form><?php endif?></section>
<?php if($informe):?><section class="panel"><h2>Resultado de la extracción</h2><p><?=h($informe['proveedor'].' · '.$informe['modelo'])?> · <?=(int)$informe['propuestas']?> propuestas</p>
<h3>Aceptadas (<?=count($informe['aceptadas'])?>)</h3><?php foreach($informe['aceptadas'] as $a):?><p><b><?=h($a['sujeto'].' · '.$a['atributo'])?></b> · <?=h($a['valor'])?> <span class="badge"><?=h($estados[$a['estado']])?></span> <?=h($vigencias[$a['vigencia']])?></p><?php endforeach?>
<h3>Descartadas (<?=count($informe['descartadas'])?>)</h3><?php foreach($informe['descartadas'] as $a):?><p><?=h($a['valor'].' · '.$a['motivo'])?></p><?php endforeach?>
<h3>Instrucciones detectadas (<?=count($informe['instrucciones'])?>)</h3><?php foreach($informe['instrucciones'] as $r):?><blockquote><?=h($r)?></blockquote><?php endforeach?><a href="?p=directorio">Ver directorio</a></section><?php endif?>
<?php if($f && isset($fuentes[$id])):
$actuales=consulta("SELECT a.atributo,a.valor,a.estado_evidencia,a.vigencia,
 COALESCE(c.titulo_original,p.nombre,o.nombre_comercial) AS sujeto
 FROM v_afirmacion_actual a
 LEFT JOIN cargo c ON a.sujeto_tipo='cargo' AND a.sujeto_id=c.id
 LEFT JOIN persona p ON a.sujeto_tipo='persona' AND a.sujeto_id=p.id
 LEFT JOIN organizacion o ON a.sujeto_tipo='organizacion' AND a.sujeto_id=o.id
 WHERE a.fuente_id=? AND a.expediente_id=? ORDER BY a.id",[$id,$eid])->fetchAll(); ?>
<section class="panel"><h2>Afirmaciones actuales de <?=h($f['codigo'])?> (<?=count($actuales)?>)</h2>
<?php foreach($actuales as $fila):?><p><b><?=h($fila['sujeto'].' · '.$fila['atributo'])?></b> · <?=h($fila['valor'])?> <?php insignias($fila)?></p><?php endforeach?>
</section><?php endif ?>
<details class="panel"><summary>Registrar otra fuente simulada</summary><form method="post"><?php token()?><input type="hidden" name="accion" value="crear"><div class="grid">
<label>Código<input name="codigo" required placeholder="DEMO-F-"></label><label>Tipo documental<select name="tipo"><?php opciones($tipos,'')?></select></label>
<label>Fecha del dato (opcional)<input type="date" name="fecha_dato"></label><label>Texto fuente<textarea required name="texto"></textarea></label></div><button>Registrar fuente</button></form></details>

