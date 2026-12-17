import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';

Alpine.plugin(focus);

/*
 * Consent (Google Consent Mode v2) and ad attribution.
 * Nothing is stored for marketing until the visitor accepts.
 */
const root = document.documentElement.dataset;
const domain = root.cookieDomain ? `; domain=${root.cookieDomain}` : '';
const secure = location.protocol === 'https:' ? '; secure' : '';

const readCookie = (name) => {
    const match = document.cookie.match(new RegExp(`(?:^|; )${name}=([^;]*)`));
    return match ? decodeURIComponent(match[1]) : null;
};
const writeCookie = (name, value, days) => {
    document.cookie = `${name}=${encodeURIComponent(value)}; path=/; max-age=${days * 86400}; samesite=lax${domain}${secure}`;
};

const params = new URLSearchParams(location.search);
const touch = {};
['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'gbraid', 'wbraid', 'fbclid', 'msclkid'].forEach((key) => {
    if (params.get(key)) touch[key] = params.get(key).slice(0, 200);
});
const ownSite = (url) => {
    try {
        const host = new URL(url).hostname;
        return host === root.siteDomain || host.endsWith(`.${root.siteDomain}`);
    } catch {
        return false;
    }
};
const external = document.referrer && !ownSite(document.referrer);
if (external) touch.referrer = document.referrer.slice(0, 500);

let saved = {};
try {
    saved = JSON.parse(readCookie('pqd_attr') || '{}');
} catch {
    saved = {};
}

const isNewTouch = Object.keys(touch).length > 0;
const current = { ...touch, landing_page: (location.origin + location.pathname).slice(0, 500), at: new Date().toISOString() };
const attribution = { first: saved.first || current, last: isNewTouch || !saved.last ? current : saved.last };

const persist = () => writeCookie('pqd_attr', JSON.stringify(attribution), 90);
if (readCookie('pqd_consent') === 'granted') persist();

document.querySelectorAll('input[name="attr_first"]').forEach((el) => (el.value = JSON.stringify(attribution.first)));
document.querySelectorAll('input[name="attr_last"]').forEach((el) => (el.value = JSON.stringify(attribution.last)));

Alpine.data('consent', () => ({
    open: !readCookie('pqd_consent'),
    choose(granted) {
        writeCookie('pqd_consent', granted ? 'granted' : 'denied', 180);
        const state = granted ? 'granted' : 'denied';
        window.gtag?.('consent', 'update', { ad_storage: state, ad_user_data: state, ad_personalization: state, analytics_storage: state });
        if (granted) { persist(); window.pqdLoadMeta?.(); }
        else writeCookie('pqd_attr', '', 0);
        this.open = false;
    },
}));

/* The quote form, one short step at a time. Without JavaScript every field shows at once. */
Alpine.data('stepForm', (start, total, service) => ({
    step: start,
    tapped: false,
    started: false,
    sending: false,
    panel(number) {
        return this.$root.querySelector(`[data-step="${number}"]`);
    },
    incomplete() {
        return [...this.panel(this.step).querySelectorAll('input, select, textarea')].find((el) => !el.checkValidity());
    },
    track(event) {
        window.dataLayer?.push({ event, quote_service: service, quote_step: this.step, quote_step_name: this.panel(this.step).dataset.name });
    },
    go(number) {
        this.step = number;
        this.tapped = false;
        this.track('quote_step');
        this.$nextTick(() => {
            this.panel(number).focus({ preventScroll: true });
            if (this.$root.getBoundingClientRect().top < 90) this.$root.scrollIntoView({ block: 'start' });
        });
    },
    start() {
        if (this.started) return;
        this.started = true;
        this.track('quote_start');
    },
    /* A tapped answer that completes the step moves on. Keyboard users keep the Continue button. */
    picked() {
        this.start();
        if (this.tapped && this.step < total && !this.incomplete()) setTimeout(() => this.go(this.step + 1), 180);
    },
    next() {
        this.start();
        const invalid = this.incomplete();
        if (invalid) invalid.reportValidity();
        else this.go(this.step + 1);
    },
    back() {
        this.go(this.step - 1);
    },
    choose(problem) {
        const radio = [...this.$root.querySelectorAll('input[name="problem"]')].find((el) => el.value === problem);
        if (!radio) return;
        radio.checked = true;
        this.start();
        this.go(2);
    },
    enter(event) {
        if (this.step < total && event.target.matches('input, select')) {
            event.preventDefault();
            this.next();
        }
    },
}));

/* Shows the phone quote bar once the form has been scrolled past. */
Alpine.data('stickyCta', () => ({
    show: false,
    init() {
        const form = document.getElementById('quote');
        if (!form) return;
        new IntersectionObserver(([entry]) => (this.show = !entry.isIntersecting && entry.boundingClientRect.top < 0)).observe(form);
    },
}));

window.Alpine = Alpine;
Alpine.start();

/* reCAPTCHA is heavy and sets third-party cookies, so it loads when the visitor first interacts. */
const captchaEvents = ['pointerdown', 'keydown', 'focusin', 'scroll', 'touchstart'];
const loadCaptcha = () => {
    captchaEvents.forEach((name) => removeEventListener(name, loadCaptcha, true));
    const script = document.createElement('script');
    script.src = 'https://www.google.com/recaptcha/api.js';
    script.async = true;
    document.head.append(script);
};
if (document.querySelector('.g-recaptcha, template')) {
    // After a failed submission the visitor is already using the form.
    if (document.querySelector('[role="alert"]') || location.hash === '#quote') loadCaptcha();
    else captchaEvents.forEach((name) => addEventListener(name, loadCaptcha, { capture: true, passive: true }));
}