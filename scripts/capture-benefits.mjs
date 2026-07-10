import { chromium } from "playwright-core";

const browser = await chromium.launch({
  executablePath: "C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe",
  headless: true,
});

const captures = [
  { name: "desktop", viewport: { width: 1254, height: 820 }, fullPage: false },
  { name: "mobile", viewport: { width: 390, height: 900 }, fullPage: true },
];

try {
  for (const capture of captures) {
    const context = await browser.newContext({ viewport: capture.viewport });
    const page = await context.newPage();
    await page.goto("http://localhost:8888", { waitUntil: "networkidle" });
    await page.evaluate(() => document.fonts.ready);

    const metrics = await page.evaluate(() => {
      const hero = document.querySelector(".hero").getBoundingClientRect();
      const benefits = document.querySelector(".benefits__bar").getBoundingClientRect();

      return {
        viewportWidth: window.innerWidth,
        documentWidth: document.documentElement.scrollWidth,
        heroBottom: Math.round(hero.bottom),
        benefitsTop: Math.round(benefits.top),
        benefitsHeight: Math.round(benefits.height),
        columns: getComputedStyle(document.querySelector(".benefits__bar")).gridTemplateColumns,
      };
    });

    await page.screenshot({
      path: `preview/checkpoint-03-benefits-${capture.name}.png`,
      fullPage: capture.fullPage,
    });
    console.log(`${capture.name}: ${JSON.stringify(metrics)}`);
    await context.close();
  }
} finally {
  await browser.close();
}

