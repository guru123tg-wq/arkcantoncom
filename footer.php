<!-- ═══════════════════════════════════════════
     ARK CANTON — FOOTER (REDESIGNED)
     Dark premium aesthetic · Enhanced modals
     Fonts: Space Grotesk (headings) + Inter (body)
     Drop this block just before </body>
═══════════════════════════════════════════ -->

<!-- ── GOOGLE FONTS ── -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<!-- ── FOOTER CSS ── -->
<style>
    /* ══════════════════════════════════════════════
   DESIGN TOKENS
══════════════════════════════════════════════ */
    :root {
        --teal: #00b3a9;
        --teal-light: #00e0c6;
        --teal-dark: #006070;
        --teal-dim: #004e5c;
        --grad-teal: linear-gradient(90deg, #006070, #00b3a9, #00e0c6);
        --grad-135: linear-gradient(135deg, #004e5c 0%, #00a99e 100%);
        --text-color: #2c3e50;
        --text-muted: #7f8c8d;
        --card-bg: #FFFFFF;
        --ease-std: cubic-bezier(0.25, 0.46, 0.45, 0.94);
        --ease-bounce: cubic-bezier(0.34, 1.56, 0.64, 1);
        --ease-expo: cubic-bezier(0.16, 1, 0.3, 1);
        --r-sm: 8px;
        --r-md: 14px;
        --r-lg: 22px;
        --r-xl: 30px;
        --r-pill: 999px;

        /* ── FONT FAMILIES ── */
        --font-heading: 'Space Grotesk', sans-serif;
        --font-body:    'Inter', sans-serif;
    }

    /* ══════════════════════════════════════════════
   GLOBAL FONT APPLY
══════════════════════════════════════════════ */
    footer,
    footer * {
        font-family: var(--font-body);
    }

    /* Headings use Space Grotesk */
    footer h1,
    footer h2,
    footer h3,
    footer h4,
    footer h5,
    footer h6,
    .footer-about h4,
    .footer-column h4,
    .legal-modal-header h2,
    .legal-modal-body h4,
    .legal-modal-footer button {
        font-family: var(--font-heading);
    }

    /* ══════════════════════════════════════════════
   FOOTER WRAPPER — DARK GLASS THEME
══════════════════════════════════════════════ */
    footer {
        position: relative;
        padding: 88px 5% 28px;
        background: #08111c;
        color: rgba(255, 255, 255, .55);
        overflow: hidden;
    }

    /* animated gradient top border */
    footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #006070, #00b3a9, #00e0c6, #00b3a9, #006070);
        background-size: 200% 100%;
        animation: footerBorder 5s linear infinite;
    }

    @keyframes footerBorder {
        to { background-position: 200% 50%; }
    }

    /* subtle grid texture */
    footer::after {
        content: '';
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(0, 179, 169, .04) 1px, transparent 1px),
            linear-gradient(90deg, rgba(0, 179, 169, .04) 1px, transparent 1px);
        background-size: 56px 56px;
        pointer-events: none;
        z-index: 0;
    }

    /* ambient glow blob */
    .footer-glow {
        position: absolute;
        width: 500px;
        height: 500px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(0, 179, 169, .08) 0%, transparent 70%);
        top: -100px;
        right: -100px;
        pointer-events: none;
        z-index: 0;
    }

    /* ── FOOTER GRID ── */
    .footer-grid {
        display: grid;
        grid-template-columns: 1.6fr 1fr 1fr 1fr;
        gap: 52px;
        margin-bottom: 40px;
        position: relative;
        z-index: 1;
    }

    /* column headings */
    .footer-column h4 {
        margin-bottom: 22px;
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .16em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, .28);
        position: relative;
        padding-bottom: 14px;
        font-family: var(--font-heading);
    }

    .footer-column h4::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 28px;
        height: 2px;
        background: var(--grad-teal);
        border-radius: 1px;
        transition: width .4s var(--ease-expo);
    }

    .footer-column:hover h4::after {
        width: 48px;
    }

    /* brand column */
    .footer-about h4 {
        font-size: 1.7rem;
        font-weight: 800;
        letter-spacing: -.03em;
        text-transform: none;
        color: transparent;
        background: var(--grad-teal);
        -webkit-background-clip: text;
        background-clip: text;
        padding-bottom: 0;
        margin-bottom: 16px;
        font-family: var(--font-heading);
    }

    .footer-about h4::after {
        display: none;
    }

    .footer-about .tagline {
        font-size: .9rem;
        line-height: 1.8;
        color: rgba(255, 255, 255, .42);
        margin-bottom: 24px;
        max-width: 280px;
        font-family: var(--font-body);
        font-weight: 400;
        letter-spacing: -.01em;
    }

    /* divider between brand text and socials */
    .footer-about-divider {
        width: 40px;
        height: 2px;
        background: var(--grad-teal);
        border-radius: 1px;
        margin-bottom: 22px;
    }

    .footer-column p,
    .footer-column li {
        font-size: .88rem;
        line-height: 1.9;
        color: rgba(255, 255, 255, .45);
        font-family: var(--font-body);
        font-weight: 400;
    }

    .footer-column ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-column li {
        margin-bottom: 6px;
    }

    .footer-column a {
        color: rgba(255, 255, 255, .45);
        text-decoration: none;
        transition: color .3s ease, padding-left .22s var(--ease-std);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: var(--font-body);
        font-weight: 400;
    }

    .footer-column a::before {
        content: '';
        display: inline-block;
        width: 0;
        height: 1px;
        background: var(--teal);
        transition: width .3s var(--ease-expo);
        flex-shrink: 0;
    }

    .footer-column a:hover {
        color: var(--teal-light);
    }

    .footer-column a:hover::before {
        width: 10px;
    }

    /* gradient text utility */
    .gradient-text {
        background: var(--grad-teal);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    /* ── SOCIAL ICONS ── */
    .social-icons {
        display: flex;
        gap: 12px;
    }

    .social-icons a {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, .06);
        border: 1px solid rgba(255, 255, 255, .1);
        border-radius: var(--r-md);
        color: rgba(255, 255, 255, .55);
        transition:
            background .3s ease,
            border-color .3s ease,
            transform .35s var(--ease-bounce),
            box-shadow .3s ease,
            color .3s ease;
    }

    .social-icons a:hover {
        background: rgba(0, 179, 169, .2);
        border-color: rgba(0, 179, 169, .5);
        color: var(--teal-light);
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 179, 169, .25);
    }

    .social-icons svg {
        width: 18px;
        height: 18px;
        fill: currentColor;
    }

    /* ── FOOTER BOTTOM BAR ── */
    .footer-bottom {
        position: relative;
        z-index: 1;
        text-align: center;
        padding-top: 28px;
        border-top: 1px solid rgba(255, 255, 255, .08);
        font-size: .82rem;
        color: rgba(255, 255, 255, .28);
        font-family: var(--font-body);
        font-weight: 400;
        letter-spacing: -.005em;
    }

    .footer-links {
        margin-top: 10px;
    }

    .footer-links a {
        color: rgba(255, 255, 255, .3);
        text-decoration: none;
        margin: 0 12px;
        position: relative;
        transition: color .3s ease;
        font-size: .82rem;
        font-family: var(--font-body);
        font-weight: 500;
    }

    .footer-links a::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 1px;
        background: var(--teal);
        transition: width .3s ease;
    }

    .footer-links a:hover {
        color: var(--teal);
    }

    .footer-links a:hover::after {
        width: 100%;
    }

    /* separator dot */
    .footer-links a:not(:last-child)::before {
        content: '·';
        position: absolute;
        right: -14px;
        color: rgba(255, 255, 255, .15);
        pointer-events: none;
    }

    /* ══════════════════════════════════════════════
   LEGAL MODALS — PREMIUM REDESIGN
══════════════════════════════════════════════ */
    .legal-modal {
        position: fixed;
        inset: 0;
        z-index: 1060;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
        background: rgba(8, 17, 28, 0);
        backdrop-filter: blur(0px);
        -webkit-backdrop-filter: blur(0px);
        visibility: hidden;
        pointer-events: none;
        transition: background .4s ease, backdrop-filter .4s ease, visibility .4s ease;
    }

    .legal-modal.active {
        background: rgba(8, 17, 28, .75);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        visibility: visible;
        pointer-events: all;
    }

    .legal-modal-content {
        background: #0e1825;
        border: 1px solid rgba(0, 179, 169, .18);
        width: 100%;
        max-width: 660px;
        max-height: 88vh;
        border-radius: var(--r-xl);
        overflow: hidden;
        position: relative;
        box-shadow: 0 48px 120px rgba(0, 0, 0, .5), 0 0 0 1px rgba(0, 179, 169, .12);
        display: flex;
        flex-direction: column;
        transform: scale(.88) translateY(32px);
        opacity: 0;
        transition: transform .45s var(--ease-bounce), opacity .35s ease;
        font-family: var(--font-body);
    }

    .legal-modal.active .legal-modal-content {
        transform: scale(1) translateY(0);
        opacity: 1;
    }

    /* flowing top bar */
    .legal-modal-content::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        z-index: 2;
        background: linear-gradient(90deg, #006070, #00b3a9, #00e0c6, #00b3a9, #006070);
        background-size: 200% 100%;
        animation: footerBorder 3s linear infinite;
        border-radius: var(--r-xl) var(--r-xl) 0 0;
    }

    /* modal header */
    .legal-modal-header {
        padding: 32px 36px 24px;
        border-bottom: 1px solid rgba(255, 255, 255, .06);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-shrink: 0;
    }

    .legal-modal-title-row {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .legal-modal-icon {
        width: 52px;
        height: 52px;
        border-radius: var(--r-md);
        background: var(--grad-135);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 8px 24px rgba(0, 96, 112, .35);
    }

    .legal-modal-icon svg {
        width: 26px;
        height: 26px;
        fill: white;
    }

    .legal-modal-header h2 {
        font-size: 1.4rem;
        font-weight: 700;
        color: #fff;
        margin: 0 0 4px;
        letter-spacing: -.025em;
        font-family: var(--font-heading);
    }

    .legal-modal-header .legal-updated {
        font-size: .72rem;
        color: rgba(255, 255, 255, .35);
        letter-spacing: .03em;
        font-family: var(--font-body);
        font-weight: 400;
    }

    .legal-modal-close {
        width: 38px;
        height: 38px;
        border-radius: var(--r-md);
        background: rgba(255, 255, 255, .07);
        border: 1px solid rgba(255, 255, 255, .1);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: rgba(255, 255, 255, .45);
        flex-shrink: 0;
        transition: background .22s, color .22s, border-color .22s, transform .25s var(--ease-bounce);
    }

    .legal-modal-close:hover {
        background: rgba(255, 80, 80, .18);
        border-color: rgba(255, 80, 80, .35);
        color: #ff6b6b;
        transform: scale(1.1) rotate(90deg);
    }

    /* modal body */
    .legal-modal-body {
        padding: 28px 36px;
        overflow-y: auto;
        flex: 1;
        scrollbar-width: thin;
        scrollbar-color: rgba(0, 179, 169, .3) transparent;
        font-family: var(--font-body);
    }

    .legal-modal-body::-webkit-scrollbar { width: 4px; }
    .legal-modal-body::-webkit-scrollbar-thumb {
        background: rgba(0, 179, 169, .3);
        border-radius: 4px;
    }

    .legal-modal-body > p:first-child {
        font-size: .92rem;
        color: rgba(255, 255, 255, .45);
        line-height: 1.8;
        margin-bottom: 20px;
        font-weight: 400;
        letter-spacing: -.01em;
    }

    .legal-modal-body h4 {
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: var(--teal);
        margin: 28px 0 10px;
        display: flex;
        align-items: center;
        gap: 8px;
        font-family: var(--font-heading);
    }

    .legal-modal-body h4::before {
        content: '';
        display: inline-block;
        width: 16px;
        height: 2px;
        background: var(--grad-teal);
        border-radius: 1px;
        flex-shrink: 0;
    }

    .legal-modal-body p,
    .legal-modal-body li {
        font-size: .88rem;
        line-height: 1.8;
        color: rgba(255, 255, 255, .42);
        margin-bottom: 8px;
        font-weight: 400;
        letter-spacing: -.01em;
    }

    .legal-modal-body a {
        color: var(--teal);
        text-decoration: none;
    }

    .legal-modal-body a:hover {
        color: var(--teal-light);
        text-decoration: underline;
    }

    /* modal footer */
    .legal-modal-footer {
        padding: 20px 36px;
        border-top: 1px solid rgba(255, 255, 255, .06);
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        flex-shrink: 0;
    }

    .legal-modal-footer button {
        padding: 12px 30px;
        background: var(--grad-135);
        border: none;
        color: white;
        font-weight: 600;
        font-size: .88rem;
        font-family: var(--font-heading);
        letter-spacing: -.01em;
        border-radius: var(--r-pill);
        cursor: pointer;
        position: relative;
        overflow: hidden;
        transition: transform .25s var(--ease-bounce), box-shadow .28s ease;
    }

    .legal-modal-footer button::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .18), transparent);
        transform: translateX(-100%);
        transition: transform .55s ease;
    }

    .legal-modal-footer button:hover::before { transform: translateX(100%); }
    .legal-modal-footer button:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(0, 96, 112, .38);
    }

    /* ══════════════════════════════════════════════
   FLOATING ACTION BUTTONS
══════════════════════════════════════════════ */
    .floating-action-buttons {
        position: fixed;
        bottom: 30px;
        left: 30px;
        z-index: 999;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .fab {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        color: white;
        box-shadow: 0 6px 20px rgba(0, 0, 0, .22);
        text-decoration: none;
        transition: transform .32s var(--ease-bounce), box-shadow .3s ease;
        position: relative;
    }

    .fab::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 50%;
        background: inherit;
        z-index: -1;
        animation: fabPulse 2.8s ease-out infinite;
    }

    @keyframes fabPulse {
        0%   { transform: scale(1);    opacity: .5; }
        70%  { transform: scale(1.65); opacity: 0;  }
        100% { transform: scale(1.65); opacity: 0;  }
    }

    .fab:hover {
        transform: scale(1.12) translateY(-3px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, .3);
    }

    .fab svg { width: 26px; height: 26px; }
    .fab.whatsapp { background: #25D366; }
    .fab.mail     { background: #EA4335; }

    .fab.whatsapp img {
        width: 28px;
        height: 28px;
        object-fit: contain;
    }

    /* ══════════════════════════════════════════════
   BACK TO TOP
══════════════════════════════════════════════ */
    .back-to-top {
        position: fixed;
        bottom: 25px;
        right: 25px;
        z-index: 1000;
        width: 50px;
        height: 50px;
        background: var(--grad-135);
        color: #fff;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        text-decoration: none;
        box-shadow: 0 6px 20px rgba(0, 96, 112, .32);
        opacity: 0;
        visibility: hidden;
        transform: translateY(16px);
        transition: opacity .4s ease, visibility .4s ease, transform .4s var(--ease-bounce), box-shadow .3s ease;
    }

    .back-to-top.visible {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .back-to-top:hover {
        transform: translateY(-5px) scale(1.1);
        box-shadow: 0 14px 30px rgba(0, 96, 112, .45);
    }

    /* ══════════════════════════════════════════════
   SCROLL REVEAL HELPERS
══════════════════════════════════════════════ */
    .reveal {
        opacity: 0;
        transform: translateY(44px);
        transition: opacity .8s var(--ease-expo), transform .8s var(--ease-expo);
    }

    .reveal.revealed { opacity: 1; transform: translateY(0); }

    .reveal-left {
        opacity: 0;
        transform: translateX(-55px);
        transition: opacity .8s var(--ease-expo), transform .8s var(--ease-expo);
    }

    .reveal-left.revealed { opacity: 1; transform: translateX(0); }

    .reveal-right {
        opacity: 0;
        transform: translateX(55px);
        transition: opacity .8s var(--ease-expo), transform .8s var(--ease-expo);
    }

    .reveal-right.revealed { opacity: 1; transform: translateX(0); }

    /* ══════════════════════════════════════════════
   RESPONSIVE
══════════════════════════════════════════════ */
    @media (max-width: 1024px) {
        .footer-grid { grid-template-columns: 1fr 1fr; gap: 36px; }
    }

    @media (max-width: 768px) {
        footer { padding: 60px 5% 24px; }
        .footer-grid { grid-template-columns: 1fr 1fr; gap: 28px; margin-bottom: 44px; }
        .legal-modal-header,
        .legal-modal-body,
        .legal-modal-footer { padding-left: 24px; padding-right: 24px; }
        .floating-action-buttons { bottom: 20px; left: 20px; }
        .back-to-top { bottom: 20px; right: 20px; }
    }

    @media (max-width: 480px) {
        .footer-grid { grid-template-columns: 1fr; }
        .footer-about h4 { font-size: 1.4rem; }
        .legal-modal-content { border-radius: var(--r-lg); }
    }
</style>


<!-- ── FOOTER HTML ── -->
<footer>
    <!-- ambient glow blob -->
    <div class="footer-glow"></div>

    <div class="footer-grid">

        <!-- Brand column -->
        <div class="footer-column footer-about">
            <h4 class="gradient-text">Ark Canton</h4>
            <div class="footer-about-divider"></div>
            <p class="tagline">Engineering your digital future with reliable IT sales, resilient service, and robust solutions. Your success is our ultimate metric.</p>
            <div class="social-icons">
                <a href="https://www.facebook.com/arkcantonchennai" title="Facebook" target="_blank" rel="noopener noreferrer">
                    <svg viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                </a>
                <a href="https://x.com/Ark_Canton" title="Twitter/X" target="_blank" rel="noopener noreferrer">
                    <svg viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/></svg>
                </a>
                <a href="https://www.linkedin.com/company/arkcanton/" title="LinkedIn" target="_blank" rel="noopener noreferrer">
                    <svg viewBox="0 0 24 24"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
                </a>
            </div>
        </div>

        <!-- Address -->
        <div class="footer-column">
            <h4>Address</h4>
            <p>Rayala Towers, Tower 2,<br>Old No. 781, New No. 158,<br>First Floor, Office 2,<br>Chennai – 600 002, Tamil Nadu</p>
        </div>

        <!-- Working Hours -->
        <div class="footer-column">
            <h4>Working Hours</h4>
            <ul>
                <li>Mon – Fri: 9:00 AM – 6:00 PM</li>
                <li>Sat: 10:00 AM – 3:00 PM</li>
                <li>Sun: Closed</li>
            </ul>
        </div>

        <!-- Contact -->
        <div class="footer-column">
            <h4>Get In Touch</h4>
            <ul>
                <li><a href="tel:+919092474751">+91 909 247 4751</a></li>
                <li><a href="mailto:sales@arkcanton.com">sales@arkcanton.com</a></li>
                <li><a href="contact.php">Contact Us</a></li>
                <li><a href="faq.php" rel="noopener noreferrer">Help &amp; FAQs</a></li>
            </ul>
        </div>

    </div><!-- /footer-grid -->

    <div class="footer-bottom">
        <p>&copy; <?php echo date("Y"); ?> Ark Canton Enterprises Private Limited. All Rights Reserved. | Powered by ACD</p>
        <div class="footer-links">
            <a href="#" data-modal-target="#privacyModal">Privacy Policy</a>
            <a href="#" data-modal-target="#termsModal">Terms of Service</a>
        </div>
    </div>

</footer>


<!-- ══════════════════════════════════════════════
     PRIVACY MODAL
══════════════════════════════════════════════ -->
<div id="privacyModal" class="legal-modal">
    <div class="legal-modal-content">
        <div class="legal-modal-header">
            <div class="legal-modal-title-row">
                <div class="legal-modal-icon">
                    <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/></svg>
                </div>
                <div>
                    <h2>Privacy Policy</h2>
                    <div class="legal-updated">Last Updated: March 16, 2026</div>
                </div>
            </div>
            <button class="legal-modal-close" data-modal-close>&times;</button>
        </div>
        <div class="legal-modal-body">
            <p>Welcome to Ark Canton. We are committed to protecting your privacy and handling your data transparently and responsibly.</p>
            <h4>Information We Collect</h4>
            <p>We may collect personal information such as your name, email address, and phone number when you voluntarily provide it through contact forms, email correspondence, or our live chat service.</p>
            <h4>How We Use Your Information</h4>
            <p>Your data is used solely to respond to inquiries, provide customer support, and improve our services. We do not sell, rent, or share your personal data with third parties for marketing purposes.</p>
            <h4>Data Security</h4>
            <p>We implement industry-standard security measures to protect your information from unauthorized access, alteration, or disclosure.</p>
            <h4>Contact Us</h4>
            <p>If you have any privacy-related questions, please email us at <a href="mailto:sales@arkcanton.com">sales@arkcanton.com</a>.</p>
        </div>
        <div class="legal-modal-footer">
            <button data-modal-close>Got It</button>
        </div>
    </div>
</div>


<!-- ══════════════════════════════════════════════
     TERMS MODAL
══════════════════════════════════════════════ -->
<div id="termsModal" class="legal-modal">
    <div class="legal-modal-content">
        <div class="legal-modal-header">
            <div class="legal-modal-title-row">
                <div class="legal-modal-icon">
                    <svg viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                </div>
                <div>
                    <h2>Terms of Service</h2>
                    <div class="legal-updated">Last Updated: March 16, 2026</div>
                </div>
            </div>
            <button class="legal-modal-close" data-modal-close>&times;</button>
        </div>
        <div class="legal-modal-body">
            <p>By accessing or using this website, you agree to be bound by these Terms of Service. If you disagree with any part of the terms, you may not access the website.</p>
            <h4>Use License</h4>
            <p>Permission is granted for personal, non-commercial use of the materials on this site only. You may not modify, copy, distribute, or use any materials for commercial purposes without prior written consent from Ark Canton.</p>
            <h4>Disclaimer</h4>
            <p>The materials on Ark Canton's website are provided on an 'as is' basis. Ark Canton makes no warranties, expressed or implied, and hereby disclaims all other warranties including merchantability or fitness for a particular purpose.</p>
            <h4>Governing Law</h4>
            <p>These terms are governed by the laws of India, with exclusive jurisdiction in the courts of Chennai, Tamil Nadu.</p>
        </div>
        <div class="legal-modal-footer">
            <button data-modal-close>I Understand</button>
        </div>
    </div>
</div>


<!-- ══════════════════════════════════════════════
     FLOATING ACTION BUTTONS
══════════════════════════════════════════════ -->
<div class="floating-action-buttons">
    <a href="https://wa.me/919092474751" class="fab whatsapp" target="_blank" aria-label="Chat on WhatsApp">
        <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="WhatsApp">
    </a>
    <a href="mailto:sales@arkcanton.com" class="fab mail" aria-label="Send Email">
        <svg viewBox="0 0 24 24" fill="currentColor">
            <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
        </svg>
    </a>
</div>

<a href="#home" class="back-to-top" id="backToTop" aria-label="Back to top">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="18 15 12 9 6 15"/>
    </svg>
</a>


<!-- ── FOOTER JAVASCRIPT ── -->
<script>
    (function() {

        /* ── Footer column stagger reveal ── */
        var footerCols = document.querySelectorAll('.footer-column');
        var fObs = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (!entry.isIntersecting) return;
                footerCols.forEach(function(col, i) {
                    setTimeout(function() {
                        col.style.transition = 'opacity .7s ease, transform .7s cubic-bezier(0.16,1,0.3,1)';
                        col.style.opacity = '1';
                        col.style.transform = 'translateY(0)';
                    }, i * 110);
                });
                fObs.unobserve(entry.target);
            });
        }, { threshold: .12 });

        footerCols.forEach(function(col) {
            col.style.opacity = '0';
            col.style.transform = 'translateY(30px)';
        });
        if (footerCols.length) fObs.observe(footerCols[0]);

        /* ── Legal modals — open ── */
        document.querySelectorAll('[data-modal-target]').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                var modal = document.querySelector(btn.dataset.modalTarget);
                if (modal) {
                    modal.classList.add('active');
                    document.body.style.overflow = 'hidden';
                }
            });
        });

        /* ── Legal modals — close (button) ── */
        document.querySelectorAll('[data-modal-close]').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var modal = btn.closest('.legal-modal');
                if (modal) {
                    modal.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });
        });

        /* ── Legal modals — close (backdrop) ── */
        document.querySelectorAll('.legal-modal').forEach(function(modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });
        });

        /* ── Legal modals — close (Escape key) ── */
        document.addEventListener('keydown', function(e) {
            if (e.key !== 'Escape') return;
            document.querySelectorAll('.legal-modal').forEach(function(m) {
                m.classList.remove('active');
            });
            document.body.style.overflow = '';
        });

        /* ── Nav scroll state + Back-to-top ── */
        var nav = document.querySelector('nav');
        var hamburger = document.querySelector('.hamburger-menu');
        var navLinks = document.querySelector('.nav-links');
        var btt = document.getElementById('backToTop') || document.getElementById('btt');

        window.addEventListener('scroll', function() {
            if (nav) nav.classList.toggle('scrolled', window.scrollY > 10);
            if (btt) btt.classList.toggle('visible', window.scrollY > 400);
        });

        if (hamburger && navLinks) {
            hamburger.addEventListener('click', function() {
                hamburger.classList.toggle('active');
                navLinks.classList.toggle('nav-active');
            });
        }

        document.querySelectorAll('.nav-links .has-dropdown > a').forEach(function(link) {
            link.addEventListener('click', function(e) {
                if (window.innerWidth <= 1024) {
                    e.preventDefault();
                    this.parentElement.classList.toggle('open');
                }
            });
        });

        if (btt) {
            btt.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        /* ── Scroll reveal (general .reveal elements) ── */
        var revealObs = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    revealObs.unobserve(entry.target);
                }
            });
        }, { threshold: .1 });

        document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(function(el) {
            revealObs.observe(el);
        });

    })();
</script>