(function () {
    'use strict';

    var header = document.querySelector('[data-af-header]');
    function onScroll() {
        if (header) {
            header.classList.toggle('is-scrolled', window.scrollY > 8);
        }
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    var searchPanel = document.querySelector('[data-af-search-panel]');
    var searchInput = document.querySelector('[data-af-search-input]');
    var searchOpenButtons = document.querySelectorAll('[data-af-search-open]');
    var searchCloseButtons = document.querySelectorAll('[data-af-search-close]');

    function setSearchExpanded(expanded) {
        searchOpenButtons.forEach(function (button) {
            button.setAttribute('aria-expanded', String(expanded));
        });
    }

    function openSearch() {
        if (!searchPanel) {
            return;
        }
        searchPanel.hidden = false;
        setSearchExpanded(true);
        if (searchInput) {
            searchInput.focus();
        }
    }

    function closeSearch() {
        if (!searchPanel) {
            return;
        }
        searchPanel.hidden = true;
        setSearchExpanded(false);
    }

    searchOpenButtons.forEach(function (button) {
        button.addEventListener('click', openSearch);
    });
    searchCloseButtons.forEach(function (button) {
        button.addEventListener('click', closeSearch);
    });

    var mobileNav = document.querySelector('[data-af-mobile-nav]');
    var menuTriggers = document.querySelectorAll('[data-af-menu-trigger]');

    function toggleMenu() {
        if (!mobileNav) {
            return;
        }
        var willOpen = mobileNav.hidden;
        mobileNav.hidden = !willOpen;
        menuTriggers.forEach(function (button) {
            button.setAttribute('aria-expanded', String(willOpen));
        });
    }

    menuTriggers.forEach(function (button) {
        button.addEventListener('click', toggleMenu);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') {
            return;
        }
        closeSearch();
        if (mobileNav && !mobileNav.hidden) {
            mobileNav.hidden = true;
            menuTriggers.forEach(function (button) {
                button.setAttribute('aria-expanded', 'false');
            });
        }
    });
})();
