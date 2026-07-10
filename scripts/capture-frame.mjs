import { chromium } from "playwright-core";

const browser = await chromium.launch({
  executablePath: "C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe",
  headless: true,
});

const captures = [
  { name: "wide", viewport: { width: 1897, height: 860 } },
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
      const rect = (selector) => {
        const box = document.querySelector(selector).getBoundingClientRect();
        return { left: box.left, width: box.width, right: box.right };
      };
      return {
        viewportWidth: window.innerWidth,
        documentWidth: document.documentElement.scrollWidth,
        bodyBackground: getComputedStyle(document.body).backgroundColor,
        header: rect(".site-header"),
        main: rect(".site-main-frame"),
        footer: rect(".site-footer"),
        ornaments: document.querySelectorAll(".section-ornament").length,
        leftOrnaments: document.querySelectorAll(".section-ornament--left").length,
        rightOrnaments: document.querySelectorAll(".section-ornament--right").length,
        visibleSideOrnaments: [...document.querySelectorAll(".section-ornament")].filter(
          (ornament) => ornament.getClientRects().length > 0
        ).length,
        footerOrnamentVisible: (() => {
          const ornament = document.querySelector(".site-footer__end-ornament");
          return ornament ? getComputedStyle(ornament).display !== "none" : false;
        })(),
        headerButtonLabel: document.querySelector(".site-header__cta")?.innerText.trim(),
        ornamentAlignment: (() => {
          if (!document.querySelector(".section-ornament")) return null;
          const centerY = (selector) => {
            const box = document.querySelector(selector).getBoundingClientRect();
            return box.top + box.height / 2;
          };
          const storyFeatures = document.querySelector(".story__features").getBoundingClientRect();
          return {
            packsRow: centerY(".section-ornaments--packs"),
            packsTitle: centerY("#packs-title"),
            storyGapRow: centerY(".section-ornaments--story-gap"),
            storyGapTarget:
              (storyFeatures.bottom + centerY(".ordering__heading")) / 2,
            testimonialsRow: centerY(".section-ornaments--testimonials"),
            testimonialsTitle: centerY("#testimonials-title"),
          };
        })(),
        heroButtons: [...document.querySelectorAll(".hero__actions .q-button")].map((button) => {
          const box = button.getBoundingClientRect();
          return { left: box.left, width: box.width, center: box.left + box.width / 2 };
        }),
      };
    });

    await page.screenshot({
      path: `preview/checkpoint-09b-frame-top-${capture.name}.png`,
      fullPage: false,
    });

    if (capture.name === "mobile") {
      await page.locator("[data-menu-toggle]").click();
      const menuMetrics = await page.locator("[data-primary-nav]").evaluate((menu) => {
        const box = menu.getBoundingClientRect();
        return { left: box.left, width: box.width, right: box.right };
      });
      await page.screenshot({
        path: "preview/checkpoint-09b-mobile-menu-open.png",
        fullPage: false,
      });
      console.log(`mobile-menu: ${JSON.stringify(menuMetrics)}`);
      await page.locator("[data-menu-toggle]").click();
    }

    await page.locator(".site-footer").scrollIntoViewIfNeeded();
    await page.screenshot({
      path: `preview/checkpoint-09b-frame-bottom-${capture.name}.png`,
      fullPage: false,
    });

    console.log(`${capture.name}: ${JSON.stringify(metrics)}`);
    await context.close();
  }
} finally {
  await browser.close();
}
