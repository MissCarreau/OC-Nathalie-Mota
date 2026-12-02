(() => {
    const gallery = document.querySelector(".home-gallery");

    if (!gallery) return;

    const photoList = gallery.querySelector("#photo-list");
    const button = gallery.querySelector("#load-more-photos");
    const status = gallery.querySelector("#gallery-status");

    const categorySelect = gallery.querySelector("#photo-category");
    const formatSelect = gallery.querySelector("#photo-format");
    const orderSelect = gallery.querySelector("#photo-order");

    if (
        !photoList ||
        !button ||
        !status ||
        !categorySelect ||
        !formatSelect ||
        !orderSelect
    ) {
        return;
    }

    let nextPage = 2;
    let controller;
    let requestId = 0;

    async function loadPhotos(reset = false) {
        controller?.abort();
        controller = new AbortController();

        const currentRequestId = ++requestId;

        if (reset) {
            nextPage = 1;
            photoList.replaceChildren();
        }

        const page = nextPage;

        button.disabled = true;
        button.textContent = "Chargement…";
        photoList.setAttribute("aria-busy", "true");
        status.textContent = "";

        try {
            const response = await fetch(gallery.dataset.url, {
                method: "POST",
                credentials: "same-origin",
                signal: controller.signal,
                body: new URLSearchParams({
                    action: "motaphoto_load_photos",
                    nonce: gallery.dataset.nonce,
                    page: String(page),
                    category: categorySelect.value,
                    format: formatSelect.value,
                    order: orderSelect.value,
                }),
            });

            const result = await response.json();

            if (currentRequestId !== requestId) return;

            if (!response.ok || !result.success) {
                throw new Error(
                    result.data?.message || "Le chargement a échoué."
                );
            }

            if (page === 1) {
                photoList.innerHTML = result.data.html;
            } else {
                photoList.insertAdjacentHTML("beforeend", result.data.html);
            }

            nextPage = page + 1;
            button.hidden = !result.data.has_more;

            if (page === 1 && !result.data.html.trim()) {
                status.textContent = "Aucune photo ne correspond à ces filtres.";
            }
        } catch (error) {
            if (
                error.name === "AbortError" ||
                currentRequestId !== requestId
            ) {
                return;
            }

            button.hidden = false;
            status.textContent =
                `${error.message} Clique sur « Charger plus » pour réessayer.`;
        } finally {
            if (currentRequestId === requestId) {
                button.disabled = false;
                button.textContent = "Charger plus";
                photoList.removeAttribute("aria-busy");
            }
        }
    }

    categorySelect.addEventListener("change", () => loadPhotos(true));
    formatSelect.addEventListener("change", () => loadPhotos(true));
    orderSelect.addEventListener("change", () => loadPhotos(true));

    button.addEventListener("click", () => {
        if (!button.disabled && !button.hidden) {
            loadPhotos();
        }
    });
})();