<?php
declare(strict_types=1);
$estados = [
 'confirmado_cliente'=>'Confirmado por el cliente', 'declarado_profesional'=>'Declarado por el profesional',
 'corroborado_independiente'=>'Corroborado por fuentes independientes','reportado_tercero'=>'Reportado por tercero',
 'sugerido_preverix'=>'Sugerido por PREVERIX','pendiente_conflicto'=>'Pendiente o en conflicto','validado_usuario'=>'Validado por el usuario'
];
$vigencias=['vigente_con_evidencia'=>'Vigente con evidencia','vigencia_pendiente'=>'Vigencia pendiente','historico'=>'Histórico'];
$familias=['compras_bienes'=>'Compras de bienes','contratos'=>'Contratos','usuario_tecnico'=>'Usuario técnico','sin_clasificar'=>'Sin clasificar'];
$niveles=['gerencia'=>'Gerencia','jefatura'=>'Jefatura / superintendencia','profesional'=>'Profesional','sin_clasificar'=>'Sin clasificar'];
$campos=[
 'pais'=>'País',
 'sector'=>'Sector',
 'oferta'=>'Oferta',
 'relacion_actual'=>'Relación actual',
 'area_interes'=>'Área de interés',
 'ruta'=>'Ruta',
 'hito_exito'=>'Objetivo e hito de éxito',
 'idiomas'=>'Idiomas de búsqueda',
 'profundidad'=>'Profundidad',
 'justificacion_profundidad'=>'Justificación de la profundidad',
 'modo'=>'Modo',
 'justificacion_modo'=>'Justificación del modo',
 'formato_reporte'=>'Formato de reporte',
 'justificacion_formato'=>'Justificación del formato'
];
$plantilla=[
 'pais'=>'Perú',
 'sector'=>'Minería',
 'oferta'=>'FRP / PRFV: rejillas, plataformas y tuberías',
 'relacion_actual'=>'Nunca le ha vendido',
 'area_interes'=>'Logística, compras, abastecimiento, contratos, materiales y almacenes',
 'ruta'=>'R00 → R01',
 'hito_exito'=>'Identificar un cargo o canal pertinente y recibir la primera RFQ por vía oficial',
 'idiomas'=>'Español e inglés',
 'profundidad'=>'Estándar',
 'justificacion_profundidad'=>'Un cliente y seis días de investigación',
 'modo'=>'Desde cero',
 'justificacion_modo'=>'Cada dato se registra con su primera fuente',
 'formato_reporte'=>'HTML imprimible + JSON',
 'justificacion_formato'=>'El HTML permite imprimir la ficha y el JSON conserva los datos estructurados'
];
function h($s): string {return htmlspecialchars((string)$s, ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function consulta(string $sql,array $params=[]): PDOStatement {
 global $pdo;
 $q=$pdo->prepare($sql);
 $q->execute($params);
 return $q;
}
function opciones(array $lista,$valor): void {
 foreach ($lista as $k=>$nombre) {
   echo '<option value="'.h($k).'"'.((string)$k===(string)$valor?' selected':'').'>'.h($nombre).'</option>';
 }
}
function insignias(array $a): void {
 global $estados,$vigencias;
 $e=$a['estado_evidencia'];
 echo '<span class="badge '.($e==='sugerido_preverix'?'propuesta':'hecho').'">'.h($estados[$e]).'</span> <span class="badge fecha">'.h($vigencias[$a['vigencia']]).'</span>';
}
function token(): void {echo '<input type="hidden" name="token" value="'.h($_SESSION['token']).'">';}
function ir(string $url): void {header('Location: '.$url,true,303);exit;}
function entrada($key): string {return is_string($_POST[$key]??null)?trim($_POST[$key]):'';}

