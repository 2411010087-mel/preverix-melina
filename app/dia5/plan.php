<?php
declare(strict_types=1);
const AVISO_R01='El plan no garantiza una solicitud de cotización.';
function validarPlan(array $plan,int $eid): void {
    global $estados;
    $pasos=$plan['plan_r01']??null;
    if(!is_array($pasos)||!array_is_list($pasos)||count($pasos)<5||count($pasos)>8||($plan['advertencia']??null)!==AVISO_R01)
        throw new DomainException('Se requieren entre cinco y ocho pasos y la advertencia textual.');
    $vacios=$plan['vacios_que_limitan_el_plan']??null;
    if(!is_array($vacios)||!array_is_list($vacios)||array_filter($vacios,fn($v)=>!is_string($v)||trim($v)===''))
        throw new DomainException('Revise la lista de vacíos.');
    $texto='';
    foreach($pasos as $i=>$p){
        if(!is_array($p)||($p['paso']??null)!==$i+1||!is_string($p['accion']??null)||trim($p['accion'])===''||mb_strlen($p['accion'])>255
            ||!is_string($p['cargo_o_canal']??null)||trim($p['cargo_o_canal'])===''||!in_array($p['pertinencia']??null,['alta','media','baja'],true)
            ||!is_string($p['confianza']??null)||!is_bool($p['es_verificacion']??null)||!is_bool($p['simulado']??null))
            throw new DomainException('Revise el paso '.($i+1).' y separe pertinencia de confianza.');
        $citas=$p['afirmaciones_citadas']??null;
        if(!is_array($citas)||!array_is_list($citas)||!$citas) throw new DomainException('Falta citar la evidencia del paso '.($i+1).'.');
        $simulado=false;$respaldo=false;$canalOficial=false;
        $referencias=$citas;
        foreach($citas as $codigo){
            if(!is_string($codigo)) throw new DomainException('Cita inválida.');
            $a=consulta("SELECT a.*,c.codigo cargo,f.tipo fuente_tipo FROM v_afirmacion_actual a JOIN fuente f ON f.id=a.fuente_id LEFT JOIN cargo c ON a.sujeto_tipo='cargo' AND c.id=a.sujeto_id WHERE a.codigo=? AND a.expediente_id=?",[$codigo,$eid])->fetch();
            if(!$a||$a['vigencia']==='historico') throw new DomainException('La cita no está disponible como evidencia actual.');
            $estado=$a['estado_evidencia'];
            if(!in_array($p['confianza'],[$estado,$estados[$estado]],true)) throw new DomainException('La confianza debe coincidir con la evidencia citada.');
            if(in_array($estado,['sugerido_preverix','pendiente_conflicto'],true)&&!$p['es_verificacion']) throw new DomainException('La evidencia débil requiere una tarea de verificación.');
            $simulado=$simulado||str_starts_with($codigo,'DEMO-');
            $canal=$a['atributo']==='canal' && $a['fuente_tipo']==='oficial_cliente' && $a['vigencia']==='vigente_con_evidencia' && in_array($p['cargo_o_canal'],[$a['codigo'],$a['valor']],true);
            $canalOficial=$canalOficial||$canal;
            $respaldo=$respaldo||$p['cargo_o_canal']===$a['cargo']||$canal;
            if($a['cargo']) $referencias[]=$a['cargo'];
        }
        if($i===0 && !$canalOficial) throw new DomainException('Inicie por el canal oficial vigente y cite su afirmación.');
        preg_match_all('/\b(?:DEMO|OF)-[A-Za-z0-9]+(?:-[A-Za-z0-9]+)*/u',$p['accion'],$menciones);
        foreach($menciones[0] as $codigo){
            if($codigo==='DEMO-RFQ-001' && $p['simulado'] && preg_match('/simulad|hipot[eé]tic/iu',$p['accion'])) continue;
            if(!in_array($codigo,$referencias,true)) throw new DomainException('La acción menciona un código sin respaldo entre sus citas.');
        }
        if(!$respaldo||$simulado!==$p['simulado']) throw new DomainException('Revise el cargo o canal citado y su etiqueta Simulado.');
        $texto.=' '.mb_strtolower($p['accion']);
    }
    foreach(['registr','categor','interlocutor','present','evalua','cotiza'] as $hito)
        if(!str_contains($texto,$hito)) throw new DomainException('Falta un hito R01: '.$hito);
}
function guardarPlan(array $plan,int $eid): void {
    global $pdo;
    $pdo->beginTransaction();
    try {
        consulta('SELECT id FROM expediente WHERE id=? FOR UPDATE',[$eid]);
        validarPlan($plan,$eid);
        $json=json_encode($plan,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);$huella=hash('sha256',$json);
        if(!consulta('SELECT id FROM plan_r01 WHERE expediente_id=? AND huella=?',[$eid,$huella])->fetch()){
            consulta('INSERT INTO plan_r01(expediente_id,contenido,huella) VALUES (?,?,?)',[$eid,$json,$huella]);
            $id=(int)$pdo->lastInsertId();
            foreach($plan['plan_r01'] as $p) consulta("INSERT INTO accion(codigo,expediente_id,descripcion,estado) VALUES (?,?,?,'pendiente')",['DEMO-PLAN-'.$id.'-'.$p['paso'],$eid,$p['accion']]);
        }
        $pdo->commit();
    } catch(Throwable $e){$pdo->rollBack();throw $e;}
}
function mostrarPasos(array $plan): void {
    foreach($plan['plan_r01'] as $p) echo '<p><b>'.(int)$p['paso'].'. '.h($p['accion']).'</b><br>'.h($p['cargo_o_canal']).' · Pertinencia '.h($p['pertinencia']).' · Confianza '.h($p['confianza']).' · '.h(implode(', ',$p['afirmaciones_citadas'])).($p['simulado']?' · Simulado':'').($p['es_verificacion']?' · Verificación':'').'</p>';
    echo '<p>'.h(implode(' · ',$plan['vacios_que_limitan_el_plan'])).'</p><strong>'.h(AVISO_R01).'</strong>';
}
