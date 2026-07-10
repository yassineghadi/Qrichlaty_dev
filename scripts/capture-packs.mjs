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

    const metrics = await page.evaluate(() => {
      const grid = document.querySelector(".packs__grid");
      const cards = Array.from(document.querySelectorAll("[data-pack-card]"));
      return {
        viewportWidth: window.innerWidth,
        documentWidth: document.documentElement.scrollWidth,
        cards: cards.length,
        columns: getComputedStyle(grid).gridTemplateColumns,
        cardWeightSelectors: document.querySelectorAll("[data-weight-option]").length,
        carouselSlides: cards.map((card) => card.querySelectorAll("[data-carousel-slide]").length),
        selectedCard: cards.findIndex((card) => card.classList.contains("is-selected")),
        prices: cards.map((card) => card.querySelector(".pack-card__price")?.textContent.trim() || null),
      };
    });

    const whatsappTest = await page.evaluate(() => {
      window.qrichlatyPacks.whatsappNumber = "212600000000";
      const firstCard = document.querySelectorAll("[data-pack-card]")[0];
      firstCard.querySelector("[data-choose-pack]").click();
      const lastWeight = Array.from(document.querySelectorAll("[data-order-weight]:not(:disabled)")).at(-1);
      lastWeight.click();
      document.querySelector("[data-add-order-line]").click();
      return {
        selected: lastWeight.dataset.weight,
        href: firstCard.querySelector("[data-pack-order]").href,
        orderLines: document.querySelectorAll("[data-order-line]").length,
      };
    });

    await page.screenshot({
      path: `preview/checkpoint-04-packs-${capture.name}.png`,
      fullPage: true,
    });
    console.log(`${capture.name}: ${JSON.stringify(metrics)} whatsapp=${JSON.stringify(whatsappTest)}`);
    await context.close();
  }
} finally {
  await browser.close();
}
