// filter the project table while typing
const search = document.getElementById("search");

search?.addEventListener("input", () => {
  const q = search.value.toLowerCase();
  document.querySelectorAll("tbody tr:has(td)").forEach((row) => {
    row.hidden = !row.textContent.toLowerCase().includes(q);
  });
});

// preview the file before uploading it
const file = document.querySelector("input[type=file]");
const preview = document.getElementById("preview");

file?.addEventListener("change", () => {
  const f = file.files[0];
  if (!f) {
    preview.replaceChildren();
    return;
  }
  const el = document.createElement(f.type.startsWith("video/") ? "video" : f.type.startsWith("audio/") ? "audio" : "img");
  el.src = URL.createObjectURL(f);
  el.controls = true;
  preview.replaceChildren(el);
});
