import asyncio
from playwright.async_api import async_playwright

async def main():
    async with async_playwright() as p:
        browser = await p.chromium.launch()
        page = await browser.new_page()
        
        page.on("console", lambda msg: print(f"Browser console: {msg.type}: {msg.text}"))
        page.on("pageerror", lambda err: print(f"Browser error: {err}"))
        
        print("Navigating...")
        response = await page.goto("http://127.0.0.1:8000/impact")
        print(f"Status: {response.status}")
        
        await browser.close()

asyncio.run(main())
