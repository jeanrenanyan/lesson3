import asyncio
import json
from mcp import ClientSession, StdioServerParameters
from mcp.client.stdio import stdio_client
from openai import OpenAI

llm = OpenAI(base_url="http://localhost:8080/v1", api_key="local")


server = StdioServerParameters(
    command="/usr/bin/php8.5",
    args=["/home/giersz/otrpo/lesson3/artisan", "mcp:start", "app"],
)

async def ask(prompt: str) -> str:
    async with stdio_client(server) as (read, write):
        async with ClientSession(read, write) as mcp:
            await mcp.initialize()

            mcp_tools = (await mcp.list_tools()).tools
            tools = [
                {
                    "type": "function",
                    "function": {
                        "name": t.name,
                        "description": t.description or "",
                        "parameters": t.input_schema or {},
                    },
                }
                for t in mcp_tools
            ]
            print("TOOLS:", [t["function"]["name"] for t in tools])

            messages = [{"role": "user", "content": prompt}]

            while True:
                resp = llm.chat.completions.create(
                    model="local",
                    messages=messages,
                    tools=tools,
                    tool_choice="auto",
                    temperature=0.7,
                    top_p=0.8,
                )
                msg = resp.choices[0].message
                print("RAW:", repr(msg.model_dump()))
                messages.append(msg.model_dump(exclude_none=True))

                if not msg.tool_calls:
                    return msg.content or ""

                for call in msg.tool_calls:
                    args = json.loads(call.function.arguments or "{}")
                    result = await mcp.call_tool(call.function.name, args)
                    output = "\n".join(
                        c.text for c in result.content if hasattr(c, "text")
                    )
                    print(f"[MCP] {call.function.name} -> {output}")
                    messages.append(
                        {
                            "role": "tool",
                            "tool_call_id": call.id,
                            "content": output,
                        }
                    )


# print(asyncio.run(ask("Вызови инструмент ping-tool и перескажи его ответ.")))
# print(asyncio.run(ask("Вызови инструмент ListCastles и посмотри сколько у меня замков, их характеристики.")))
# print(asyncio.run(ask("Вызови инструмент CreateCastle и создай новый замок. Важно, full_description не больше 500 символов! Опиши, что ты создал.")))
# print(asyncio.run(ask("Вызови инструмент FindCastle и найди замок с ID 9. Опиши его, выведи поля, которые тебе пришли из бд.")))
# print(asyncio.run(ask("Используй доступные тебе инструменты, чтобы найти последний созданный замок, обнови его название на 'Замок Тест'")))
print(asyncio.run(ask("Используй доступные тебе инструменты, чтобы найти замок тест и удали его.")))