// Extracted scripts from profile/edit.blade.php
// Lucide icons
if (window.lucide && typeof window.lucide.createIcons === 'function') {
    try { window.lucide.createIcons(); } catch (e) { }
}

// Live preview for selected avatar
(function () {
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('profile_picture');
        const wrap = document.getElementById('new-avatar-preview');
        const img = document.getElementById('new-avatar-img');
        if (input) {
            input.addEventListener('change', function () {
                if (this.files && this.files[0]) {
                    const url = URL.createObjectURL(this.files[0]);
                    img.src = url;
                    if (wrap) wrap.style.display = 'block';
                } else {
                    if (wrap) wrap.style.display = 'none';
                    if (img) img.src = '';
                }
            });
        }
    });
})();
