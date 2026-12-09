"""Ensayo del protocolo MCP contra la base configurada en el entorno local."""
import asyncio
import sys
from pathlib import Path

from mcp import ClientSession, StdioServerParameters
from mcp.client.stdio import stdio_client


async def verificar():
    script = Path(__file__).resolve().parents[2] / "mcp" / "servidor.py"
    async with stdio_client(StdioServerParameters(command=sys.executable, args=[str(script)])) as pipes:
        async with ClientSession(*pipes) as cliente:
            await cliente.initialize()
            nombres = {herramienta.name for herramienta in (await cliente.list_tools()).tools}
            assert nombres == {"ver_expediente", "ver_vacios", "buscar_cargos", "ver_afirmaciones"}
            for nombre, parametros in [
                ("ver_expediente", {}), ("ver_vacios", {}),
                ("buscar_cargos", {"familia": "contratos"}),
                ("ver_afirmaciones", {"codigo": "DEMO-C-01"}),
            ]:
                resultado = await cliente.call_tool(nombre, parametros)
                assert not resultado.isError and resultado.content, nombre
                print(nombre, "OK")


if __name__ == "__main__":
    asyncio.run(verificar())
