/**
 * Pearlora Jewellery - Main JavaScript
 */

// Get SITE_URL from global variable (will be set by PHP)
const SITE_URL = window.SITE_URL || 'https://pearlorabd.shop';

document.addEventListener('DOMContentLoaded', function() {
    // Header Scroll Effect
    const mainHeader = document.getElementById('mainHeader');
    if (mainHeader) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                mainHeader.classList.add('scrolled');
            } else {
                mainHeader.classList.remove('scrolled');
            }
        });
    }
    
    // Mobile Menu Toggle
    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    const mobileMenu = document.querySelector('.mobile-menu');
    const mobileMenuClose = document.querySelector('.mobile-menu-close');
    const mobileOverlay = document.querySelector('.mobile-overlay');
    
    if (mobileMenuToggle && mobileMenu) {
        mobileMenuToggle.addEventListener('click', function() {
            mobileMenu.classList.add('active');
            if (mobileOverlay) mobileOverlay.classList.add('active');
        });
    }
    
    if (mobileMenuClose && mobileMenu) {
        mobileMenuClose.addEventListener('click', function() {
            mobileMenu.classList.remove('active');
            if (mobileOverlay) mobileOverlay.classList.remove('active');
        });
    }
    
    if (mobileOverlay && mobileMenu) {
        mobileOverlay.addEventListener('click', function() {
            mobileMenu.classList.remove('active');
            mobileOverlay.classList.remove('active');
        });
    }
    
    // Back to Top Button
    const backToTop = document.querySelector('.back-to-top');
    if (backToTop) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        });
        
        backToTop.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
    
    // Quantity Selector
    const quantitySelectors = document.querySelectorAll('.quantity-selector');
    quantitySelectors.forEach(function(selector) {
        const minusBtn = selector.querySelector('.quantity-minus');
        const plusBtn = selector.querySelector('.quantity-plus');
        const input = selector.querySelector('.quantity-input');
        
        if (minusBtn && input) {
            minusBtn.addEventListener('click', function() {
                let value = parseInt(input.value) || 1;
                if (value > 1) {
                    input.value = value - 1;
                    input.dispatchEvent(new Event('change'));
                }
            });
        }
        
        if (plusBtn && input) {
            plusBtn.addEventListener('click', function() {
                let value = parseInt(input.value) || 1;
                let max = parseInt(input.getAttribute('max')) || 999;
                if (value < max) {
                    input.value = value + 1;
                    input.dispatchEvent(new Event('change'));
                }
            });
        }
    });
    
    // Add to Cart
    const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
    addToCartButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.getAttribute('data-product-id');
            const quantity = this.getAttribute('data-quantity') || 1;
            
            addToCart(productId, quantity);
        });
    });
    
    // Buy Now
    const buyNowButtons = document.querySelectorAll('.buy-now-btn');
    buyNowButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.getAttribute('data-product-id');
            const quantity = this.getAttribute('data-quantity') || 1;
            
            buyNow(productId, quantity);
        });
    });
    
    // Remove from Cart
    const removeFromCartButtons = document.querySelectorAll('.remove-from-cart-btn');
    removeFromCartButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const cartId = this.getAttribute('data-cart-id');
            
            removeFromCart(cartId);
        });
    });
    
    // Update Cart Quantity
    const updateCartInputs = document.querySelectorAll('.update-cart-quantity');
    updateCartInputs.forEach(function(input) {
        input.addEventListener('change', function() {
            const cartId = this.getAttribute('data-cart-id');
            const quantity = this.value;
            
            updateCartQuantity(cartId, quantity);
        });
    });
    
    // Apply Coupon
    const couponForm = document.querySelector('.coupon-form');
    if (couponForm) {
        couponForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const couponCode = this.querySelector('input[name="coupon_code"]').value;
            
            applyCoupon(couponCode);
        });
    }
});

// Add to Cart Function
function addToCart(productId, quantity) {
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);

    fetch(SITE_URL + '/api/add-to-cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', data.message);
            updateCartCount(data.cart_count);
            loadMiniCart();
        } else {
            showToast('error', data.message);
        }
    })
    .catch(error => {
        showToast('error', 'An error occurred. Please try again.');
    });
}

// Buy Now Function
function buyNow(productId, quantity) {
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);

    fetch(SITE_URL + '/api/add-to-cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', data.message);
            updateCartCount(data.cart_count);
            window.location.href = SITE_URL + '/checkout.php';
        } else {
            showToast('error', data.message);
        }
    })
    .catch(error => {
        showToast('error', 'An error occurred. Please try again.');
    });
}

