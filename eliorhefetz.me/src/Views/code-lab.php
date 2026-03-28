<?php $codeLabEntries = $codeLabEntries ?? []; ?>

<section class="lab-hero-section" aria-labelledby="code-lab-title">
    <div class="lab-hero">
        <p class="lab-eyebrow">Runnable demos | Source showcases | Technical experiments</p>
        <h1 id="code-lab-title">Code Lab</h1>
        <p class="lab-description">A curated library of runnable demos, implementation samples, and structured source showcases across UI, PHP, automation, and business systems.</p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="#lab-library" data-scroll="lab-library">Browse Code Library</a>
        </div>
    </div>
</section>

<section id="lab-library" class="lab-library-section" aria-labelledby="lab-library-title">
    <div class="section-heading">
        <h2 id="lab-library-title">Library</h2>
        <p>Select an item to preview its output and inspect the source.</p>
    </div>

    <div class="lab-layout lab-layout--dual">
        <section class="lab-preview-pane">
            <div class="lab-panel">
                <div class="lab-panel__topbar">
                    <div>
                        <h3>Preview</h3>
                        <p id="lab-viewer-subtitle">Select an entry to inspect its preview and implementation details.</p>
                    </div>

                    <div class="lab-picker">
                        <button type="button" class="lab-select-btn" id="lab-select-btn" aria-expanded="false" aria-controls="lab-select-menu">Select</button>

                        <div class="lab-select-menu" id="lab-select-menu" hidden>
                            <?php if (!empty($codeLabEntries)): ?>
                                <?php foreach ($codeLabEntries as $entry): ?>
                                    <?php
                                    $previewTemplateId = 'preview-' . $entry['slug'];
                                    $codeTemplateId = 'code-' . $entry['slug'];
                                    ?>
                                    <button
                                        type="button"
                                        class="lab-select-option"
                                        data-entry-option
                                        data-title="<?= htmlspecialchars($entry['title'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-description="<?= htmlspecialchars($entry['description'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-preview-type="<?= htmlspecialchars($entry['type'], ENT_QUOTES, 'UTF-8') ?>"
                                        <?= $entry['preview_html'] !== '' ? 'data-demo-template="' . htmlspecialchars($previewTemplateId, ENT_QUOTES, 'UTF-8') . '"' : '' ?>
                                        <?= $entry['code_text'] !== '' ? 'data-code-template="' . htmlspecialchars($codeTemplateId, ENT_QUOTES, 'UTF-8') . '"' : '' ?>
                                    >
                                        <span class="lab-select-option__title"><?= htmlspecialchars($entry['title'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <span class="lab-select-option__meta"><?= $entry['type'] === 'runnable' ? 'Runnable' : 'Source Only' ?></span>
                                    </button>

                                    <?php if ($entry['preview_html'] !== ''): ?>
                                        <script type="text/plain" id="<?= htmlspecialchars($previewTemplateId, ENT_QUOTES, 'UTF-8') ?>"><?= str_replace('</script>', '<\/script>', $entry['preview_html']) ?></script>
                                    <?php endif; ?>

                                    <?php if ($entry['code_text'] !== ''): ?>
                                        <script type="text/plain" id="<?= htmlspecialchars($codeTemplateId, ENT_QUOTES, 'UTF-8') ?>"><?= str_replace('</script>', '<\/script>', $entry['code_text']) ?></script>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="lab-select-empty">No published entries yet.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="lab-viewer__preview">
                    <iframe id="lab-preview-frame" class="lab-preview-frame" title="Code Lab preview" sandbox="allow-scripts" hidden></iframe>
                </div>
            </div>
        </section>

        <section class="lab-source-pane">
            <div class="lab-panel">
                <div class="lab-panel__topbar">
                    <div>
                        <h3>Source</h3>
                        <p id="lab-viewer-title">Select an entry to inspect its source files.</p>
                    </div>
                    <button type="button" class="lab-copy-btn" id="lab-copy-btn" disabled>Copy</button>
                </div>

                <div class="lab-code-shell lab-code-shell--full">
                    <pre class="lab-code-block"><code id="lab-code-output">// Source output will appear here.</code></pre>
                </div>
            </div>
        </section>
    </div>
</section>