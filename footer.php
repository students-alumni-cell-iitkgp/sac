<?php
if (!function_exists('sac_footer_escape')) {
    function sac_footer_escape($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('sac_footer_icon')) {
    function sac_footer_icon($name, $size = 17) {
        $paths = [
            'mail' => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
            'phone' => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
            'map-pin' => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
            'globe' => '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>',
            'instagram' => '<rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>',
            'facebook' => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
            'linkedin' => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/>',
            'youtube' => '<path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3z"/>',
            'x-social' => '<path d="M4 4l11.733 16h4.267l-11.733 -16z"/><path d="M4 20l6.768 -6.768m2.46 -2.46l6.772 -6.772"/>',
        ];
        $size = (int) $size;
        $inner = isset($paths[$name]) ? $paths[$name] : '';

        return '<svg class="sac-icon" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $inner . '</svg>';
    }
}

$sac_footer_nav = [
    ['label' => 'Home', 'href' => 'index.php'],
    ['label' => 'Events', 'href' => 'aam22.php'],
    ['label' => 'Initiatives', 'href' => 'mentorship.php'],
    ['label' => 'Publications', 'href' => 'yearbook.php'],
    ['label' => 'The Team', 'href' => 'team.php'],
    ['label' => 'Sponsors', 'href' => 'sponsors2026.php'],
];

$sac_footer_socials = [
    ['label' => 'Instagram', 'icon' => 'instagram', 'href' => 'https://www.instagram.com/sac.iitkgp/?hl=en'],
    ['label' => 'Facebook', 'icon' => 'facebook', 'href' => 'https://www.facebook.com/iitkgp.alumnicell'],
    ['label' => 'LinkedIn', 'icon' => 'linkedin', 'href' => 'https://www.linkedin.com/company/sac-iitkgp/mycompany/'],
    ['label' => 'YouTube', 'icon' => 'youtube', 'href' => 'https://www.youtube.com/c/StudentsAlumniCellIITKharagpur'],
    ['label' => 'X (Twitter)', 'icon' => 'x-social', 'href' => 'https://x.com/IITKgpAlumni'],
    ['label' => 'Medium', 'icon' => 'medium', 'href' => 'https://studentsalumnicell-iitkgp.medium.com/'],
];
?>
<footer class="sac-footer">
    <div class="sac-footer-container">
        <div class="sac-footer-grid">
            <section class="sac-footer-brand" aria-label="About SAC">
                <div class="sac-footer-mark">SAC</div>
                <div class="sac-footer-sub">Students' Alumni Cell</div>
                <div class="sac-footer-sub">IIT Kharagpur</div>
                <p class="sac-footer-tagline">
                    Connecting the KGP community across generations, borders, and time.
                </p>

                <div class="sac-footer-social">
                    <h4 class="sac-footer-heading">Follow SAC</h4>
                    <div class="sac-social-row">
                        <?php foreach ($sac_footer_socials as $social): ?>
                            <a
                                class="sac-social-link"
                                href="<?php echo sac_footer_escape($social['href']); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="<?php echo sac_footer_escape($social['label']); ?>"
                                title="<?php echo sac_footer_escape($social['label']); ?>"
                            >
                                <?php if ($social['icon'] === 'medium'): ?>
                                    <i class="fab fa-medium sac-medium-icon" aria-hidden="true"></i>
                                <?php else: ?>
                                    <?php echo sac_footer_icon($social['icon']); ?>
                                <?php endif; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <section>
                <h4 class="sac-footer-heading">Navigation</h4>
                <ul class="sac-footer-list">
                    <?php foreach ($sac_footer_nav as $nav_link): ?>
                        <li>
                            <a class="sac-footer-link" href="<?php echo sac_footer_escape($nav_link['href']); ?>">
                                <?php echo sac_footer_escape($nav_link['label']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <section>
                <h4 class="sac-footer-heading">Contact SAC</h4>
                <div class="sac-contact-list">
                    <a class="sac-contact-item" href="mailto:aao@hijli.iitkgp.ac.in">
                        <?php echo sac_footer_icon('mail', 15); ?>
                        <span>aao@hijli.iitkgp.ac.in</span>
                    </a>
                    <a class="sac-contact-item" href="tel:+913222281860">
                        <?php echo sac_footer_icon('phone', 15); ?>
                        <span>03222-281860</span>
                    </a>
                    <div class="sac-contact-item">
                        <?php echo sac_footer_icon('map-pin', 15); ?>
                        <span>Office of Alumni Affairs, IIT Kharagpur,<br>West Bengal &mdash; 721302, India</span>
                    </div>
                    <a
                        class="sac-contact-item"
                        href="https://www.iitkgp.ac.in"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <?php echo sac_footer_icon('globe', 15); ?>
                        <span>iitkgp.ac.in</span>
                    </a>
                </div>
            </section>

            <div
                class="sac-footer-map"
                role="region"
                aria-label="Map to the Office of Alumni Affairs"
            >
                <iframe
                    title="Map to the Office of Alumni Affairs, IIT Kharagpur"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1775.2760083536493!2d87.30775674853604!3d22.314068267200664!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a1d4522a211b131%3A0xa841704d3326681b!2sAlumni%20Affairs%20%26%20International%20Relations!5e0!3m2!1sen!2sin!4v1729339099517!5m2!1sen!2sin"
                    loading="lazy"
                    allowfullscreen
                    referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
            </div>
        </div>

        <div class="sac-footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Students' Alumni Cell, IIT Kharagpur. All rights reserved.</p>
            <p>Office of Alumni Affairs &amp; International Relations</p>
        </div>
    </div>
</footer>
<button
    type="button"
    class="sac-back-to-top"
    id="sacBackToTop"
    aria-label="Back to top"
    title="Back to top"
>
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m18 15-6-6-6 6"/>
    </svg>
</button>
<script>
    (function () {
        var btn = document.getElementById("sacBackToTop");
        if (!btn) return;

        var reducedMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        var ticking = false;

        function updateVisibility() {
            var y = window.scrollY || document.documentElement.scrollTop || 0;
            btn.classList.toggle("is-visible", y > 300);
            ticking = false;
        }

        window.addEventListener("scroll", function () {
            if (!ticking) {
                window.requestAnimationFrame(updateVisibility);
                ticking = true;
            }
        }, { passive: true });

        btn.addEventListener("click", function () {
            window.scrollTo({
                top: 0,
                behavior: reducedMotion ? "auto" : "smooth"
            });
        });

        updateVisibility();
    })();
</script>
<script defer src="https://use.fontawesome.com/releases/v5.0.7/js/all.js"></script>
