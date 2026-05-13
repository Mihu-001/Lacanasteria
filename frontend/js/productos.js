const Productos = {
    productos: [],
    filteredProductos: [],
    searchQuery: '',
    category: 'all',

    async load() {
        const response = await API.get('/productos');
        if (response && response.status === 'success') {
            this.productos = response.data;
            this.filteredProductos = [...this.productos];
            this.render();
            this.setupFilters();
        } else {
            document.getElementById('productos-grid').innerHTML = '<p>Error al cargar los productos.</p>';
        }
    },

    setupFilters() {
        const searchInput = document.querySelector('.search-bar input');
        const searchButton = document.querySelector('.search-bar button');
        const categorySelect = document.querySelector('.select-filter');

        if (searchInput) {
            searchInput.addEventListener('input', (event) => {
                this.searchQuery = event.target.value;
                this.applyFilters();
            });
        }

        if (searchButton) {
            searchButton.addEventListener('click', () => this.applyFilters());
        }

        if (categorySelect) {
            categorySelect.addEventListener('change', (event) => {
                this.category = event.target.value;
                this.applyFilters();
            });
        }
    },

    applyFilters() {
        const query = this.searchQuery.trim().toLowerCase();
        this.filteredProductos = this.productos.filter((producto) => {
            const matchesSearch = query === '' || [producto.nombre, producto.descripcion, producto.categoria_nombre]
                .filter(Boolean)
                .some(field => field.toLowerCase().includes(query));

            const matchesCategory = this.category === 'all' || (producto.categoria_nombre || '').toLowerCase().includes(this.category.toLowerCase());
            return matchesSearch && matchesCategory;
        });

        this.render();
    },

    render() {
        const grid = document.getElementById('productos-grid');
        if (!grid) return;

        if (this.filteredProductos.length === 0) {
            grid.innerHTML = '<p>No hay productos disponibles con esos filtros.</p>';
            return;
        }

        const gourmetImages = [
            'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=400&q=80',
            'https://images.unsplash.com/photo-1577906096429-f73c2c312435?auto=format&fit=crop&w=400&q=80',
            'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=400&q=80',
            'https://images.unsplash.com/photo-1588675646184-e5f8f9038d15?auto=format&fit=crop&w=400&q=80',
            'https://images.unsplash.com/photo-1528698827591-e19ccd7bc23d?auto=format&fit=crop&w=400&q=80',
            'https://images.unsplash.com/photo-1506084868230-bb9d95c24759?auto=format&fit=crop&w=400&q=80'
        ];

        let html = '';
        this.filteredProductos.forEach(p => {
            const imgUrl = gourmetImages[p.id % gourmetImages.length];
            
            html += `
                <div class="card">
                    <div class="card-img" style="background-image: url('${imgUrl}')"></div>
                    <div class="card-body">
                        <div class="card-meta">
                            <span class="card-badge">${p.categoria_nombre || 'Gourmet'}</span>
                            <span class="card-stock ${p.stock_disponible > 0 ? 'stock-available' : 'stock-out'}">${p.stock_disponible > 0 ? 'Disponible' : 'Agotado'}</span>
                        </div>
                        <h3 class="card-title">${p.nombre}</h3>
                        <p class="card-subtitle">${p.descripcion ? p.descripcion.substring(0, 65) + '...' : 'Selección artesanal y cuidadosamente elegida'}</p>
                        <div class="card-price">S/ ${p.precio.toFixed(2)}</div>
                        <button class="btn btn-primary" style="width: 100%;" onclick="Productos.addToCart(${p.id})" ${p.stock_disponible <= 0 ? 'disabled' : ''}>
                            ${p.stock_disponible > 0 ? 'Agregar al carrito' : 'Agotado'}
                        </button>
                    </div>
                </div>
            `;
        });

        grid.innerHTML = html;
    },

    addToCart(productId) {
        const producto = this.productos.find(item => item.id === productId);
        if (producto) {
            Carrito.add(producto);
        }
    }
};

document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('productos-grid')) {
        Productos.load();
    }
});
