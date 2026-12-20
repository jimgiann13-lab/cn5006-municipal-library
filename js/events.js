document.addEventListener("DOMContentLoaded", function () {
    const pills = document.querySelectorAll(".category-pill");
    const whenFilter = document.getElementById("filter-when");
    const typeFilter = document.getElementById("filter-type");
    const freeOnly = document.getElementById("filter-free");
    const searchInput = document.getElementById("events-search");
    const searchBtn = document.getElementById("events-search-btn");
    const cards = document.querySelectorAll(".event-item");
    const noResults = document.getElementById("no-events-msg");

    if (!cards.length) return;

    let selectedCategory = "all";

    // Αφαιρεί τόνους και κάνει πεζά για να δουλεύει η αναζήτηση και χωρίς τόνους
    function normalizeText(str) {
        return str
            .toLowerCase()
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "");
    }

    function applyFilters() {
        const whenVal = whenFilter ? whenFilter.value : "all";
        const typeVal = typeFilter ? typeFilter.value : "all";
        const onlyFree = freeOnly ? freeOnly.checked : false;
        const query = searchInput ? normalizeText(searchInput.value.trim()) : "";

        let visibleCount = 0;

        cards.forEach(card => {
            const cat = card.dataset.category;
            const when = card.dataset.when;
            const type = card.dataset.type;
            const isFree = card.dataset.free === "true";
            const text = normalizeText(card.textContent);

            const matchCat = (selectedCategory === "all" || cat === selectedCategory);
            const matchWhen = (whenVal === "all" || when === whenVal);
            const matchType = (typeVal === "all" || type === typeVal);
            const matchFree = (!onlyFree || isFree);
            const matchSearch = (query === "" || text.includes(query));

            if (matchCat && matchWhen && matchType && matchFree && matchSearch) {
                card.classList.remove("d-none");
                visibleCount++;
            } else {
                card.classList.add("d-none");
            }
        });

        if (noResults) {
            noResults.classList.toggle("d-none", visibleCount > 0);
        }
    }

    pills.forEach(pill => {
        pill.addEventListener("click", function () {
            pills.forEach(p => p.classList.remove("active"));
            this.classList.add("active");
            selectedCategory = this.dataset.category;
            applyFilters();
        });
    });

    if (whenFilter) whenFilter.addEventListener("change", applyFilters);
    if (typeFilter) typeFilter.addEventListener("change", applyFilters);
    if (freeOnly) freeOnly.addEventListener("change", applyFilters);
    if (searchInput) searchInput.addEventListener("input", applyFilters);
    if (searchBtn) searchBtn.addEventListener("click", applyFilters);
});