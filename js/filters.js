(() => {
    const filters = document.querySelector(".home-gallery__filters");

    if (!filters) return;

    filters.querySelectorAll("select").forEach((select) => {
        const dropdown = document.createElement("div");
        dropdown.className = "filter-dropdown";

        const toggle = document.createElement("button");
        toggle.type = "button";
        toggle.className = "filter-dropdown__toggle";
        toggle.setAttribute("aria-expanded", "false");
        toggle.setAttribute("aria-controls", `${select.id}-options`);

        const menu = document.createElement("ul");
        menu.id = `${select.id}-options`;
        menu.className = "filter-dropdown__menu";
        menu.hidden = true;

        const optionButtons = [];

        function setOpen(isOpen) {
            menu.hidden = !isOpen;
            toggle.setAttribute("aria-expanded", String(isOpen));
        }

        function updateSelection() {
            toggle.textContent = select.options[select.selectedIndex].text;
            toggle.setAttribute(
                "aria-label",
                `${select.getAttribute("aria-label")} : ${toggle.textContent}`
            );

            optionButtons.forEach((button, index) => {
                button.setAttribute(
                    "aria-pressed",
                    String(index === select.selectedIndex)
                );
            });
        }

        Array.from(select.options).forEach((option, index) => {
            const item = document.createElement("li");
            const button = document.createElement("button");

            button.type = "button";
            button.textContent = option.text;
            button.disabled = option.disabled;

            button.addEventListener("click", () => {
                const hasChanged = select.selectedIndex !== index;

                select.selectedIndex = index;
                updateSelection();
                setOpen(false);
                toggle.focus();

                if (hasChanged) {
                    select.dispatchEvent(
                        new Event("change", { bubbles: true })
                    );
                }
            });

            optionButtons.push(button);
            item.append(button);
            menu.append(item);
        });

        toggle.addEventListener("click", () => {
            setOpen(menu.hidden);
        });

        dropdown.addEventListener("keydown", (event) => {
            if (event.key === "Escape") {
                setOpen(false);
                toggle.focus();
            }

            if (event.key === "ArrowDown" || event.key === "ArrowUp") {
                event.preventDefault();
                setOpen(true);

                const currentIndex = optionButtons.indexOf(
                    document.activeElement
                );

                const direction = event.key === "ArrowDown" ? 1 : -1;
                const nextIndex = currentIndex === -1
                    ? select.selectedIndex
                    : (
                        currentIndex +
                        direction +
                        optionButtons.length
                    ) % optionButtons.length;

                optionButtons[nextIndex].focus();
            }
        });

        dropdown.addEventListener("focusout", (event) => {
            if (!dropdown.contains(event.relatedTarget)) {
                setOpen(false);
            }
        });

        document.addEventListener("click", (event) => {
            if (!dropdown.contains(event.target)) {
                setOpen(false);
            }
        });

        select.addEventListener("change", updateSelection);

        select.before(dropdown);
        dropdown.append(toggle, menu);
        select.hidden = true;

        updateSelection();
    });
})();