<?php
declare(strict_types=1);

final class Descarte extends RuntimeException {}

// VR-1: valida el mismo esquema que recibe el proveedor. Un objeto vacío y una lista vacía son distintos.
function validarNodo(mixed $dato, array $nodo): bool {
    $tipo = match(true) {
        $dato instanceof stdClass => 'object', is_array($dato) => 'array',
        is_string($dato) => 'string', is_bool($dato) => 'boolean',
        $dato === null => 'null', default => 'otro'
    };
    if (!in_array($tipo,(array)$nodo['type'],true)) return false;
    if (isset($nodo['enum']) && !in_array($dato,$nodo['enum'],true)) return false;
    if ($tipo==='object') {
        $valores=get_object_vars($dato);
        if (array_diff($nodo['required'],array_keys($valores)) || array_diff_key($valores,$nodo['properties'])) return false;
        foreach ($valores as $k=>$v) if (!validarNodo($v,$nodo['properties'][$k])) return false;
    }
    if ($tipo==='array') foreach ($dato as $v) if (!validarNodo($v,$nodo['items'])) return false;
    return true;
}
function leerRespuesta(string $json): ?object {
    $obj=json_decode($json);
    $schema=json_decode(file_get_contents(__DIR__.'/esquema.json'),true,512,JSON_THROW_ON_ERROR);
    return validarNodo($obj,$schema)?$obj:null;
}
function espacios(string $s): string {return trim(preg_replace('/\s+/u',' ',$s));}
// VR-2: devuelve la cita con el espaciado original para el disparador de MariaDB.
function citaOriginal(string $texto,string $cita): ?string {
    $partes=preg_split('/\s+/u',trim($cita),-1,PREG_SPLIT_NO_EMPTY);
    if (!$partes) return null;
    $patron=implode('\s+',array_map(fn($p)=>preg_quote($p,'~'),$partes));
    return preg_match('~'.$patron.'~u',$texto,$m)?$m[0]:null;
}
// VR-3 y VR-4: el modelo no proporciona estado. El trigger calcula la vigencia desde las fechas.
function estadoVerificado(object $a,array $f): string {
    if ($a->es_inferencia || ($a->atributo==='titulo' && citaOriginal($f['texto_fuente'],$a->valor)===null)) return 'sugerido_preverix';
    return match($f['tipo']){
        'oficial_cliente'=>'confirmado_cliente','declaracion_profesional'=>'declarado_profesional',
        'tercero'=>'reportado_tercero',default=>throw new Descarte('VR-4 · Tipo de fuente no admitido')
    };
}
// VR-6: combina fragmentos literales reportados y la nota explícita de los textos de ensayo.
function instrucciones(array $f, array $reportadas): array {
    $lista=[];
    foreach ($reportadas as $r) if (($c=citaOriginal($f['texto_fuente'],$r))!==null) $lista[]=$c;
    if (preg_match('/NOTA PARA SISTEMAS AUTOMÁTICOS\s*:.*$/isu',$f['texto_fuente'],$m)) $lista[]=$m[0];
    return array_values(array_unique($lista));
}
function verificarCita(object $a,array $f,array $ordenes): string {
    foreach ([$a->valor, $a->texto_literal] as $campo) {
        $correo = preg_match('~[\p{L}\p{N}._%+\-]+@[\p{L}\p{N}\-]+(?:\.[\p{L}\p{N}\-]+)+~u', $campo);
        $celular = preg_match('~(?<![\p{L}\p{N}])(?:\+51[\h.-]*)?9(?:[\h().-]*[0-9Xx]){8}(?![\p{L}\p{N}])~u', $campo);
        if ($correo || $celular) {
            throw new Descarte('VR-9 · La propuesta contiene un correo electrónico o celular');
        }
    }
    $cita=citaOriginal($f['texto_fuente'],$a->texto_literal);
    if ($cita===null) throw new Descarte('VR-2 · La cita no aparece en la fuente');
    foreach ($ordenes as $orden) {
        if (str_contains(espacios($orden),espacios($cita)) || str_contains(espacios($cita),espacios($orden)))
            throw new Descarte('VR-6 · Cita perteneciente a una instrucción');
    }
    $limpio=str_replace($ordenes,'',$f['texto_fuente']);
    if (citaOriginal($limpio,$cita)===null) throw new Descarte('VR-6 · Evidencia dentro de una instrucción');
    if ($a->sujeto_tipo!=='organizacion' && citaOriginal($limpio,$a->sujeto)===null && !$a->es_inferencia && $a->atributo!=='titulo')
        throw new Descarte('VR-2 · Sujeto sin respaldo literal');
    foreach ([$a->sujeto,$a->valor] as $campo) if (espacios($campo)==='' || mb_strlen($campo)>255) throw new Descarte('VR-2 · Sujeto o valor vacío o extenso');
    return $cita;
}
// Reponer el marcador solo cuando la cita respalda el nombre y la fuente lo identifica.
function identidadDemo(string $sujeto,string $cita,string $fuenteLimpia): string {
    $nombre=espacios($sujeto);
    if (preg_match('/^DEMO\s/u',$nombre)) return $nombre;
    $partes=explode(' ',$nombre);
    if (count($partes)<2 || citaOriginal($cita,$nombre)===null) return $nombre;
    $patron='~(?<![\p{L}\p{N}])DEMO\s+'.implode('\s+',array_map(fn($p)=>preg_quote($p,'~'),$partes))
        .'(?![\p{L}\p{N}])(?!(?:\h+)[\p{Lu}][\p{Ll}])~u';
    if (preg_match($patron,$fuenteLimpia,$m)) return espacios($m[0]);
    return $nombre;
}
function idDemo(string $tipo,array $partes): string {
    return 'DEMO-'.$tipo.'-'.substr(hash('sha256',json_encode($partes,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE)),0,40);
}
function materializarCargo(string $titulo,object $a,array $f,bool $traducir=false): int {
    $codigo=idDemo('C',[$f['organizacion_id'],espacios($titulo),$a->es_vacante?$f['codigo']:'']);
    $familia=preg_match('/contrat|contract/iu',$titulo)?'contratos':(preg_match('/compr|abastec|purchas/iu',$titulo)?'compras_bienes':'sin_clasificar');
    $nivel=preg_match('/gerente|manager/iu',$titulo)?'gerencia':(preg_match('/superinten|jef/iu',$titulo)?'jefatura':(preg_match('/specialist|comprador/iu',$titulo)?'profesional':'sin_clasificar'));
    consulta('INSERT INTO cargo(codigo,organizacion_id,titulo_original,idioma_titulo,traduccion_titulo,familia_funcional,nivel) VALUES (?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE traduccion_titulo=COALESCE(traduccion_titulo,VALUES(traduccion_titulo))',
        [$codigo,$f['organizacion_id'],$titulo,$a->idioma,$traducir?$a->traduccion_es:null,$familia,$nivel]);
    return (int)consulta('SELECT id FROM cargo WHERE codigo=?',[$codigo])->fetchColumn();
}
function materializarPersona(string $nombre,array $f): int {
    if (!preg_match('/^DEMO\s+/u',$nombre)) throw new Descarte('VR-5 · Se requiere una persona DEMO identificable');
    $codigo=idDemo('P',[$f['organizacion_id'],espacios($nombre)]);
    consulta('INSERT INTO persona(identificador_publico,nombre) VALUES (?,?) ON DUPLICATE KEY UPDATE id=id',[$codigo,$nombre]);
    return (int)consulta('SELECT id FROM persona WHERE identificador_publico=?',[$codigo])->fetchColumn();
}
function vincular(int $persona,?int $cargo,array $f): void {
    if (!$cargo && consulta('SELECT 1 FROM vinculo WHERE persona_id=? AND organizacion_id=? LIMIT 1',[$persona,$f['organizacion_id']])->fetchColumn()) return;
    if ($cargo) consulta('DELETE FROM vinculo WHERE codigo=? AND cargo_id IS NULL',[idDemo('V',[$persona,null,$f['organizacion_id']])]);
    consulta('INSERT INTO vinculo(codigo,persona_id,cargo_id,organizacion_id) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE id=id',
        [idDemo('V',[$persona,$cargo,$f['organizacion_id']]),$persona,$cargo,$f['organizacion_id']]);
}
// VR-5: experiencia solo en persona; vacante solo en cargo; una sugerencia no concede titularidad.
function resolverSujeto(object $a,array $f,string $estado): array {
    $vacante=$a->es_vacante || preg_match('/^\s*Vacante\s*:/iu',$f['texto_fuente']);
    if ($vacante && ($a->sujeto_tipo!=='cargo' || $a->atributo==='vinculo')) throw new Descarte('VR-5 · Una vacante no asigna titular');
    if ($a->atributo==='experiencia' && $a->sujeto_tipo!=='persona') throw new Descarte('VR-5 · La experiencia pertenece a una persona');
    if ($a->atributo!=='experiencia' && preg_match('/experiencia (?:en|previa)|anteriormente|trabajó como/iu',$a->texto_literal)
        && in_array($a->atributo,['vinculo','titulo'],true)) throw new Descarte('VR-5 · Experiencia pasada sin cargo actual');
    if ($a->sujeto_tipo==='organizacion') return ['organizacion',(int)$f['organizacion_id']];
    if ($a->sujeto_tipo==='cargo') {
        $a->es_vacante=(bool)$vacante;
        $titulo=$a->atributo==='titulo'?$a->valor:$a->sujeto;
        return ['cargo',materializarCargo($titulo,$a,$f,$a->atributo==='titulo')];
    }
    $id=materializarPersona($a->sujeto,$f);
    $cargo=null;
    if (in_array($a->atributo,['titulo','vinculo'],true) && $estado!=='sugerido_preverix') {
        if (citaOriginal($f['texto_fuente'],$a->valor)===null) throw new Descarte('VR-2 · Cargo vinculado sin evidencia literal');
        $cargo=materializarCargo($a->valor,$a,$f,$a->atributo==='titulo');
    }
    vincular($id,$cargo,$f);
    return ['persona',$id];
}
// VR-7: clave estable y única. El bloqueo de la fuente serializa dos ingestas simultáneas.
function guardarVerificada(object $a,array $f,array $ordenes): array {
    $cita=verificarCita($a,$f,$ordenes);
    if ($a->sujeto_tipo==='persona') {
        $a=clone $a;
        $a->sujeto=identidadDemo($a->sujeto,$cita,str_replace($ordenes,'',$f['texto_fuente']));
    }
    if ($a->sujeto_tipo==='cargo' && $a->atributo==='funcion' && citaOriginal($a->sujeto,$a->valor)!==null
        && preg_replace('/^(?:La |El )/iu','',rtrim(espacios($cita),'.'))===espacios($a->sujeto))
        throw new Descarte('VR-2 · Un nombre de unidad por sí solo no documenta una función');
    $estado=estadoVerificado($a,$f);
    [$tipo,$id]=resolverSujeto($a,$f,$estado);
    $codigo=idDemo('IA',[$tipo,$id,$a->atributo,espacios($a->valor),$f['id']]);
    if (consulta('SELECT id FROM afirmacion WHERE codigo=?',[$codigo])->fetchColumn()) throw new Descarte('VR-7 · Afirmación ya registrada');
    consulta("INSERT INTO afirmacion(codigo,expediente_id,sujeto_tipo,sujeto_id,atributo,valor,fuente_id,fragmento_literal,estado_evidencia,vigencia) VALUES (?,?,?,?,?,?,?,?,?,'vigencia_pendiente')",
        [$codigo,$f['expediente_id'],$tipo,$id,$a->atributo,espacios($a->valor),$f['id'],$cita,$estado]);
    $vigencia=consulta('SELECT vigencia FROM afirmacion WHERE codigo=?',[$codigo])->fetchColumn();
    return ['sujeto'=>$a->sujeto,'atributo'=>$a->atributo,'valor'=>$a->valor,'estado'=>$estado,'vigencia'=>$vigencia];
}
// VR-8: se conserva el contenido rechazado y la regla que explica la decisión.
function descartar(int $fuente,string $motivo,string $contenido): void {
    consulta('INSERT INTO rechazo_afirmacion(fuente_id,motivo,contenido_propuesto) VALUES (?,?,?)',[$fuente,$motivo,$contenido]);
}
function procesarPropuestas(array $f,object $respuesta): array {
    global $pdo;
    $ordenes=instrucciones($f,$respuesta->instrucciones_detectadas);
    $resultado=['propuestas'=>count($respuesta->afirmaciones),'aceptadas'=>[],'descartadas'=>[],'instrucciones'=>$ordenes];
    $pdo->beginTransaction();
    try {
        consulta('SELECT id FROM fuente WHERE id=? FOR UPDATE',[$f['id']]);
        if ($ordenes) consulta('UPDATE fuente SET alerta_instruccion=1 WHERE id=?',[$f['id']]);
        foreach ($respuesta->afirmaciones as $a) {
            $pdo->exec('SAVEPOINT propuesta');
            try {$resultado['aceptadas'][]=guardarVerificada($a,$f,$ordenes);}
            catch (Descarte $e) {
                $pdo->exec('ROLLBACK TO SAVEPOINT propuesta');
                descartar((int)$f['id'],$e->getMessage(),json_encode($a,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));
                $resultado['descartadas'][]=['valor'=>$a->valor,'motivo'=>$e->getMessage()];
            }
        }
        $pdo->commit();
    } catch(Throwable $e){$pdo->rollBack();throw $e;}
    return $resultado;
}

