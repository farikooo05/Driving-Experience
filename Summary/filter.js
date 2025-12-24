document.addEventListener("DOMContentLoaded", () => {
  const table = document.getElementById("experience-table");
  const tbody = table.querySelector("tbody");

  // Controls
  const weatherFilter = document.getElementById("weatherFilter");
  const roadFilter    = document.getElementById("roadFilter");
  const trafficFilter = document.getElementById("trafficFilter");
  const fromDate      = document.getElementById("fromDate");
  const toDate        = document.getElementById("toDate");
  const sortBy        = document.getElementById("sortBy");
  const sortDir       = document.getElementById("sortDir");
  const rowsPerPageEl = document.getElementById("rowsPerPage");
  const applyBtn      = document.getElementById("applyFilters");
  const resetBtn      = document.getElementById("resetFilters");
  const totalBox      = document.getElementById("filtered-distance");

  // Snapshot ORIGINAL rows (we keep these untouched)
  const originalRows = Array.from(tbody.querySelectorAll("tr"));

  function getCellText(row, label) {
    const td = row.querySelector(`td[data-label="${label}"]`);
    return td ? td.textContent.trim() : "";
  }

  // Robust date parse: supports "YYYY-MM-DD" and "DD.MM.YYYY" and "DD/MM/YYYY"
  function parseDate(text) {
    if (!text) return null;

    // YYYY-MM-DD
    if (/^\d{4}-\d{2}-\d{2}$/.test(text)) {
      const [y,m,d] = text.split("-").map(Number);
      return new Date(y, m - 1, d);
    }

    // DD.MM.YYYY or DD/MM/YYYY
    if (/^\d{2}[./]\d{2}[./]\d{4}$/.test(text)) {
      const parts = text.split(/[./]/).map(Number);
      const [d,m,y] = parts;
      return new Date(y, m - 1, d);
    }

    // fallback
    const dt = new Date(text);
    return isNaN(dt.getTime()) ? null : dt;
  }

  function parseMileage(text) {
    // "123 km" -> 123
    const n = parseFloat(String(text).replace(",", "."));
    return isNaN(n) ? 0 : n;
  }

  // Fill selects from table
  function fillSelect(select, label) {
    const values = [...new Set(originalRows.map(r => getCellText(r, label)).filter(Boolean))];
    values.forEach(v => {
      const opt = document.createElement("option");
      opt.value = v;
      opt.textContent = v;
      select.appendChild(opt);
    });
  }
  fillSelect(weatherFilter, "Weather");
  fillSelect(roadFilter, "Road");
  fillSelect(trafficFilter, "Traffic");

  // Pagination UI (created automatically)
  const pager = document.createElement("div");
  pager.id = "pagination";
  pager.style.margin = "15px auto 0";
  pager.style.display = "flex";
  pager.style.justifyContent = "center";
  pager.style.alignItems = "center";
  pager.style.gap = "10px";

  const prevBtn = document.createElement("button");
  prevBtn.type = "button";
  prevBtn.textContent = "Prev";

  const pageInfo = document.createElement("span");
  pageInfo.style.color = "var(--text-muted)";

  const nextBtn = document.createElement("button");
  nextBtn.type = "button";
  nextBtn.textContent = "Next";

  // style pager buttons consistent
  [prevBtn, nextBtn].forEach(b => {
    b.style.padding = "8px 14px";
    b.style.borderRadius = "10px";
    b.style.border = "1px solid var(--border)";
    b.style.background = "transparent";
    b.style.color = "var(--text-main)";
    b.style.cursor = "pointer";
  });

  pager.appendChild(prevBtn);
  pager.appendChild(pageInfo);
  pager.appendChild(nextBtn);

  // Put pager under the table wrapper
  const wrapper = document.getElementById("experience-table-wrapper");
  wrapper.appendChild(pager);

  let filtered = [...originalRows];
  let currentPage = 1;

  function applyAll() {
    // 1) FILTER
    filtered = originalRows.filter(row => {
      const w = getCellText(row, "Weather");
      const r = getCellText(row, "Road");
      const t = getCellText(row, "Traffic");
      const dText = getCellText(row, "Date");

      const rowDate = parseDate(dText);

      const okWeather = !weatherFilter.value || w === weatherFilter.value;
      const okRoad    = !roadFilter.value || r === roadFilter.value;
      const okTraffic = !trafficFilter.value || t === trafficFilter.value;

      const fromOk = !fromDate.value || (rowDate && rowDate >= parseDate(fromDate.value));
      const toOk   = !toDate.value   || (rowDate && rowDate <= parseDate(toDate.value));

      return okWeather && okRoad && okTraffic && fromOk && toOk;
    });

    // 2) TOTAL (for ALL filtered, not only current page)
    const total = filtered.reduce((sum, row) => {
      const m = parseMileage(getCellText(row, "Mileage"));
      return sum + m;
    }, 0);
    totalBox.textContent = total.toFixed(1) + " km";

    // 3) SORT
    const dirMul = (sortDir.value === "asc") ? 1 : -1;

    filtered.sort((a, b) => {
      if (sortBy.value === "mileage") {
        const ma = parseMileage(getCellText(a, "Mileage"));
        const mb = parseMileage(getCellText(b, "Mileage"));
        return (ma - mb) * dirMul;
      } else { // date
        const da = parseDate(getCellText(a, "Date"))?.getTime() ?? 0;
        const db = parseDate(getCellText(b, "Date"))?.getTime() ?? 0;
        return (da - db) * dirMul;
      }
    });

    // reset page
    currentPage = 1;
    renderPage();
  }

  function renderPage() {
    const pageSize = parseInt(rowsPerPageEl.value, 10) || 5;
    const totalRows = filtered.length;
    const totalPages = Math.max(1, Math.ceil(totalRows / pageSize));

    // clamp
    if (currentPage < 1) currentPage = 1;
    if (currentPage > totalPages) currentPage = totalPages;

    // clear tbody
    tbody.innerHTML = "";

    if (totalRows === 0) {
      const tr = document.createElement("tr");
      tr.innerHTML = `<td colspan="9">No data found</td>`;
      tbody.appendChild(tr);
      pageInfo.textContent = "Page 0 / 0";
      prevBtn.disabled = true;
      nextBtn.disabled = true;
      prevBtn.style.opacity = "0.5";
      nextBtn.style.opacity = "0.5";
      return;
    }

    const start = (currentPage - 1) * pageSize;
    const pageItems = filtered.slice(start, start + pageSize);

    // append CLONES so originalRows stays intact forever
    pageItems.forEach(row => tbody.appendChild(row.cloneNode(true)));

    pageInfo.textContent = `Page ${currentPage} / ${totalPages}`;

    prevBtn.disabled = (currentPage === 1);
    nextBtn.disabled = (currentPage === totalPages);
    prevBtn.style.opacity = prevBtn.disabled ? "0.5" : "1";
    nextBtn.style.opacity = nextBtn.disabled ? "0.5" : "1";
  }

  prevBtn.addEventListener("click", () => { currentPage--; renderPage(); });
  nextBtn.addEventListener("click", () => { currentPage++; renderPage(); });

  applyBtn.addEventListener("click", applyAll);

  // if you change rows per page, re-render current filtered list
  rowsPerPageEl.addEventListener("change", () => { currentPage = 1; renderPage(); });

  resetBtn.addEventListener("click", () => {
    weatherFilter.value = "";
    roadFilter.value = "";
    trafficFilter.value = "";
    fromDate.value = "";
    toDate.value = "";
    sortBy.value = "date";
    sortDir.value = "desc";
    rowsPerPageEl.value = "5";
    applyAll();
  });

  // initial
  applyAll();
});
