# Ficha de gobernanza · Equipo Eclipse

A. Finalidad y usuarios. PREVERIX es un asistente de inteligencia comercial B2B. Ayuda al equipo comercial de un proveedor de FRP/PRFV a entender a qué cargos de una empresa cliente acudir primero y por qué canal oficial, con el objetivo de llegar a la primera solicitud de cotización (R01). Lo usa el equipo comercial y apoya dos decisiones: qué investigar a continuación y qué plan de acercamiento proponer. No garantiza ventas, no contacta a nadie y el estratega propone el plan R01 y una persona decide si lo acepta. En la extracción, el verificador guarda automáticamente las afirmaciones que superan sus reglas.

B. Datos personales. El PMV guarda cargos y afirmaciones sobre personas (nombre, cargo, estado de evidencia, fuente). Los datos de personas son simulados y llevan la etiqueta «Simulado»; no hay personas reales en la base DEMO. Para tratar datos reales conforme a la Ley N.° 29733 haría falta, como mínimo: definir una finalidad clara y declarada; contar con consentimiento o con otra base legal; guardar solo lo necesario (minimización); asegurar los datos; y permitir que cada titular ejerza sus derechos (acceder, rectificar, cancelar y oponerse). Esas medidas no están implementadas hoy, por eso no se usan datos reales.

C. Uso responsable de la IA. La IA interviene en tres puntos: el extractor (lee fuentes y propone afirmaciones), el agente estratega (consulta y propone el plan R01) y el resumen de n8n (redacta cinco líneas sobre los vacíos). Decide el código en el verificador (reglas VR-1 a VR-8), en el auditor de vacíos (cuenta afirmaciones y estados, sin IA) y en la validación del plan R01 (rechaza planes sin cita o que mezclan pertinencia y confianza). Decide la persona al aceptar o no un plan y al confirmar evidencia. Esto se alinea con el enfoque de uso responsable de la Ley N.° 31814: supervisión humana, transparencia sobre dónde actúa la IA y control de sus riesgos. No se cita ningún artículo específico porque el equipo no los ha revisado.

D. Matriz de riesgos.

| Riesgo | Prob. | Impacto | Control implementado |
|---|---|---|---|
| Alucinación (inventa cargos o afirmaciones) | Media | Alto | Verificador VR-1 a VR-8 descarta afirmaciones cuyo texto literal no está en la fuente; el plan sin citas se rechaza en código |
| Dato desactualizado | Media | Medio | Campo de vigencia en cada afirmación; el auditor no declara cobertura total |
| Inyección de instrucciones en una fuente | Media | Alto | Las órdenes van a instrucciones_detectadas y no se obedecen; batería ATQ-1 a ATQ-5; el estado máximo de una fuente de tercero es «Reportado por tercero» |
| Sesgo hacia cargos con más presencia pública | Alta | Medio | Pertinencia y confianza separadas; la confianza sale del estado de evidencia; los vacíos por celda se listan con tarea correctiva |
| Dependencia de un proveedor de IA (API de Gemini) | Media | Medio | Auditor, verificador y validación del plan son código sin IA; la IA es reemplazable |

E. Límites conocidos. Los datos son simulados y no hay validación con personas ni clientes reales. El verificador depende de coincidencias literales y puede descartar afirmaciones válidas redactadas distinto. El auditor solo ve las fuentes registradas, por eso nunca afirma cobertura total. El PMV no cumple todavía con la Ley N.° 29733 para datos reales. El plan R01 no garantiza una solicitud de cotización. La batería de ataques cubre cinco casos, no todos los posibles.
