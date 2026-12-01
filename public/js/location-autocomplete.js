document.addEventListener("DOMContentLoaded", () => {
    const inputs = document.querySelectorAll("[data-location-autocomplete]");

    inputs.forEach((input) => {
        const wrapper = input.parentElement;
        if (!wrapper) return;
        wrapper.classList.add("relative");

        const dropdown = document.createElement("ul");
        dropdown.className =
            "hidden absolute left-0 right-0 top-full mt-1 z-50 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto divide-y divide-slate-100 text-left";
        wrapper.appendChild(dropdown);

        let debounceTimer = null;
        let controller = null;

        const hideDropdown = () => {
            dropdown.classList.add("hidden");
        };

        input.addEventListener("input", () => {
            const q = input.value.trim();
            clearTimeout(debounceTimer);

            if (q.length < 2) {
                dropdown.innerHTML = "";
                hideDropdown();
                return;
            }

            debounceTimer = setTimeout(() => {
                if (controller) controller.abort();
                controller = new AbortController();

                fetch(`/api/locations/search?q=${encodeURIComponent(q)}`, {
                    signal: controller.signal,
                })
                    .then((res) => res.json())
                    .then((items) => {
                        dropdown.innerHTML = "";
                        if (!Array.isArray(items) || items.length === 0) {
                            hideDropdown();
                            return;
                        }

                        items.forEach((item) => {
                            const li = document.createElement("li");
                            li.className =
                                "px-4 py-2.5 text-sm text-slate-700 hover:bg-brand-sky/40 cursor-pointer flex items-center justify-between gap-2";
                            li.innerHTML = `
                                <span class="font-medium truncate"></span>
                                <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 shrink-0"></span>
                            `;
                            li.children[0].textContent = item.label;
                            li.children[1].textContent = item.type;

                            li.addEventListener("mousedown", (e) => {
                                e.preventDefault();
                                input.value = item.label;
                                hideDropdown();
                            });

                            dropdown.appendChild(li);
                        });

                        dropdown.classList.remove("hidden");
                    })
                    .catch(() => {});
            }, 250);
        });

        input.addEventListener("blur", () => {
            setTimeout(hideDropdown, 150);
        });
    });
});
