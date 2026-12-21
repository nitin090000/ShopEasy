function showToast(msg, type) {
    type = type || 'success';
    var box = document.getElementById('toastBox');
    var el = document.createElement('div');
    el.className = 'toast align-items-center text-bg-' + type + ' border-0';
    el.setAttribute('role', 'alert');
    el.innerHTML = '<div class="d-flex"><div class="toast-body"></div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>';
    el.querySelector('.toast-body').textContent = msg;
    box.appendChild(el);
    new bootstrap.Toast(el, { delay: 3500 }).show();
    el.addEventListener('hidden.bs.toast', function () { el.remove(); });
}

document.addEventListener('DOMContentLoaded', function () {

    // Show messages passed from PHP
    document.querySelectorAll('.flash-data').forEach(function (f) {
        showToast(f.dataset.msg, f.dataset.type === 'danger' ? 'danger' : f.dataset.type);
    });

    // Dark mode
    var tBtn = document.getElementById('themeToggle');
    function setIcon() {
        var dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        tBtn.innerHTML = dark ? '<i class="bi bi-sun"></i>' : '<i class="bi bi-moon-stars"></i>';
    }
    if (tBtn) {
        setIcon();
        tBtn.addEventListener('click', function () {
            var next = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', next);
            try { localStorage.setItem('theme', next); } catch (e) {}
            setIcon();
        });
    }

    // Back to top
    var top = document.getElementById('toTop');
    window.addEventListener('scroll', function () { top.style.display = window.scrollY > 300 ? 'block' : 'none'; });
    top.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });

    // Confirm modal for any form with data-confirm
    document.addEventListener('submit', function (e) {
        var f = e.target;
        if (f.dataset.confirm && !f.dataset.confirmed) {
            e.preventDefault();
            document.getElementById('confirmText').textContent = f.dataset.confirm;
            var m = bootstrap.Modal.getOrCreateInstance(document.getElementById('confirmModal'));
            document.getElementById('confirmYes').onclick = function () { f.dataset.confirmed = '1'; m.hide(); f.submit(); };
            m.show();
        }
    });

    // Show / hide password
    document.querySelectorAll('[data-toggle-password]').forEach(function (b) {
        b.addEventListener('click', function () {
            var input = b.parentElement.querySelector('input');
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            b.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
        });
    });

    // Password strength meter
    var strengthWrap = document.querySelector('.strength');
    if (strengthWrap) {
        var pw = document.querySelector('input[name="password"]');
        var bar = strengthWrap.querySelector('.strength-bar');
        var label = document.querySelector('.strength-text');
        pw.addEventListener('input', function () {
            var v = pw.value, s = 0;
            if (v.length >= 6) s++;
            if (v.length >= 10) s++;
            if (/[A-Z]/.test(v) && /[a-z]/.test(v)) s++;
            if (/[0-9]/.test(v) && /[^A-Za-z0-9]/.test(v)) s++;
            var colors = ['#ef4444', '#f59e0b', '#3b82f6', '#22c55e'];
            var names = ['Weak', 'Fair', 'Good', 'Strong'];
            strengthWrap.classList.toggle('d-none', v.length === 0);
            bar.style.width = (s * 25) + '%';
            bar.style.background = colors[Math.max(s - 1, 0)];
            label.textContent = v.length ? names[Math.max(s - 1, 0)] : '';
        });
    }

    // Image preview before upload
    document.querySelectorAll('input[type=file][data-preview]').forEach(function (inp) {
        inp.addEventListener('change', function () {
            var img = document.querySelector(inp.dataset.preview);
            var file = inp.files[0];
            if (!file) { img.classList.add('d-none'); return; }
            if (file.size > 2 * 1024 * 1024) {
                showToast('Image is larger than 2 MB. Please choose a smaller one.', 'danger');
                inp.value = ''; img.classList.add('d-none'); return;
            }
            img.src = URL.createObjectURL(file);
            img.classList.remove('d-none');
        });
    });

    // Count-up numbers on dashboard
    document.querySelectorAll('[data-count]').forEach(function (el) {
        var end = parseFloat(el.dataset.count), dec = parseInt(el.dataset.decimals || 0), pre = el.dataset.prefix || '', start = null;
        function step(ts) {
            if (!start) start = ts;
            var p = Math.min((ts - start) / 900, 1);
            el.textContent = pre + (end * p).toLocaleString('en-IN', { minimumFractionDigits: dec, maximumFractionDigits: dec });
            if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    });

    // ---------- Home page: instant filter, sort, quick view, wishlist ----------
    var grid = document.getElementById('productGrid');
    if (grid) {
        var cards = Array.prototype.slice.call(grid.querySelectorAll('.product-col'));
        var search = document.getElementById('searchInput');
        var sort = document.getElementById('sortSelect');
        var countEl = document.getElementById('resultCount');
        var empty = document.getElementById('emptyState');
        var cat = '0';

        function apply() {
            var q = search.value.trim().toLowerCase();
            var list = cards.filter(function (c) {
                return (cat === '0' || c.dataset.cat === cat) && c.dataset.search.indexOf(q) !== -1;
            });
            var s = sort.value;
            list.sort(function (a, b) {
                if (s === 'low') return a.dataset.price - b.dataset.price;
                if (s === 'high') return b.dataset.price - a.dataset.price;
                if (s === 'rating') return b.dataset.rating - a.dataset.rating;
                if (s === 'discount') return b.dataset.discount - a.dataset.discount;
                return b.dataset.id - a.dataset.id;
            });
            cards.forEach(function (c) { c.classList.add('d-none'); });
            list.forEach(function (c) { c.classList.remove('d-none'); grid.appendChild(c); });
            countEl.textContent = list.length + (list.length === 1 ? ' product' : ' products');
            empty.classList.toggle('d-none', list.length > 0);
        }
        search.addEventListener('input', apply);
        sort.addEventListener('change', apply);
        document.querySelectorAll('.cat-pill').forEach(function (p) {
            p.addEventListener('click', function () {
                document.querySelectorAll('.cat-pill').forEach(function (x) { x.classList.remove('active'); });
                p.classList.add('active');
                cat = p.dataset.cat;
                apply();
            });
        });
        apply();

        // Quick view
        grid.addEventListener('click', function (e) {
            var qv = e.target.closest('.quick-view');
            if (qv) {
                var d = qv.closest('.product-col').dataset;
                document.getElementById('qvTitle').textContent = d.title;
                document.getElementById('qvLink').href = d.url;
                document.getElementById('qvCat').textContent = d.catname;
                document.getElementById('qvPrice').textContent = '₹' + Number(d.price).toLocaleString('en-IN', { minimumFractionDigits: 2 });
                document.getElementById('qvDesc').textContent = d.desc || 'No description available.';
                document.getElementById('qvStock').innerHTML = d.stock > 0
                    ? '<span class="badge bg-success">In stock (' + d.stock + ')</span>'
                    : '<span class="badge bg-danger">Out of stock</span>';
                var img = document.getElementById('qvImg');
                if (d.img) { img.src = d.img; img.classList.remove('d-none'); } else { img.classList.add('d-none'); }
                bootstrap.Modal.getOrCreateInstance(document.getElementById('quickView')).show();
            }

            // Wishlist (saved in this browser)
            var w = e.target.closest('.wish-btn');
            if (w) {
                var id = w.closest('.product-col').dataset.id, list = [];
                try { list = JSON.parse(localStorage.getItem('wish') || '[]'); } catch (x) {}
                var i = list.indexOf(id);
                if (i === -1) { list.push(id); w.classList.add('active'); w.innerHTML = '<i class="bi bi-heart-fill"></i>'; showToast('Added to wishlist'); }
                else { list.splice(i, 1); w.classList.remove('active'); w.innerHTML = '<i class="bi bi-heart"></i>'; showToast('Removed from wishlist', 'secondary'); }
                try { localStorage.setItem('wish', JSON.stringify(list)); } catch (x) {}
            }
        });

        try {
            var saved = JSON.parse(localStorage.getItem('wish') || '[]');
            document.querySelectorAll('.product-col').forEach(function (c) {
                if (saved.indexOf(c.dataset.id) !== -1) {
                    var b = c.querySelector('.wish-btn');
                    b.classList.add('active'); b.innerHTML = '<i class="bi bi-heart-fill"></i>';
                }
            });
        } catch (x) {}
    }
});


// Generic helpers: data-toast shows a message, data-copy copies the page link
document.addEventListener('click', function (e) {
    var t = e.target.closest('[data-toast]');
    if (t) { showToast(t.dataset.toast, t.dataset.toastType || 'info'); }
    var c = e.target.closest('[data-copy]');
    if (c) {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(window.location.href.split('#')[0]).then(function () { showToast('Link copied to clipboard'); });
        } else { showToast('Copy the link from the address bar', 'secondary'); }
    }
});
