function initAccessibilityControls() {
    const toggleButton = document.getElementById("a11y-toggle");
    const panel = document.getElementById("a11y-panel");

    if (!toggleButton || !panel) return;

    const storageKey = "a11ySettings";
    const minFontScale = 80;
    const maxFontScale = 122;
    const fontStep = 3;
    const minNavScale = 0.82;

    const classNames = {
        contrast: "a11y-contrast",
        links: "a11y-links",
        spacing: "a11y-lineheight",
        images: "a11y-images-off"
    };

    let fontScale = 100;

    function clampFontScale(value) {
        return Math.min(maxFontScale, Math.max(minFontScale, value));
    }

    function applyTextScale() {
        document.documentElement.style.setProperty(
            "--a11y-text-scale",
            (fontScale / 100).toFixed(2)
        );
    }

    function getNavElements() {
        const navWrapper = document.querySelector(".nav-inner");
        if (!navWrapper) return null;

        const brand = navWrapper.querySelector(".brand");
        const menu = navWrapper.querySelector(".menu");

        if (brand && menu) {
            return { navWrapper, brand, menu };
        }

        return null;
    }

    function adjustNavScale() {
        const navElements = getNavElements();
        if (!navElements) return;

        const currentScale =
            parseFloat(
                getComputedStyle(document.documentElement).getPropertyValue("--a11y-text-scale")
            ) || 1;

        let navScale = currentScale;

        navElements.navWrapper.classList.remove("a11y-nav-freeze");
        navElements.navWrapper.style.removeProperty("--a11y-nav-freeze-scale");
        document.documentElement.style.setProperty("--a11y-text-scale-nav", String(navScale));

        navElements.navWrapper.offsetWidth;

        const navWidth = navElements.navWrapper.getBoundingClientRect().width;
        const brandWidth = navElements.brand.getBoundingClientRect().width;
        const availableMenuWidth = navWidth - brandWidth - 60;

        if (availableMenuWidth <= 0) {
            document.documentElement.style.setProperty(
                "--a11y-text-scale-nav",
                String(minNavScale)
            );
            navElements.navWrapper.classList.add("a11y-nav-freeze");
            return;
        }

        let menuScrollWidth = navElements.menu.scrollWidth;

        while (menuScrollWidth > availableMenuWidth && navScale > minNavScale) {
            navScale = Math.max(minNavScale, +(navScale - 0.02).toFixed(2));
            document.documentElement.style.setProperty("--a11y-text-scale-nav", String(navScale));
            navElements.navWrapper.offsetWidth;
            menuScrollWidth = navElements.menu.scrollWidth;
        }

        if (menuScrollWidth > availableMenuWidth) {
            navElements.navWrapper.classList.add("a11y-nav-freeze");
        } else {
            navElements.navWrapper.classList.remove("a11y-nav-freeze");
        }
    }

    function loadSettings() {
        try {
            const rawSettings = localStorage.getItem(storageKey);
            if (!rawSettings) return;

            const settings = JSON.parse(rawSettings);

            if (typeof settings.fontScale === "number") {
                fontScale = clampFontScale(settings.fontScale);
            }

            if (settings.contrast) {
                document.body.classList.add(classNames.contrast);
            }

            if (settings.links) {
                document.body.classList.add(classNames.links);
            }

            if (settings.spacing) {
                document.body.classList.add(classNames.spacing);
            }

            if (settings.images) {
                document.body.classList.add(classNames.images);
            }
        } catch (error) {
            console.error("Failed to load accessibility settings:", error);
        }
    }

    function saveSettings() {
        const settings = {
            fontScale,
            contrast: document.body.classList.contains(classNames.contrast),
            links: document.body.classList.contains(classNames.links),
            spacing: document.body.classList.contains(classNames.spacing),
            images: document.body.classList.contains(classNames.images)
        };

        try {
            localStorage.setItem(storageKey, JSON.stringify(settings));
        } catch (error) {
            console.error("Failed to save accessibility settings:", error);
        }

        updateButtonsState();
    }

    function getActionButton(actionName) {
        return panel.querySelector(`[data-action="${actionName}"]`);
    }

    function updateButtonsState() {
        const toggleButtons = [
            ["contrast-toggle", classNames.contrast],
            ["links-toggle", classNames.links],
            ["spacing-toggle", classNames.spacing],
            ["images-toggle", classNames.images]
        ];

        for (const [actionName, className] of toggleButtons) {
            const button = getActionButton(actionName);
            if (button) {
                button.setAttribute(
                    "aria-pressed",
                    String(document.body.classList.contains(className))
                );
            }
        }

        const fontUpButton = getActionButton("font-up");
        const fontDownButton = getActionButton("font-down");

        if (fontUpButton) {
            fontUpButton.setAttribute("aria-label", `Increase text size (${fontScale}%)`);
        }

        if (fontDownButton) {
            fontDownButton.setAttribute("aria-label", `Decrease text size (${fontScale}%)`);
        }
    }

    function togglePanel(forceOpen) {
        const shouldOpen = typeof forceOpen === "boolean" ? forceOpen : panel.hidden;

        panel.hidden = !shouldOpen;
        toggleButton.setAttribute("aria-expanded", String(shouldOpen));

        if (shouldOpen) {
            requestAnimationFrame(() => {
                const firstButton = panel.querySelector("button");
                if (firstButton) {
                    firstButton.focus();
                }
            });
        }
    }

    function handleAction(actionName) {
        switch (actionName) {
            case "font-up":
                fontScale = clampFontScale(fontScale + fontStep);
                applyTextScale();
                adjustNavScale();
                break;

            case "font-down":
                fontScale = clampFontScale(fontScale - fontStep);
                applyTextScale();
                adjustNavScale();
                break;

            case "contrast-toggle":
                document.body.classList.toggle(classNames.contrast);
                break;

            case "links-toggle":
                document.body.classList.toggle(classNames.links);
                break;

            case "spacing-toggle":
                document.body.classList.toggle(classNames.spacing);
                break;

            case "images-toggle":
                document.body.classList.toggle(classNames.images);
                break;

            case "reset":
                fontScale = 100;
                applyTextScale();
                document.documentElement.style.setProperty("--a11y-text-scale-nav", "1");
                document.body.classList.remove(
                    classNames.contrast,
                    classNames.links,
                    classNames.spacing,
                    classNames.images
                );

                {
                    const navWrapper = document.querySelector(".nav-inner");
                    if (navWrapper) {
                        navWrapper.classList.remove("a11y-nav-freeze");
                        navWrapper.style.removeProperty("--a11y-nav-freeze-scale");
                    }
                }
                break;
        }

        saveSettings();
    }

    loadSettings();
    applyTextScale();
    updateButtonsState();
    adjustNavScale();

    toggleButton.addEventListener("click", () => togglePanel());

    panel.addEventListener("click", (event) => {
        const actionButton = event.target.closest("[data-action]");
        if (actionButton) {
            handleAction(actionButton.dataset.action);
        }
    });

    document.addEventListener("click", (event) => {
        if (!panel.hidden && !panel.contains(event.target) && !toggleButton.contains(event.target)) {
            togglePanel(false);
        }
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape" && !panel.hidden) {
            event.preventDefault();
            togglePanel(false);
            toggleButton.focus();
            return;
        }

        if (!panel.hidden && event.key === "Tab") {
            const focusableElements = [
                ...panel.querySelectorAll('button,[href],[tabindex]:not([tabindex="-1"])')
            ].filter(
                (element) =>
                    !element.hasAttribute("disabled") &&
                    element.getAttribute("aria-hidden") !== "true"
            );

            if (!focusableElements.length) return;

            const firstElement = focusableElements[0];
            const lastElement = focusableElements[focusableElements.length - 1];

            if (event.shiftKey && document.activeElement === firstElement) {
                event.preventDefault();
                lastElement.focus();
            } else if (!event.shiftKey && document.activeElement === lastElement) {
                event.preventDefault();
                firstElement.focus();
            }

            return;
        }

        if (!event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;

        switch (event.code) {
            case "KeyA":
                event.preventDefault();
                togglePanel(panel.hidden);
                break;

            case "KeyF":
                event.preventDefault();
                handleAction("font-up");
                break;

            case "KeyD":
                event.preventDefault();
                handleAction("font-down");
                break;

            case "KeyC":
                event.preventDefault();
                handleAction("contrast-toggle");
                break;

            case "KeyL":
                event.preventDefault();
                handleAction("links-toggle");
                break;

            case "KeyS":
                event.preventDefault();
                handleAction("spacing-toggle");
                break;

            case "KeyI":
                event.preventDefault();
                handleAction("images-toggle");
                break;

            case "KeyR":
                event.preventDefault();
                handleAction("reset");
                break;
        }
    });

    window.addEventListener(
        "resize",
        () => {
            adjustNavScale();
        },
        { passive: true }
    );
}

document.addEventListener("DOMContentLoaded", () => {
    initAccessibilityControls();
});