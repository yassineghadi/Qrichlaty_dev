import { chromium } from "playwright-core";

const browser = await chromium.launch({
  executablePath: "C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe",
  headless: true,
});

const captures = [
  { name: "desktop", viewport: { width: 1254, height: 900 } },
  { name: "tablet-1000", viewport: { width: 1000, height: 858 } },
  { name: "tablet-910", viewport: { width: 910, height: 858 } },
  { name: "mini-tablet", viewport: { width: 700, height: 858 } },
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
      cardColumns: getComputedStyle(document.querySelector(".final-cta__card")).gridTemplateColumns,
      imageRatio: getComputedStyle(document.querySelector(".final-cta__visual")).aspectRatio,
      title: document.querySelector("#final-cta-title")?.textContent.trim(),
      buttons: document.querySelectorAll(".final-cta .q-button").length,
    }));

    await page.locator(".site-header").evaluate((element) => {
      element.style.display = "none";
    });

    await page.locator(".final-cta").screenshot({
      path: `preview/checkpoint-09a-cta-${capture.name}.png`,
    });
    console.log(`${capture.name}: ${JSON.stringify(metrics)}`);
    await context.close();
  }
} finally {
  await browser.close();
}
