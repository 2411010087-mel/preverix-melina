<?php
require_once dirname(__DIR__).'/dia5/auditor.php';
require_once dirname(__DIR__).'/dia5/plan.php';
$eid=(int)$ficha['id'];
$cliente=consulta('SELECT nombre_comercial FROM organizacion WHERE id=?',[$ficha['organizacion_id']])->fetchColumn();
?><style>@media print{header,footer,button,.cab,.aviso,.informes{display:none!important}main{margin:0!important;width:100%!important}body{background:white;font-size:9pt}p{margin:3pt}a{color:inherit}@page{size:A4 portrait;margin:10mm}html{font-size:11px}body,main{font:9pt/1.15 Arial,sans-serif!important;padding:0!important}main h2{font-size:13pt;margin:5pt 0}main p{font:9pt/1.15 Arial,sans-serif;margin:3pt 0;overflow-wrap:anywhere}main div a{font:9pt/1.15 Arial,sans-serif;padding:3pt!important}*{print-color-adjust:exact}}</style>
<button onclick="window.print()">Imprimir / Guardar como PDF</button><h2>R01 · <?=h($cliente)?></h2><p><?=h($ficha['oferta'].' · '.$ficha['ruta'].' · '.$ficha['hito_exito'])?></p>
<?php mostrarMapa(auditar($eid));?>
<h2>Plan aceptado</h2><?php $json=consulta('SELECT contenido FROM plan_r01 WHERE expediente_id=? ORDER BY id DESC LIMIT 1',[$eid])->fetchColumn();
if($json) mostrarPasos(json_decode($json,true));else echo '<p>Pendiente de aceptación.</p>';?>
<section class="informes"><h2>Informes de auditoría</h2><?php foreach(consulta('SELECT fecha,resumen FROM informe_auditoria WHERE expediente_id=? ORDER BY id DESC LIMIT 10',[$eid]) as $informe) echo '<p><strong>'.h($informe['fecha']).'</strong><br>'.nl2br(h($informe['resumen'])).'</p>';?></section>
