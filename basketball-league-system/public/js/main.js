// ===================================
// BASKETBALL LEAGUE SYSTEM - MAIN JS
// ===================================

document.addEventListener('DOMContentLoaded', function () {

    // Auto-hide alerts after 5 seconds
    setTimeout(function () {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function (alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Confirm delete actions
    const deleteButtons = document.querySelectorAll('[data-confirm-delete]');
    deleteButtons.forEach(function (button) {
        button.addEventListener('click', function (e) {
            if (!confirm('Da li ste sigurni da želite obrisati ovu stavku?')) {
                e.preventDefault();
            }
        });
    });

    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize popovers
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Form validation
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // Table row click to navigate
    const clickableRows = document.querySelectorAll('tr[data-href]');
    clickableRows.forEach(function (row) {
        row.addEventListener('click', function () {
            window.location.href = this.dataset.href;
        });
    });

    // Search with debounce
    const searchInputs = document.querySelectorAll('[data-search]');
    searchInputs.forEach(function (input) {
        let timeout = null;
        input.addEventListener('input', function () {
            clearTimeout(timeout);
            timeout = setTimeout(function () {
                // Perform search
                console.log('Searching for:', input.value);
            }, 500);
        });
    });

    // Live score updates (if on live match page)
    if (document.getElementById('liveMatchScore')) {
        setInterval(function () {
            // AJAX call to update live scores
            updateLiveScores();
        }, 10000); // Every 10 seconds
    }

    // Back button
    const backButtons = document.querySelectorAll('[data-back]');
    backButtons.forEach(function (button) {
        button.addEventListener('click', function (e) {
            e.preventDefault();
            window.history.back();
        });
    });

    // Image preview on file input
    const imageInputs = document.querySelectorAll('input[type="file"][accept*="image"]');
    imageInputs.forEach(function (input) {
        input.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    const preview = document.getElementById('imagePreview');
                    if (preview) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    });

    // Smooth scroll to top
    const scrollTopButton = document.getElementById('scrollTop');
    if (scrollTopButton) {
        window.addEventListener('scroll', function () {
            if (window.pageYOffset > 300) {
                scrollTopButton.style.display = 'block';
            } else {
                scrollTopButton.style.display = 'none';
            }
        });

        scrollTopButton.addEventListener('click', function () {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // Active navigation highlight
    highlightActiveNavigation();

    // Copy to clipboard functionality
    const copyButtons = document.querySelectorAll('[data-copy]');
    copyButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const textToCopy = this.dataset.copy;
            navigator.clipboard.writeText(textToCopy).then(function () {
                showToast('Kopirano u clipboard!', 'success');
            });
        });
    });

    // Print functionality
    const printButtons = document.querySelectorAll('[data-print]');
    printButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            window.print();
        });
    });
});

// Helper Functions
function updateLiveScores() {
    // AJAX call to fetch live scores
    fetch('/api/live-scores')
        .then(response => response.json())
        .then(data => {
            // Update UI with new scores
            console.log('Live scores updated:', data);
        })
        .catch(error => console.error('Error fetching live scores:', error));
}

function highlightActiveNavigation() {
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-link');

    navLinks.forEach(function (link) {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        }
    });
}

function showToast(message, type = 'info') {
    const toastContainer = document.getElementById('toastContainer');
    if (!toastContainer) {
        const container = document.createElement('div');
        container.id = 'toastContainer';
        container.className = 'position-fixed bottom-0 end-0 p-3';
        container.style.zIndex = '11';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type} border-0`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;

    document.getElementById('toastContainer').appendChild(toast);
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();

    toast.addEventListener('hidden.bs.toast', function () {
        toast.remove();
    });
}

// Export functions for use in other scripts
window.BasketballLeague = {
    updateLiveScores,
    showToast
};