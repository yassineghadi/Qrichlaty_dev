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
      storyColumns: getComputedStyle(document.querySelector(".story__inner")).gridTemplateColumns,
      featureColumns: getComputedStyle(document.querySelector(".story__features")).gridTemplateColumns,
      features: document.querySelectorAll(".story__feature").length,
    }));

    await page.locator(".site-header").evaluate((element) => {
      element.style.display = "none";
    });

    await page.locator(".story").screenshot({
      path: `preview/checkpoint-05-story-${capture.name}.png`,
    });
    console.log(`${capture.name}: ${JSON.stringify(metrics)}`);
    await context.close();
  }
} finally {
  await browser.close();
}
