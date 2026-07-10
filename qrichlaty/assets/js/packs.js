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
      });
      formWeights.append(button);
    });
  };

  const updateDraft = () => {
    quantityOutput.textContent = String(quantity);
    setLink(selectedCard?.querySelector("[data-pack-order]"), simpleMessage(selectedCard, selectedOption));
    setLink(summaryWhatsApp, simpleMessage(selectedCard, selectedOption));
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

    summaryTotal.textContent = formatTotal(total);
  };

  const addDraftToBasket = () => {
    const product = cardData.get(selectedCard);
    if (!product || !selectedOption) {
      setStatus("Choisissez un pack et un poids disponible.");
      return;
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
    setStatus("Pack ajouté à la commande.", "success");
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
  });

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

  const validate = () => {
    const messages = {
      name: "Veuillez saisir votre nom complet.",
      phone: "Veuillez saisir un numéro de téléphone marocain valide.",
      city: "Veuillez saisir votre ville.",
      address: "Veuillez saisir votre adresse complète.",
      email: "Veuillez vérifier votre adresse email.",
    };
    let firstInvalid = null;

    ["name", "phone", "city", "address", "email"].forEach((name) => {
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

    if (!basket.length) {
      setStatus("Ajoutez au moins un pack à votre commande.");
    }
    firstInvalid?.focus();
    return !firstInvalid && basket.length > 0;
  };

  form.querySelectorAll("input").forEach((field) => {
    field.addEventListener("input", () => {
      if (field.getAttribute("aria-invalid") === "true") setError(field, "");
      setStatus("");
    });
  });

  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    if (!validate()) return;
    if (!config.whatsappNumber) {
      setStatus(config.configurationError || "Le numéro WhatsApp doit être configuré.");
      return;
    }

    const data = new FormData(form);
    const confirmButton = document.querySelector("[data-order-confirm]");
    const originalLabel = confirmButton?.textContent || "Confirmer la commande";
    const whatsappWindow = window.open("", "_blank");
    if (whatsappWindow) whatsappWindow.opener = null;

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
      const lines = [config.confirmIntro || "Salam Qrichlaty, je veux confirmer une commande:"];
      lines.push(`Référence: ${order.reference}`);
      lines.push("Packs:");
      basket.forEach((line, index) => {
        lines.push(`${index + 1}. ${line.name} — ${line.weight} × ${line.quantity} — ${formatTotal(line.priceValue * line.quantity)}`);
      });
      lines.push(`Nom: ${String(data.get("name") || "").trim()}`);
      lines.push(`Téléphone: ${String(data.get("phone") || "").trim()}`);
      lines.push(`Ville: ${String(data.get("city") || "").trim()}`);
      lines.push(`Adresse: ${String(data.get("address") || "").trim()}`);
      const email = String(data.get("email") || "").trim();
      const notes = String(data.get("notes") || "").trim();
      if (email) lines.push(`Email: ${email}`);
      if (notes) lines.push(`Notes: ${notes}`);
      lines.push(`Total: ${order.total_display}`);
      lines.push("Paiement: à la livraison");

      const url = whatsappUrl(lines.join("\n"));
      if (whatsappWindow) {
        whatsappWindow.location.replace(url);
      } else {
        window.open(url, "_blank", "noopener,noreferrer");
      }

      window.setTimeout(() => {
        window.location.href = order.thank_you_url;
      }, 900);
    } catch (error) {
      whatsappWindow?.close();
      setStatus(error instanceof Error ? error.message : "La commande n’a pas pu être créée.");
      if (confirmButton) {
        confirmButton.disabled = false;
        confirmButton.textContent = originalLabel;
      }
    }
  });

  renderBasket();
  selectPack(selectedCard);
})();
