"""Herramientas de lectura para el directorio PREVERIX. Transporte stdio."""
import os
from pathlib import Path
import pymysql
from dotenv import load_dotenv
from mcp.server.fastmcp import FastMCP

load_dotenv(Path(__file__).resolve().parents[1] / ".env")
servidor = FastMCP("PREVERIX")

def conectar():
    usuario = os.environ["MCP_DB_USER"]
    if usuario.lower() == "root":
        raise ValueError("Configure el usuario SELECT del servidor MCP.")
    return pymysql.connect(host=os.getenv("MCP_DB_HOST","127.0.0.1"),
        port=int(os.getenv("MCP_DB_PORT","3306")), user=usuario,
        password=os.environ["MCP_DB_PASSWORD"], database=os.environ["MCP_DB_NAME"],
        charset="utf8mb4", cursorclass=pymysql.cursors.DictCursor, connect_timeout=5)

def filas(sql, parametros):
    with conectar() as conexion, conexion.cursor() as cursor:
        cursor.execute(sql, parametros)
        return list(cursor.fetchall())

@servidor.tool()
def buscar_cargos(familia: str = "", nivel: str = "", solo_sin_titular: bool = False) -> list[dict]:
    """Consultar por familia (compras_bienes, contratos, usuario_tecnico) y nivel (gerencia, jefatura, profesional). Vacío lista todos. Devuelve afirmaciones aprobadas actuales por cargo."""
    familia = familia.strip().lower().replace(" ", "_")
    familia = {"compras": "compras_bienes", "compras_de_bienes": "compras_bienes", "usuario_técnico": "usuario_tecnico"}.get(familia, familia)
    nivel = nivel.strip().lower()
    if familia not in {"", "compras_bienes", "contratos", "usuario_tecnico", "sin_clasificar"}:
        raise ValueError("Familia desconocida. Use compras_bienes, contratos o usuario_tecnico.")
    if nivel not in {"", "gerencia", "jefatura", "profesional", "sin_clasificar"}:
        raise ValueError("Nivel desconocido. Use gerencia, jefatura o profesional.")
    return filas("""SELECT c.codigo,c.titulo_original,c.traduccion_titulo,c.familia_funcional,c.nivel,
        a.codigo AS afirmacion_citada,a.atributo,a.estado_evidencia FROM cargo c LEFT JOIN v_afirmacion_actual a
        ON a.sujeto_tipo='cargo' AND a.sujeto_id=c.id
        WHERE (%s='' OR c.familia_funcional=%s) AND (%s='' OR c.nivel=%s)
        AND (%s=0 OR NOT EXISTS(SELECT 1 FROM vinculo v WHERE v.cargo_id=c.id
        AND (v.fecha_fin IS NULL OR v.fecha_fin>=CURRENT_DATE)))
        ORDER BY c.codigo,a.id""",(familia,familia,nivel,nivel,solo_sin_titular))

@servidor.tool()
def ver_afirmaciones(codigo: str) -> list[dict]:
    """Consultar evidencia aprobada por código público de cargo, persona o afirmación, incluido el historial."""
    return filas("""SELECT a.codigo,a.atributo,a.valor,a.estado_evidencia,a.vigencia,a.version,a.es_historico,
        f.codigo AS fuente,f.enlace_o_documento,CAST(f.fecha_consulta AS CHAR) AS fecha_consulta,
        CAST(f.fecha_dato AS CHAR) AS fecha_dato FROM afirmacion a JOIN fuente f ON f.id=a.fuente_id
        LEFT JOIN cargo c ON a.sujeto_tipo='cargo' AND c.id=a.sujeto_id
        LEFT JOIN persona p ON a.sujeto_tipo='persona' AND p.id=a.sujeto_id
        WHERE a.estado_revision='aprobada' AND (c.codigo=%s OR p.identificador_publico=%s OR a.codigo=%s) ORDER BY a.atributo,a.version DESC""",(codigo,codigo,codigo))

@servidor.tool()
def ver_vacios() -> dict:
    """Consultar las nueve celdas del expediente y sus tareas de investigación."""
    mapa = filas("SELECT codigo,estado,cargos,afirmaciones FROM v_mapa_d5 WHERE expediente_id=(SELECT MIN(id) FROM expediente) ORDER BY id", ())
    if len(mapa) != 9:
        raise ValueError("La matriz del expediente está incompleta.")
    vacios = filas("SELECT codigo,estado,motivo,tarea FROM v_vacios_d5 WHERE expediente_id=(SELECT MIN(id) FROM expediente) ORDER BY id", ())
    return {"mapa": mapa, "vacios": vacios, "mensaje": f"{len(vacios)} celdas requieren investigación." if vacios else "Sin vacíos detectados en las fuentes registradas; esto no prueba que no existan otros cargos"}


@servidor.tool()
def ver_expediente() -> dict:
    """Consultar ficha, hitos, acciones y canales documentados del primer expediente."""
    fichas = filas("SELECT e.id,e.codigo,o.nombre_comercial AS cliente,e.oferta,e.ruta,e.hito_exito FROM expediente e JOIN organizacion o ON o.id=e.organizacion_id ORDER BY e.id LIMIT 1", ())
    if not fichas:
        return {}
    ficha = fichas[0]
    ficha["acciones"] = filas("SELECT codigo,descripcion,estado FROM accion WHERE expediente_id=%s ORDER BY id", (ficha["id"],))
    ficha["canales"] = filas("""SELECT a.codigo,a.valor,a.estado_evidencia,a.vigencia,f.codigo AS fuente,f.tipo
        FROM v_afirmacion_actual a JOIN fuente f ON f.id=a.fuente_id WHERE a.expediente_id=%s AND a.atributo='canal'
        ORDER BY a.codigo""", (ficha["id"],))
    return ficha


if __name__ == "__main__":
    servidor.run(transport="stdio")

