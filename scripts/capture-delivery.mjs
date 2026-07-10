import { chromium } from "playwright-core";

const browser = await chromium.launch({
  executablePath: "C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe",
  headless: true,
});

const captures = [
  { name: "desktop", viewport: { width: 1254, height: 900 } },
  { name: "mobile", viewport: { width: 390, height: 900 } },
];

try {
  for (const capture of captures) {
    const context = await browser.newContext({ viewport: capture.viewport });
    const page = await context.newPage();
    await page.goto("http://localhost:8888", { waitUntil: "networkidle" });
    await page.evaluate(() => document.fonts.ready);

    const metrics = await page.evaluate(() => ({
      viewportWidth: window.innerWidth,
      documentWidth: document.documentElement.scrollWidth,
      itemColumns: getComputedStyle(document.querySelector(".delivery__items")).gridTemplateColumns,
      items: document.querySelectorAll(".delivery__item").length,
      title: document.querySelector("#delivery-title")?.textContent.trim(),
    }));

    await page.locator(".site-header").evaluate((element) => {
      element.style.display = "none";
    });

    await page.locator(".delivery").screenshot({
      path: `preview/checkpoint-07-delivery-${capture.name}.png`,
    });
    console.log(`${capture.name}: ${JSON.stringify(metrics)}`);
    await context.close();
  }
} finally {
  await browser.close();
}
