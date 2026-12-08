import React from 'react';
import { createRoot } from 'react-dom/client';
import DemoOne from './components/ui/demo';

const target = document.getElementById('acme-hero');

if (target) {
    createRoot(target).render(React.createElement(DemoOne));
}

function initSidebar() {
    const toggle = document.getElementById('sidebar-toggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const close = document.getElementById('sidebar-close');

    if (!toggle || !sidebar || !overlay) {
        return;
    }

    const setOpen = (open) => {
        sidebar.classList.toggle('-translate-x-full', !open);
        overlay.classList.toggle('hidden', !open);
        toggle.setAttribute('aria-expanded', String(open));
        document.body.classList.toggle('overflow-hidden', open);
    };

    toggle.addEventListener('click', () => {
        setOpen(sidebar.classList.contains('-translate-x-full'));
    });

    close?.addEventListener('click', () => setOpen(false));
    overlay.addEventListener('click', () => setOpen(false));

    sidebar.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setOpen(false);
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            setOpen(false);
        }
    });
}

function initFlash() {
    document.querySelectorAll('[data-dismiss-flash]').forEach((button) => {
        button.addEventListener('click', () => {
            button.closest('[data-flash]')?.remove();
        });
    });
}

function initPasswordToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        const input = document.getElementById(button.dataset.passwordTarget);

        if (!input) {
            return;
        }

        button.addEventListener('click', () => {
            const terlihat = input.type === 'text';

            input.type = terlihat ? 'password' : 'text';
            button.textContent = terlihat ? 'Tampilkan' : 'Sembunyikan';
            button.setAttribute('aria-pressed', String(!terlihat));
        });
    });
}

function initAnchorScroll() {
    const header = document.querySelector('header');

    document.addEventListener('click', (event) => {
        const clicked = event.target;
        const link = clicked instanceof Element ? clicked.closest('a[href^="#"]') : null;

        if (!link) {
            return;
        }

        const id = link.getAttribute('href')?.slice(1);

        if (!id) {
            return;
        }

        const section = document.getElementById(id);

        if (!section) {
            return;
        }

        event.preventDefault();

        const headerHeight = header?.getBoundingClientRect().height ?? 0;
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const top = section.getBoundingClientRect().top + window.scrollY - headerHeight - 12;

        window.scrollTo({ top, behavior: reducedMotion ? 'auto' : 'smooth' });
        history.replaceState(null, '', `#${id}`);
    });
}

const boot = () => {
    initSidebar();
    initFlash();
    initPasswordToggles();
    initAnchorScroll();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}

