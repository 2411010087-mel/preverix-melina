<?php
declare(strict_types=1);
ini_set('display_errors','0');
set_exception_handler(static function(Throwable $error): void {
    http_response_code(500);
    echo 'No se pudo completar la operación. Inténtelo más tarde.';
});
session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(24));
require dirname(__DIR__).'/base.php';
$config=defined('PREVERIX_CONFIG') ? PREVERIX_CONFIG : dirname(__DIR__).'/config.php';
if (!is_file($config)) {http_response_code(503);exit('Complete app/config.php según el README.');}
$cfg=require $config;
try {
 $pdo=new PDO($cfg['dsn'],$cfg['usuario'],$cfg['clave'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
 $pdo->exec("SET SESSION sql_mode='STRICT_ALL_TABLES,NO_ENGINE_SUBSTITUTION'");
} catch (PDOException $e) {http_response_code(503);exit('Revise la conexión local a MariaDB.');}
$paginas=['ficha'=>'Ficha del expediente','directorio'=>'Directorio','detalle'=>'Detalle con evidencia','registro'=>'Registrar evidencia'];
$d4=!empty($cfg['dia4']);
if ($d4) $paginas['extractor']='Extraer afirmaciones';
$d5=$d4 && (bool)consulta("SELECT COUNT(*) FROM information_schema.views WHERE table_schema=DATABASE() AND table_name='v_mapa_d5'")->fetchColumn();
$nav5=$d5?['mapa'=>'Mapa','plan'=>'Importar plan','reporte'=>'Reporte R01']:[];
$paginas+=$nav5;
if ($d5 && isset($_GET['api'])) { require dirname(__DIR__).'/dia5/api.php'; exit; }
$p=$_GET['p']??'ficha';
if (!is_string($p)||!isset($paginas[$p])) {http_response_code(404);exit('Pantalla desconocida.');}
if ($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['token'],entrada('token'))) {http_response_code(403);exit('Actualice el formulario.');}
$ficha=consulta('SELECT * FROM expediente ORDER BY id LIMIT 1')->fetch();
$error='';
ob_start();
try { require dirname(__DIR__).'/vistas/'.$p.'.php'; }
catch (PDOException $e) {
 if ($pdo->inTransaction()) $pdo->rollBack();
 ob_clean();http_response_code(422);echo '<p role="alert">La base rechazó la operación. Revise la fuente, el fragmento y la versión seleccionada.</p><a href="?p=directorio">Volver al directorio</a>';
}
$cuerpo=ob_get_clean();
?><!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?=h($paginas[$p])?> · PREVERIX</title><link rel="stylesheet" href="estilos.css"></head><body>
<header><div class="barra"><a class="marca" href="?p=ficha">PREVERIX</a><nav aria-label="Principal"><?php foreach (['ficha'=>'Ficha','directorio'=>'Directorio','registro'=>'Registrar']+($d4?['extractor'=>'Extraer']:[])+$nav5 as $k=>$v): ?><a <?=($p===$k?'aria-current="page"':'')?> href="?p=<?=$k?>"><?=$v?></a><?php endforeach ?></nav></div></header>
<main><div class="cab"><p class="eyebrow">INTELIGENCIA COMERCIAL &nbsp;/&nbsp; LAS BAMBAS</p><h1><?=h($paginas[$p])?></h1></div>
<?php if (isset($_GET['guardado'])): ?><p class="aviso" role="status">Cambios guardados.</p><?php endif ?>
<?=$cuerpo?></main><footer>PREVERIX &nbsp; · &nbsp; Expediente académico &nbsp; / &nbsp; Perú</footer></body></html>
