    </div><!-- /admin-page-content -->
</div><!-- /main-content -->

<script>
// ─── SIDEBAR MOBILE TOGGLE ───
const sidebarToggle  = document.getElementById('sidebarToggle');
const adminSidebar   = document.getElementById('adminSidebar');
const sidebarOverlay = document.getElementById('sidebarOverlay');
const mainContent    = document.getElementById('mainContent');

function openSidebar() {
    adminSidebar.classList.add('open');
    sidebarOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';
}
function closeSidebar() {
    adminSidebar.classList.remove('open');
    sidebarOverlay.classList.remove('active');
    document.body.style.overflow = '';
}

if (sidebarToggle) sidebarToggle.addEventListener('click', openSidebar);
if (sidebarOverlay) sidebarOverlay.addEventListener('click', closeSidebar);

// Close on ESC
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSidebar(); });

// ─── AUTO-DISMISS ALERT ───
document.querySelectorAll('.alert').forEach(el => {
    if (el.dataset.dismiss === 'false') return;
    setTimeout(() => {
        el.style.transition = 'opacity .5s, max-height .5s';
        el.style.opacity    = '0';
        el.style.maxHeight  = '0';
        el.style.overflow   = 'hidden';
        el.style.margin     = '0';
        el.style.padding    = '0';
        setTimeout(() => el.remove(), 500);
    }, 4500);
});

// ─── CONFIRM DELETE ───
document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
        if (!confirm(el.dataset.confirm || 'Yakin ingin menghapus data ini?')) {
            e.preventDefault();
            e.stopPropagation();
        }
    });
});

// ─── IMAGE PREVIEW ───
document.querySelectorAll('input[type="file"][data-preview]').forEach(input => {
    input.addEventListener('change', function () {
        const preview = document.getElementById(this.dataset.preview);
        if (!preview || !this.files[0]) return;
        const reader = new FileReader();
        reader.onload = e => {
            preview.src          = e.target.result;
            preview.style.display = 'block';
            // Hide placeholder if exists
            const ph = document.getElementById(this.dataset.preview + 'Placeholder');
            if (ph) ph.style.display = 'none';
        };
        reader.readAsDataURL(this.files[0]);
    });
});

// ─── ACTIVE NAV HIGHLIGHT ───
// Already handled via PHP $adminPage variable

// ─── TOOLTIP SIMPLE ───
document.querySelectorAll('[title]').forEach(el => {
    // Native title is enough, no extra JS needed
});
</script>
</body>
</html>
