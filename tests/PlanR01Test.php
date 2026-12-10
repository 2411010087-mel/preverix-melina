<?php
use PHPUnit\Framework\TestCase;

final class PlanR01Test extends TestCase {
    private array $plan;
    protected function setUp(): void {
        $db = baseDeEnsayo();
        $this->plan = json_decode(file_get_contents(__DIR__.'/../docs/propuesta-r01.json'),true,512,JSON_THROW_ON_ERROR);
        $db->exec("INSERT INTO fuente VALUES(1,'oficial_cliente');
            INSERT INTO cargo VALUES(1,'DEMO-C-01',1,'compras_bienes','jefatura');
            INSERT INTO afirmacion(codigo,expediente_id,sujeto_tipo,sujeto_id,atributo,valor,fuente_id,estado_evidencia,vigencia)
            VALUES('DEMO-IA-c57ad80ea716bb9a7a52d4a2c49831b41216b20f',1,'organizacion',1,'canal','portal de proveedores',1,'confirmado_cliente','vigente_con_evidencia'),
            ('DEMO-A-01',1,'cargo',1,'funcion','Revisar',1,'sugerido_preverix','vigente_con_evidencia')");
    }
    public function testAceptaSeisPasosRespaldadosPorElExpediente(): void {
        validarPlan($this->plan,1);
        $this->addToAssertionCount(1); // El contrato del validador es retornar sin excepción.
    }
    public function testRechazaPasoSinCita(): void {
        $this->plan['plan_r01'][2]['afirmaciones_citadas'] = [];
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Falta citar');
        validarPlan($this->plan,1);
    }
    public function testRechazaPertinenciaAltaUsadaComoConfianza(): void {
        $this->plan['plan_r01'][0]['confianza'] = 'alta';
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('La confianza debe coincidir');
        validarPlan($this->plan,1);
    }
}
