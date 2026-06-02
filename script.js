/* =========================================
   SHEN TATTOO - ONE MAIN SCRIPT FILE
   - Preloader (fix stuck loading)
   - Fetch Tattoo Ideas / Gallery / Reviews from DB APIs
   - Review submit to DB
   - Navbar (supports both old + new nav)
   - Misc UI (to-top, carousel, animations)
========================================= */

/* ---------- Helpers ---------- */
function escapeHtml(s) {
  return String(s ?? "").replace(/[&<>"']/g, (m) => ({
    "&": "&amp;",
    "<": "&lt;",
    ">": "&gt;",
    '"': "&quot;",
    "'": "&#39;",
  }[m]));
}

async function fetchJSON(url) {
  const res = await fetch(url, { cache: "no-store" });
  if (!res.ok) throw new Error(`Request failed ${res.status} for ${url}`);
  return res.json();
}

async function safeFetchJSON(url) {
  try {
    return await fetchJSON(url);
  } catch (e) {
    console.warn("API error:", e.message);
    return null;
  }
}

/* ---------- ✅ PRELOADER (Fix stuck loading) ---------- */
(function () {
  function hidePreloader() {
    document.body.classList.remove("is-loading");

    const preloader = document.getElementById("preloader");
    if (!preloader) return;

    // support multiple hide-class names
    preloader.classList.add("pl--hide", "is-hidden");
    preloader.style.pointerEvents = "none";
    preloader.style.opacity = "0";

    setTimeout(() => {
      if (preloader && preloader.parentNode) preloader.remove();
    }, 700);
  }

  window.addEventListener("load", hidePreloader, { once: true });

  // fallback (if load event never fires)
  setTimeout(hidePreloader, 4500);
})();

/* ---------- Year ---------- */
(function () {
  const yearEl = document.getElementById("year");
  if (yearEl) yearEl.textContent = new Date().getFullYear();
})();

/* ---------- Animations (safe) ---------- */
(function () {
  if (!("IntersectionObserver" in window)) return;

  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach((e) => {
        if (e.isIntersecting) {
          const el = e.target;
          el.classList.add("in");
          const kids = el.querySelectorAll(":scope > *");
          kids.forEach((k, i) => (k.style.transitionDelay = `${Math.min(i * 60, 360)}ms`));
          io.unobserve(el);
        }
      });
    },
    { threshold: 0.12 }
  );

  document.querySelectorAll("[data-animate]").forEach((el) => io.observe(el));
})();

/* ---------- ✅ Navbar (supports BOTH versions) ---------- */
// NEW Modern navbar (topbar + drawer)
(function () {
  const topbar = document.getElementById("topbar");
  const toggle = document.getElementById("navToggle");
  const drawer = document.getElementById("mobileNav");
  const closeBtn = document.getElementById("navClose");

  if (!toggle || !drawer) return;

  const onScroll = () => topbar?.classList.toggle("scrolled", window.scrollY > 6);
  onScroll();
  window.addEventListener("scroll", onScroll, { passive: true });

  const open = () => {
    drawer.classList.add("open");
    toggle.classList.add("is-open");
    toggle.setAttribute("aria-expanded", "true");
    drawer.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";
  };

  const close = () => {
    drawer.classList.remove("open");
    toggle.classList.remove("is-open");
    toggle.setAttribute("aria-expanded", "false");
    drawer.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";
  };

  toggle.addEventListener("click", () => (drawer.classList.contains("open") ? close() : open()));
  closeBtn?.addEventListener("click", close);

  drawer.addEventListener("click", (e) => {
    if (e.target === drawer) close();
  });

  drawer.querySelectorAll("a").forEach((a) => a.addEventListener("click", close));
  window.addEventListener("keydown", (e) => e.key === "Escape" && close());
})();

// OLD booking navbar (hamburger + nav#nav)
(function () {
  const ham = document.querySelector(".hamburger");
  const nav = document.getElementById("nav");
  if (!ham || !nav) return;

  ham.addEventListener("click", () => {
    const open = nav.classList.toggle("open");
    ham.setAttribute("aria-expanded", open ? "true" : "false");
  });
})();

/* ---------- Back to Top ---------- */
(function () {
  const btn = document.getElementById("toTopBtn");
  if (!btn) return;

  const toggle = () => {
    if (window.scrollY > 300) btn.classList.add("show");
    else btn.classList.remove("show");
  };

  toggle();
  window.addEventListener("scroll", toggle, { passive: true });
})();

/* ---------- Carousel controls ---------- */
(function () {
  const carousel = document.getElementById("carousel");
  const next = document.getElementById("next");
  const prev = document.getElementById("prev");
  if (!carousel || !next || !prev) return;

  next.addEventListener("click", () => carousel.scrollBy({ left: 300, behavior: "smooth" }));
  prev.addEventListener("click", () => carousel.scrollBy({ left: -300, behavior: "smooth" }));
})();

