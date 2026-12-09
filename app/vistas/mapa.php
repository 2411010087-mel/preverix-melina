<?php
require_once dirname(__DIR__).'/dia5/auditor.php';
$auditoria=auditar((int)$ficha['id']);
mostrarMapa($auditoria);
if(isset($_GET['celda'])){
 echo '<section id="cargos" class="panel"><h2>Cargos de la celda</h2>';
 $cargos=consulta('SELECT c.id,c.titulo_original FROM celda_matriz m JOIN expediente e ON m.expediente_id=e.id JOIN cargo c ON c.organizacion_id=e.organizacion_id AND c.familia_funcional=m.familia_funcional AND c.nivel=m.nivel WHERE m.id=? AND e.id=? ORDER BY c.codigo',[(int)$_GET['celda'],$ficha['id']])->fetchAll();
 if(!$cargos) echo '<p>Aún no hay cargos registrados en esta celda.</p>';
 foreach($cargos as $cargo) echo '<p><a href="?p=detalle&amp;tipo=cargo&amp;id='.(int)$cargo['id'].'">'.h($cargo['titulo_original']).'</a> <span class="badge">Simulado</span></p>';
 echo '</section>';
}

?><section class="panel"><h2>Ensayo A2 · Simulado</h2><form method="post"><?php token()?><button name="ensayo" value="1">Probar la cobertura en una transacción temporal</button></form>
<?php if($_SERVER['REQUEST_METHOD']==='POST' && entrada('ensayo')==='1'){
 require_once dirname(__DIR__).'/dia5/ensayo.php';
 $ensayo=ensayarCobertura((int)$ficha['id']);
 echo '<p>'.h($ensayo['cambio']).'</p><p>Al completar las celdas aplicables:</p>';
 mostrarMapa($ensayo['final']);echo '<p>Ensayo finalizado. Los datos originales se conservaron.</p>';
}?></section>