// Add to Wishlist Function
function addToWishlist(productId) {
    const formData = new FormData();
    formData.append('product_id', productId);

    fetch(SITE_URL + '/api/add-to-wishlist.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', data.message);
            updateCartCount(data.cart_count);
            location.reload();
        } else {
            showToast('error', data.message);
        }
    })
    .catch(error => {
        showToast('error', 'An error occurred. Please try again.');
    });
}

// Update Cart Quantity Function
function updateCartQuantity(cartId, quantity) {
    const formData = new FormData();
    formData.append('cart_id', cartId);
    formData.append('quantity', quantity);

    fetch(SITE_URL + '/api/update-cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', data.message);
            updateCartCount(data.cart_count);
            location.reload();
        } else {
            showToast('error', data.message);
        }
    })
    .catch(error => {
        showToast('error', 'An error occurred. Please try again.');
    });
}

// Apply Coupon Function
function applyCoupon(couponCode) {
    const formData = new FormData();
    formData.append('coupon_code', couponCode);

    fetch(SITE_URL + '/api/apply-coupon.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', data.message);
            location.reload();
        } else {
            showToast('error', data.message);
        }
    })
    .catch(error => {
        showToast('error', 'An error occurred. Please try again.');
    });
}

// Update Cart Count Function
function updateCartCount(count) {
    const cartCounts = document.querySelectorAll('.icon-count');
    cartCounts.forEach(function(element) {
        element.textContent = count;
    });
}

// Load Mini Cart Function
function loadMiniCart() {
    fetch(SITE_URL + '/api/get-cart.php')
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            renderMiniCart(data.cart);
        }
    })
    .catch(error => {
        console.error('Error loading mini cart:', error);
    });
}

// Render Mini Cart Function
function renderMiniCart(cart) {
    const miniCart = document.querySelector('.mini-cart-items');
    if (!miniCart) return;

    if (cart.items.length === 0) {
        miniCart.innerHTML = '<p class="text-center text-muted">Your cart is empty</p>';
        return;
    }

    let html = '';
    cart.items.forEach(function(item) {
        html += `
            <div class="mini-cart-item">
                <img src="${SITE_URL}/assets/images/products/${item.image}" alt="${item.name}">
                <div class="mini-cart-item-info">
                    <div class="mini-cart-item-name">${item.name}</div>
                    <div class="mini-cart-item-price">${item.price} x ${item.quantity}</div>
                </div>
            </div>
        `;
    });

    miniCart.innerHTML = html;
}

// Show Toast Function
function showToast(type, message) {
    // Remove existing toasts
    const existingToasts = document.querySelectorAll('.toast');
    existingToasts.forEach(function(toast) {
        toast.remove();
    });
    
    // Create toast container if it doesn't exist
    let toastContainer = document.querySelector('.toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.className = 'toast-container';
        document.body.appendChild(toastContainer);
    }
    
    // Create toast
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
        <div class="toast-body">
            ${message}
        </div>
    `;
    
    toastContainer.appendChild(toast);
    
    // Auto remove after 3 seconds
    setTimeout(function() {
        toast.remove();
    }, 3000);
}

// Image Gallery Zoom
function initImageGallery() {
    const mainImage = document.querySelector('.main-image img');
    const thumbnails = document.querySelectorAll('.thumbnail');
    
    if (mainImage && thumbnails.length > 0) {
        thumbnails.forEach(function(thumbnail) {
            thumbnail.addEventListener('click', function() {
                const newSrc = this.getAttribute('data-src');
                mainImage.src = newSrc;
                
                thumbnails.forEach(function(t) {
                    t.classList.remove('active');
                });
                this.classList.add('active');
            });
        });
    }
}

// Product Quick View
function initQuickView() {
    const quickViewButtons = document.querySelectorAll('.quick-view-btn');
    quickViewButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.getAttribute('data-product-id');
            
            // Show quick view modal
            showQuickViewModal(productId);
        });
    });
}

function showQuickViewModal(productId) {
    // Fetch product data and show modal
    fetch('<?php echo SITE_URL; ?>/api/product-details.php?id=' + productId)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Create and show modal
            const modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.innerHTML = `
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">${data.product.name}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <img src="<?php echo SITE_URL; ?>/assets/images/products/${data.product.image}" alt="${data.product.name}" class="img-fluid">
                                </div>
                                <div class="col-md-6">
                                    <p class="price">${data.product.price}</p>
                                    <p>${data.product.description}</p>
                                    <button class="btn btn-primary add-to-cart-btn" data-product-id="${data.product.id}">Add to Cart</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
            const bootstrapModal = new bootstrap.Modal(modal);
            bootstrapModal.show();
            
            modal.addEventListener('hidden.bs.modal', function() {
                modal.remove();
            });
        }
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    initImageGallery();
    initQuickView();
    loadMiniCart();
});
