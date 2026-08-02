/* ============================================================
   STUDENT MANAGEMENT SYSTEM - MAIN SCRIPT
   Vanilla JavaScript only (no frameworks).
   Features:
   - Loading spinner on form submissions
   - Client-side form validation
   - Password show / hide toggle
   - Delete confirmation modal
   - Live student search (AJAX)
   - Responsive sidebar navigation
   - User dropdown menu
   - Auto-dismiss flash messages
   ============================================================ */

(function () {
    'use strict';

    /* ---------- Small DOM helpers ---------- */
    function $(selector, context) {
        return (context || document).querySelector(selector);
    }

    function $$(selector, context) {
        return Array.prototype.slice.call((context || document).querySelectorAll(selector));
    }

    /* ==========================================================
       1. LOADING SPINNER
       Shown while forms are submitted and removed on page load.
       ========================================================== */
    var loadingOverlay = $('#loadingOverlay');
    var loadingText = $('.loading-text', loadingOverlay);

    function showLoading(message) {
        if (loadingText && message) {
            loadingText.textContent = message;
        }
        loadingOverlay.classList.add('active');
    }

    function hideLoading() {
        loadingOverlay.classList.remove('active');
    }

    // If the server re-renders the page with errors, make sure the
    // overlay is hidden again once the new page has loaded.
    window.addEventListener('load', hideLoading);

    /* ==========================================================
       2. CLIENT-SIDE FORM VALIDATION
       Forms opt in with the "data-validate" attribute.
       Rules are declared with data-* attributes on each input.
       ========================================================== */

    function setFieldError(input, message) {
        var group = input.closest('.form-group') || input.parentNode;

        input.classList.add('invalid');
        group.classList.add('has-error');

        var errorBox = group.querySelector('.form-error');
        if (errorBox) {
            errorBox.textContent = message;
            errorBox.classList.add('show');
        }
    }

    function clearFieldError(input) {
        var group = input.closest('.form-group') || input.parentNode;

        input.classList.remove('invalid');
        group.classList.remove('has-error');

        var errorBox = group.querySelector('.form-error');
        if (errorBox) {
            errorBox.textContent = '';
            errorBox.classList.remove('show');
        }
    }

    function validateField(input) {
        var value = input.value.trim();
        var dataset = input.dataset;

        // Required
        if (dataset.required !== undefined && value === '') {
            setFieldError(input, dataset.requiredMsg || 'This field is required.');
            return false;
        }

        // Valid email
        if (dataset.email !== undefined && value !== '') {
            var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(value)) {
                setFieldError(input, dataset.emailMsg || 'Please enter a valid email address.');
                return false;
            }
        }

        // Minimum length
        if (dataset.minlength && value.length < parseInt(dataset.minlength, 10)) {
            setFieldError(input, dataset.minlengthMsg || 'Minimum ' + dataset.minlength + ' characters required.');
            return false;
        }

        // Match another field (e.g. confirm password)
        if (dataset.match) {
            var other = document.getElementById(dataset.match);
            if (other && value !== other.value.trim()) {
                setFieldError(input, dataset.matchMsg || 'Values do not match.');
                return false;
            }
        }

        // Regex pattern
        if (dataset.pattern && value !== '') {
            var pattern = new RegExp(dataset.pattern);
            if (!pattern.test(value)) {
                setFieldError(input, dataset.patternMsg || 'Please enter a valid value.');
                return false;
            }
        }

        clearFieldError(input);
        return true;
    }

    $$('form[data-validate]').forEach(function (form) {

        // Validate everything just before the form is submitted
        form.addEventListener('submit', function (event) {
            var valid = true;
            var fields = $$(
                '[data-required], [data-email], [data-minlength], [data-match], [data-pattern]',
                form
            );

            fields.forEach(function (input) {
                if (!validateField(input)) {
                    valid = false;
                }
            });

            if (!valid) {
                // Stop submission and focus the first invalid field
                event.preventDefault();
                var firstInvalid = $('.invalid', form);
                if (firstInvalid) {
                    firstInvalid.focus();
                }
                return;
            }

            // All valid -> show the loading spinner and let the form submit
            showLoading('Please wait...');
        });

        // Re-validate live once the user starts correcting a field
        form.addEventListener('input', function (event) {
            var target = event.target;
            if (target.matches(
                '[data-required], [data-email], [data-minlength], [data-match], [data-pattern]'
            ) && target.classList.contains('invalid')) {
                validateField(target);
            }
        });

    });

    /* ==========================================================
       3. PASSWORD SHOW / HIDE
       Buttons with the .toggle-password class.
       ========================================================== */
    $$('.toggle-password').forEach(function (button) {
        button.addEventListener('click', function () {
            var input = document.getElementById(button.dataset.target);
            if (!input) return;

            var isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            var icon = button.querySelector('i');
            if (icon) {
                icon.className = isPassword ? 'fas fa-eye-slash' : 'fas fa-eye';
            }
        });
    });

    /* ==========================================================
       4. DELETE CONFIRMATION MODAL
       Any <form class="delete-form"> triggers the modal.
       ========================================================== */
    var confirmModal = $('#confirmModal');
    var pendingDeleteForm = null;

    document.addEventListener('submit', function (event) {
        if (event.target.classList.contains('delete-form')) {
            event.preventDefault();
            pendingDeleteForm = event.target;
            confirmModal.classList.add('active');
        }
    });

    $('#cancelDelete').addEventListener('click', function () {
        confirmModal.classList.remove('active');
        pendingDeleteForm = null;
    });

    $('#confirmDelete').addEventListener('click', function () {
        confirmModal.classList.remove('active');

        if (pendingDeleteForm) {
            showLoading('Deleting student...');
            pendingDeleteForm.submit();
            pendingDeleteForm = null;
        }
    });

    // Close the modal when clicking the dark backdrop
    confirmModal.addEventListener('click', function (event) {
        if (event.target === confirmModal) {
            confirmModal.classList.remove('active');
            pendingDeleteForm = null;
        }
    });

    /* ==========================================================
       5. LIVE SEARCH (AJAX)
       Updates the students table without reloading the page.
       ========================================================== */
    var liveSearch = $('#liveSearch');
    var tableBody = $('#studentsTableBody');
    var paginationWrap = $('#paginationWrap');
    var searchInfo = $('#searchInfo');

    var searchTimer = null;

    if (liveSearch && tableBody && paginationWrap) {

        liveSearch.addEventListener('input', function () {
            clearTimeout(searchTimer);

            // Debounce: wait until the user pauses typing
            searchTimer = setTimeout(function () {
                performSearch(liveSearch.value.trim(), 1);
            }, 300);
        });

        // Re-run the search when the user presses Enter inside the box
        liveSearch.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                clearTimeout(searchTimer);
                performSearch(liveSearch.value.trim(), 1);
            }
        });
    }

    function performSearch(query, page) {
        tableBody.classList.add('loading');

        var url = 'students.php?ajax=1&search=' + encodeURIComponent(query) + '&page=' + page;

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Search request failed');
                }
                return response.text();
            })
            .then(function (html) {
                // Parse the server response and replace table + pagination
                var doc = new DOMParser().parseFromString(html, 'text/html');

                var newRows = doc.querySelector('tbody');
                if (newRows) {
                    tableBody.innerHTML = newRows.innerHTML;
                }

                var newPagination = doc.querySelector('.pagination');
                if (newPagination) {
                    paginationWrap.innerHTML = newPagination.outerHTML;
                }

                updateSearchInfo(query, newPagination);

                // Keep the URL in sync (without triggering a page reload)
                var nextUrl = 'students.php?search=' + encodeURIComponent(query) + '&page=' + page;
                window.history.replaceState(null, '', nextUrl);
            })
            .catch(function () {
                tableBody.innerHTML =
                    '<tr><td colspan="10" class="empty-state">' +
                    '<i class="fas fa-triangle-exclamation"></i>' +
                    '<p>Search failed. Please try again.</p>' +
                    '</td></tr>';
            })
            .then(function () {
                tableBody.classList.remove('loading');
            });
    }

    function updateSearchInfo(query, newPagination) {
        if (!searchInfo) return;

        // The server includes the total count on the pagination element
        var total = 0;
        if (newPagination) {
            total = parseInt(newPagination.dataset.total, 10) || 0;
        }

        var html = '';
        if (query !== '') {
            html = '<span>Found <strong>' + total + '</strong> result' +
                (total === 1 ? '' : 's') +
                ' for "<strong>' + escapeHtml(query) + '</strong>"</span>' +
                '<a href="students.php" class="clear-search">Clear</a>';
        }
        searchInfo.innerHTML = html;
    }

    function escapeHtml(text) {
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    /* ==========================================================
       6. RESPONSIVE SIDEBAR NAVIGATION
       ========================================================== */
    var sidebar = $('#sidebar');
    var backdrop = $('#sidebarBackdrop');
    var sidebarToggle = $('#sidebarToggle');

    function closeSidebar() {
        if (sidebar) sidebar.classList.remove('open');
        if (backdrop) backdrop.classList.remove('show');
    }

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
            if (backdrop) backdrop.classList.toggle('show');
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', closeSidebar);
    }

    /* ==========================================================
       7. USER DROPDOWN MENU
       ========================================================== */
    var userMenuToggle = $('#userMenuToggle');
    var userDropdown = $('#userDropdown');

    if (userMenuToggle && userDropdown) {
        userMenuToggle.addEventListener('click', function (event) {
            event.stopPropagation();
            userDropdown.classList.toggle('open');
        });

        // Close the dropdown when clicking anywhere else
        document.addEventListener('click', function () {
            userDropdown.classList.remove('open');
        });

        userDropdown.addEventListener('click', function (event) {
            event.stopPropagation();
        });
    }

    /* ==========================================================
       8. AUTO-DISMISS FLASH MESSAGES
       ========================================================== */
    $$('.alert').forEach(function (alert) {
        setTimeout(function () {
            alert.classList.add('hide');
            setTimeout(function () {
                alert.remove();
            }, 400);
        }, 4000);
    });

})();
