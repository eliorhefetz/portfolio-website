    </main>

    <footer id="footer">
        <div class="footer-content">
            <div class="footer-text">
                <p>&copy; <?= date('Y') ?> Elior Hefetz. Web Development & Digital Solutions.</p>
<div class="footer-links">
    <a class="footer-policy-link" href="/privacy-policy">Privacy Policy</a>
<span class="footer-separator" aria-hidden="true">|</span>
<a class="footer-policy-link" href="/terms-of-use">Terms of Use</a>
<span class="footer-separator" aria-hidden="true">|</span>
<a class="footer-policy-link" href="/accessibility-statement">Accessibility Statement</a>
</div>
            </div>
            <div class="social-icons" aria-label="Social links">
                <a href="https://www.linkedin.com/in/eliorhefetz" target="_blank" rel="noopener noreferrer" aria-label="Visit Elior Hefetz LinkedIn profile">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                </a>
                <a href="https://github.com/eliorhefetz" target="_blank" rel="noopener noreferrer" aria-label="Visit Elior Hefetz GitHub profile">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                </a>
                <a href="https://instagram.com/eliorhefetz" target="_blank" rel="noopener noreferrer" aria-label="Visit Elior Hefetz Instagram profile">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                </a>
            </div>
        </div>
    </footer>

    <?php if (!empty($assets['js'])): ?>
        <?php foreach ($assets['js'] as $js): ?>
            <script src="<?= htmlspecialchars($js, ENT_QUOTES, 'UTF-8') . asset_version($js) ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <button
    id="a11y-toggle"
    class="accessibility-fab"
    type="button"
    aria-label="Open accessibility menu"
    aria-controls="a11y-panel"
    aria-expanded="false"
>
    <svg class="a11y-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle cx="12" cy="5" r="2.2" fill="currentColor"></circle>
        <path d="M12 8.5c-1.8 0-3.3 1.5-3.3 3.3v.6H6.2a1 1 0 0 0 0 2h2.5v6.1a1 1 0 1 0 2 0v-4h2.6v4a1 1 0 1 0 2 0v-6.1h2.5a1 1 0 0 0 0-2h-2.5v-.6c0-1.8-1.5-3.3-3.3-3.3Z" fill="currentColor"></path>
    </svg>
</button>

<div id="a11y-panel" class="accessibility-panel" hidden aria-label="Accessibility menu" role="dialog">
    <button type="button" class="a11y-btn" data-action="font-up">Increase Text</button>
    <button type="button" class="a11y-btn" data-action="font-down">Decrease Text</button>
    <button type="button" class="a11y-btn" data-action="contrast-toggle" aria-pressed="false">High Contrast</button>
    <button type="button" class="a11y-btn" data-action="links-toggle" aria-pressed="false">Highlight Links</button>
    <button type="button" class="a11y-btn" data-action="spacing-toggle" aria-pressed="false">Line Spacing</button>
    <button type="button" class="a11y-btn" data-action="images-toggle" aria-pressed="false">Hide Images</button>
    <button type="button" class="a11y-btn" data-action="reset">Reset Settings</button>
</div>

</body>
</html>