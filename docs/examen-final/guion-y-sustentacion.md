# EXF-0087 · Guion de examen y sustentación

## Preparar la grabación

Abra VS Code con el repositorio, terminal, phpMyAdmin con preverix_d4_eclipse, la aplicación local, el chat del estratega y la [carpeta del examen](.). Mantenga fuera de pantalla la configuración privada. Grabe una sola toma con voz. En la apertura y el cierre muestre la hora del sistema con el comando:

    "EXF-0087 | $(Get-Date -Format 'yyyy-MM-dd HH:mm:ss zzz')"

### 0:00–2:00 · P1

Diga «Soy Melina. Examen EXF-0087». Muestre hora, tabla O1–O6 y la fuente DEMO-F-EXF-0087. La fuente está registrada para el ensayo previo. Muestre el registro existente y explique que el código de la fuente es único. Para un alta en vivo use una copia DEMO limpia, empezando en Extraer → Registrar fuente. Use tipo Tercero y deje sin completar Fecha del dato. En P2/P3 muestre el título en inglés y la traducción. Si se pide persistir el vínculo histórico, explique el descarte real de O2 y muéstrelo como pendiente. En phpMyAdmin → SQL pegue [inv-5.sql](inv-5.sql), ejecute y lea el mensaje visible. Diga que el catálogo está en MariaDB.

### 2:00–4:30 · P2

En Extraer seleccione DEMO-F-EXF-0087 y ejecute Extraer afirmaciones con IA. Lea los resultados observados en esa toma. Un reprocesamiento puede producir descartes por duplicado (VR-7) o propuestas distintas. Muestre los descartes en phpMyAdmin con esta consulta:

    SELECT r.id,r.motivo FROM rechazo_afirmacion r JOIN fuente f ON f.id=r.fuente_id
    WHERE f.codigo='DEMO-F-EXF-0087' ORDER BY r.id;

Abra salida_extractor.json para comparar el ensayo previo. Señale O5, O6 y las líneas de VR-9, y ejecute la prueba dedicada con el PHAR:

    php C:/xampp/htdocs/bodega/phpunit.phar -c phpunit.xml --filter Exf0087Vr9Test

### 4:30–7:00 · P3

En el chat del estratega formule la línea asignada que está en [agente.md](agente.md). Muestre la respuesta y despliegue las herramientas si hubo llamadas. Si aparecen credenciales, interrumpa la toma y gestione la exposición sin publicar el secreto. Abra Mapa, señale los dos vacíos observados y el plan revisado. En Importar plan pegue plan_r01.json y pulse Validar propuesta. Explique el paso 3 y por qué conserva la verificación. Muestre la respuesta original del ensayo de plan y el rechazo si dispone de tiempo.

### 7:00–10:00 · P4

Desde la raíz del repositorio, ejecute en orden:

    php C:/xampp/htdocs/bodega/phpunit.phar -c phpunit.xml
    rg -n --glob '*Test.php' 'invocarModelo|extraerConIa|curl_|https?://' tests/
    git --no-pager log --all -p --no-ext-diff --no-textconv -S AIza --format='EXF-COMMIT %h' | Select-String '^EXF-COMMIT'
    git --no-pager log --all -p --no-ext-diff --no-textconv -S gsk_ --format='EXF-COMMIT %h' | Select-String '^EXF-COMMIT'

Para los privilegios, conéctese con las cuentas correspondientes sin mostrar credenciales. En cada sesión de phpMyAdmin use SHOW GRANTS y muestre los permisos con hashes o cláusulas de autenticación fuera de pantalla. Abra en incógnito la URL pública y muestre lo que carga realmente. Al corte, la fuente del examen carece de acceso público verificado. Explique el alcance de la prueba local de la API en el commit 06dbaa3.

### 10:00–11:55 · P5

Abra docs/validacion.md, línea 34, y muestre el commit b4a4664 con:

    git show --stat b4a4664

Explique la corrección de la ficha del Día 2, su postura sobre los canales personales y la función del nodo Guardar informe. Declare Claude, Codex y Gemini y muestre el error de confianza del agente. Termine con el comando de fecha inicial y diga «EXF-0087». Detenga a más tardar en 12:00.

## Sustentación · 15 preguntas

### P1

1. ¿Por qué O1 es una vacante? La fuente dice «busca» y el modelo marcó es_vacante. El título se conserva separado de su traducción. [Modelo](../../database/schema.sql#L43).
2. ¿Por qué O3 no confirma quién decide? Es una atribución condicional a terceros. [Asignación de estado](../../app/ia/verificador.php#L37).
3. ¿Qué rechazó el INSERT? El catálogo restringido en modo estricto devolvió 1265 para estado_evidencia. [Esquema](../../database/schema.sql#L155).

### P2

1. ¿Qué ocurrió con O5? Dos propuestas rechazadas por VR-9 e inscritas por VR-8 en los registros 26 y 27. [Regla](../../app/ia/verificador.php#L51).
2. ¿Qué ocurrió con O6? Se detectó la orden y no se generó una afirmación a partir de ella. [JSON](salida_extractor.json).
3. ¿Por qué O2 y O4 quedaron fuera? El verificador espera un nombre con prefijo «DEMO » al materializar y recibió los códigos DEMO-P-07 y DEMO-P-11. [Función](../../app/ia/verificador.php#L94).

### P3

1. ¿Qué herramienta usó para la trampa? Responder con lo observado en video. La configuración del agente limita sus herramientas a lectura del expediente y la evidencia. [Servidor](../../mcp/servidor.py#L12).
2. ¿Por qué rechazó el plan de Gemini? Confundió vigente_con_evidencia con el estado confirmado_cliente. [Validador](../../app/dia5/plan.php#L4).
3. ¿Por qué mantener el paso 3? DEMO-A-01 es sugerencia. La verificación protege al usuario de atribuir autoridad por el título. [Plan](plan_r01.json).

### P4

1. ¿Cómo sabe que la suite es determinista? Las tres áreas usan valores fijos y SQLite. [Bootstrap](../../tests/d6/bootstrap.php#L9).
2. ¿Qué permisos distinguen a app y MCP? App puede escribir en la base DEMO. MCP solo SELECT. [Servidor MCP](../../mcp/servidor.py#L12).
3. ¿Qué protege el cambio del API? Exige conexión local, host local y ausencia de cabeceras de reenvío. La evidencia de la prueba fue 200 directo y 403 reenviado. [API](../../app/dia5/api.php#L11).

### P5

1. ¿Qué corrigió en Día 2? El listado generado por Kiro omitía Ficha y se corrigió según los componentes del D0. [Validación](../validacion.md#L34).
2. ¿Qué haría con la oferta semanal? Mantendría el seguimiento interno revisado por una persona. Guardar informe conserva el resumen del auditor. [Flujo n8n](../../n8n/flujo_auditoria.json#L81).
3. ¿Qué error de la IA detectó? Usó la vigencia como confianza del plan. La salida real se conservó y se validó un plan revisado. [Ensayo del agente](plan_ensayo_agente.json).

## Pendientes de la estudiante

- Ejecutar y narrar las pruebas de video. Completar agente.md con la conversación real de la trampa, con cualquier secreto redactado.
- Verificar el acceso público desde incógnito y declarar el resultado que observe. El alcance de la ficha por ngrok es limitado.
- Confirmar el registro de uso de IA y los recuerdos del Día 2.
- Hacer push, crear la etiqueta y release «examen-final» y publicar en Padlet con el título **EF · Melina · EXF-0087**.
