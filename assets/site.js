/* VortaForge Docs - progressive enhancement only. Every page works without this file. */
(function () {
  "use strict";

  var root = document.documentElement;

  /* Theme: remember the choice; default follows the system setting. */
  var saved = null;
  try { saved = localStorage.getItem("vf-theme"); } catch (e) { /* storage may be blocked */ }
  if (saved === "light" || saved === "dark") {
    root.setAttribute("data-theme", saved);
  }
  var toggle = document.querySelector("[data-theme-toggle]");
  if (toggle) {
    toggle.addEventListener("click", function () {
      var now = root.getAttribute("data-theme") === "light" ? "dark" : "light";
      root.setAttribute("data-theme", now);
      try { localStorage.setItem("vf-theme", now); } catch (e) { /* ignore */ }
    });
  }

  /* Mod filter: search text and category chip, both applied together. */
  var list = document.getElementById("mod-list");
  if (!list) { return; }

  var search = document.getElementById("mod-search");
  var count = document.getElementById("mod-count");
  var empty = document.getElementById("mod-empty");
  var chips = Array.prototype.slice.call(document.querySelectorAll(".chip[data-filter]"));
  var cards = Array.prototype.slice.call(list.querySelectorAll(".mod-card"));
  var category = "all";

  function apply() {
    var query = (search && search.value || "").trim().toLowerCase();
    var shown = 0;
    cards.forEach(function (card) {
      var matchesText = query === "" || (card.getAttribute("data-search") || "").indexOf(query) !== -1;
      var matchesCat = category === "all" || card.getAttribute("data-category") === category;
      var visible = matchesText && matchesCat;
      card.hidden = !visible;
      if (visible) { shown += 1; }
    });
    if (count) {
      count.textContent = shown === cards.length
        ? "Showing all " + shown + " mods"
        : "Showing " + shown + " of " + cards.length + " mods";
    }
    if (empty) { empty.hidden = shown !== 0; }
  }

  chips.forEach(function (chip) {
    chip.addEventListener("click", function () {
      category = chip.getAttribute("data-filter");
      chips.forEach(function (other) {
        var on = other === chip;
        other.classList.toggle("is-on", on);
        other.setAttribute("aria-pressed", on ? "true" : "false");
      });
      apply();
    });
  });

  if (search) { search.addEventListener("input", apply); }
  apply();
})();
