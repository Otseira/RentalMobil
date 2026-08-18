document.addEventListener('DOMContentLoaded', function () {
    // Auto-hide alert setelah 5 detik
    document.querySelectorAll('.alert-dismissible').forEach(function (alert) {
        setTimeout(function () {
            if (window.bootstrap) bootstrap.Alert.getOrCreateInstance(alert).close();
        }, 5000);
    });

    // ===== Sidebar toggle (mobile, vanilla — BUKAN offcanvas) =====
    var toggle = document.getElementById('sidebarToggle');
    var closeBtn = document.getElementById('sidebarClose');
    var sidebar = document.getElementById('appSidebar') || document.querySelector('.sidebar');

    function closeSidebar() { document.body.classList.remove('sidebar-open'); }

    if (toggle) {
        toggle.addEventListener('click', function (e) {
            e.stopPropagation();
            document.body.classList.toggle('sidebar-open');
        });
    }
    if (closeBtn) closeBtn.addEventListener('click', closeSidebar);

    if (sidebar) {
        // Klik di luar sidebar → tutup
        document.addEventListener('click', function (e) {
            if (document.body.classList.contains('sidebar-open') &&
                !sidebar.contains(e.target) &&
                toggle && !toggle.contains(e.target)) {
                closeSidebar();
            }
        });
        // Klik menu (mobile) → tutup setelah navigasi
        sidebar.querySelectorAll('a.nav-link').forEach(function (a) {
            a.addEventListener('click', function () {
                if (window.innerWidth < 768) closeSidebar();
            });
        });
    }
});

// ===== Helper AJAX dengan CSRF =====
async function ajaxGet(url, params) {
    params = params || {};
    var qs = new URLSearchParams(params).toString();
    var full = qs ? (url + '?' + qs) : url;
    try {
        var r = await fetch(full, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
        return await r.json();
    } catch (e) { console.error(e); return { success: false, message: 'Kesalahan jaringan.' }; }
}

async function ajaxPost(url, data) {
    data = data || {};
    var csrfToken = document.querySelector('meta[name="csrf-token"]');
    var csrfName = document.querySelector('meta[name="csrf-name"]');
    var fd = new FormData();
    if (csrfName && csrfToken) fd.append(csrfName.content, csrfToken.content);
    Object.keys(data).forEach(function (k) { fd.append(k, data[k]); });
    try {
        var r = await fetch(url, { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        return await r.json();
    } catch (e) { console.error(e); return { success: false, message: 'Kesalahan jaringan.' }; }
}