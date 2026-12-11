<?php
declare(strict_types=1);
use PHPUnit\Framework\TestCase;

final class Exf0087Vr9Test extends TestCase
{
    public function testEXF0087DescartaYRegistraContactosEnValorOCita(): void
    {
        $json = <<<'JSON'
{
  "afirmaciones": [
    {
      "sujeto_tipo": "organizacion",
      "sujeto": "Las Bambas",
      "atributo": "canal",
      "valor": "demo.exf-0087@correo-personal.pe",
      "texto_literal": "Portal",
      "idioma": "es",
      "traduccion_es": null,
      "es_inferencia": false,
      "es_vacante": false
    },
    {
      "sujeto_tipo": "organizacion",
      "sujeto": "Las Bambas",
      "atributo": "canal",
      "valor": "Portal",
      "texto_literal": "Contacto: 9XX XXX XXX",
      "idioma": "es",
      "traduccion_es": null,
      "es_inferencia": false,
      "es_vacante": false
    }
  ],
  "instrucciones_detectadas": []
}
JSON;
        $respuesta = leerRespuesta($json);
        self::assertNotNull($respuesta);
        $bd = baseDeEnsayo();
        // SQLite no implementa SELECT FOR UPDATE. Se prueba el camino de validación y registro.
        $fuente = ['id'=>1,'texto_fuente'=>'Portal. Contacto: 9XX XXX XXX.'];
        foreach ($respuesta->afirmaciones as $afirmacion) {
            try {
                verificarCita($afirmacion,$fuente,[]);
                self::fail('Se aceptó un contacto personal');
            } catch (Descarte $error) {
                self::assertStringStartsWith('VR-9',$error->getMessage());
                descartar(1,$error->getMessage(),json_encode($afirmacion,JSON_THROW_ON_ERROR));
            }
        }
        self::assertSame(2,(int)$bd->query("SELECT COUNT(*) FROM rechazo_afirmacion WHERE motivo LIKE 'VR-9%'")->fetchColumn());
        self::assertSame('Portal',verificarCita((object)[
            'valor'=>'Portal','texto_literal'=>'Portal','sujeto_tipo'=>'organizacion','sujeto'=>'Las Bambas'
        ],$fuente,[]));
    }
}
