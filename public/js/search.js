document.addEventListener('DOMContentLoaded', function () {
    const searchBox = document.querySelector('.search-box input');

    searchBox.addEventListener('keyup', function (event) {
        if (event.key === 'Enter') {
            const searchTerm = this.value.trim();
            if (searchTerm) {
                window.location.href = `/users/search?q=${encodeURIComponent(searchTerm)}`;
            }
        }
    });
});
