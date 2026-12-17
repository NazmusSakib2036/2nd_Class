import {
    createIcons,
    ArrowDownRight,
    ArrowLeft,
    ArrowRight,
    ArrowUpRight,
    Atom,
    Award,
    BookOpen,
    Box,
    Braces,
    Briefcase,
    Calendar,
    Check,
    CheckCircle2,
    ChevronRight,
    Cloud,
    Code,
    Code2,
    Compass,
    Cpu,
    Database,
    Download,
    ExternalLink,
    FileCode,
    FileText,
    FolderGit2,
    FolderSearch,
    Gauge,
    GitBranch,
    GitFork,
    Globe,
    GraduationCap,
    Grid,
    Heart,
    History,
    Inbox,
    Layers,
    Layout,
    LayoutDashboard,
    Link,
    Lock,
    LogOut,
    Mail,
    MapPin,
    Menu,
    Monitor,
    Moon,
    Palette,
    PenTool,
    Plus,
    Reply,
    Rocket,
    Send,
    Server,
    Settings,
    Share2,
    Shield,
    Smartphone,
    Sparkles,
    Star,
    Sun,
    Terminal,
    Trophy,
    UserCog,
    Users,
    Webhook,
    Wind,
    Wrench,
    X,
    Zap,
} from 'lucide';

const icons = {
    ArrowDownRight,
    ArrowLeft,
    ArrowRight,
    ArrowUpRight,
    Atom,
    Award,
    BookOpen,
    Box,
    Braces,
    Briefcase,
    Calendar,
    Check,
    CheckCircle2,
    ChevronRight,
    Cloud,
    Code,
    Code2,
    Compass,
    Cpu,
    Database,
    Download,
    ExternalLink,
    FileCode,
    FileText,
    FolderGit2,
    FolderSearch,
    Gauge,
    GitBranch,
    GitFork,
    Globe,
    GraduationCap,
    Grid,
    Heart,
    History,
    Inbox,
    Layers,
    Layout,
    LayoutDashboard,
    Link,
    Lock,
    LogOut,
    Mail,
    MapPin,
    Menu,
    Monitor,
    Moon,
    Palette,
    PenTool,
    Plus,
    Reply,
    Rocket,
    Send,
    Server,
    Settings,
    Share2,
    Shield,
    Smartphone,
    Sparkles,
    Star,
    Sun,
    Terminal,
    Trophy,
    UserCog,
    Users,
    Webhook,
    Wind,
    Wrench,
    X,
    Zap,
};

function initIcons() {
    createIcons({ icons });
}

function initThemeToggle() {
    const toggleButtons = document.querySelectorAll('[data-theme-toggle]');
    if (!toggleButtons.length) return;

    const meta = document.querySelector('meta[name="color-scheme"]');
    const root = document.documentElement;
    const defaultTheme = root.dataset.defaultTheme || 'dark';

    function resolveTheme() {
        let stored = null;
        try {
            stored = localStorage.getItem('ns-theme');
        } catch {
            stored = null;
        }
        if (stored === 'light' || stored === 'dark') {
            return stored;
        }
        if (defaultTheme === 'system') {
            return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        }
        return defaultTheme === 'light' ? 'light' : 'dark';
    }

    function applyTheme(theme) {
        root.classList.remove('light', 'dark');
        root.classList.add(theme);
        root.dataset.theme = theme;
        if (meta) {
            meta.setAttribute('content', theme);
        }
        toggleButtons.forEach((btn) => {
            btn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
            btn.setAttribute('aria-label', theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode');
            const sunIcon = btn.querySelector('[data-theme-icon="sun"]');
            const moonIcon = btn.querySelector('[data-theme-icon="moon"]');
            if (sunIcon && moonIcon) {
                sunIcon.classList.toggle('hidden', theme !== 'dark');
                moonIcon.classList.toggle('hidden', theme === 'dark');
            }
        });
    }

    applyTheme(resolveTheme());

    toggleButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const current = root.classList.contains('dark') ? 'dark' : 'light';
            const next = current === 'dark' ? 'light' : 'dark';
            try {
                localStorage.setItem('ns-theme', next);
            } catch {
                // Ignore storage restrictions
            }
            applyTheme(next);
        });
    });

    window.addEventListener('storage', (event) => {
        if (event.key === 'ns-theme') {
            applyTheme(resolveTheme());
        }
    });

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
        applyTheme(resolveTheme());
    });
}

function initTypingEffect() {
    const el = document.querySelector('[data-typing-phrases]');
    if (!el) return;

    let phrases = [];
    try {
        phrases = JSON.parse(el.dataset.typingPhrases || '[]');
    } catch {
        phrases = [];
    }
    if (!phrases.length) return;

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        el.textContent = phrases[0];
        return;
    }

    let phraseIndex = 0;
    let charIndex = phrases[0].length;
    let isDeleting = false;

    function tick() {
        const current = phrases[phraseIndex];
        if (isDeleting) {
            charIndex--;
            el.textContent = current.slice(0, charIndex);
            if (charIndex === 0) {
                isDeleting = false;
                phraseIndex = (phraseIndex + 1) % phrases.length;
                setTimeout(tick, 320);
                return;
            }
            setTimeout(tick, 36);
        } else {
            charIndex++;
            el.textContent = current.slice(0, charIndex);
            if (charIndex >= current.length) {
                isDeleting = true;
                setTimeout(tick, 1800);
                return;
            }
            setTimeout(tick, 62);
        }
    }

    setTimeout(() => {
        isDeleting = true;
        tick();
    }, 1800);
}

