// script.js - Custom JavaScript for Portofolio

document.addEventListener('DOMContentLoaded', function () {

    // =============================================
    // Auto-dismiss alerts after 4 seconds
    // =============================================
    const autoDismiss = document.querySelectorAll('.alert-success, .alert-danger');
    autoDismiss.forEach(function (el) {
        // Don't auto-dismiss footer alert
        if (el.classList.contains('footer-alert')) return;
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(el);
            if (bsAlert) bsAlert.close();
        }, 4000);
    });

    // =============================================
    // Active nav link highlight (sidebar)
    // =============================================
    const currentPage = new URLSearchParams(window.location.search).get('page') || 'home';
    document.querySelectorAll('.sidebar-nav .list-group-item').forEach(function (link) {
        const href = link.getAttribute('href');
        if (href && href.includes('page=' + currentPage)) {
            link.classList.add('active');
        }
    });

    // =============================================
    // Image preview on file input
    // =============================================
    const fotoInput = document.querySelector('input[name="foto_sekolah"]');
    if (fotoInput) {
        fotoInput.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                let preview = document.getElementById('foto-preview');
                if (!preview) {
                    preview = document.createElement('img');
                    preview.id = 'foto-preview';
                    preview.className = 'img-thumbnail mt-2';
                    preview.style.cssText = 'height:80px; width:auto; object-fit:cover;';
                    fotoInput.parentNode.insertBefore(preview, fotoInput.nextSibling);
                }
                preview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    // =============================================
    // Tooltip initialization
    // =============================================
    const tooltipEls = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipEls.forEach(function (el) {
        new bootstrap.Tooltip(el);
    });

    // =============================================
    // Confirm delete buttons
    // =============================================
    document.querySelectorAll('[data-confirm]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            const msg = this.getAttribute('data-confirm') || 'Yakin ingin melanjutkan?';
            if (!confirm(msg)) e.preventDefault();
        });
    });

    // =============================================
    // Smooth scroll to top on page load
    // =============================================
    window.scrollTo({ top: 0, behavior: 'smooth' });

});

// =============================================
// Toggle Password Visibility
// =============================================
function togglePassword() {
    const field = document.getElementById('passwordField');
    const icon  = document.getElementById('eyeIcon');
    if (!field) return;
    if (field.type === 'password') {
        field.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        field.type = 'password';
        icon.className = 'fas fa-eye';
    }
}