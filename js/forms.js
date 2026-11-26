/* ============================================================
   Vos Cura — forms.js
   Sendet Formulare an das Worker-Backend (JSON POST) und zeigt Status.
   Funktioniert ohne Backend als mailto-Fallback (lokale Vorschau).
   ============================================================ */
(function () {
  "use strict";

  /* "Ungelernt"-Hinweis im Bewerbungsformular ein-/ausblenden */
  var pos = document.getElementById("b-position");
  var note = document.getElementById("ungelerntNote");
  if (pos && note) {
    var toggle = function () { note.hidden = pos.value !== "Ungelernt"; };
    pos.addEventListener("change", toggle);
    toggle();
  }

  function setStatus(el, msg, ok) {
    if (!el) return;
    el.textContent = msg;
    el.style.color = ok === false ? "#c0493f" : (ok === true ? "var(--violet-700)" : "");
  }

  function collect(form) {
    var data = {};
    Array.prototype.forEach.call(form.elements, function (el) {
      if (!el.name) return;
      if (el.type === "checkbox") data[el.name] = el.checked;
      else data[el.name] = el.value.trim();
    });
    return data;
  }

  function mailtoFallback(form, data) {
    // Lokale Vorschau ohne Backend: Mailprogramm öffnen.
    var to = form.getAttribute("data-mailto") || "info@voscura.de";
    var subject = (form.getAttribute("data-subject") || "Anfrage über voscura.de") +
      (data.name ? " – " + data.name : "");
    var lines = [];
    Object.keys(data).forEach(function (k) {
      if (k === "consent") return;
      lines.push(k + ": " + data[k]);
    });
    var href = "mailto:" + to + "?subject=" + encodeURIComponent(subject) +
      "&body=" + encodeURIComponent(lines.join("\n"));
    window.location.href = href;
  }

  document.querySelectorAll("form[data-endpoint]").forEach(function (form) {
    var status = form.querySelector(".form__note[aria-live], #bewerbungStatus, #anfrageStatus") ||
      form.querySelector(".form__note");
    var btn = form.querySelector('button[type="submit"]');

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      if (!form.checkValidity()) { form.reportValidity(); return; }

      var data = collect(form);
      var endpoint = form.getAttribute("data-endpoint");
      var btnText = btn ? btn.innerHTML : "";
      if (btn) { btn.disabled = true; btn.innerHTML = "Wird gesendet …"; }
      setStatus(status, "Wird gesendet …");

      fetch(endpoint, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data)
      })
        .then(function (res) {
          if (!res.ok) throw new Error("HTTP " + res.status);
          return res.json().catch(function () { return {}; });
        })
        .then(function () {
          form.reset();
          if (note) note.hidden = true;
          setStatus(status, "Vielen Dank! Wir haben Ihre Nachricht erhalten und melden uns persönlich bei Ihnen.", true);
          if (btn) { btn.disabled = false; btn.innerHTML = btnText; }
        })
        .catch(function () {
          // Backend (noch) nicht erreichbar → mailto-Fallback (z. B. lokale Vorschau)
          if (btn) { btn.disabled = false; btn.innerHTML = btnText; }
          setStatus(status, "Wir öffnen Ihr E-Mail-Programm mit der vorbereiteten Nachricht …");
          mailtoFallback(form, data);
        });
    });
  });
})();
