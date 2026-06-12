/* ===================================================================
   Le Gourmet — Front-end interactions
   =================================================================== */

document.addEventListener('DOMContentLoaded', () => {

    /* ── Auto-dismiss flash messages ───────────────────────────── */
    setTimeout(() => {
        document.querySelectorAll('.alert-dismissible').forEach(a => {
            try { bootstrap.Alert.getOrCreateInstance(a).close(); } catch(e) {}
        });
    }, 5000);

    /* ── Confirmation de suppression ───────────────────────────── */
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', e => {
            if (!confirm(el.dataset.confirm)) e.preventDefault();
        });
    });

    /* ── Sidebar mobile (toggle + backdrop) ────────────────────── */
    const sidebar = document.querySelector('.sidebar');
    if (sidebar && window.innerWidth <= 768) {
        const toggle = document.createElement('button');
        toggle.className = 'sidebar-toggle';
        toggle.innerHTML = '<i class="bi bi-list"></i>';
        toggle.setAttribute('aria-label', 'Ouvrir le menu');
        document.body.appendChild(toggle);

        const backdrop = document.createElement('div');
        backdrop.className = 'sidebar-backdrop';
        document.body.appendChild(backdrop);

        const open  = () => { sidebar.classList.add('open'); backdrop.classList.add('open'); };
        const close = () => { sidebar.classList.remove('open'); backdrop.classList.remove('open'); };

        toggle.addEventListener('click', open);
        backdrop.addEventListener('click', close);
        sidebar.querySelectorAll('a').forEach(a => a.addEventListener('click', close));
    }

    /* ── Public nav : effet scrolled ───────────────────────────── */
    const publicNav = document.querySelector('.public-nav');
    if (publicNav) {
        const onScroll = () => {
            publicNav.classList.toggle('scrolled', window.scrollY > 30);
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    /* ── Reveal au scroll (IntersectionObserver) ───────────────── */
    if ('IntersectionObserver' in window) {
        const revealables = document.querySelectorAll(
            '.stat-card, .feature-card, .plat-card, .menu-category, .card:not(.no-reveal)'
        );
        revealables.forEach((el, i) => {
            el.classList.add('reveal');
            el.style.transitionDelay = `${Math.min(i * 60, 400)}ms`;
        });
        const io = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in-view');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        revealables.forEach(el => io.observe(el));
    }

    /* ── Animation des chiffres (count-up) ─────────────────────── */
    document.querySelectorAll('.stat-card .stat-value').forEach(el => {
        const raw = el.textContent.trim();
        const match = raw.match(/^([^\d-]*)([\d\s,. ]+)(.*)$/);
        if (!match) return;
        const prefix = match[1];
        const numStr = match[2].replace(/\s/g, '').replace(',', '.');
        const suffix = match[3];
        const target = parseFloat(numStr);
        if (isNaN(target) || target === 0) return;
        const hasDecimal = numStr.includes('.');
        const duration = 900;
        const start = performance.now();

        function tick(now) {
            const t = Math.min(1, (now - start) / duration);
            const eased = 1 - Math.pow(1 - t, 3);
            const v = target * eased;
            const formatted = hasDecimal
                ? v.toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, ' ')
                : Math.round(v).toLocaleString('fr-FR');
            el.textContent = prefix + formatted + suffix;
            if (t < 1) requestAnimationFrame(tick);
        }
        const startWhenVisible = () => {
            if ('IntersectionObserver' in window) {
                const obs = new IntersectionObserver(([entry]) => {
                    if (entry.isIntersecting) {
                        requestAnimationFrame(tick);
                        obs.disconnect();
                    }
                });
                obs.observe(el);
            } else {
                requestAnimationFrame(tick);
            }
        };
        startWhenVisible();
    });

    /* ── Tooltips Bootstrap auto-init ──────────────────────────── */
    if (window.bootstrap?.Tooltip) {
        document.querySelectorAll('[data-bs-toggle="tooltip"], [title]:not([data-bs-toggle])').forEach(el => {
            try { new bootstrap.Tooltip(el); } catch(e) {}
        });
    }

    /* ── Loading state sur les submits ─────────────────────────── */
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"], button:not([type])');
            if (btn && !btn.disabled) {
                const original = btn.innerHTML;
                btn.dataset.original = original;
                btn.innerHTML = '<span class="spinner"></span>&nbsp; Patientez...';
                btn.disabled = true;
                setTimeout(() => {
                    if (btn.disabled) { btn.innerHTML = original; btn.disabled = false; }
                }, 8000);
            }
        });
    });

    /* ── Toast API globale ─────────────────────────────────────── */
    window.toast = function(message, type = 'info', duration = 4000) {
        let container = document.querySelector('.toast-container');
        if (!container) {
            container = document.createElement('div');
            container.className = 'toast-container';
            document.body.appendChild(container);
        }
        const icons = { success: 'check-circle-fill', error: 'x-circle-fill', warning: 'exclamation-triangle-fill', info: 'info-circle-fill' };
        const t = document.createElement('div');
        t.className = `toast-custom ${type}`;
        t.innerHTML = `<i class="bi bi-${icons[type] || icons.info}" style="color:var(--${type === 'error' ? 'danger' : type === 'info' ? 'info' : type});font-size:1.2rem"></i><div style="flex:1;font-size:0.9rem;color:var(--text)">${message}</div>`;
        container.appendChild(t);
        setTimeout(() => {
            t.style.transition = 'opacity 0.3s, transform 0.3s';
            t.style.opacity = '0';
            t.style.transform = 'translateX(20px)';
            setTimeout(() => t.remove(), 300);
        }, duration);
    };
});
