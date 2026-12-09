<?php
require_once dirname(__DIR__).'/dia5/plan.php';
$eid=(int)$ficha['id'];
$ejemplo=dirname(__DIR__,2).'/docs/propuesta-r01.json';
if($_SERVER['REQUEST_METHOD']==='GET' && isset($_GET['revisar']) && is_file($ejemplo)){
    unset($_SESSION['propuesta'][$eid]);
    try {
        $propuesta=json_decode(file_get_contents($ejemplo),true,32,JSON_THROW_ON_ERROR);
        validarPlan($propuesta,$eid);
        $_SESSION['propuesta'][$eid]=$propuesta;
    }catch(DomainException|JsonException $e){echo '<p class="error">'.h($e->getMessage()).'</p>';}
}
if($_SERVER['REQUEST_METHOD']==='POST'){
 try{
    if(entrada('accion')==='validar'){
        unset($_SESSION['propuesta'][$eid]);
        $plan=json_decode(entrada('plan'),true,32,JSON_THROW_ON_ERROR);
        if(!is_array($plan)) throw new DomainException('Se requiere un objeto JSON.');
        validarPlan($plan,$eid);$_SESSION['propuesta'][$eid]=$plan;
    }elseif(entrada('accion')==='aceptar'&&isset($_SESSION['propuesta'][$eid])){
        guardarPlan($_SESSION['propuesta'][$eid],$eid);unset($_SESSION['propuesta'][$eid]);ir('?p=reporte&guardado=1');
    }
 }catch(DomainException|JsonException $e){echo '<p class="error">'.h($e->getMessage()).'</p>';}
}
?><section class="panel"><form method="post"><?php token()?><input type="hidden" name="accion" value="validar"><label>Propuesta JSON del estratega<textarea required name="plan" rows="8"></textarea></label><button>Validar propuesta</button></form></section>
<?php if(isset($_SESSION['propuesta'][$eid])):?><section class="panel"><h2>Propuesta para revisión</h2><?php mostrarPasos($_SESSION['propuesta'][$eid]);?><form method="post"><?php token()?><input type="hidden" name="accion" value="aceptar"><button>Aceptar plan</button></form></section><?php endif?>
