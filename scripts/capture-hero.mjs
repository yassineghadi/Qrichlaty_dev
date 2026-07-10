import { chromium } from "playwright-core";

const chromePath = "C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe";
const url = "http://localhost:8888";
const captures = [
  {
    name: "desktop",
    viewport: { width: 1254, height: 760 },
    path: "preview/checkpoint-02-hero-desktop.png",
    fullPage: false,
  },
  {
    name: "mobile",
    viewport: { width: 390, height: 900 },
    path: "preview/checkpoint-02-hero-mobile.png",
    fullPage: true,
  },
];

const browser = await chromium.launch({
  executablePath: chromePath,
  headless: true,
});

try {
  for (const capture of captures) {
    const context = await browser.newContext({ viewport: capture.viewport });
    const page = await context.newPage();

    await page.goto(url, { waitUntil: "networkidle" });
    await page.evaluate(() => document.fonts.ready);

    const metrics = await page.evaluate(() => {
      const hero = document.querySelector(".hero").getBoundingClientRect();
      const heading = getComputedStyle(document.querySelector(".hero__title"));
      const body = getComputedStyle(document.body);

      return {
        viewportWidth: window.innerWidth,
        documentWidth: document.documentElement.scrollWidth,
        heroTop: Math.round(hero.top),
        heroHeight: Math.round(hero.height),
        headingFont: heading.fontFamily,
        bodyFont: body.fontFamily,
      };
    });

    await page.screenshot({ path: capture.path, fullPage: capture.fullPage });
    console.log(`${capture.name}: ${JSON.stringify(metrics)}`);
    await context.close();
  }
} finally {
  await browser.close();
}

