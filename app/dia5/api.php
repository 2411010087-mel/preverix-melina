<?php
declare(strict_types=1);
require_once __DIR__.'/auditor.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function responder(int $estado,array $datos): void {
    http_response_code($estado);
    echo json_encode($datos,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
    exit;
}
$origenLocal = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
$hostLocal = preg_match('~\A(?:localhost|127\.0\.0\.1|\[::1\])(?::[0-9]{1,5})?\z~i', $_SERVER['HTTP_HOST'] ?? '');
$reenviada = isset($_SERVER['HTTP_FORWARDED']) || isset($_SERVER['HTTP_X_FORWARDED_FOR'])
    || isset($_SERVER['HTTP_X_FORWARDED_HOST']) || isset($_SERVER['HTTP_X_FORWARDED_PROTO']);
if (!$origenLocal || !$hostLocal || $reenviada) responder(403,['error'=>'Acceso local directo requerido.']);
$eid=(int)consulta('SELECT MIN(id) FROM expediente')->fetchColumn();
if($_GET['api']==='auditoria' && $_SERVER['REQUEST_METHOD']==='GET') responder(200,auditar($eid));
if($_GET['api']!=='informe') responder(404,['error'=>'Ruta desconocida.']);
if($_SERVER['REQUEST_METHOD']!=='POST') responder(405,['error'=>'Se requiere POST.']);
if(isset($_SERVER['HTTP_ORIGIN']) || strtolower(trim(explode(';',$_SERVER['CONTENT_TYPE']??'')[0]))!=='application/json') responder(415,['error'=>'Se requiere JSON del flujo local.']);
$datos=json_decode(file_get_contents('php://input',false,null,0,16385),true);
$resumen=$datos['resumen']??null;
if(!is_string($resumen)||trim($resumen)===''||mb_strlen($resumen)>1000) responder(422,['error'=>'El resumen debe contener entre 1 y 1000 caracteres.']);
consulta('INSERT INTO informe_auditoria(expediente_id,resumen) VALUES (?,?)',[$eid,trim($resumen)]);
responder(201,['guardado'=>true,'id'=>(int)$pdo->lastInsertId()]);
