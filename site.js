async function fetchJSON(url){
  const res = await fetch(url, {cache:"no-store"});
  if(!res.ok) throw new Error("Request failed: " + res.status);
  return res.json();
}

// Tattoo Ideas page
(async ()=>{
  const grid = document.getElementById("ideasGrid");
  if(!grid) return;
  const data = await fetchJSON("api/ideas_list.php");
  grid.innerHTML = data.items.map(it => `
    <div class="col-md-4 col-lg-3">
      <div class="card p-2">
        <img class="img" src="${it.image_path}" alt="Idea">
        <div class="pt-2">
          <div class="fw-bold">${it.title ?? ""}</div>
          <div class="text-secondary" style="font-size:12px">${it.category ?? ""}</div>
        </div>
      </div>
    </div>
  `).join("");
})();

// Gallery page
(async ()=>{
  const grid = document.getElementById("galleryGrid");
  if(!grid) return;
  const data = await fetchJSON("api/gallery_list.php");
  grid.innerHTML = data.items.map(it => `
    <div class="col-md-4 col-lg-3">
      <div class="card p-2 bg-transparent border-0">
        <img class="img" src="${it.image_path}" alt="Gallery">
        <div class="pt-2 text-secondary" style="font-size:12px">${it.title ?? ""}</div>
      </div>
    </div>
  `).join("");
})();

// Index: gallery preview (first 6)
(async ()=>{
  const wrap = document.getElementById("galleryPreview");
  if(!wrap) return;
  const data = await fetchJSON("api/gallery_list.php");
  const items = data.items.slice(0,6);
  wrap.innerHTML = items.map(it => `
    <div class="col-6 col-md-4">
      <img class="img" src="${it.image_path}" alt="Gallery">
    </div>
  `).join("");
})();

// Index: reviews (approved)
(async ()=>{
  const box = document.getElementById("reviewsBox");
  if(!box) return;
  const data = await fetchJSON("api/reviews_list.php");
  if(!data.items.length){
    box.innerHTML = '<div class="text-secondary">No reviews yet.</div>';
    return;
  }
  box.innerHTML = data.items.slice(0,6).map(r => `
    <div class="card p-2">
      <div class="d-flex justify-content-between">
        <b>${escapeHtml(r.full_name)}</b>
        <span>${"★".repeat(Number(r.rating||0))}</span>
      </div>
      <div class="text-secondary" style="font-size:13px">${escapeHtml(r.review_text)}</div>
    </div>
  `).join("");
})();

function escapeHtml(s){
  return String(s ?? "").replace(/[&<>"']/g, m => ({
    "&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"
  }[m]));
}

// Review submit (index modal)
(function(){
  const form = document.getElementById("reviewForm");
  if(!form) return;
  const msg = document.getElementById("reviewMsg");
  form.addEventListener("submit", async (e)=>{
    e.preventDefault();
    msg.textContent = "Sending...";
    const fd = new FormData(form);
    const res = await fetch("api/review_submit.php", {method:"POST", body: fd});
    const t = await res.text();
    if(res.ok && t.trim()==="OK"){
      msg.textContent = "✅ Review submitted! Admin will approve soon.";
      form.reset();
    }else{
      msg.textContent = "❌ Failed. Please try again.";
    }
  });
})();