/* =========================================================
   ✅ DATABASE MAPPED CONTENT (API)
   You must have:
   - api/ideas_list.php
   - api/gallery_list.php
   - api/reviews_list.php
   - api/review_submit.php
========================================================= */

/* ---------- Tattoo Ideas page (show up to 20) ---------- */
(async () => {
  const grid = document.getElementById("ideasGrid");
  if (!grid) return;

  const data = await safeFetchJSON("api/ideas_list.php");
  const items = data?.items ? data.items.slice(0, 20) : [];

  if (!items.length) {
    grid.innerHTML = `<div class="text-secondary">No tattoo ideas yet.</div>`;
    return;
  }

  grid.innerHTML = items
    .map(
      (it) => `
    <div class="col-md-4 col-lg-3">
      <div class="card p-2">
        <img class="img" src="${escapeHtml(it.image_path)}" alt="Idea">
        <div class="pt-2">
          <div class="fw-bold">${escapeHtml(it.title || "")}</div>
          <div class="text-secondary" style="font-size:12px">${escapeHtml(it.category || "")}</div>
        </div>
      </div>
    </div>
  `
    )
    .join("");
})();

/* ---------- Gallery page (full list) ---------- */
(async () => {
  const grid = document.getElementById("galleryGrid");
  if (!grid) return;

  const data = await safeFetchJSON("api/gallery_list.php");
  const items = data?.items || [];

  if (!items.length) {
    grid.innerHTML = `<div class="text-secondary">No gallery images yet.</div>`;
    return;
  }

  grid.innerHTML = items
    .map(
      (it) => `
    <div class="col-md-4 col-lg-3">
      <div class="card p-2 bg-transparent border-0">
        <img class="img" src="${escapeHtml(it.image_path)}" alt="Gallery">
        <div class="pt-2 text-secondary" style="font-size:12px">${escapeHtml(it.title || "")}</div>
      </div>
    </div>
  `
    )
    .join("");
})();

/* ---------- Index: gallery preview (first 6) ---------- */
(async () => {
  const wrap = document.getElementById("galleryPreview");
  if (!wrap) return;

  const data = await safeFetchJSON("api/gallery_list.php");
  const items = (data?.items || []).slice(0, 6);

  wrap.innerHTML = items
    .map(
      (it) => `
    <div class="col-6 col-md-4">
      <img class="img" src="${escapeHtml(it.image_path)}" alt="Gallery">
    </div>
  `
    )
    .join("");
})();