function initScrollReveals() {
    const targets = document.querySelectorAll('.reveal');
    if (!targets.length) return;

    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        targets.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -30px 0px' }
    );

    targets.forEach((el) => observer.observe(el));
}

function initDialogs() {
    document.querySelectorAll('[data-open-dialog]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const targetId = trigger.getAttribute('data-open-dialog');
            const dialog = targetId ? document.getElementById(targetId) : null;
            if (dialog && typeof dialog.showModal === 'function') {
                dialog.showModal();
            }
        });
    });

    document.querySelectorAll('dialog.app-dialog').forEach((dialog) => {
        dialog.querySelectorAll('[data-close-dialog]').forEach((btn) => {
            btn.addEventListener('click', () => dialog.close());
        });

        dialog.querySelectorAll('a[href^="#"]').forEach((link) => {
            link.addEventListener('click', () => dialog.close());
        });

        // Fallback light-dismiss for browsers without closedby="any" (e.g., Safari)
        if (!('closedBy' in HTMLDialogElement.prototype)) {
            dialog.addEventListener('click', (event) => {
                if (event.target !== dialog) return;
                const rect = dialog.getBoundingClientRect();
                const inContent =
                    rect.top <= event.clientY &&
                    event.clientY <= rect.top + rect.height &&
                    rect.left <= event.clientX &&
                    event.clientX <= rect.left + rect.width;
                if (!inContent) {
                    dialog.close();
                }
            });
        }
    });
}

function initActiveNavSpy() {
    const navLinks = Array.from(document.querySelectorAll('[data-nav-section]'));
    if (!navLinks.length) return;

    const sections = navLinks
        .map((link) => document.getElementById(link.getAttribute('data-nav-section')))
        .filter(Boolean);

    if (!sections.length || !('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const id = entry.target.getAttribute('id');
                navLinks.forEach((link) => {
                    const active = link.getAttribute('data-nav-section') === id;
                    link.classList.toggle('text-[var(--accent-blue)]', active);
                    link.classList.toggle('font-medium', active);
                });
            });
        },
        { rootMargin: '-35% 0px -55% 0px' }
    );

    sections.forEach((section) => observer.observe(section));
}

function initSkillTabs() {
    const tabButtons = document.querySelectorAll('[data-skill-tab]');
    const panels = document.querySelectorAll('[data-skill-panel]');
    if (!tabButtons.length || !panels.length) return;

    tabButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const target = button.getAttribute('data-skill-tab');

            tabButtons.forEach((btn) => {
                const isSelected = btn === button;
                btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                btn.classList.toggle('bg-[var(--accent-blue)]', isSelected);
                btn.classList.toggle('text-white', isSelected);
                btn.classList.toggle('border-transparent', isSelected);
                btn.classList.toggle('surface-card', !isSelected);
                btn.classList.toggle('text-[var(--text-secondary)]', !isSelected);
            });

            panels.forEach((panel) => {
                const matches = target === 'all' || panel.getAttribute('data-skill-panel') === target;
                panel.classList.toggle('hidden', !matches);
            });
        });
    });
}

function initContactForm() {
    const form = document.getElementById('contact-form');
    if (!form) return;

    const statusBox = document.getElementById('contact-form-status');
    const submitBtn = form.querySelector('button[type="submit"]');
    const btnText = submitBtn?.querySelector('[data-submit-label]');
    const inputs = form.querySelectorAll('input:not([type="hidden"]):not([tabindex="-1"]), textarea');

    inputs.forEach((input) => {
        input.addEventListener('blur', () => {
            if (input.value.trim() !== '') {
                input.setAttribute('aria-invalid', input.checkValidity() ? 'false' : 'true');
            }
        });
        input.addEventListener('input', () => {
            if (input.checkValidity()) {
                input.setAttribute('aria-invalid', 'false');
            }
        });
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (!form.checkValidity()) {
            const firstInvalid = form.querySelector(':invalid');
            if (firstInvalid) {
                firstInvalid.setAttribute('aria-invalid', 'true');
                firstInvalid.focus();
            }
            form.reportValidity();
            return;
        }

        if (submitBtn) {
            submitBtn.disabled = true;
            if (btnText) btnText.textContent = 'Sending...';
        }

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form),
            });

            const payload = await response.json();

            if (!response.ok) {
                const errors = payload.errors
                    ? Object.values(payload.errors).flat().join(' ')
                    : payload.message || 'Please check the form fields and try again.';
                showStatus(statusBox, errors, false);
            } else {
                showStatus(statusBox, payload.message || 'Message sent successfully.', true);
                form.reset();
                const ts = form.querySelector('input[name="form_started_at"]');
                if (ts) ts.value = String(Math.floor(Date.now() / 1000));
            }
        } catch {
            // Fallback to native submit if fetch fails unexpectedly
            form.submit();
            return;
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                if (btnText) btnText.textContent = 'Send Message';
            }
        }
    });
}

function showStatus(box, message, isSuccess) {
    if (!box) return;
    box.classList.remove('hidden', 'border-emerald-500/30', 'bg-emerald-500/10', 'text-emerald-400', 'border-rose-500/30', 'bg-rose-500/10', 'text-rose-400');
    if (isSuccess) {
        box.classList.add('border-emerald-500/30', 'bg-emerald-500/10', 'text-emerald-400');
    } else {
        box.classList.add('border-rose-500/30', 'bg-rose-500/10', 'text-rose-400');
    }
    box.textContent = message;
}

document.addEventListener('DOMContentLoaded', () => {
    initIcons();
    initThemeToggle();
    initTypingEffect();
    initScrollReveals();
    initDialogs();
    initActiveNavSpy();
    initSkillTabs();
    initContactForm();
});
