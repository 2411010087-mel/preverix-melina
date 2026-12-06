# Stack tecnológico (obligatorio)

No se proponen ni se usan tecnologías distintas de las de esta tabla (por ejemplo: React, Vue, Node.js, Laravel, PostgreSQL, MongoDB, bases vectoriales).

| Capa | Tecnología |
|---|---|
| Aplicación web | PHP y MySQL sobre XAMPP; HTML, CSS y JavaScript sin frameworks |
| Inteligencia artificial | API de Gemini con salida estructurada en JSON |
| Acceso del agente a los datos | Servidor MCP en Python, de solo lectura |
| Orquestación | n8n |
| Versiones y diagramas | GitHub; diagramas en Mermaid dentro de archivos `.md` |

## Notas de implementación
- XAMPP incluye MySQL/MariaDB; el esquema usa solo características comunes a ambos (`CHECK`, `ENUM`, claves foráneas, disparadores).
- Acceso a base de datos con PDO y sentencias preparadas. Sin SQL concatenado.
- Las llamadas a Gemini salen solo desde PHP (salida estructurada con `responseSchema`); el modelo se configura por variable de entorno, no se fija en el código.
- El servidor MCP expone únicamente herramientas de lectura sobre la base; no tiene operaciones de escritura.
- n8n orquesta el flujo del agente estratega y consume el servidor MCP.
- Secretos (`GEMINI_API_KEY`, credenciales de base de datos) solo en `.env`, que está en `.gitignore`. Se versiona `.env.example` sin valores.
- Idioma de interfaz, código de dominio, tablas y campos: español.