/* ---------- Index: Reviews (approved from DB) ---------- */
(async () => {
  const grid = document.getElementById("reviewGrid") || document.getElementById("reviewsBox");
  if (!grid) return;

  const avgNum = document.getElementById("avgNum");
  const avgStars = document.getElementById("avgStars");
  const reviewCount = document.getElementById("reviewCount");
  const distWrap = document.getElementById("ratingDist");

  const filters = document.getElementById("ratingFilters");
  const loadBtn = document.getElementById("loadMoreReviews");

  const data = await safeFetchJSON("api/reviews_list.php");
  let all = data?.items || [];

  // no reviews
  if (!all.length) {
    grid.innerHTML = `<div class="text-secondary">No reviews yet.</div>`;
    if (loadBtn) loadBtn.style.display = "none";
    if (avgNum) avgNum.textContent = "0.0";
    if (reviewCount) reviewCount.textContent = "0";
    if (avgStars) avgStars.innerHTML = "";
    if (distWrap) distWrap.innerHTML = "";
    return;
  }

  // state
  let currentFilter = "all";
  let shown = 0;
  const STEP = 6;

  function starsText(n) {
    const r = Math.max(0, Math.min(5, Number(n || 0)));
    return "★".repeat(r) + "☆".repeat(5 - r);
  }

  function computeSummary(list) {
    const total = list.length;
    const sum = list.reduce((s, x) => s + Number(x.rating || 0), 0);
    const avg = total ? sum / total : 0;

    const dist = { 1: 0, 2: 0, 3: 0, 4: 0, 5: 0 };
    list.forEach((x) => {
      const r = Number(x.rating || 0);
      if (r >= 1 && r <= 5) dist[r]++;
    });

    return { total, avg, dist };
  }

  function renderSummary(list) {
    const { total, avg, dist } = computeSummary(list);

    if (avgNum) avgNum.textContent = avg.toFixed(1);
    if (reviewCount) reviewCount.textContent = String(total);
    if (avgStars) avgStars.innerHTML = `<span>${starsText(avg)}</span>`;

    if (distWrap) {
      distWrap.innerHTML = "";
      for (let s = 5; s >= 1; s--) {
        const count = dist[s] || 0;
        const pct = Math.round((count / Math.max(total, 1)) * 100);
        distWrap.innerHTML += `
          <div class="row" style="display:flex;align-items:center;gap:10px;margin:6px 0;">
            <div class="label" style="width:32px;">${s}★</div>
            <div class="bar" style="flex:1;height:8px;background:#2a2a2a;border-radius:999px;overflow:hidden;">
              <div class="fill" style="width:${pct}%;height:100%;background:#e6cb30;"></div>
            </div>
            <div class="num" style="width:28px;text-align:right;">${count}</div>
          </div>
        `;
      }
    }
  }

  function getFiltered() {
    return currentFilter === "all" ? all : all.filter((r) => Number(r.rating) === Number(currentFilter));
  }

  function render(reset = true) {
    const list = getFiltered();

    if (reset) {
      grid.innerHTML = "";
      shown = 0;
    }

    const next = list.slice(shown, shown + STEP);
    next.forEach((r) => {
      const el = document.createElement("div");
      el.className = "review-card";
      el.innerHTML = `
        <div class="d-flex justify-content-between" style="gap:10px;">
          <b>${escapeHtml(r.full_name || r.name || "")}</b>
          <span>${starsText(r.rating)}</span>
        </div>
        <div class="text-secondary" style="font-size:13px;margin-top:6px;">${escapeHtml(r.review_text || r.text || "")}</div>
      `;
      grid.appendChild(el);
    });

    shown += next.length;

    if (loadBtn) loadBtn.style.display = shown < list.length ? "" : "none";
    renderSummary(list);
  }

  // filters (All, 5,4,3,2,1)
  filters?.addEventListener("click", (e) => {
    const btn = e.target.closest(".chip");
    if (!btn) return;

    filters.querySelectorAll(".chip").forEach((c) => c.classList.remove("active"));
    btn.classList.add("active");

    currentFilter = btn.dataset.filter || "all";
    render(true);
  });

  // load more
  loadBtn?.addEventListener("click", () => render(false));

  // init
  render(true);
})();

document.addEventListener("DOMContentLoaded", () => {
  const carousel = document.getElementById("carousel");
  const prevBtn  = document.getElementById("prev");
  const nextBtn  = document.getElementById("next");

  if (!carousel) return;

  const prefersReduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  // measure one slide width (including gap)
  function getStep() {
    const first = carousel.querySelector(".carousel-item");
    if (!first) return 0;

    const rect = first.getBoundingClientRect();
    const style = window.getComputedStyle(first);
    const mr = parseFloat(style.marginRight) || 0;
    const ml = parseFloat(style.marginLeft) || 0;

    return rect.width + mr + ml;
  }

  function canLoopToStart(step) {
    // if near the end, jump back to start
    const maxScroll = carousel.scrollWidth - carousel.clientWidth;
    return carousel.scrollLeft + step >= maxScroll - 2;
  }

  function goNext() {
    const step = getStep();
    if (!step) return;

    if (canLoopToStart(step)) {
      carousel.scrollTo({ left: 0, behavior: prefersReduced ? "auto" : "smooth" });
    } else {
      carousel.scrollBy({ left: step, behavior: prefersReduced ? "auto" : "smooth" });
    }
  }

  function goPrev() {
    const step = getStep();
    if (!step) return;

    if (carousel.scrollLeft <= 2) {
      // go to end
      const end = carousel.scrollWidth - carousel.clientWidth;
      carousel.scrollTo({ left: end, behavior: prefersReduced ? "auto" : "smooth" });
    } else {
      carousel.scrollBy({ left: -step, behavior: prefersReduced ? "auto" : "smooth" });
    }
  }

  // keep your existing button actions, just ensure they work
  prevBtn?.addEventListener("click", () => { goPrev(); restart(); });
  nextBtn?.addEventListener("click", () => { goNext(); restart(); });

  // autoplay
  let timer = null;
  const AUTOPLAY_MS = 3500;

  function start() {
    if (prefersReduced) return; // respect user settings
    stop();
    timer = setInterval(goNext, AUTOPLAY_MS);
  }

  function stop() {
    if (timer) clearInterval(timer);
    timer = null;
  }

  function restart() {
    stop();
    start();
  }

  // pause on hover/touch
  carousel.addEventListener("mouseenter", stop);
  carousel.addEventListener("mouseleave", start);
  carousel.addEventListener("touchstart", stop, { passive: true });
  carousel.addEventListener("touchend", start, { passive: true });

  // pause when tab not visible
  document.addEventListener("visibilitychange", () => {
    if (document.hidden) stop();
    else start();
  });

  start();
});




