<footer class="site-footer">
    <div class="container">
        <div class="footer-content">
            <p class="footer-text">
                © <?= date('Y') ?> Fanimation Holdings. All rights reserved.
            </p>
            <div class="footer-links">
                <a href="/sitemap">Site map</a>
                <span class="separator">•</span>
                <a href="/gallery">Thư viện</a>
                <span class="separator">•</span>
                <a href="/contact">Liên hệ</a>
            </div>
        </div>
    </div>
</footer>

<style>
.site-footer {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    color: #e0e0e0;
    padding: 1.5rem 0;
    margin-top: auto;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.site-footer .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
}

.site-footer .footer-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.site-footer .footer-text {
    margin: 0;
    font-size: 0.875rem;
    color: #b0b0b0;
}

.site-footer .footer-links {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.875rem;
}

.site-footer .footer-links a {
    color: #e0e0e0;
    text-decoration: none;
    transition: color 0.2s ease;
}

.site-footer .footer-links a:hover {
    color: #4a9eff;
}

.site-footer .separator {
    color: #666;
}

/* Mobile responsive */
@media (max-width: 768px) {
    .site-footer .footer-content {
        flex-direction: column;
        text-align: center;
        gap: 0.75rem;
    }
    
    .site-footer {
        padding: 1.25rem 0;
    }
}

/* Ensure footer stays at bottom */
body {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

.app-shell {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

main {
    flex: 1;
}
</style>
