<?php
declare(strict_types=1);
const CIERRE_D5='Sin vacíos detectados en las fuentes registradas; esto no prueba que no existan otros cargos';
function auditar(int $expediente): array {
    $mapa=consulta('SELECT * FROM v_mapa_d5 WHERE expediente_id=? ORDER BY id',[$expediente])->fetchAll();
    if (count($mapa)!==9) throw new RuntimeException('Se requieren las nueve celdas de la matriz.');
    $vacios=consulta('SELECT codigo,estado,motivo,tarea FROM v_vacios_d5 WHERE expediente_id=? ORDER BY id',[$expediente])->fetchAll();
    return ['mapa'=>$mapa,'vacios'=>$vacios,'mensaje'=>$vacios?count($vacios).' celdas requieren investigación.':CIERRE_D5];
}
function mostrarMapa(array $auditoria): void {
    global $familias,$niveles;
    $colores=['No aplica'=>'#e5e7eb','Sin evidencia'=>'#fbd4cc','Solo sugerida'=>'#ffedbe','Evidencia parcial'=>'#cee4f7','Con evidencia del cliente'=>'#c7ebd8'];
    echo '<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.5rem">';
    foreach($auditoria['mapa'] as $c){
        echo '<a style="color:#102f34;padding:.7rem;overflow-wrap:anywhere;background:'.$colores[$c['estado']].'" href="?p=mapa&amp;celda='.(int)$c['id'].'#cargos"><strong>'.h($familias[$c['familia_funcional']].' · '.$niveles[$c['nivel']]).'</strong><br>'.h($c['estado']).'<br>'.(int)$c['cargos'].' cargos · '.(int)$c['afirmaciones'].' afirmaciones</a>';
    }
    echo '</div><p>'.h($auditoria['mensaje']).'</p>';
    foreach($auditoria['vacios'] as $v) echo '<p><strong>'.h($v['codigo']).'</strong> · '.h($v['motivo']).' '.h($v['tarea']).'</p>';
}
