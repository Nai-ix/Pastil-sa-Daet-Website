(function () {
    var input = document.querySelector('.admin-topbar .admin-search-input');

    if (!input) {
        return;
    }

    var listPage = input.hasAttribute('data-filter');

    if (!listPage) {
        input.addEventListener('keydown', function (e) {
            if (e.key !== 'Enter') {
                return;
            }

            e.preventDefault();

            var text = input.value.trim();
            if (text === '') {
                return;
            }

            window.location.href = 'admin-search.php?q=' + encodeURIComponent(text);
        });

        return;
    }

    var items     = document.querySelectorAll('[data-search]');
    var emptyNote = document.querySelector('[data-search-empty]');

    function applyFilter() {
        var words = input.value.toLowerCase().split(/\s+/).filter(Boolean);
        var shown = 0;

        items.forEach(function (item) {
            var text  = item.getAttribute('data-search');
            var match = words.every(function (word) {
                return text.indexOf(word) !== -1;
            });

            item.classList.toggle('d-none', !match);

            if (match) {
                shown++;
            }
        });

        if (emptyNote) {
            emptyNote.classList.toggle('d-none', shown > 0 || words.length === 0 || items.length === 0);
        }
    }

    input.addEventListener('input', applyFilter);
    applyFilter();
})();
