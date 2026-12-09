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
    """Filtrar cargos por familia, nivel y ausencia de titular actual. Un estado por atributo."""
    return filas("""SELECT c.codigo,c.titulo_original,c.traduccion_titulo,c.familia_funcional,c.nivel,
        a.atributo,a.estado_evidencia FROM cargo c LEFT JOIN v_afirmacion_actual a
        ON a.sujeto_tipo='cargo' AND a.sujeto_id=c.id
        WHERE (%s='' OR c.familia_funcional=%s) AND (%s='' OR c.nivel=%s)
        AND (%s=0 OR NOT EXISTS(SELECT 1 FROM vinculo v WHERE v.cargo_id=c.id
        AND (v.fecha_fin IS NULL OR v.fecha_fin>=CURRENT_DATE)))
        ORDER BY c.codigo,a.id""",(familia,familia,nivel,nivel,solo_sin_titular))

@servidor.tool()
def ver_afirmaciones(codigo: str) -> list[dict]:
    """Consultar evidencia de un cargo o persona por su código público, incluido el historial."""
    return filas("""SELECT a.atributo,a.valor,a.estado_evidencia,a.vigencia,a.version,a.es_historico,
        f.codigo AS fuente,f.enlace_o_documento,CAST(f.fecha_consulta AS CHAR) AS fecha_consulta,
        CAST(f.fecha_dato AS CHAR) AS fecha_dato FROM afirmacion a JOIN fuente f ON f.id=a.fuente_id
        LEFT JOIN cargo c ON a.sujeto_tipo='cargo' AND c.id=a.sujeto_id
        LEFT JOIN persona p ON a.sujeto_tipo='persona' AND p.id=a.sujeto_id
        WHERE c.codigo=%s OR p.identificador_publico=%s ORDER BY a.atributo,a.version DESC""",(codigo,codigo))

if __name__ == "__main__":
    servidor.run(transport="stdio")

