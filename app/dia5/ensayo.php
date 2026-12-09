<?php
declare(strict_types=1);
function ensayarCobertura(int $eid): array {
    global $pdo;
    $pdo->beginTransaction();
    try {
        $antes=auditar($eid);$despuesPrimera=null;$cambio=null;
        $prefijo='DEMO-ENS-'.bin2hex(random_bytes(5));
        $org=(int)consulta('SELECT organizacion_id FROM expediente WHERE id=?',[$eid])->fetchColumn();
        $vacios=consulta("SELECT * FROM v_vacios_d5 WHERE expediente_id=? ORDER BY (estado='Sin evidencia') DESC,id",[$eid])->fetchAll();
        foreach($vacios as $celda){
            $cargo=consulta('SELECT id,titulo_original FROM cargo WHERE organizacion_id=? AND familia_funcional=? AND nivel=? ORDER BY id LIMIT 1',[$org,$celda['familia_funcional'],$celda['nivel']])->fetch();
            $clave=$prefijo.'-'.$celda['id'];
            if(!$cargo){
                consulta("INSERT INTO cargo(codigo,organizacion_id,titulo_original,idioma_titulo,familia_funcional,nivel) VALUES (?,?,?,'es',?,?)",[$clave,$org,'Cargo simulado de ensayo',$celda['familia_funcional'],$celda['nivel']]);
                $cargo=['id'=>$pdo->lastInsertId(),'titulo_original'=>'Cargo simulado de ensayo'];
            }
            $titulo=$cargo['titulo_original'];
            consulta("INSERT INTO fuente(expediente_id,tipo,codigo,enlace_o_documento,autor,seccion,texto_fuente,origen_clave,fecha_consulta,fecha_dato) VALUES (?,'oficial_cliente',?,?,'DEMO','Ensayo A2',?,?,CURRENT_DATE,CURRENT_DATE)",[$eid,$clave,$clave,$titulo,$clave]);
            $fuente=$pdo->lastInsertId();
            consulta("INSERT INTO afirmacion(codigo,expediente_id,sujeto_tipo,sujeto_id,atributo,valor,fuente_id,fragmento_literal,estado_evidencia,vigencia) VALUES (?,?,'cargo',?,'titulo',?,?,?,'confirmado_cliente','vigente_con_evidencia')",[$clave,$eid,$cargo['id'],$titulo,$fuente,$titulo]);
            if($despuesPrimera===null){$despuesPrimera=auditar($eid);$cambio=$celda['codigo'].' · '.$celda['estado'].' → Con evidencia del cliente';}
        }
        return ['antes'=>$antes,'cambio'=>$cambio,'primera'=>$despuesPrimera,'final'=>auditar($eid)];
    } finally {$pdo->rollBack();}
}
