(function () {
  "use strict";

  const config = window.qrichlatyPacks || {};
  const cards = Array.from(document.querySelectorAll("[data-pack-card]"));
  const quickOrder = document.querySelector("[data-quick-order]");
  const form = document.querySelector("[data-quick-order-form]");

  if (!cards.length || !form) {
    return;
  }

  const packSelect = form.querySelector("[data-order-pack]");
  const formWeights = form.querySelector("[data-order-weights]");
  const quantityOutput = form.querySelector("[data-order-quantity]");
  const formError = form.querySelector("[data-order-form-error]");
  const orderLines = document.querySelector("[data-order-lines]");
  const summaryTotal = document.querySelector("[data-summary-total]");
  const summaryWhatsApp = document.querySelector("[data-order-whatsapp]");
  const summaryDelivery = document.querySelector("[data-summary-delivery]");
  const summaryEta = document.querySelector("[data-summary-eta]");
  const deliveryZone = form.querySelector("[data-delivery-zone]");
  const otherCityWrap = form.querySelector("[data-other-city]");
  const cityField = form.elements.namedItem("city");
  const stepPanels = Array.from(form.querySelectorAll("[data-order-step]"));
  const progress = form.querySelector("[data-order-progress]");
  const confirmButton = document.querySelector("[data-order-confirm]");
  const mobileBar = document.querySelector("[data-mobile-order-bar]");
  const mobileOrderButton = document.querySelector("[data-mobile-order-button]");
  const mobileName = document.querySelector("[data-mobile-order-name]");
  const mobilePrice = document.querySelector("[data-mobile-order-price]");
  const deliveryZones = config.deliveryZones || {};
  const mobileMedia = window.matchMedia("(max-width: 768px)");

  const cardData = new Map(cards.map((card) => {
    let options = [];
    try {
      options = JSON.parse(card.dataset.packOptions || "[]");
    } catch {
      options = [];
    }
    return [card, {
      index: Number.parseInt(card.dataset.packIndex || "0", 10),
      productId: card.dataset.productId || "0",
      name: card.dataset.productName || "Pack",
      arabic: card.dataset.productArabic || "",
      options,
    }];
  }));

  let selectedCard = cards.find((card) => card.classList.contains("is-selected")) || cards[0];
  let selectedOption = null;
  let quantity = 1;
  let basket = [];
  let activeStep = 1;
  let mobileBarFrame = 0;

  const track = (event, details = {}) => {
    if (!Array.isArray(window.dataLayer)) return;
    window.dataLayer.push({ event, ...details });
  };

  const formatTotal = (value) => {
    if (!Number.isFinite(value) || value <= 0) return `0 ${config.currencyLabel || "DH"}`;
    const amount = new Intl.NumberFormat("fr-MA", {
      minimumFractionDigits: Number.isInteger(value) ? 0 : 2,
      maximumFractionDigits: 2,
    }).format(value);
    return `${amount} ${config.currencyLabel || "DH"}`;
  };

  const availableOptions = (card) => (cardData.get(card)?.options || []).filter((option) => option.available);
  const preferredOption = (card) => {
    const options = availableOptions(card);
    return options.find((option) => /(^|\s)1\s*kg/i.test(option.label || "")) || options[0] || null;
  };

  const whatsappUrl = (message) => config.whatsappNumber
    ? `https://wa.me/${config.whatsappNumber}?text=${encodeURIComponent(message)}`
    : "#";

  const setLink = (link, message) => {
    if (!link) return;
    if (!config.whatsappNumber) {
      link.href = "#";
      link.setAttribute("aria-disabled", "true");
      return;
    }
    link.href = whatsappUrl(message);
    link.removeAttribute("aria-disabled");
  };

  const simpleMessage = (card, option) => {
    const product = cardData.get(card);
    return `${config.messageStart || "Salam Qrichlaty, je veux commander le"} ${product?.name || "Pack"} en ${option?.label || "poids à confirmer"}.`;
  };

  const setStatus = (message, state = "error") => {
    formError.textContent = message;
    formError.dataset.state = message ? state : "";
  };

  const renderFormWeights = () => {
    formWeights.replaceChildren();
    const product = cardData.get(selectedCard);

    (product?.options || []).forEach((option) => {
      const button = document.createElement("button");
      button.type = "button";
      button.textContent = option.label;
      button.dataset.orderWeight = "";
      button.dataset.variationId = String(option.id || 0);
      button.dataset.weight = option.label || "";
      button.dataset.price = option.price || "";
      button.dataset.priceValue = String(option.price_value || 0);
      button.disabled = !option.available;
      button.setAttribute("aria-pressed", String(selectedOption === option));
      button.addEventListener("click", () => {
        if (button.disabled) return;
        selectedOption = option;
        renderFormWeights();
        updateDraft();
        track("weight_selected", { pack: product?.name || "Pack", weight: option.label || "" });
      });
      formWeights.append(button);
    });
  };

  const updateDraft = () => {
    quantityOutput.textContent = String(quantity);
    setLink(selectedCard?.querySelector("[data-pack-order]"), simpleMessage(selectedCard, selectedOption));
    setLink(summaryWhatsApp, simpleMessage(selectedCard, selectedOption));
    if (!basket.length) {
      const product = cardData.get(selectedCard);
      if (mobileName) mobileName.textContent = `${product?.name || "Pack"} • ${selectedOption?.label || ""}`;
      if (mobilePrice) mobilePrice.textContent = formatTotal(Number.parseFloat(selectedOption?.price_value || 0));
    }
  };

  const selectedDelivery = () => deliveryZones[deliveryZone?.value || ""] || null;

  const quickOrderInView = () => {
    if (!quickOrder) return false;
    const rect = quickOrder.getBoundingClientRect();
    return rect.top < window.innerHeight - 86 && rect.bottom > 120;
  };

  const syncMobileBar = () => {
    if (!mobileBar) return;
    const visible = mobileMedia.matches
      && basket.length > 0
      && window.scrollY > 420
      && !quickOrderInView();

    mobileBar.classList.toggle("is-visible", visible);
    mobileBar.setAttribute("aria-hidden", String(!visible));
  };

  const hideMobileBar = () => {
    if (!mobileBar) return;
    mobileBar.classList.remove("is-visible");
    mobileBar.setAttribute("aria-hidden", "true");
  };

  const requestMobileBarSync = () => {
    if (!mobileBar || mobileBarFrame) return;
    mobileBarFrame = window.requestAnimationFrame(() => {
      mobileBarFrame = 0;
      syncMobileBar();
    });
  };

  const updateMobileBasketCopy = (total) => {
    if (!mobileName && !mobilePrice) return;

    if (!basket.length) {
      const product = cardData.get(selectedCard);
      if (mobileName) mobileName.textContent = `${product?.name || "Pack"} • ${selectedOption?.label || ""}`;
      if (mobilePrice) mobilePrice.textContent = formatTotal(Number.parseFloat(selectedOption?.price_value || 0));
      return;
    }

    const totalQuantity = basket.reduce((sum, line) => sum + line.quantity, 0);
    const firstLine = basket[0];
    if (mobileName) {
      mobileName.textContent = basket.length === 1 && totalQuantity === 1
        ? `${firstLine.name} • ${firstLine.weight}`
        : `${totalQuantity} packs en attente`;
    }
    if (mobilePrice) mobilePrice.textContent = formatTotal(total);
  };

  const updateDelivery = () => {
    const zone = selectedDelivery();
    const isOther = deliveryZone?.value === "other";
    if (otherCityWrap) otherCityWrap.hidden = !isOther;
    if (cityField instanceof HTMLInputElement) {
      cityField.required = isOther;
      if (isOther && ["Casablanca", "Rabat"].includes(cityField.value)) cityField.value = "";
      if (!isOther) cityField.value = zone?.city || zone?.label || "";
    }
    if (summaryDelivery) {
      summaryDelivery.textContent = zone ? `${zone.label} — ${formatTotal(Number(zone.fee || 0))}` : "Choisissez votre zone";
    }
    if (summaryEta) {
      summaryEta.hidden = !zone;
      summaryEta.textContent = zone ? `Livraison estimée : ${zone.eta}` : "";
    }
    renderBasket();
  };

  const setStep = (step) => {
    activeStep = step === 2 ? 2 : 1;
    stepPanels.forEach((panel) => {
      const active = Number.parseInt(panel.dataset.orderStep || "1", 10) === activeStep;
      panel.hidden = !active;
      panel.classList.toggle("is-active", active);
    });
    if (progress) progress.textContent = `Étape ${activeStep} sur 2`;
    if (confirmButton) {
      confirmButton.textContent = activeStep === 1
        ? (confirmButton.dataset.nextLabel || "Continuer")
        : (confirmButton.dataset.confirmLabel || "Confirmer ma commande");
    }
  };

  const selectPack = (card, options = {}) => {
    if (!card) return;

    selectedCard = card;
    selectedOption = preferredOption(card);
    quantity = 1;
    cards.forEach((candidate) => {
      const active = candidate === card;
      candidate.classList.toggle("is-selected", active);
      candidate.setAttribute("data-selected", String(active));
    });
    packSelect.value = card.dataset.packIndex || "0";
    renderFormWeights();
    updateDraft();
    setStatus("");

    if (options.scroll && quickOrder) {
      track("pack_selected", { pack: cardData.get(card)?.name || "Pack" });
      const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
      quickOrder.scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth", block: "start" });
    }
  };

  const renderBasket = () => {
    orderLines.replaceChildren();
    let total = 0;

    if (!basket.length) {
      const empty = document.createElement("p");
      empty.className = "order-summary__empty";
      empty.dataset.orderEmpty = "";
      empty.textContent = "Ajoutez un ou plusieurs packs à votre commande.";
      orderLines.append(empty);
    }

    basket.forEach((line) => {
      const lineTotal = line.priceValue * line.quantity;
      total += lineTotal;

      const item = document.createElement("div");
      item.className = "order-summary__line";
      item.dataset.orderLine = line.key;

      const copy = document.createElement("div");
      copy.className = "order-summary__line-copy";
      const title = document.createElement("strong");
      title.textContent = `${line.name}${line.arabic ? ` / ${line.arabic}` : ""}`;
      const meta = document.createElement("span");
      meta.textContent = `${line.weight} × ${line.quantity}`;
      copy.append(title, meta);

      const actions = document.createElement("div");
      actions.className = "order-summary__line-actions";
      const price = document.createElement("strong");
      price.textContent = formatTotal(lineTotal);
      const remove = document.createElement("button");
      remove.type = "button";
      remove.textContent = "Retirer";
      remove.setAttribute("aria-label", `Retirer ${line.name} ${line.weight}`);
      remove.addEventListener("click", () => {
        basket = basket.filter((candidate) => candidate.key !== line.key);
        renderBasket();
      });
      actions.append(price, remove);
      item.append(copy, actions);
      orderLines.append(item);
    });

    const zone = selectedDelivery();
    const deliveryFee = basket.length && zone ? Number(zone.fee || 0) : 0;
    const totalWithDelivery = total + deliveryFee;
    summaryTotal.textContent = formatTotal(totalWithDelivery);
    updateMobileBasketCopy(totalWithDelivery);
    syncMobileBar();
  };

  const addDraftToBasket = (options = {}) => {
    const product = cardData.get(selectedCard);
    if (!product || !selectedOption) {
      setStatus("Choisissez un pack et un poids disponible.");
      return false;
    }

    const key = `${product.index}:${selectedOption.id || selectedOption.label}`;
    const existing = basket.find((line) => line.key === key);
    if (existing) {
      existing.quantity = Math.min(99, existing.quantity + quantity);
    } else {
      basket.push({
        key,
        productId: product.productId,
        variationId: selectedOption.id || 0,
        name: product.name,
        arabic: product.arabic,
        weight: selectedOption.label,
        quantity,
        priceValue: Number.parseFloat(selectedOption.price_value || 0),
      });
    }
    renderBasket();
    if (!options.silent) {
      setStatus("Pack ajouté à la commande.", "success");
    }
    return true;
  };

  const initializeCarousel = (carousel) => {
    const slides = Array.from(carousel.querySelectorAll("[data-carousel-slide]"));
    const dots = Array.from(carousel.querySelectorAll("[data-carousel-dot]"));
    if (slides.length < 2) return;
    let current = 0;
    let pointerStart = null;

    const show = (index) => {
      current = (index + slides.length) % slides.length;
      slides.forEach((slide, slideIndex) => {
        const active = slideIndex === current;
        slide.classList.toggle("is-active", active);
        slide.setAttribute("aria-hidden", String(!active));
      });
      dots.forEach((dot, dotIndex) => dot.setAttribute("aria-pressed", String(dotIndex === current)));
    };

    carousel.querySelector("[data-carousel-previous]")?.addEventListener("click", () => show(current - 1));
    carousel.querySelector("[data-carousel-next]")?.addEventListener("click", () => show(current + 1));
    dots.forEach((dot, index) => dot.addEventListener("click", () => show(index)));
    carousel.addEventListener("pointerdown", (event) => {
      pointerStart = event.clientX;
    });
    carousel.addEventListener("pointerup", (event) => {
      if (pointerStart === null) return;
      const distance = event.clientX - pointerStart;
      pointerStart = null;
      if (Math.abs(distance) > 45) show(current + (distance < 0 ? 1 : -1));
    });
    show(0);
  };

  cards.forEach((card) => {
    const option = preferredOption(card);
    setLink(card.querySelector("[data-pack-order]"), simpleMessage(card, option));
    card.querySelector("[data-choose-pack]")?.addEventListener("click", () => selectPack(card, { scroll: true }));
    card.querySelectorAll("[data-pack-carousel]").forEach(initializeCarousel);
    card.querySelector("[data-pack-order]")?.addEventListener("click", () => track("whatsapp_clicked", { location: "pack_card", pack: cardData.get(card)?.name || "Pack" }));
  });

  summaryWhatsApp?.addEventListener("click", () => track("whatsapp_clicked", { location: "order_summary" }));

  packSelect.addEventListener("change", () => selectPack(cards[Number.parseInt(packSelect.value, 10)] || cards[0]));
  form.querySelector("[data-quantity-minus]")?.addEventListener("click", () => {
    quantity = Math.max(1, quantity - 1);
    updateDraft();
  });
  form.querySelector("[data-quantity-plus]")?.addEventListener("click", () => {
    quantity = Math.min(99, quantity + 1);
    updateDraft();
  });
  form.querySelector("[data-add-order-line]")?.addEventListener("click", addDraftToBasket);

  const setError = (field, message) => {
    const error = form.querySelector(`[data-error-for="${field.name}"]`);
    field.setAttribute("aria-invalid", String(Boolean(message)));
    if (error) error.textContent = message;
  };

  const validateStepOne = () => {
    if (!basket.length) addDraftToBasket({ silent: true });
    let firstInvalid = null;
    if (deliveryZone instanceof HTMLSelectElement) {
      const invalid = !deliveryZone.value || !selectedDelivery();
      setError(deliveryZone, invalid ? "Veuillez choisir votre zone de livraison." : "");
      if (invalid) firstInvalid = deliveryZone;
    }
    if (deliveryZone?.value === "other" && cityField instanceof HTMLInputElement) {
      const invalid = !cityField.value.trim();
      setError(cityField, invalid ? "Veuillez saisir votre ville." : "");
      if (invalid && !firstInvalid) firstInvalid = cityField;
    }
    if (!basket.length) setStatus("Ajoutez au moins un pack à votre commande.");
    firstInvalid?.focus();
    return !firstInvalid && basket.length > 0;
  };

  const validate = () => {
    const messages = {
      name: "Veuillez saisir votre nom complet.",
      phone: "Veuillez saisir un numéro de téléphone marocain valide.",
      city: "Veuillez saisir votre ville.",
      address: "Veuillez saisir votre adresse complète.",
      email: "Veuillez vérifier votre adresse email.",
    };
    let firstInvalid = null;

    ["name", "phone", "address", "email"].forEach((name) => {
      const field = form.elements.namedItem(name);
      if (!(field instanceof HTMLInputElement)) return;

      const value = field.value.trim();
      let invalid = field.required && !value;
      if (name === "phone" && value) {
        const digits = value.replace(/\D/g, "");
        invalid = digits.length < 9 || digits.length > 12;
      }
      if (name === "email" && value && field.validity.typeMismatch) invalid = true;
      setError(field, invalid ? messages[name] : "");
      if (invalid && !firstInvalid) firstInvalid = field;
    });

    firstInvalid?.focus();
    return !firstInvalid;
  };

  form.querySelectorAll("input").forEach((field) => {
    field.addEventListener("input", () => {
      if (field.getAttribute("aria-invalid") === "true") setError(field, "");
      setStatus("");
    });
  });

  let phoneTracked = false;
  form.elements.namedItem("phone")?.addEventListener("blur", (event) => {
    if (!phoneTracked && event.currentTarget.value.trim()) {
      phoneTracked = true;
      track("phone_entered");
    }
  });

  deliveryZone?.addEventListener("change", () => {
    setError(deliveryZone, "");
    setStatus("");
    updateDelivery();
  });

  form.querySelector("[data-order-next]")?.addEventListener("click", () => {
    if (!validateStepOne()) return;
    track("checkout_started", { item_count: basket.length, delivery_zone: deliveryZone?.value || "" });
    setStep(2);
    hideMobileBar();
    quickOrder?.scrollIntoView({ behavior: window.matchMedia("(prefers-reduced-motion: reduce)").matches ? "auto" : "smooth", block: "start" });
    form.elements.namedItem("name")?.focus();
  });

  form.querySelector("[data-order-back]")?.addEventListener("click", () => setStep(1));
  mobileOrderButton?.addEventListener("click", () => {
    hideMobileBar();
    quickOrder?.scrollIntoView({ behavior: window.matchMedia("(prefers-reduced-motion: reduce)").matches ? "auto" : "smooth", block: "start" });
  });

  window.addEventListener("scroll", requestMobileBarSync, { passive: true });
  window.addEventListener("resize", requestMobileBarSync);
  if (typeof mobileMedia.addEventListener === "function") {
    mobileMedia.addEventListener("change", requestMobileBarSync);
  } else {
    mobileMedia.addListener?.(requestMobileBarSync);
  }

  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    if (activeStep === 1) {
      if (validateStepOne()) setStep(2);
      return;
    }
    if (!validateStepOne() || !validate()) return;

    const data = new FormData(form);
    const originalLabel = confirmButton?.textContent || "Confirmer la commande";

    data.append("action", "qrichlaty_create_order");
    data.append("nonce", config.orderNonce || "");
    data.append("items", JSON.stringify(basket.map((line) => ({
      product_id: Number.parseInt(line.productId, 10),
      variation_id: Number.parseInt(line.variationId, 10),
      quantity: line.quantity,
    }))));

    if (confirmButton) {
      confirmButton.disabled = true;
      confirmButton.textContent = config.creatingLabel || "Création de la commande…";
    }
    setStatus("");

    try {
      const response = await fetch(config.ajaxUrl, {
        method: "POST",
        credentials: "same-origin",
        body: data,
      });
      const result = await response.json();
      if (!response.ok || !result.success) {
        throw new Error(result?.data?.message || "La commande n’a pas pu être créée.");
      }

      const order = result.data;
      track("order_submitted", { order_id: order.order_id, total: order.total, item_count: basket.length });
      window.location.href = order.thank_you_url;
    } catch (error) {
      setStatus(error instanceof Error ? error.message : "La commande n’a pas pu être créée.");
      if (confirmButton) {
        confirmButton.disabled = false;
        confirmButton.textContent = originalLabel;
      }
    }
  });

  renderBasket();
  selectPack(selectedCard);
  setStep(1);
  updateDelivery();
})();
