/**
 * Pearlora Jewellery - Admin Dashboard JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    // Sidebar Toggle
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebar = document.querySelector('.admin-sidebar');
    const sidebarOverlay = document.querySelector('.sidebar-overlay');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            if (sidebarOverlay) {
                sidebarOverlay.classList.toggle('active');
            }
        });
    }
    
    if (sidebarOverlay && sidebar) {
        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
        });
    }
    
    // Confirm delete actions
    const deleteButtons = document.querySelectorAll('[onclick*="confirm"]');
    deleteButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item?')) {
                e.preventDefault();
                return false;
            }
        });
    });
    
    // Image preview on file input change
    const imageInputs = document.querySelectorAll('input[type="file"][accept="image/*"]');
    imageInputs.forEach(function(input) {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Check if there's already an image preview
                    let preview = input.parentElement.querySelector('.image-preview');
                    if (!preview) {
                        preview = document.createElement('img');
                        preview.className = 'image-preview img-fluid mt-2';
                        preview.style.maxHeight = '100px';
                        input.parentElement.appendChild(preview);
                    }
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    });
    
    // Auto-slug generation
    const nameInputs = document.querySelectorAll('input[name="name"]');
    nameInputs.forEach(function(input) {
        input.addEventListener('input', function() {
            const slugInput = document.querySelector('input[name="slug"]');
            if (slugInput) {
                const slug = this.value.toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '');
                slugInput.value = slug;
            }
        });
    });
    
    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(function(field) {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    });
    
    // Status badge colors
    const badges = document.querySelectorAll('.badge');
    badges.forEach(function(badge) {
        const status = badge.textContent.toLowerCase().trim();
        badge.classList.remove('badge-primary', 'badge-secondary', 'badge-success', 'badge-danger', 'badge-warning', 'badge-info');
        
        if (status.includes('active') || status.includes('delivered') || status.includes('paid')) {
            badge.classList.add('badge-success');
        } else if (status.includes('inactive') || status.includes('cancelled') || status.includes('failed') || status.includes('blocked')) {
            badge.classList.add('badge-danger');
        } else if (status.includes('pending')) {
            badge.classList.add('badge-warning');
        } else if (status.includes('processing') || status.includes('shipped') || status.includes('confirmed')) {
            badge.classList.add('badge-info');
        } else {
            badge.classList.add('badge-secondary');
        }
    });
    
    // Initialize tooltips
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
        tooltips.forEach(function(tooltip) {
            new bootstrap.Tooltip(tooltip);
        });
    }
    
    // Initialize dropdowns
    const dropdowns = document.querySelectorAll('[data-bs-toggle="dropdown"]');
    if (typeof bootstrap !== 'undefined' && bootstrap.Dropdown) {
        dropdowns.forEach(function(dropdown) {
            new bootstrap.Dropdown(dropdown);
        });
    }
});

// Helper function to format currency
function formatCurrency(amount) {
    return '৳' + parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
}

// Helper function to format date
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

// Helper function to show notification
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(function() {
        notification.remove();
    }, 5000);
}

// Check for URL parameters for success messages
const urlParams = new URLSearchParams(window.location.search);
if (urlParams.has('success')) {
    const successType = urlParams.get('success');
    let message = '';
    
    switch(successType) {
        case 'added':
            message = 'Item added successfully!';
            break;
        case 'updated':
            message = 'Item updated successfully!';
            break;
        case 'deleted':
            message = 'Item deleted successfully!';
            break;
        default:
            message = 'Operation completed successfully!';
    }
    
    showNotification(message, 'success');
    
    // Remove the parameter from URL
    const newUrl = window.location.pathname;
    window.history.replaceState({}, '', newUrl);
}

if (urlParams.has('error')) {
    const errorMessage = urlParams.get('error');
    showNotification(errorMessage, 'danger');
    
    const newUrl = window.location.pathname;
    window.history.replaceState({}, '', newUrl);
}
