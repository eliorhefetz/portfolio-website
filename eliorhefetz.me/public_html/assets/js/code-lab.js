document.addEventListener("DOMContentLoaded", () => {
    const entryOptions = [...document.querySelectorAll("[data-entry-option]")];
    const previewFrame = document.getElementById("lab-preview-frame");
    const codeOutput = document.getElementById("lab-code-output");
    const viewerTitle = document.getElementById("lab-viewer-title");
    const viewerSubtitle = document.getElementById("lab-viewer-subtitle");
    const copyButton = document.getElementById("lab-copy-btn");
    const selectButton = document.getElementById("lab-select-btn");
    const selectMenu = document.getElementById("lab-select-menu");

    const getTemplateContent = (templateId) => {
        return document.getElementById(templateId)?.textContent ?? "";
    };

    const buildPreviewDocument = (html) => {
        const trimmedHtml = (html || "").trim();

        if (/^<!doctype html/i.test(trimmedHtml) || /^<html[\s>]/i.test(trimmedHtml)) {
            return trimmedHtml;
        }

        return `<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <style>
        html, body {
            margin: 0;
            padding: 0;
            background: #0b1120;
            color: #e5eefb;
            overflow: auto;
            scrollbar-width: thin;
            scrollbar-color: rgba(56,189,248,.8) rgba(255,255,255,.04);
        }

        body::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }

        body::-webkit-scrollbar-track {
            background: rgba(255,255,255,.04);
            border-radius: 999px;
        }

        body::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, rgba(56,189,248,.85), rgba(14,165,233,.72));
            border-radius: 999px;
            border: 2px solid rgba(2,6,23,.9);
        }

        * {
            box-sizing: border-box;
        }
    </style>
</head>
<body>
    ${html || ""}
</body>
</html>`;
    };

    const resetViewer = () => {
        if (viewerTitle) {
            viewerTitle.textContent = "Select an entry to inspect its source files.";
        }

        if (viewerSubtitle) {
            viewerSubtitle.textContent =
                "Select an entry to inspect its preview and implementation details.";
        }

        if (codeOutput) {
            codeOutput.textContent = "// Source output will appear here.";
        }

        if (previewFrame) {
            previewFrame.hidden = true;
            previewFrame.removeAttribute("srcdoc");
            previewFrame.src = "about:blank";
        }

        if (copyButton) {
            copyButton.disabled = true;
            copyButton.dataset.copyValue = "";
        }

        if (selectButton) {
            selectButton.textContent = "Select";
        }

        entryOptions.forEach((entry) => entry.classList.remove("is-active"));
    };

    const closeMenu = () => {
        if (selectMenu) {
            selectMenu.hidden = true;
        }

        if (selectButton) {
            selectButton.setAttribute("aria-expanded", "false");
        }
    };

    const openMenu = () => {
        if (selectMenu) {
            selectMenu.hidden = false;
        }

        if (selectButton) {
            selectButton.setAttribute("aria-expanded", "true");
        }
    };

    const renderEntry = (entry) => {
        if (!previewFrame) return;

        const isRunnable = entry.dataset.previewType === "runnable";
        const title = entry.dataset.title?.trim() || "Entry";
        const description = entry.dataset.description?.trim() || "";
        const demoHtml = entry.dataset.demoTemplate
            ? getTemplateContent(entry.dataset.demoTemplate)
            : "";
        const sourceCode = entry.dataset.codeTemplate
            ? getTemplateContent(entry.dataset.codeTemplate)
            : "// Source output will appear here.";

        entry.blur();

        document.querySelectorAll("[data-entry-option]").forEach((option) => {
            option.classList.remove("is-active");
        });

        entry.classList.add("is-active");

        if (viewerTitle) {
            viewerTitle.textContent = title;
        }

        if (viewerSubtitle) {
            viewerSubtitle.textContent = description || "Preview and implementation details.";
        }

        if (codeOutput) {
            codeOutput.textContent = sourceCode;
        }

        if (copyButton) {
            copyButton.disabled = !sourceCode;
            copyButton.dataset.copyValue = sourceCode || "";
        }

        if (selectButton) {
            selectButton.textContent = title;
        }

        if (isRunnable && demoHtml.trim()) {
            previewFrame.hidden = false;
            previewFrame.src = "about:blank";

            requestAnimationFrame(() => {
                previewFrame.setAttribute("srcdoc", buildPreviewDocument(demoHtml));
            });
        } else {
            previewFrame.hidden = true;
            previewFrame.removeAttribute("srcdoc");
            previewFrame.src = "about:blank";
        }

        closeMenu();
    };

    if (selectButton && selectMenu) {
        selectButton.addEventListener("click", (event) => {
            event.stopPropagation();

            if (selectMenu.hidden) {
                openMenu();
            } else {
                closeMenu();
            }
        });

        document.addEventListener("click", (event) => {
            if (
                !selectMenu.hidden &&
                !selectMenu.contains(event.target) &&
                !selectButton.contains(event.target)
            ) {
                closeMenu();
            }
        });

        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape") {
                closeMenu();
            }
        });
    }

    entryOptions.forEach((entry) => {
        entry.addEventListener("click", () => renderEntry(entry));
    });

    if (copyButton) {
        copyButton.addEventListener("click", async () => {
            const valueToCopy = copyButton.dataset.copyValue || "";
            if (!valueToCopy) return;

            try {
                await navigator.clipboard.writeText(valueToCopy);
                copyButton.textContent = "Copied";

                setTimeout(() => {
                    copyButton.textContent = "Copy";
                }, 1400);
            } catch {
                copyButton.textContent = "Failed";

                setTimeout(() => {
                    copyButton.textContent = "Copy";
                }, 1400);
            }
        });
    }

    resetViewer();
});