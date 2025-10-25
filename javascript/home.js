document.addEventListener("DOMContentLoaded", () => {
  const searchForm = document.getElementById("searchForm");

  searchForm.addEventListener("submit", (e) => {
    e.preventDefault();

    const fromEl = document.getElementById("from");
    const toEl = document.getElementById("to");
    const dateEl = document.getElementById("date");
    const typeEl = document.getElementById("bus-type");

    if (!fromEl || !toEl || !dateEl || !typeEl) {
      alert("Form inputs not found. Please check HTML IDs.");
      return;
    }

    const from = fromEl.value.trim();
    const to = toEl.value.trim();
    const date = dateEl.value.trim();
    const busType = typeEl.value.trim();

    if (!from || !to || !date) {
      alert("Please select From, To, and Travel Date.");
      return;
    }

    if (from === to) {
      alert("From and To locations cannot be the same.");
      return;
    }

    const query = `?from=${encodeURIComponent(from)}&to=${encodeURIComponent(
      to
    )}&date=${encodeURIComponent(date)}&bus_type=${encodeURIComponent(
      busType
    )}`;

    window.location.href = `search_result.php${query}`;
  });
});
