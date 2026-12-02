(function () {
    var topbar = document.querySelector('.admin-topbar');
    var input  = topbar ? topbar.querySelector('.admin-search-input') : null;
    var avatar = topbar ? topbar.querySelector('.user-avatar-circle') : null;

    if (!topbar || !input || !avatar) {
        return;
    }

    var phone      = window.matchMedia('(max-width: 575.98px)');
    var homeParent = input.parentNode;
    var homeNext   = input.nextSibling;

    var svgStart = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" ' +
                   'stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">';
    var iconSearch = svgStart + '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>';
    var iconBack   = svgStart + '<path d="M19 12H5M12 19l-7-7 7-7"/></svg>';
    var iconClear  = svgStart + '<path d="M6 6l12 12M18 6L6 18"/></svg>';

    var openBtn = document.createElement('button');
    openBtn.type = 'button';
    openBtn.className = 'topbar-search-btn';
    openBtn.setAttribute('aria-label', 'Search');
    openBtn.innerHTML = iconSearch;
    avatar.parentNode.insertBefore(openBtn, avatar);

    var bar = document.createElement('div');
    bar.className = 'mobile-searchbar';

    var backBtn = document.createElement('button');
    backBtn.type = 'button';
    backBtn.className = 'mobile-search-btn';
    backBtn.setAttribute('aria-label', 'Close search');
    backBtn.innerHTML = iconBack;

    var clearBtn = document.createElement('button');
    clearBtn.type = 'button';
    clearBtn.className = 'mobile-search-btn';
    clearBtn.setAttribute('aria-label', 'Clear search');
    clearBtn.innerHTML = iconClear;

    bar.appendChild(backBtn);
    bar.appendChild(clearBtn);
    topbar.appendChild(bar);

    function isOpen() {
        return bar.classList.contains('open');
    }

    function syncClear() {
        clearBtn.classList.toggle('invisible', !input.value);
    }

    function announceChange() {
        input.dispatchEvent(new Event('input', { bubbles: true }));
    }

    function openSearch() {
        bar.insertBefore(input, clearBtn);
        bar.classList.add('open');
        syncClear();
        input.focus();
    }

    function closeSearch() {
        bar.classList.remove('open');
        homeParent.insertBefore(input, homeNext);

        if (input.value !== '') {
            input.value = '';
            announceChange();
        }
    }

    openBtn.addEventListener('click', openSearch);
    backBtn.addEventListener('click', closeSearch);

    clearBtn.addEventListener('click', function () {
        input.value = '';
        announceChange();
        syncClear();
        input.focus();
    });

    input.addEventListener('input', syncClear);

    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && isOpen()) {
            e.preventDefault();
            input.blur();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && isOpen()) {
            closeSearch();
        }
    });

    phone.addEventListener('change', function (e) {
        if (!e.matches && isOpen()) {
            closeSearch();
        }
    });
})();
