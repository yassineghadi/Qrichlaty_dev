import { mkdir, writeFile } from "node:fs/promises";
import { chromium } from "playwright-core";

const baseUrl = "http://localhost:8888";
const chromePath = "C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe";
const viewports = [1440, 1254, 1024, 910, 900, 858, 768, 700, 390];
const report = {
  generatedAt: new Date().toISOString(),
  baseUrl,
  viewports: [],
  failures: [],
};

const browser = await chromium.launch({ executablePath: chromePath, headless: true });

const fail = (width, check, details) => {
  report.failures.push({ width, check, details });
};

try {
  for (const width of viewports) {
    const context = await browser.newContext({
      viewport: { width, height: 900 },
      reducedMotion: "reduce",
    });
    const page = await context.newPage();
    const consoleErrors = [];
    const pageErrors = [];
    const failedRequests = [];
    const badResponses = [];

    page.on("console", (message) => {
      if (message.type() === "error") consoleErrors.push(message.text());
    });
    page.on("pageerror", (error) => pageErrors.push(error.message));
    page.on("requestfailed", (request) => {
      failedRequests.push(`${request.method()} ${request.url()} — ${request.failure()?.errorText || "failed"}`);
    });
    page.on("response", (response) => {
      if (response.status() >= 400) badResponses.push(`${response.status()} ${response.url()}`);
    });

    const response = await page.goto(baseUrl, { waitUntil: "networkidle" });
    await page.evaluate(() => document.fonts.ready);

    const metrics = await page.evaluate(() => {
      const visible = (element) => {
        if (!element) return false;
        const style = getComputedStyle(element);
        return style.display !== "none" && style.visibility !== "hidden" && element.getClientRects().length > 0;
      };
      const rect = (element) => {
        if (!element) return null;
        const box = element.getBoundingClientRect();
        return { left: box.left, top: box.top, right: box.right, bottom: box.bottom, width: box.width, height: box.height };
      };
      const intersects = (first, second) => {
        if (!first || !second) return false;
        return Math.min(first.right, second.right) - Math.max(first.left, second.left) > 1
          && Math.min(first.bottom, second.bottom) - Math.max(first.top, second.top) > 1;
      };
      const duplicateIds = [...document.querySelectorAll("[id]")]
        .map((element) => element.id)
        .filter((id, index, ids) => id && ids.indexOf(id) !== index);
      const namelessInteractive = [...document.querySelectorAll("a, button")]
        .filter(visible)
        .filter((element) => {
          const label = element.getAttribute("aria-label") || element.textContent.trim() || element.getAttribute("title");
          const imageAlt = element.querySelector("img")?.getAttribute("alt");
          return !label && !imageAlt;
        }).length;
      const imagesWithoutAlt = [...document.images].filter((image) => !image.hasAttribute("alt")).length;
      const brokenHashLinks = [...document.querySelectorAll('a[href^="#"]')]
        .map((link) => link.getAttribute("href"))
        .filter((href) => href && href !== "#" && !document.querySelector(href));
      const unsafeBlankLinks = [...document.querySelectorAll('a[target="_blank"]')]
        .filter((link) => !link.relList.contains("noopener") || !link.relList.contains("noreferrer"))
        .map((link) => link.href);
      const cards = [...document.querySelectorAll("[data-pack-card]")];
      const formWeightButtons = [...document.querySelectorAll("[data-order-weight]")];
      const carouselSlides = cards.map((card) => card.querySelectorAll("[data-carousel-slide]").length);
      const carouselActiveSlides = cards.map((card) => card.querySelectorAll("[data-carousel-slide].is-active").length);
      const ctaCard = document.querySelector(".final-cta__card");
      const ctaContent = rect(document.querySelector(".final-cta__content"));
      const ctaAction = rect(document.querySelector(".final-cta__action"));
      const ctaButton = rect(document.querySelector(".final-cta__action .q-button"));
      const ctaCardRect = rect(ctaCard);
      const buttonsWithShadow = [...document.querySelectorAll(".q-button")]
        .filter(visible)
        .filter((button) => getComputedStyle(button).boxShadow !== "none").length;

      return {
        documentWidth: document.documentElement.scrollWidth,
        viewportWidth: innerWidth,
        horizontalOverflow: document.documentElement.scrollWidth > innerWidth + 1,
        htmlLang: document.documentElement.lang,
        h1Count: document.querySelectorAll("h1").length,
        duplicateIds: [...new Set(duplicateIds)],
        namelessInteractive,
        imagesWithoutAlt,
        brokenHashLinks: [...new Set(brokenHashLinks)],
        unsafeBlankLinks,
        mainLandmarks: document.querySelectorAll("main").length,
        sectionOrnaments: document.querySelectorAll(".section-ornament").length,
        footerOrnaments: document.querySelectorAll(".site-footer__end-ornament").length,
        packCards: cards.length,
        selectedPackCards: cards.filter((card) => card.classList.contains("is-selected")).length,
        cardWeightSelectors: document.querySelectorAll("[data-weight-option]").length,
        formWeightCount: formWeightButtons.length,
        formWeightPressedCount: formWeightButtons.filter((button) => button.getAttribute("aria-pressed") === "true").length,
        carouselSlides,
        carouselActiveSlides,
        quickOrderForms: document.querySelectorAll("[data-quick-order-form]").length,
        quickOrderRequiredFields: document.querySelectorAll("[data-quick-order-form] [required]").length,
        bilingualFieldLabels: document.querySelectorAll(".quick-order__label-ar").length,
        arabicReassurance: Boolean(document.querySelector(".order-summary__reassurance .q-arabic")),
        redundantTrustPanels: document.querySelectorAll(".quick-order__trust").length,
        buttonsWithShadow,
        headerPosition: getComputedStyle(document.querySelector(".site-header")).position,
        menuToggleVisible: visible(document.querySelector("[data-menu-toggle]")),
        navVisible: visible(document.querySelector("[data-primary-nav]")),
        ctaContentActionOverlap: intersects(ctaContent, ctaAction),
        ctaButtonInsideCard: !!ctaButton && !!ctaCardRect
          && ctaButton.left >= ctaCardRect.left - 1
          && ctaButton.right <= ctaCardRect.right + 1
          && ctaButton.top >= ctaCardRect.top - 1
          && ctaButton.bottom <= ctaCardRect.bottom + 1,
        reducedMotionRule: [...document.styleSheets].some((sheet) => {
          try {
            return [...sheet.cssRules].some((rule) => rule.conditionText?.includes("prefers-reduced-motion"));
          } catch {
            return false;
          }
        }),
      };
    });

    if (!response || response.status() !== 200) fail(width, "page-status", response?.status() || "no response");
    if (metrics.horizontalOverflow) fail(width, "horizontal-overflow", `${metrics.documentWidth}px document at ${width}px viewport`);
    if (metrics.h1Count !== 1) fail(width, "single-h1", metrics.h1Count);
    if (metrics.duplicateIds.length) fail(width, "duplicate-ids", metrics.duplicateIds);
    if (metrics.namelessInteractive) fail(width, "interactive-accessible-names", metrics.namelessInteractive);
    if (metrics.imagesWithoutAlt) fail(width, "image-alt-attributes", metrics.imagesWithoutAlt);
    if (metrics.brokenHashLinks.length) fail(width, "broken-anchor-targets", metrics.brokenHashLinks);
    if (metrics.unsafeBlankLinks.length) fail(width, "unsafe-target-blank-links", metrics.unsafeBlankLinks);
    if (metrics.mainLandmarks !== 1) fail(width, "single-main-landmark", metrics.mainLandmarks);
    if (metrics.sectionOrnaments || metrics.footerOrnaments) fail(width, "ornaments-absent-before-upload", metrics);
    if (metrics.packCards !== 3) fail(width, "pack-card-count", metrics.packCards);
    if (metrics.selectedPackCards !== 1) fail(width, "single-selected-pack", metrics.selectedPackCards);
    if (metrics.quickOrderForms !== 1) fail(width, "quick-order-form-count", metrics.quickOrderForms);
    if (metrics.quickOrderRequiredFields !== 4) fail(width, "quick-order-required-fields", metrics.quickOrderRequiredFields);
    if (metrics.cardWeightSelectors !== 0) fail(width, "redundant-card-weight-selectors", metrics.cardWeightSelectors);
    if (metrics.formWeightCount !== 3 || metrics.formWeightPressedCount !== 1) fail(width, "quick-order-weight-selector", metrics);
    if (metrics.carouselSlides.some((count) => count < 1) || metrics.carouselActiveSlides.some((count) => count !== 1)) {
      fail(width, "pack-carousel-state", { slides: metrics.carouselSlides, active: metrics.carouselActiveSlides });
    }
    if (metrics.bilingualFieldLabels < 9 || !metrics.arabicReassurance) fail(width, "bilingual-order-copy", metrics);
    if (metrics.redundantTrustPanels) fail(width, "redundant-trust-panel-removed", metrics.redundantTrustPanels);
    if (metrics.buttonsWithShadow) fail(width, "button-shadows", metrics.buttonsWithShadow);
    if (metrics.headerPosition !== "sticky") fail(width, "sticky-header", metrics.headerPosition);
    if (metrics.ctaContentActionOverlap) fail(width, "cta-content-button-overlap", true);
    if (!metrics.ctaButtonInsideCard) fail(width, "cta-button-bounds", false);
    if (!metrics.reducedMotionRule) fail(width, "reduced-motion-css", false);
    if (consoleErrors.length) fail(width, "console-errors", consoleErrors);
    if (pageErrors.length) fail(width, "page-errors", pageErrors);
    if (failedRequests.length) fail(width, "failed-requests", failedRequests);
    if (badResponses.length) fail(width, "http-errors", badResponses);

    const menu = { tested: false };
    if (width <= 900) {
      menu.tested = true;
      const toggle = page.locator("[data-menu-toggle]");
      if (!metrics.menuToggleVisible) fail(width, "mobile-menu-toggle-visible", false);
      await toggle.click();
      menu.openExpanded = await toggle.getAttribute("aria-expanded");
      menu.openDataset = await page.locator("[data-primary-nav]").getAttribute("data-open");
      const menuRect = await page.locator("[data-primary-nav]").evaluate((element) => {
        const box = element.getBoundingClientRect();
        return { left: box.left, right: box.right, width: box.width };
      });
      menu.fullWidth = Math.abs(menuRect.left) <= 1 && Math.abs(menuRect.right - width) <= 1;
      await page.keyboard.press("Escape");
      menu.closedExpanded = await toggle.getAttribute("aria-expanded");
      menu.focusReturned = await toggle.evaluate((element) => document.activeElement === element);
      if (menu.openExpanded !== "true" || menu.openDataset !== "true") fail(width, "mobile-menu-opens", menu);
      if (!menu.fullWidth) fail(width, "mobile-menu-full-width", menuRect);
      if (menu.closedExpanded !== "false" || !menu.focusReturned) fail(width, "mobile-menu-escape", menu);
    } else {
      if (metrics.menuToggleVisible) fail(width, "desktop-menu-toggle-hidden", true);
      if (!metrics.navVisible) fail(width, "desktop-navigation-visible", false);
    }

    let quickOrderCheck = { tested: false };
    if (width === 1254 || width === 390) {
      quickOrderCheck.tested = true;
      await page.evaluate(() => {
        window.qrichlatyPacks.whatsappNumber = "212600000000";
        window.__qrichlatyOpenedUrl = "";
        window.open = (url) => {
          window.__qrichlatyOpenedUrl = String(url);
          return null;
        };
        window.fetch = async () => ({
          ok: true,
          json: async () => ({
            success: true,
            data: {
              reference: "QR-TEST-00001",
              total_display: "1.005 DH",
              thank_you_url: "http://localhost:8888/?qrichlaty_thank_you=1&order_id=1&key=test",
            },
          }),
        });
        window.setTimeout = () => 0;
        document.querySelector("[data-order-confirm]").disabled = false;
      });

      const thirdCard = page.locator("[data-pack-card]").nth(2);
      await thirdCard.locator("[data-choose-pack]").click();
      const formLocator = page.locator("[data-quick-order-form]");
      const orderWeights = formLocator.locator("[data-order-weight]:not(:disabled)");
      const lastOrderWeight = orderWeights.nth((await orderWeights.count()) - 1);
      await lastOrderWeight.click();
      quickOrderCheck.activeWeightBeforeHover = await lastOrderWeight.evaluate((button) => getComputedStyle(button).backgroundColor);
      await lastOrderWeight.hover();
      quickOrderCheck.activeWeightOnHover = await lastOrderWeight.evaluate((button) => getComputedStyle(button).backgroundColor);
      await formLocator.locator("[data-quantity-plus]").click();
      await formLocator.locator("[data-add-order-line]").click();

      const secondCard = page.locator("[data-pack-card]").nth(1);
      await secondCard.locator("[data-choose-pack]").click();
      await formLocator.locator("[data-add-order-line]").click();

      quickOrderCheck.selectedCards = await page.locator("[data-pack-card].is-selected").count();
      quickOrderCheck.packSelect = await formLocator.locator("[data-order-pack]").inputValue();
      quickOrderCheck.orderLines = await page.locator("[data-order-line]").count();
      quickOrderCheck.orderLineText = await page.locator("[data-order-lines]").innerText();
      quickOrderCheck.summaryTotal = (await page.locator("[data-summary-total]").textContent())?.trim();

      await page.locator("[data-order-confirm]").click();
      quickOrderCheck.emptyValidationErrors = await formLocator.locator("[data-error-for]").evaluateAll(
        (errors) => errors.filter((error) => error.textContent.trim()).length
      );
      quickOrderCheck.openedWhileInvalid = await page.evaluate(() => window.__qrichlatyOpenedUrl);

      await formLocator.locator('[name="name"]').fill("Test Qrichlaty");
      await formLocator.locator('[name="phone"]').fill("06 12 34 56 78");
      await formLocator.locator('[name="city"]').fill("Casablanca");
      await formLocator.locator('[name="address"]').fill("Quartier test, rue 1");
      await page.locator("[data-order-confirm]").click();
      quickOrderCheck.openedUrl = await page.evaluate(() => window.__qrichlatyOpenedUrl);
      quickOrderCheck.message = quickOrderCheck.openedUrl
        ? new URL(quickOrderCheck.openedUrl).searchParams.get("text")
        : "";

      if (quickOrderCheck.selectedCards !== 1 || quickOrderCheck.packSelect !== "1") {
        fail(width, "quick-order-pack-sync", quickOrderCheck);
      }
      if (quickOrderCheck.orderLines !== 2
        || !quickOrderCheck.orderLineText?.includes("Mixed Pack")
        || !quickOrderCheck.orderLineText?.includes("Salty Pack")
        || !quickOrderCheck.summaryTotal?.includes("1")
        || !quickOrderCheck.summaryTotal?.includes("005")) {
        fail(width, "multi-pack-order-basket", quickOrderCheck);
      }
      if (quickOrderCheck.activeWeightBeforeHover !== quickOrderCheck.activeWeightOnHover) {
        fail(width, "active-weight-remains-gold-on-hover", quickOrderCheck);
      }
      if (quickOrderCheck.emptyValidationErrors !== 4 || quickOrderCheck.openedWhileInvalid) {
        fail(width, "quick-order-inline-validation", quickOrderCheck);
      }
      if (!quickOrderCheck.openedUrl?.startsWith("https://wa.me/212600000000?text=")
        || !quickOrderCheck.message?.includes("Mixed Pack")
        || !quickOrderCheck.message?.includes("Salty Pack")
        || !quickOrderCheck.message?.includes("Référence: QR-TEST-00001")
        || !quickOrderCheck.message?.includes("2.5 kg × 2")
        || !quickOrderCheck.message?.includes("Téléphone: 06 12 34 56 78")
        || !quickOrderCheck.message?.includes("Total:")
        || !quickOrderCheck.message?.includes("005 DH")
        || !quickOrderCheck.message?.includes("Paiement: à la livraison")) {
        fail(width, "quick-order-whatsapp-message", quickOrderCheck);
      }
    }

    report.viewports.push({ width, metrics, menu, quickOrderCheck, consoleErrors, pageErrors, failedRequests, badResponses });
    await context.close();
  }
} finally {
  await browser.close();
}

await mkdir("preview", { recursive: true });
await writeFile("preview/audit-report.json", `${JSON.stringify(report, null, 2)}\n`, "utf8");

console.log(`Audited ${report.viewports.length} viewport widths.`);
console.log(`Failures: ${report.failures.length}`);
for (const failure of report.failures) {
  console.log(`- ${failure.width}px ${failure.check}: ${JSON.stringify(failure.details)}`);
}

if (report.failures.length) process.exitCode = 1;
