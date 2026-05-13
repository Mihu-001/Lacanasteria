const Carrito = {
    cart: [],

    init() {
        this.loadCart();
        this.setupListeners();
        this.updateUI();
    },

    loadCart() {
        const cartStr = localStorage.getItem('carrito');
        if (cartStr) {
            this.cart = JSON.parse(cartStr);
        }
    },

    saveCart() {
        localStorage.setItem('carrito', JSON.stringify(this.cart));
        this.updateUI();
    },

    getCart() {
        return this.cart;
    },

    add(producto) {
        const existing = this.cart.find(item => item.id === producto.id);
        if (existing) {
            if (existing.cantidad < producto.stock_disponible) {
                existing.cantidad += 1;
            } else {
                alert('No hay más stock disponible');
            }
        } else {
            this.cart.push({ ...producto, cantidad: 1 });
        }
        this.saveCart();
    },

    remove(id) {
        this.cart = this.cart.filter(item => item.id !== id);
        this.saveCart();
    },

    changeQuantity(id, delta) {
        const item = this.cart.find(i => i.id === id);
        if (item) {
            item.cantidad += delta;
            if (item.cantidad <= 0) {
                this.remove(id);
            } else {
                this.saveCart();
            }
        }
    },

    clearCart() {
        this.cart = [];
        this.saveCart();
    },

    updateUI() {
        const countEl = document.getElementById('cart-count');
        const itemsEl = document.getElementById('cart-items');
        const totalEl = document.getElementById('cart-total');

        if (!countEl || !itemsEl || !totalEl) return;

        // Update count
        const totalItems = this.cart.reduce((sum, item) => sum + item.cantidad, 0);
        countEl.innerText = totalItems;

        // Update items HTML
        if (this.cart.length === 0) {
            itemsEl.innerHTML = '<p>El carrito está vacío.</p>';
            totalEl.innerText = '$0.00';
            return;
        }

        let html = '';
        let total = 0;

        this.cart.forEach(item => {
            const subtotal = item.precio * item.cantidad;
            total += subtotal;
            html += `
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem; border-bottom: 1px solid #e5e7eb; padding-bottom: 1rem;">
                    <div>
                        <h4 style="font-size: 0.875rem; margin-bottom: 0.25rem;">${item.nombre}</h4>
                        <div style="color: var(--primary); font-weight: bold;">S/ ${item.precio.toFixed(2)}</div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <button class="btn btn-outline" style="padding: 0.25rem 0.5rem;" onclick="Carrito.changeQuantity(${item.id}, -1)">-</button>
                        <span>${item.cantidad}</span>
                        <button class="btn btn-outline" style="padding: 0.25rem 0.5rem;" onclick="Carrito.changeQuantity(${item.id}, 1)">+</button>
                    </div>
                </div>
            `;
        });

        itemsEl.innerHTML = html;
        totalEl.innerText = `S/ ${total.toFixed(2)}`;
    },

    setupListeners() {
        const toggleBtn = document.getElementById('cart-toggle');
        const closeBtn = document.getElementById('cart-close');
        const sidebar = document.getElementById('cart-sidebar');
        const overlay = document.getElementById('cart-overlay');
        const checkoutBtn = document.getElementById('btn-checkout');

        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.add('open');
                overlay.classList.add('open');
            });
        }

        const closeCart = () => {
            sidebar.classList.remove('open');
            overlay.classList.remove('open');
        };

        if (closeBtn) closeBtn.addEventListener('click', closeCart);
        if (overlay) overlay.addEventListener('click', closeCart);

        if (checkoutBtn) {
            checkoutBtn.addEventListener('click', () => {
                if (this.cart.length === 0) {
                    alert('El carrito está vacío');
                    return;
                }
                if (!Auth.isAuthenticated()) {
                    alert('Por favor inicia sesión para continuar');
                    window.location.href = 'login.html';
                } else {
                    window.location.href = 'checkout.html';
                }
            });
        }
    }
};

document.addEventListener('DOMContentLoaded', () => Carrito.init());
