# Estructura del proyecto y convenciones

## Carpetas (código, desde el Día 3)
```
preverix-equipoN/
├─ app/
│  ├─ public/          # punto de entrada web (index.php), css/, js/
│  ├─ src/             # clases PHP: Servicios/, Repositorios/, Validadores/, Ia/
│  ├─ vistas/          # plantillas HTML/PHP por pantalla
│  └─ config/          # lectura de .env, conexión PDO
├─ database/
│  ├─ schema.sql       # tablas, restricciones y disparadores
│  └─ seeds_demo.sql   # solo datos DEMO-
├─ mcp/                # servidor MCP en Python (solo lectura)
├─ n8n/                # flujo exportado (sin credenciales)
├─ tests/              # pruebas de los requisitos R-xx
├─ docs/               # D0.pdf, validacion.md, adr/
└─ .kiro/              # steering y especificación
```

## Convenciones de nombres
| Elemento | Convención | Ejemplo |
|---|---|---|
| Tablas | `snake_case`, singular, en español | `afirmacion`, `celda_matriz` |
| Clave primaria | `id` (entero autoincremental) | `afirmacion.id` |
| Clave foránea | `<tabla>_id` | `afirmacion.fuente_id` |
| Fechas | prefijo `fecha_` (`DATE`) o sufijo `_en` (`DATETIME`) | `fecha_consulta`, `creada_en` |
| Booleanos | `es_` o `tiene_` (`TINYINT(1)`) | `es_historico`, `es_simulada` |
| Enumeraciones | valores en `snake_case` minúscula | `reportado_tercero` |
| Clases PHP | `PascalCase` | `ValidadorAfirmacion` |
| Archivos PHP | igual que la clase | `ValidadorAfirmacion.php` |
| Funciones y variables | `camelCase` | `contarLlamadasIa()` |
| Identificadores de requisito | `R-01`, `R-02`… estables; no se renumeran | `R-11` |
| Identificadores de invariante | `INV-1` … `INV-8` | `INV-6` |
| Ramas Git | `dia-N/tema` | `dia-3/base-evidencias` |
| Commits | `tipo(alcance): resumen`, en español | `feat(base): agrega tabla afirmacion` |
