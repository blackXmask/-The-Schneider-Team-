(() => {
  const sourceHost = "techpulsekorea.com";
  const routeUrl = (slug) => `?page=${encodeURIComponent(slug)}`;
  const escapeHtml = (value) => String(value ?? "").replace(/[&<>"']/g, (char) => ({
    "&": "&amp;",
    "<": "&lt;",
    ">": "&gt;",
    '"': "&quot;",
    "'": "&#39;"
  })[char]);
  const importedContentPromise = fetch("data/live-site-content.json")
    .then((response) => {
      if (!response.ok) throw new Error(`Content archive request failed: ${response.status}`);
      return response.json();
    })
    .catch((error) => {
      console.warn("The imported source archive could not be loaded.", error);
      return null;
    });
  const safeImportedHtml = (markup) => {
    const documentFragment = new DOMParser().parseFromString(markup || "", "text/html").body;
    const allowedTags = new Set(["a", "article", "b", "blockquote", "br", "caption", "code", "dd", "div", "dl", "dt", "em", "figcaption", "figure", "h2", "h3", "h4", "h5", "h6", "hr", "i", "img", "li", "ol", "p", "picture", "pre", "section", "small", "source", "span", "strong", "sub", "sup", "table", "tbody", "td", "tfoot", "th", "thead", "tr", "u", "ul"]);
    const blockedTags = new Set(["embed", "form", "iframe", "object", "script", "style", "svg"]);
    const allowedAttributes = new Set(["alt", "class", "colspan", "height", "href", "id", "loading", "rowspan", "src", "target", "title", "width"]);
    for (const element of [...documentFragment.querySelectorAll("*")]) {
      if (blockedTags.has(element.tagName.toLowerCase())) {
        element.remove();
        continue;
      }
      if (!allowedTags.has(element.tagName.toLowerCase())) {
        element.replaceWith(...element.childNodes);
        continue;
      }
      for (const attribute of [...element.attributes]) {
        if (!allowedAttributes.has(attribute.name.toLowerCase())) element.removeAttribute(attribute.name);
      }
      for (const name of ["href", "src"]) {
        const value = element.getAttribute(name);
        if (!value) continue;
        const url = new URL(value, location.href);
        if (!["http:", "https:", "mailto:", "tel:"].includes(url.protocol)) {
          element.removeAttribute(name);
        } else if (
          name === "href"
          && url.hostname.replace(/^www\./, "") === sourceHost
          && !url.pathname.startsWith("/wp-content/")
          && !url.pathname.startsWith("/wp-includes/")
          && !url.pathname.startsWith("/cdn-cgi/")
          && !/\.[a-z0-9]{2,6}$/i.test(url.pathname)
        ) {
          element.setAttribute("href", routeUrl(slugFromUrl(url)));
        }
      }
      if (element.tagName.toLowerCase() === "a" && element.getAttribute("target") === "_blank") {
        element.setAttribute("rel", "noopener noreferrer");
      }
    }
    return documentFragment.innerHTML;
  };
  const markUnavailableImage = (image) => {
    const placeholder = document.createElement("span");
    placeholder.className = "site-page-image-unavailable";
    placeholder.setAttribute("role", "img");
    const label = image.alt
      ? `${image.alt} · Original image could not be copied`
      : "Original image could not be copied";
    placeholder.setAttribute("aria-label", label);
    placeholder.textContent = label;
    image.replaceWith(placeholder);
  };
  const watchImportedImages = (container) => {
    container?.querySelectorAll("img").forEach((image) => {
      if (image.complete && image.naturalWidth === 0) {
        markUnavailableImage(image);
      } else {
        image.addEventListener("error", () => markUnavailableImage(image), { once: true });
      }
    });
  };
  const revealRoutedContent = (container) => {
    if (!container || window.matchMedia("(prefers-reduced-motion: reduce)").matches || !("IntersectionObserver" in window)) return;
    const targets = container.querySelectorAll(".site-page-header,.site-page-panel,.site-page-card,.site-page-area-group,.site-page-actions");
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.remove("reveal-pending");
          entry.target.classList.add("visible");
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1, rootMargin: "0px 0px -32px" });
    targets.forEach((element, index) => {
      element.classList.add("reveal", "reveal-pending");
      element.style.transitionDelay = `${Math.min(index % 4, 3) * 65}ms`;
      observer.observe(element);
    });
  };
  const slugFromUrl = (url) => {
    const parts = url.pathname.split("/").filter(Boolean);
    return decodeURIComponent(parts.at(-1) || "home");
  };
  const normalizeSlug = (slug) => {
    try {
      return decodeURIComponent(slug);
    } catch {
      return slug;
    }
  };
  const pageEntries = new Map();
  const sourceLinks = [...document.querySelectorAll("a[href]")].filter((link) =>
    new URL(link.href, location.href).hostname.replace(/^www\./, "") === sourceHost
  );

  for (const link of sourceLinks) {
    const url = new URL(link.href, location.href);
    const slug = slugFromUrl(url);
    const card = link.closest(".lead,.side-story,.info-card,.team-card") || link;
    const title = card.querySelector("h3,strong,h2")?.innerText.replace(/\s+/g, " ").trim()
      || link.getAttribute("aria-label")
      || link.textContent.trim();
    const description = card.querySelector("p")?.textContent.trim() || "";
    const image = card.querySelector("img")?.src || "";
    const section = link.closest("section")?.id || "";
    const kind = card.classList.contains("team-card") ? "profile" : section === "seminars" ? "seminar" : "article";
    const role = card.querySelector(".tag")?.textContent.trim()
      || (kind === "profile" ? card.querySelector("span")?.textContent.trim() : "")
      || "";
    if (!pageEntries.has(slug)) pageEntries.set(slug, { title, description, image, role, kind });
    link.href = routeUrl(slug);
    link.removeAttribute("target");
    link.removeAttribute("rel");
  }

  document.querySelectorAll('a[href^="#"]').forEach((link) => {
    if (link.getAttribute("href") === "#reader" || link.hasAttribute("data-reader")) return;
    const fragment = link.getAttribute("href").slice(1);
    if (fragment) link.href = `${routeUrl("home")}#${encodeURIComponent(fragment)}`;
  });

  const servicePages = {
    residential: {
      title: "Residential homes",
      eyebrow: "Residential",
      description: "Explore residential buying and selling services across the Washington metropolitan area.",
      kind: "listing"
    },
    buy: {
      title: "Buying a home",
      eyebrow: "Buyer services",
      description: "Get support with planning, choosing an area, preparing an offer, inspections, financing, and closing.",
      kind: "consult"
    },
    selling: {
      title: "Selling a home",
      eyebrow: "Seller services",
      description: "Discuss pricing, preparation, marketing, offers, and the steps from listing through closing.",
      kind: "consult"
    },
    properties: {
      title: "Property search",
      eyebrow: "Find a home",
      description: "Tell the team what you are looking for and request current options for your preferred area and budget.",
      kind: "listing"
    },
    "perfect-home-finder": {
      title: "Perfect Home Finder",
      eyebrow: "Personalized search",
      description: "Share your budget, target areas, timing, and must-have features so the team can help narrow your search.",
      kind: "finder"
    },
    "whats-my-home-worth": {
      title: "What is my home worth?",
      eyebrow: "Home valuation",
      description: "Request a property review. A valuation requires a property address and a current market analysis from an agent.",
      kind: "valuation"
    },
    "mortgage-calculator": {
      title: "Mortgage payment calculator",
      eyebrow: "Planning tool",
      description: "Estimate principal and interest from a purchase price, down payment, interest rate, and loan term.",
      kind: "calculator"
    },
    "commercial-for-sale": {
      title: "Commercial real estate",
      eyebrow: "Commercial",
      description: "Request information about commercial property and investment opportunities in the service area.",
      kind: "listing"
    },
    business: {
      title: "Businesses for sale",
      eyebrow: "Business opportunities",
      description: "Contact the team to discuss business listings and acquisition requirements.",
      kind: "listing"
    },
    "recent-properties": {
      title: "Recent properties",
      eyebrow: "Property search",
      description: "Ask for current listing information. Availability and prices change and should be confirmed with an agent.",
      kind: "listing"
    },
    "recently-sold": {
      title: "Recently sold",
      eyebrow: "Market activity",
      description: "Request recent sales information for a particular neighborhood or property type.",
      kind: "listing"
    },
    virginia: {
      title: "Virginia communities",
      eyebrow: "Service areas",
      description: "The team serves communities including Fairfax, Loudoun, Prince William, Arlington, Stafford, Spotsylvania, and Fauquier.",
      kind: "area"
    },
    maryland: {
      title: "Maryland communities",
      eyebrow: "Service areas",
      description: "The team serves communities including Howard, Montgomery, Anne Arundel, Prince George's, Baltimore, and Frederick.",
      kind: "area"
    },
    "washington-d-c": {
      title: "Washington, D.C.",
      eyebrow: "Service areas",
      description: "Request guidance for Washington, D.C. and nearby metropolitan communities.",
      kind: "area"
    },
    "our-areas": {
      title: "Featured communities",
      eyebrow: "Service areas",
      description: "Explore McLean, Bethesda, Potomac, Reston, Ashburn, Vienna, Rockville, and surrounding communities.",
      kind: "area"
    },
    "our-agents": {
      title: "Meet the team",
      eyebrow: "The Schneider Team",
      description: "Meet the local real estate professionals serving clients across the Washington metropolitan area.",
      kind: "agents"
    },
    seminars: {
      title: "Seminars and home tours",
      eyebrow: "The Schneider Team",
      description: "Browse the seminar titles and summaries preserved from the original homepage.",
      kind: "seminars"
    },
    news: {
      title: "News and articles",
      eyebrow: "Editorial",
      description: "Browse the current articles and request migration of the complete original archive.",
      kind: "news"
    },
    registration: {
      title: "Reader and company registration",
      eyebrow: "Registration",
      description: "Provide company and contact details and attach supporting documents for review.",
      kind: "registration"
    },
    "paper-subscription": {
      title: "Paper and digital journal subscription",
      eyebrow: "Journal subscription",
      description: "Register your organization and contact details to request print or digital journal updates.",
      kind: "subscription"
    },
    contact: {
      title: "Contact the team",
      eyebrow: "The Schneider Team",
      description: "Contact the team to discuss a home purchase, sale, community, or publication question.",
      kind: "contact"
    }
  };

  const localLink = (slug, label) => `<a class="btn" href="${routeUrl(slug)}">${label}</a>`;
  const formMarkup = (kind) => {
    const registration = kind === "registration";
    const subscription = kind === "subscription";
    const finder = kind === "finder";
    const valuation = kind === "valuation";
    const fields = registration || subscription
      ? `<label>Company name <input name="company" type="text"></label><label>Full name <input name="name" type="text" required></label><label>Email <input name="email" type="email" required></label>${registration ? '<label>Phone <input name="phone" type="tel"></label><label class="full">Supporting file <input name="file" type="file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"></label>' : '<label>Subscription type <select name="format"><option>Digital</option><option>Print</option><option>Digital and print</option></select></label>'}`
      : `<label>Full name <input name="name" type="text" required></label><label>Email <input name="email" type="email" required></label>${valuation ? '<label class="full">Property address <input name="address" type="text" required></label>' : '<label>Phone <input name="phone" type="tel"></label>'}${finder ? '<label>Budget <input name="budget" type="number" min="0"></label><label>Preferred areas <input name="areas" type="text"></label><label class="full">What are you looking for? <textarea name="requirements" rows="4"></textarea></label>' : valuation ? '<label class="full">Additional details <textarea name="details" rows="4"></textarea></label>' : '<label class="full">How can we help? <textarea name="message" rows="4"></textarea></label>'}`;
    const submit = registration ? "Submit registration" : subscription ? "Request subscription" : valuation ? "Request valuation" : "Request a consultation";
    return `<form class="site-page-form" data-demo-form novalidate>${fields}<div class="full"><button class="btn primary" type="submit">${submit} →</button><p class="site-page-form-status" role="status" aria-live="polite"></p></div></form>`;
  };

  const articleCards = () => [...pageEntries.entries()]
    .filter(([slug, entry]) => entry.kind === "article" && !servicePages[slug])
    .map(([slug, entry]) => `<a class="site-page-card" href="${routeUrl(slug)}">${entry.image ? `<img src="${escapeHtml(entry.image)}" alt="">` : ""}<span class="eyebrow">${escapeHtml(entry.role || "Article")}</span><h2>${escapeHtml(entry.title)}</h2><p>${escapeHtml(entry.description)}</p><span>Read preview →</span></a>`)
    .join("");

  const agentCards = () => [...pageEntries.entries()]
    .filter(([, entry]) => entry.kind === "profile")
    .map(([slug, entry]) => `<a class="site-page-card" href="${routeUrl(slug)}">${entry.image ? `<img src="${escapeHtml(entry.image)}" alt="">` : ""}<h2>${escapeHtml(entry.title)}</h2><p>${escapeHtml(entry.role || "Real estate agent")}</p></a>`)
    .join("");

  const getContent = (slug) => {
    const known = servicePages[slug];
    if (known) {
      let body = "";
      if (["listing"].includes(known.kind)) {
        body = `<div class="site-page-panel"><h2>Request current availability</h2><p class="site-page-note">A live listing feed is not connected in this preview. No sample or invented properties are shown. Contact the team for current inventory.</p><div class="site-page-actions">${localLink("contact", "Request listings →")}</div></div>`;
      } else if (known.kind === "calculator") {
        body = `<div class="site-page-panel"><h2>Monthly payment estimate</h2><form class="site-page-form" id="mortgage-form"><label>Purchase price ($) <input name="price" type="number" min="0" value="650000" required></label><label>Down payment ($) <input name="down" type="number" min="0" value="130000" required></label><label>Annual interest rate (%) <input name="rate" type="number" min="0" step="0.01" value="6.5" required></label><label>Loan term (years) <select name="years"><option>15</option><option selected>30</option></select></label><div class="full"><button class="btn primary" type="submit">Calculate payment</button><p id="mortgage-result" class="site-page-result" aria-live="polite"></p><p class="site-page-note">Estimate is principal and interest only. Taxes, insurance, HOA fees, PMI, and lender terms are not included.</p></div></form></div>`;
      } else if (["consult", "finder", "valuation", "registration", "subscription", "contact"].includes(known.kind)) {
        body = `<div class="site-page-panel"><h2>${known.kind === "registration" ? "Registration details" : known.kind === "subscription" ? "Subscription details" : "Tell us how to reach you"}</h2><p class="site-page-note">This preview validates the form but does not send email or store submissions/files. Connect a secure WordPress form service before collecting real information.</p>${formMarkup(known.kind)}</div>`;
      } else if (known.kind === "area") {
        body = `<div class="site-page-panel"><h2>How we can help</h2><p>Tell us the community, home type, budget, and timing that matter to you. We can then discuss local buying and selling options.</p><div class="site-page-actions">${localLink("contact", "Ask about this area →")}${localLink("our-areas", "All service areas")}</div></div>`;
        if (slug === "our-areas") body += '<div id="imported-area-directory"></div>';
      } else if (known.kind === "agents") {
        body = `<div class="site-page-grid">${agentCards()}</div>`;
      } else if (known.kind === "news") {
        body = `<div class="site-page-grid">${articleCards()}</div><p class="site-page-note">The cards show source titles and excerpts available in this preview. Import the original article content before launch; no new AI-written articles are included.</p>`;
      } else if (known.kind === "seminars") {
        const seminars = [...pageEntries.entries()].filter(([, entry]) => entry.kind === "seminar");
        body = `<div class="site-page-grid">${seminars.map(([seminarSlug, entry]) => `<a class="site-page-card" href="${routeUrl(seminarSlug)}">${entry.image ? `<img src="${escapeHtml(entry.image)}" alt="">` : ""}<h2>${escapeHtml(entry.title)}</h2><p>${escapeHtml(entry.description)}</p></a>`).join("")}</div>`;
      }
      if (known.kind === "contact") {
        body += `<div class="site-page-panel"><h2>Direct contact</h2><p>Realty One Group Capital · 7925 Jones Branch Dr #3100 / #4275 · McLean, VA 22102</p><div class="site-page-actions"><a class="btn" href="mailto:k@dwellwashington.com">Email the team</a><a class="btn" href="tel:7039285990">703-928-5990</a><a class="btn" href="https://www.google.com/maps/search/?api=1&amp;query=7925+Jones+Branch+Dr%2C+McLean%2C+VA+22102" target="_blank" rel="noopener">Directions ↗</a></div></div>`;
      }
      return { title: known.title, eyebrow: known.eyebrow, description: known.description, body };
    }

    const entry = pageEntries.get(slug);
    if (entry) {
      const notice = entry.kind === "profile"
        ? "This local profile preserves the name and role shown on the homepage. Add the agent's approved biography and contact details in WordPress."
        : entry.kind === "seminar"
          ? "This page preserves the seminar title and summary from the homepage. Add the original event details or recording before launch."
          : "This page preserves the article title and excerpt shown on the homepage. Import the original article body before launch; this preview does not invent replacement editorial content.";
      const image = entry.image ? `<img class="site-page-featured" src="${escapeHtml(entry.image)}" alt="">` : "";
      return {
        title: entry.title,
        eyebrow: entry.role || (entry.kind === "seminar" ? "Seminar" : "TechPulse Korea archive"),
        description: entry.description,
        body: `<div class="site-page-panel">${image}<p class="site-page-note">${escapeHtml(notice)}</p><div class="site-page-actions">${localLink(entry.kind === "profile" ? "our-agents" : entry.kind === "seminar" ? "home" : "news", entry.kind === "profile" ? "Meet the team →" : entry.kind === "seminar" ? "Back to homepage →" : "Browse all articles →")}${localLink("contact", "Contact the team →")}</div></div>`
      };
    }

    const title = slug.split("-").filter(Boolean).map((part) => part.charAt(0).toUpperCase() + part.slice(1)).join(" ") || "Page";
    return {
      title,
      eyebrow: "TechPulse Korea",
      description: "This page is part of the rebuilt website.",
      body: `<div class="site-page-panel"><p class="site-page-note">This page is not part of the current content inventory. Add its approved content in WordPress.</p><div class="site-page-actions">${localLink("home", "Back to homepage")}${localLink("contact", "Contact the team")}</div></div>`
    };
  };

  const setCurrentNavigation = (slug) => {
    const currentSlug = slug === "home" ? "home"
      : servicePages[slug] ? slug
      : pageEntries.get(slug)?.kind === "profile" ? "our-agents"
        : pageEntries.get(slug)?.kind === "seminar" ? "seminars"
          : "news";
    document.querySelectorAll(".navrow a[href]").forEach((link) => {
      const url = new URL(link.href, location.href);
      const linkSlug = url.searchParams.get("page");
      if (linkSlug === currentSlug) link.setAttribute("aria-current", "page");
      else link.removeAttribute("aria-current");
    });
  };

  const renderPage = (slug) => {
    const page = getContent(slug);
    const main = document.querySelector("main");
    if (!main) return;
    main.outerHTML = `<main id="top" class="site-page"><div class="wrap"><p class="eyebrow"><a href="${routeUrl("home")}#top">Home</a> / ${escapeHtml(page.eyebrow)}</p><header class="site-page-header"><h1>${escapeHtml(page.title)}</h1><p>${escapeHtml(page.description)}</p></header>${page.body}<div class="site-page-actions">${localLink("home", "Back to homepage")}${localLink("contact", "Contact →")}</div></div></main>`;
    document.title = `${page.title} | 华府安家`;
    revealRoutedContent(document.querySelector("main.site-page"));
    setCurrentNavigation(slug);

    document.querySelectorAll("form[data-demo-form]").forEach((form) => {
      form.addEventListener("submit", (event) => {
        event.preventDefault();
        const status = form.querySelector(".site-page-form-status");
        if (!form.checkValidity()) {
          form.reportValidity();
          if (status) status.textContent = "Please complete the required fields with valid information.";
          return;
        }
        if (status) status.textContent = "Preview only: nothing was sent or saved. Configure a secure form service before launch.";
        form.reset();
      });
    });

    const mortgageForm = document.querySelector("#mortgage-form");
    if (mortgageForm) {
      const calculate = (event) => {
        event?.preventDefault();
        const values = new FormData(mortgageForm);
        const principal = Number(values.get("price")) - Number(values.get("down"));
        const monthlyRate = Number(values.get("rate")) / 1200;
        const months = Number(values.get("years")) * 12;
        if (principal < 0 || !Number.isFinite(principal)) {
          document.querySelector("#mortgage-result").textContent = "Down payment must not exceed the purchase price.";
          return;
        }
        const payment = monthlyRate === 0
          ? principal / months
          : principal * monthlyRate / (1 - (1 + monthlyRate) ** -months);
        document.querySelector("#mortgage-result").textContent = `Estimated monthly principal and interest: $${payment.toLocaleString("en-US", { maximumFractionDigits: 2 })}`;
      };
      mortgageForm.addEventListener("submit", calculate);
      mortgageForm.querySelectorAll("input,select").forEach((field) => field.addEventListener("input", calculate));
      calculate();
    }
  };

  const renderImportedPage = (record) => {
    const main = document.querySelector("main");
    if (!main) return;
    const kind = pageEntries.get(normalizeSlug(record.slug))?.kind || "article";
    const parentSlug = kind === "profile" ? "our-agents" : kind === "seminar" ? "seminars" : "news";
    const parentLabel = kind === "profile" ? "Our team" : kind === "seminar" ? "Seminars" : "Editorial archive";
    const parentAction = kind === "profile" ? "Meet the team →" : kind === "seminar" ? "Browse seminars →" : "Browse all articles →";
    const content = safeImportedHtml(record.content);
    const image = record.featured_image
      ? `<img class="site-page-featured" src="${escapeHtml(record.featured_image)}" alt="">`
      : "";
    const description = new DOMParser().parseFromString(record.excerpt || "", "text/html").body.textContent.trim();
    const date = kind === "article"
      ? `<time datetime="${escapeHtml(record.date)}">${escapeHtml(record.date.slice(0, 10))}</time>`
      : "";
    main.outerHTML = `<main id="top" class="site-page"><div class="wrap"><p class="eyebrow"><a href="${routeUrl("home")}#top">Home</a> / <a href="${routeUrl(parentSlug)}">${parentLabel}</a></p><header class="site-page-header"><h1>${escapeHtml(record.title)}</h1><p>${escapeHtml(description)}</p></header><article class="site-page-imported-content">${date}${image}${content}</article><div class="site-page-actions">${localLink(parentSlug, parentAction)}${localLink("contact", "Contact the team")}</div></div></main>`;
    watchImportedImages(document.querySelector(".site-page-imported-content"));
    revealRoutedContent(document.querySelector("main.site-page"));
    document.title = `${record.title} | 华府安家`;
    setCurrentNavigation(record.slug);
  };

  const renderImportedNews = (posts) => {
    const main = document.querySelector("main");
    if (!main) return;
    const pageNumber = Math.max(1, Number(new URLSearchParams(location.search).get("news-page")) || 1);
    const pageSize = 24;
    const pageCount = Math.max(1, Math.ceil(posts.length / pageSize));
    const currentPage = Math.min(pageNumber, pageCount);
    const cards = posts.slice((currentPage - 1) * pageSize, currentPage * pageSize).map((post) => {
      const image = post.featured_image
        ? `<img src="${escapeHtml(post.featured_image)}" alt="" loading="lazy">`
        : "";
      return `<a class="site-page-card" href="${routeUrl(post.slug)}">${image}<span class="eyebrow">${escapeHtml(post.date.slice(0, 10))}</span><h2>${escapeHtml(post.title)}</h2><div class="site-page-card-excerpt">${safeImportedHtml(post.excerpt)}</div><span>Read article →</span></a>`;
    }).join("");
    const pagination = Array.from({ length: pageCount }, (_, index) => {
      const page = index + 1;
      return `<a ${page === currentPage ? 'aria-current="page"' : ""} href="${routeUrl("news")}&news-page=${page}">${page}</a>`;
    }).join("");
    main.outerHTML = `<main id="top" class="site-page"><div class="wrap"><p class="eyebrow"><a href="${routeUrl("home")}#top">Home</a> / Editorial archive</p><header class="site-page-header"><h1>News and articles</h1><p>Published articles from the original TechPulse Korea archive.</p></header><div class="site-page-grid">${cards}</div><nav class="site-page-pagination" aria-label="Article pages">${pagination}</nav></div></main>`;
    watchImportedImages(document.querySelector(".site-page-grid"));
    revealRoutedContent(document.querySelector("main.site-page"));
    document.title = "News and articles | 华府安家";
    setCurrentNavigation("news");
  };

  const getImportedAreaDirectory = (archive) => {
    const sourceDirectory = archive.pages.find((record) => normalizeSlug(record.slug) === "our-areas");
    const pageBySlug = new Map(archive.pages.map((record) => [normalizeSlug(record.slug), record]));
    const groups = new Map();
    const routes = new Set();
    if (!sourceDirectory) return { groups, routes };

    const sourceDocument = new DOMParser().parseFromString(sourceDirectory.content || "", "text/html");
    for (const link of sourceDocument.querySelectorAll("a[href]")) {
      let url;
      try {
        url = new URL(link.getAttribute("href"), "https://techpulsekorea.com/");
      } catch {
        continue;
      }
      if (url.hostname.replace(/^www\./, "") !== sourceHost) continue;
      const pathParts = url.pathname.split("/").filter(Boolean).map(normalizeSlug);
      if (!pathParts.length) continue;
      const slug = pathParts.at(-1);
      const record = pageBySlug.get(slug);
      if (!record || servicePages[slug] || slug === "our-areas") continue;
      const groupSlug = pathParts.length > 1 ? pathParts.at(-2) : slug;
      const parentRecord = pageBySlug.get(groupSlug);
      const groupTitle = parentRecord?.title || groupSlug.split("-").map((part) => part[0]?.toUpperCase() + part.slice(1)).join(" ");
      if (!groups.has(groupSlug)) groups.set(groupSlug, { title: groupTitle, records: new Map() });
      groups.get(groupSlug).records.set(slug, record);
      routes.add(slug);
    }
    return { groups, routes };
  };

  const renderImportedAreaDirectory = (directory) => {
    const container = document.querySelector("#imported-area-directory");
    if (!container || !directory.groups.size) return;
    const sections = [...directory.groups.values()].map(({ title, records }) => {
      const cards = [...records.values()].map((record) => {
        const image = record.featured_image
          ? `<img src="${escapeHtml(record.featured_image)}" alt="" loading="lazy">`
          : "";
        return `<a class="site-page-card" href="${routeUrl(record.slug)}">${image}<span class="eyebrow">Area guide</span><h3>${escapeHtml(record.title)}</h3></a>`;
      }).join("");
      return `<section class="site-page-area-group"><h2>${escapeHtml(title)}</h2><div class="site-page-grid">${cards}</div></section>`;
    }).join("");
    container.innerHTML = `<section class="site-page-panel"><h2>County and community guides</h2><p class="site-page-note">Original community pages are available below. Live property listings, county IDX, sales statistics, and property maps are intentionally not included.</p></section>${sections}`;
    revealRoutedContent(container);
  };

  const renderImportedArea = (record) => {
    const main = document.querySelector("main");
    if (!main) return;
    const image = record.featured_image
      ? `<img class="site-page-featured" src="${escapeHtml(record.featured_image)}" alt="">`
      : "";
    main.outerHTML = `<main id="top" class="site-page"><div class="wrap"><p class="eyebrow"><a href="${routeUrl("home")}#top">Home</a> / <a href="${routeUrl("our-areas")}">Service areas</a></p><header class="site-page-header"><h1>${escapeHtml(record.title)}</h1><p>Washington metropolitan area guide</p></header>${image}<section class="site-page-panel"><p>This community page is preserved from the original site. Its live listings, county IDX, map, and changing market statistics are not included in this redesign.</p><div class="site-page-actions">${localLink("our-areas", "Browse all service areas →")}${localLink("contact", "Ask about this community")}</div></section></div></main>`;
    document.title = `${record.title} | 华府安家`;
    revealRoutedContent(document.querySelector("main.site-page"));
    setCurrentNavigation("our-areas");
  };

  const requestedPage = new URLSearchParams(location.search).get("page");
  if (requestedPage === "home") {
    history.replaceState(null, "", `${location.pathname}${location.hash}`);
    setCurrentNavigation("home");
  } else if (requestedPage) {
    if (typeof timer !== "undefined" && timer) {
      clearInterval(timer);
      timer = null;
    }
    renderPage(requestedPage);
    importedContentPromise.then((archive) => {
      if (!archive) return;
      const areaDirectory = getImportedAreaDirectory(archive);
      if (requestedPage === "our-areas") renderImportedAreaDirectory(areaDirectory);
      if (requestedPage === "news") {
        renderImportedNews(archive.posts);
        return;
      }
      if (servicePages[requestedPage]) return;
      const record = [...archive.posts, ...archive.pages].find((item) => normalizeSlug(item.slug) === normalizeSlug(requestedPage));
      if (record && areaDirectory.routes.has(normalizeSlug(requestedPage))) {
        renderImportedArea(record);
      } else if (record) {
        renderImportedPage(record);
      }
    });
  } else {
    setCurrentNavigation("home");
  }
})();
