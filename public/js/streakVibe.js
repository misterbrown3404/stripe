// StreakVibe — Interactive JS + PWA

// Toggle switches
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('tog')) {
        e.target.classList.toggle('on');
    }
});

// Role selection (onboarding)
function selectRole(el) {
    const container = el.closest('.ob-screen') || el.closest('.role-container');
    if (container) {
        container.querySelectorAll('.role-card').forEach(c => c.classList.remove('sel'));
    }
    el.classList.add('sel');
}

// Filter pills
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('filter-pill')) {
        const row = e.target.closest('.filter-row');
        if (row) {
            row.querySelectorAll('.filter-pill').forEach(p => {
                p.classList.remove('active');
                p.classList.add('inactive');
            });
            e.target.classList.remove('inactive');
            e.target.classList.add('active');
        }
    }
});

// PWA: Register Service Worker
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js')
            .then(reg => console.log('SW registered:', reg.scope))
            .catch(err => console.log('SW registration failed:', err));
    });
}

// PWA: Install prompt
let deferredPrompt;
window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;

    // Show install banner if not already dismissed
    if (!localStorage.getItem('pwa-install-dismissed')) {
        showInstallBanner();
    }
});

function showInstallBanner() {
    // Only show if we have a deferred prompt
    if (!deferredPrompt) return;

    const banner = document.createElement('div');
    banner.id = 'pwa-install-banner';
    banner.innerHTML = `
        <div style="position:fixed;bottom:80px;left:50%;transform:translateX(-50%);max-width:400px;width:calc(100% - 32px);background:#0b1f10;border:1px solid #1a3a22;border-radius:16px;padding:16px;display:flex;align-items:center;gap:12px;z-index:200;box-shadow:0 8px 32px rgba(0,0,0,.5)">
            <div style="font-size:28px;flex-shrink:0">🔥</div>
            <div style="flex:1">
                <div style="font-size:13px;color:#4ade80;font-weight:600;margin-bottom:2px">Install StreakVibe</div>
                <div style="font-size:11px;color:#2a5a35">Add to home screen for the full experience</div>
            </div>
            <button onclick="installPWA()" style="background:#1a3a22;color:#4ade80;border:1px solid #2a5a32;border-radius:10px;padding:6px 14px;font-size:11px;font-weight:600;cursor:pointer;font-family:inherit">Install</button>
            <button onclick="dismissInstallBanner()" style="background:transparent;border:none;color:#444;font-size:16px;cursor:pointer;padding:4px">✕</button>
        </div>
    `;
    document.body.appendChild(banner);
}

function installPWA() {
    if (deferredPrompt) {
        deferredPrompt.prompt();
        deferredPrompt.userChoice.then((result) => {
            deferredPrompt = null;
            dismissInstallBanner();
        });
    }
}

function dismissInstallBanner() {
    const banner = document.getElementById('pwa-install-banner');
    if (banner) banner.remove();
    localStorage.setItem('pwa-install-dismissed', 'true');
}
