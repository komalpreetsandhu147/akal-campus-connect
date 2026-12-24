/**
 * AKAL CAMPUS CONNECT - Main JavaScript Utilities
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Initialize Bootstrap Tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // 2. Auto-dismiss flash alerts after 6 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert-dismissible');
        alerts.forEach(function(alert) {
            const bsAlert = bootstrap.Alert.getInstance(alert) || new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 6000);

    // 3. Generic Client-side Search Filter for Cards
    const searchInputs = document.querySelectorAll('[data-filter-input]');
    searchInputs.forEach(input => {
        const targetSelector = input.getAttribute('data-filter-input');
        input.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            const items = document.querySelectorAll(targetSelector);
            let matchCount = 0;

            items.forEach(item => {
                const text = item.textContent.toLowerCase();
                if (text.includes(query)) {
                    item.style.display = '';
                    matchCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            const countDisplay = document.querySelector('[data-filter-count]');
            if (countDisplay) {
                countDisplay.textContent = matchCount;
            }
        });
    });

    // 4. Confirmation dialog for dangerous actions (delete, reject)
    const confirmButtons = document.querySelectorAll('[data-confirm]');
    confirmButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const message = this.getAttribute('data-confirm') || 'Are you sure you want to proceed with this action?';
            if (!confirm(message)) {
                e.preventDefault();
                return false;
            }
        });
    });

    // 5. Gallery Modal Preview
    const galleryItems = document.querySelectorAll('.gallery-thumb-trigger');
    const galleryModal = document.getElementById('galleryPreviewModal');
    if (galleryModal && galleryItems.length > 0) {
        const modalImg = galleryModal.querySelector('#modalPreviewImg');
        const modalTitle = galleryModal.querySelector('#modalPreviewTitle');
        const modalCaption = galleryModal.querySelector('#modalPreviewCaption');

        galleryItems.forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const src = this.getAttribute('data-img-src');
                const title = this.getAttribute('data-img-title');
                const caption = this.getAttribute('data-img-caption');

                modalImg.src = src;
                modalTitle.textContent = title || 'Gallery Image';
                modalCaption.textContent = caption || '';
            });
        });
    }

    // 6. Print Certificate / Report helper
    const printBtn = document.getElementById('btnPrintDocument');
    if (printBtn) {
        printBtn.addEventListener('click', function() {
            window.print();
        });
    }
});
