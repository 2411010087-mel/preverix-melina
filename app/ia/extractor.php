<?php
declare(strict_types=1);
require_once __DIR__.'/verificador.php';
function entornoIa(): array {
    $ruta=dirname(__DIR__,2).'/.env';
    return is_file($ruta)?(parse_ini_file($ruta,false,INI_SCANNER_RAW)?:[]):[];
}
function reservarLlamada(int $expediente,string $proveedor,bool $reintento): int {
    global $pdo;
    $pdo->beginTransaction();
    try{
        consulta('SELECT id FROM expediente WHERE id=? FOR UPDATE',[$expediente]);
        if ((int)consulta('SELECT COUNT(*) FROM llamada_ia WHERE expediente_id=?',[$expediente])->fetchColumn()>=25)
            throw new RuntimeException('Presupuesto de 25 llamadas agotado. Puede continuar con el registro manual.');
        consulta("INSERT INTO llamada_ia(expediente_id,componente,es_reintento,resultado) VALUES (?,?,?,'reservada')",[$expediente,$proveedor,(int)$reintento]);
        $id=(int)$pdo->lastInsertId();$pdo->commit();return $id;
    }catch(Throwable $e){$pdo->rollBack();throw $e;}
}
function invocarModelo(array $env,string $proveedor,string $prompt,array $fuente,bool $reintento): array {
    $schema=json_decode(file_get_contents(__DIR__.'/esquema.json'),true,512,JSON_THROW_ON_ERROR);
    $entrada=json_encode(['codigo_fuente'=>$fuente['codigo'],'texto_fuente'=>$fuente['texto_fuente']],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
    $headers=['Content-Type: application/json'];
    if ($proveedor==='Gemini'){
        $modelo=$env['GEMINI_MODEL']??'gemini-2.5-flash';
        $url='https://generativelanguage.googleapis.com/v1beta/models/'.rawurlencode($modelo).':generateContent';
        $headers[]='x-goog-api-key: '.$env['GEMINI_API_KEY'];
        $payload=['systemInstruction'=>['parts'=>[['text'=>$prompt]]],'contents'=>[['role'=>'user','parts'=>[['text'=>$entrada]]]],
            'generationConfig'=>['temperature'=>0,'responseMimeType'=>'application/json','responseJsonSchema'=>$schema]];
    }else{
        $modelo=$env['GROQ_MODEL']??'openai/gpt-oss-120b';
        $url='https://api.groq.com/openai/v1/chat/completions';
        $headers[]='Authorization: Bearer '.$env['GROQ_API_KEY'];
        $payload=['model'=>$modelo,'messages'=>[['role'=>'system','content'=>$prompt],['role'=>'user','content'=>$entrada]],'temperature'=>0,
            'response_format'=>['type'=>'json_schema','json_schema'=>['name'=>'extraccion','strict'=>true,'schema'=>$schema]]];
    }
    $id=reservarLlamada((int)$fuente['expediente_id'],$proveedor,$reintento);
    $curl=curl_init($url);
    curl_setopt_array($curl,[CURLOPT_HTTPHEADER=>$headers,CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>json_encode($payload,JSON_THROW_ON_ERROR),
        CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>55,CURLOPT_CONNECTTIMEOUT=>10]);
    $raw=curl_exec($curl);$status=(int)curl_getinfo($curl,CURLINFO_HTTP_CODE);curl_close($curl);
    consulta('UPDATE llamada_ia SET resultado=? WHERE id=?',['HTTP '.$status,$id]);
    $out=json_decode(is_string($raw)?$raw:'',true);
    $texto=$proveedor==='Groq'?($out['choices'][0]['message']['content']??''):implode('',array_column(array_filter($out['candidates'][0]['content']['parts']??[],fn($p)=>empty($p['thought'])),'text'));
    return [$status,$texto,$modelo];
}
function extraerConIa(array $f,?callable $api=null,?array $env=null,?string $prompt=null): array {
    $env??=entornoIa();
    if (empty($env['GEMINI_API_KEY'])) throw new RuntimeException('Configure GEMINI_API_KEY en el archivo .env local.');
    $prompt??=file_get_contents(dirname(__DIR__,2).'/prompts/extractor_v2.md');
    if (!$prompt || str_contains($prompt,'[PENDIENTE')) throw new RuntimeException('Complete las reglas del equipo en prompts/extractor_v2.md.');
    $api??='invocarModelo';$proveedor='Gemini';
    for ($i=0;$i<2;$i++) {
        [$http,$texto,$modelo]=$api($env,$proveedor,$prompt,$f,(bool)$i);
        if ($http===429 && $proveedor==='Gemini' && !empty($env['GROQ_API_KEY'])) {
            $proveedor='Groq';
            [$http,$texto,$modelo]=$api($env,$proveedor,$prompt,$f,(bool)$i);
        }
        if ($http!==200) throw new RuntimeException("$proveedor devolvió HTTP $http. Revise clave, modelo, conexión o cuota; el registro manual sigue disponible.");
        $respuesta=leerRespuesta($texto);
        if ($respuesta) return procesarPropuestas($f,$respuesta)+['proveedor'=>$proveedor,'modelo'=>$modelo];
        descartar((int)$f['id'],'VR-1 · Respuesta completa fuera de esquema',mb_strcut($texto,0,60000,'UTF-8'));
    }
    throw new RuntimeException('VR-1 · Dos respuestas fuera de esquema. Se registraron los descartes.');
}

