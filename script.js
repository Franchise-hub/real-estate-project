(function () {
  "use strict";

  /* ---------- Settings: change to your real number ---------- */
  var WHATSAPP_NUMBER = "2349012786222"; // country code + number, no "+" or spaces
  var waBase = "https://wa.me/" + WHATSAPP_NUMBER;

  /* ---------- Listings (edit, add or remove freely) ---------- */
  var U = function (id) { return "https://images.unsplash.com/photo-" + id + "?auto=format&fit=crop&w=1000&q=80"; };
  var PROPERTIES = window.PROPERTIES_DATA || [];
  var TYPE_LABEL = { sale: "For Sale", rent: "For Rent", shortlet: "Shortlet" };

  /* Budget slider scales per listing type (naira) */
  var BUDGET = {
    sale:     { min: 10000000, max: 500000000, step: 5000000, unit: "" },
    rent:     { min: 1000000,  max: 30000000,  step: 500000,  unit: "/yr" },
    shortlet: { min: 30000,    max: 300000,    step: 5000,    unit: "/night" }
  };

  var state = { type: "all", loc: "all", budget: null, kw: "", kind: "", savedOnly: false };

  /* ---------- Helpers ---------- */
  function $(s, r) { return (r || document).querySelector(s); }
  function $$(s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); }
  function naira(n) { return "\u20A6" + Number(n).toLocaleString("en-NG"); }
  function compact(n) {
    if (n >= 1000000) return "\u20A6" + (n / 1000000).toFixed(n % 1000000 ? 1 : 0).replace(/\.0$/, "") + "M";
    if (n >= 1000) return "\u20A6" + Math.round(n / 1000) + "k";
    return "\u20A6" + n;
  }
  function esc(s) { return String(s).replace(/[&<>"']/g, function (c) { return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]; }); }
  function waLink(text) { return waBase + (text ? "?text=" + encodeURIComponent(text) : ""); }

  /* ---------- WhatsApp links ---------- */
  $$("a[data-wa]").forEach(function (a) {
    var href = a.getAttribute("href") || "";
    var q = href.indexOf("?");
    a.setAttribute("href", waBase + (q > -1 ? href.slice(q) : ""));
  });
  $$("a[data-wa-agent]").forEach(function (a) {
    a.setAttribute("href", waLink("Hello Prime Haven, I'd like to speak with " + a.getAttribute("data-wa-agent") + "."));
  });

  /* ---------- Favourites (localStorage, safe if blocked) ---------- */
  var FAV_KEY = "primehaven_favs";
  var favs = [];
  try { favs = JSON.parse(localStorage.getItem(FAV_KEY)) || []; } catch (e) { favs = []; }
  if (!Array.isArray(favs)) favs = [];
  function saveFavs() { try { localStorage.setItem(FAV_KEY, JSON.stringify(favs)); } catch (e) { /* ignore */ } }
  function isFav(id) { return favs.indexOf(id) > -1; }

  /* ---------- Image fallback ---------- */
  function wireImages(root) {
    $$("img", root).forEach(function (img) {
      function fail() {
        if (img.parentElement.classList.contains("noimg")) return;
        img.parentElement.classList.add("noimg");
        var initial = img.parentElement.getAttribute("data-initial");
        if (initial) img.parentElement.textContent = initial;
        else img.style.display = "none";
      }
      img.addEventListener("error", fail);
      if (img.complete && img.naturalWidth === 0 && img.src) fail();
    });
  }
  wireImages(document);

  /* ---------- Icons ---------- */
  var ICON = {
    heart: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>',
    pin: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg>',
    bed: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 19v-8a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v8"/><path d="M3 15h18"/><path d="M7 9V6h10v3"/></svg>',
    bath: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4z"/><path d="M6 12V6a2 2 0 0 1 4 0"/><path d="M7 19l-1 2M17 19l1 2"/></svg>',
    area: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9V4h5M20 15v5h-5M4 4l6 6M20 20l-6-6"/></svg>'
  };

  /* ---------- Rendering ---------- */
  var grid = $("#propGrid");
  var note = $("#resultNote");

  function matches(p) {
    if (state.savedOnly && !isFav(p.id)) return false;
    if (state.type !== "all" && p.type !== state.type) return false;
    if (state.loc !== "all" && p.loc !== state.loc) return false;
    if (state.kind && p.kind !== state.kind) return false;
    if (state.budget !== null && p.price > state.budget) return false;
    if (state.kw) {
      var hay = [p.title, p.loc, p.area, p.kind, TYPE_LABEL[p.type]].join(" ").toLowerCase();
      var words = state.kw.toLowerCase().split(/\s+/).filter(Boolean);
      for (var i = 0; i < words.length; i++) if (hay.indexOf(words[i]) === -1) return false;
    }
    return true;
  }

  function cardHTML(p) {
    var fav = isFav(p.id);
    var period = p.period ? "<small>" + p.period + "</small>" : "";
    var enquiry = "Hello Prime Haven, I'm interested in: " + p.title + " (" + p.area + ", " + naira(p.price) + (p.period || "") + ").";
    return '' +
      '<article class="card" data-id="' + p.id + '">' +
        '<div style="position:relative">' +
          '<button class="photo" type="button" aria-label="View photos of ' + esc(p.title) + '">' +
            '<span class="img"><img src="' + p.imgs[0] + '" alt="' + esc(p.title + " in " + p.area) + '" loading="lazy"></span>' +
            '<span class="badge ' + p.type + '">' + TYPE_LABEL[p.type] + '</span>' +
            '<span class="photo-count">' + p.imgs.length + ' photos</span>' +
          '</button>' +
          '<button class="fav" type="button" aria-pressed="' + fav + '" aria-label="' + (fav ? "Remove " : "Save ") + esc(p.title) + (fav ? " from saved" : " to saved") + '">' + ICON.heart + '</button>' +
        '</div>' +
        '<div class="card-body">' +
          '<div class="price">' + naira(p.price) + period + '</div>' +
          '<h3>' + esc(p.title) + '</h3>' +
          '<div class="loc">' + ICON.pin + esc(p.area) + ', Lagos</div>' +
          '<div class="meta">' +
            '<span>' + ICON.bed + p.beds + ' Bed' + (p.beds > 1 ? "s" : "") + '</span>' +
            '<span>' + ICON.bath + p.baths + ' Bath' + (p.baths > 1 ? "s" : "") + '</span>' +
            '<span>' + ICON.area + p.sqm + ' sqm</span>' +
          '</div>' +
          '<a class="enquire" href="' + waLink(enquiry) + '" target="_blank" rel="noopener">Enquire on WhatsApp</a>' +
        '</div>' +
      '</article>';
  }

  function render() {
    var list = PROPERTIES.filter(matches);
    if (!list.length) {
      var msg = state.savedOnly && !favs.length
        ? "You haven't saved any properties yet. Tap the heart on a listing to keep it here."
        : (state.kind === "land"
            ? "We don't have land listed on this page right now, but we often have plots that are not advertised. Message us and we'll check for you."
            : "Nothing matches those filters right now. Try widening your search, or message us and we'll look for you.");
      grid.innerHTML = '<div class="empty"><h3>No properties found</h3><p>' + msg + '</p>' +
        '<div class="row"><button class="btn btn-navy" type="button" id="clearBtn">Clear filters</button>' +
        '<a class="btn btn-ghost" target="_blank" rel="noopener" href="' + waLink("Hello Prime Haven, I'm looking for a property" + (state.kind ? " (" + state.kind + ")" : "") + " but couldn't find one on the site.") + '">Ask us on WhatsApp</a></div></div>';
      note.textContent = "No properties match your filters.";
    } else {
      grid.innerHTML = list.map(cardHTML).join("");
      wireImages(grid);
      note.textContent = "Showing " + list.length + " of " + PROPERTIES.length + " properties.";
    }
    $("#savedCount").textContent = "(" + favs.length + ")";
  }

  /* ---------- Controls ---------- */
  var fLoc = $("#fLoc"), fType = $("#fType"), fBudget = $("#fBudget"), budgetOut = $("#budgetOut"), kw = $("#kw");
  var chips = $$(".chip[data-type]");
  var savedChip = $("#savedChip");

  function configureBudget() {
    var cfg = BUDGET[state.type];
    if (!cfg) {
      fBudget.disabled = true;
      fBudget.min = 0; fBudget.max = 100; fBudget.step = 1; fBudget.value = 100;
      budgetOut.textContent = "Choose a type first";
      state.budget = null;
      paintSlider();
      return;
    }
    fBudget.disabled = false;
    fBudget.min = cfg.min; fBudget.max = cfg.max; fBudget.step = cfg.step; fBudget.value = cfg.max;
    state.budget = null;
    updateBudgetLabel();
  }
  function paintSlider() {
    var min = Number(fBudget.min), max = Number(fBudget.max), val = Number(fBudget.value);
    fBudget.style.setProperty("--fill", ((val - min) / (max - min || 1) * 100) + "%");
  }
  function updateBudgetLabel() {
    var cfg = BUDGET[state.type];
    var val = Number(fBudget.value);
    if (cfg && val >= cfg.max) { state.budget = null; budgetOut.textContent = "Any budget"; }
    else if (cfg) { state.budget = val; budgetOut.textContent = "Up to " + compact(val) + cfg.unit; }
    paintSlider();
  }

  function setType(t) {
    if (state.type === t) return;
    state.type = t;
    fType.value = t;
    chips.forEach(function (c) { c.setAttribute("aria-pressed", String(c.getAttribute("data-type") === t)); });
    configureBudget();
  }

  fType.addEventListener("change", function () { setType(fType.value); render(); });
  chips.forEach(function (c) {
    c.addEventListener("click", function () { setType(c.getAttribute("data-type")); render(); });
  });
  fLoc.addEventListener("change", function () { state.loc = fLoc.value; render(); });
  fBudget.addEventListener("input", function () { updateBudgetLabel(); render(); });
  kw.addEventListener("input", function () { state.kw = kw.value.trim(); render(); });
  savedChip.addEventListener("click", function () {
    state.savedOnly = !state.savedOnly;
    savedChip.setAttribute("aria-pressed", String(state.savedOnly));
    render();
  });

  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  function scrollTo(el) { el.scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth", block: "start" }); }

  $("#searchForm").addEventListener("submit", function (e) {
    e.preventDefault();
    render();
    scrollTo($("#properties"));
  });

  function clearFilters() {
    state.loc = "all"; state.kw = ""; state.kind = ""; state.savedOnly = false;
    fLoc.value = "all"; kw.value = "";
    savedChip.setAttribute("aria-pressed", "false");
    state.type = "";            // force setType to re-run
    setType("all");
    render();
  }

  /* ---------- Grid events: favourite, photos, clear ---------- */
  grid.addEventListener("click", function (e) {
    var favBtn = e.target.closest(".fav");
    var photoBtn = e.target.closest(".photo");
    var clearBtn = e.target.closest("#clearBtn");

    if (clearBtn) { clearFilters(); return; }

    if (favBtn) {
      var id = Number(favBtn.closest(".card").getAttribute("data-id"));
      var idx = favs.indexOf(id);
      if (idx > -1) favs.splice(idx, 1); else favs.push(id);
      saveFavs();
      if (state.savedOnly) { render(); return; }  // card may disappear
      var on = isFav(id);
      var p = PROPERTIES.filter(function (x) { return x.id === id; })[0];
      favBtn.setAttribute("aria-pressed", String(on));
      favBtn.setAttribute("aria-label", (on ? "Remove " : "Save ") + p.title + (on ? " from saved" : " to saved"));
      $("#savedCount").textContent = "(" + favs.length + ")";
      return;
    }

    if (photoBtn) {
      var pid = Number(photoBtn.closest(".card").getAttribute("data-id"));
      openLightbox(pid, photoBtn);
    }
  });

  /* ---------- Property type tiles ---------- */
  function updateTileCounts() {
    $$(".type").forEach(function (t) {
      var kind = t.getAttribute("data-kind");
      var n = PROPERTIES.filter(function (p) { return p.kind === kind; }).length;
      $("[data-count]", t).textContent = n ? n + (n > 1 ? " listings" : " listing") : "Ask us for plots";
    });
  }
  $("#typesGrid").addEventListener("click", function (e) {
    var tile = e.target.closest(".type");
    if (!tile) return;
    clearFilters();
    state.kind = tile.getAttribute("data-kind");
    render();
    scrollTo($("#properties"));
  });

  /* ---------- Lightbox ---------- */
  var lb = $("#lightbox"), lbImg = $("#lbImg"), lbCap = $("#lbCap");
  var lbProp = null, lbIndex = 0, lastFocus = null;

  function showPhoto(i) {
    var n = lbProp.imgs.length;
    lbIndex = (i + n) % n;
    lbImg.src = lbProp.imgs[lbIndex].replace(/w=\d+/, "w=1600");
    lbImg.alt = lbProp.title + " photo " + (lbIndex + 1);
    lbCap.innerHTML = "<strong>" + esc(lbProp.title) + "</strong><span>" + naira(lbProp.price) + (lbProp.period || "") + " &middot; " + (lbIndex + 1) + "/" + n + "</span>";
    $("#lbPrev").hidden = $("#lbNext").hidden = n < 2;
  }
  function openLightbox(id, trigger) {
    lbProp = PROPERTIES.filter(function (p) { return p.id === id; })[0];
    if (!lbProp) return;
    lastFocus = trigger || document.activeElement;
    showPhoto(0);
    lb.classList.add("open");
    document.body.style.overflow = "hidden";
    $("#lbClose").focus();
  }
  function closeLightbox() {
    lb.classList.remove("open");
    document.body.style.overflow = "";
    lbImg.src = "";
    if (lastFocus && document.contains(lastFocus)) lastFocus.focus();
  }
  $("#lbClose").addEventListener("click", closeLightbox);
  $("#lbPrev").addEventListener("click", function () { showPhoto(lbIndex - 1); });
  $("#lbNext").addEventListener("click", function () { showPhoto(lbIndex + 1); });
  lb.addEventListener("click", function (e) { if (e.target === lb) closeLightbox(); });
  document.addEventListener("keydown", function (e) {
    if (!lb.classList.contains("open")) return;
    if (e.key === "Escape") closeLightbox();
    if (e.key === "ArrowLeft") showPhoto(lbIndex - 1);
    if (e.key === "ArrowRight") showPhoto(lbIndex + 1);
  });

  /* ---------- Header: shadow, mobile menu, smooth scroll ---------- */
  var header = $(".site-header");
  function onScroll() { header.classList.toggle("scrolled", window.scrollY > 10); }
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  var toggle = $("#menuToggle"), nav = $("#nav");
  function setMenu(open) {
    nav.classList.toggle("open", open);
    toggle.setAttribute("aria-expanded", String(open));
    toggle.setAttribute("aria-label", open ? "Close menu" : "Open menu");
  }
  toggle.addEventListener("click", function () { setMenu(toggle.getAttribute("aria-expanded") !== "true"); });
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && nav.classList.contains("open")) { setMenu(false); toggle.focus(); }
  });
  window.addEventListener("resize", function () { if (window.innerWidth > 860) setMenu(false); });

  $$('a[href^="#"]').forEach(function (link) {
    link.addEventListener("click", function (e) {
      var id = link.getAttribute("href");
      if (id === "#top") {
        e.preventDefault(); setMenu(false);
        window.scrollTo({ top: 0, behavior: reduceMotion ? "auto" : "smooth" });
        return;
      }
      var target = id.length > 1 && $(id);
      if (!target) return;
      e.preventDefault(); setMenu(false);
      scrollTo(target);
      history.replaceState(null, "", id);
    });
  });

  $("#year").textContent = new Date().getFullYear();

  /* ---------- Init ---------- */
  configureBudget();
  updateTileCounts();
  render();
})();
