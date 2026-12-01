(() => {
    const photoList = document.querySelector("#photo-list");
    const button = document.querySelector("#load-more-photos");
    const status = document.querySelector("#gallery-status");

    if (!photoList || !button || !status) return;

    let nextPage = 2;
    let isLoading = false;

    async function loadMorePhotos() {
        if (isLoading || button.hidden) return;

        isLoading = true;
        button.disabled = true;
        button.textContent = "Chargement…";
        photoList.setAttribute("aria-busy", "true");
        status.textContent = "";

        try {
            const response = await fetch(button.dataset.url, {
                method: "POST",
                credentials: "same-origin",
                body: new URLSearchParams({
                    action: "motaphoto_load_photos",
                    nonce: button.dataset.nonce,
                    page: String(nextPage),
                }),
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.data?.message || "Le chargement a échoué."
                );
            }

            photoList.insertAdjacentHTML("beforeend", result.data.html);

            nextPage += 1;
            button.hidden = !result.data.has_more;

            status.textContent = "";
        } catch (error) {
            status.textContent =
                `${error.message} Clique sur « Charger plus » pour réessayer.`;
        } finally {
            isLoading = false;
            button.disabled = false;
            button.textContent = "Charger plus";
            photoList.removeAttribute("aria-busy");
        }
    }

    button.addEventListener("click", loadMorePhotos);
})();