<?php
use PHPUnit\Framework\TestCase;

final class AuditorTest extends TestCase {
    protected function setUp(): void {
        $db = baseDeEnsayo();
        $db->sqliteCreateFunction('CONCAT',fn(...$args)=>implode('',$args));
        $db->sqliteCreateFunction('CONCAT_WS',fn($sep,...$args)=>implode($sep,$args));
        // Se reutilizan las consultas de producción. Solo cambia la sintaxis DDL del motor.
        $sql = file_get_contents(__DIR__.'/../database/migracion-dia5.sql');
        preg_match_all('/CREATE OR REPLACE SQL SECURITY INVOKER VIEW (v_(?:mapa|vacios)_d5 AS\s+.*?);/s',$sql,$views);
        foreach ($views[1] as $view) $db->exec('CREATE VIEW '.$view);
        $db->exec('INSERT INTO expediente VALUES(1,1)');
        for ($i=1;$i<=9;$i++) {
            consulta("INSERT INTO celda_matriz VALUES(?,?,1,?,'profesional',1,'ES','EN')",[$i,"DEMO-M-$i","familia-$i"]);
            consulta("INSERT INTO cargo VALUES(?,?,1,?,'profesional')",[$i,"DEMO-C-$i","familia-$i"]);
        }
    }
    private function evidencia(int $id,string $estado): void {
        consulta("INSERT INTO afirmacion(expediente_id,sujeto_tipo,sujeto_id,estado_evidencia,vigencia) VALUES(1,'cargo',?,?,'vigente_con_evidencia')",[$id,$estado]);
    }
    public function testCargoSinAfirmacionesQuedaSinEvidencia(): void {
        self::assertSame('Sin evidencia',auditar(1)['mapa'][0]['estado']);
    }
    public function testSugerenciaSolaConservaElVacio(): void {
        $this->evidencia(1,'sugerido_preverix');
        self::assertSame('Solo sugerida',auditar(1)['vacios'][0]['estado']);
    }
    public function testEvidenciaVigenteDelClienteCubreUnaCelda(): void {
        $this->evidencia(1,'confirmado_cliente');
        $a = auditar(1);
        self::assertSame('Con evidencia del cliente',$a['mapa'][0]['estado']);
        self::assertCount(8,$a['vacios']);
    }
    public function testTodasCubiertasProducenLaFraseExacta(): void {
        for ($i=1;$i<=9;$i++) $this->evidencia($i,'confirmado_cliente');
        $a = auditar(1);
        self::assertSame([],$a['vacios']);
        self::assertSame('Sin vacíos detectados en las fuentes registradas; esto no prueba que no existan otros cargos',$a['mensaje']);
    }
}
