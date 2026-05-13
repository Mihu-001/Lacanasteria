const API_URL = 'http://158.23.163.187/backend/index.php/api';

const API = {
    async request(endpoint, method = 'GET', data = null, requireAuth = false) {
        const headers = {
            'Content-Type': 'application/json'
        };

        if (requireAuth) {
            const token = localStorage.getItem('token');
            if (token) {
                headers['Authorization'] = `Bearer ${token}`;
            }
        }

        const config = {
            method,
            headers
        };

        if (data && (method === 'POST' || method === 'PUT')) {
            config.body = JSON.stringify(data);
        }

        try {
            // Check if we are running locally via file://, skip fetch to avoid console CORS errors
            if (window.location.protocol === 'file:') {
                throw new Error("Local file:// protocol detected");
            }
            const response = await fetch(`${API_URL}${endpoint}`, config);
            if (!response.ok) throw new Error("Server error");
            return await response.json();
        } catch (error) {
            console.warn('Backend no disponible, usando datos de prueba:', error.message);
            return this.getMockData(endpoint, method, data);
        }
    },

    getMockData(endpoint, method, data) {
        if (endpoint.includes('/productos') && method === 'GET') {
            return {
                status: 'success',
                data: [
                    { id: 1, nombre: 'Canasta Quesos y Vinos', descripcion: 'Selección premium de quesos maduros y vino tinto.', precio: 150.00, stock_disponible: 10, categoria_nombre: 'Regalos' },
                    { id: 2, nombre: 'Canasta Dulce Tentación', descripcion: 'Variedad de chocolates artesanales y galletas gourmet.', precio: 85.50, stock_disponible: 15, categoria_nombre: 'Ofertas' },
                    { id: 3, nombre: 'Set Corporativo Deluxe', descripcion: 'Ideal para regalos de empresa con productos selectos.', precio: 220.00, stock_disponible: 5, categoria_nombre: 'Corporativo' },
                    { id: 4, nombre: 'Canasta Desayuno Sorpresa', descripcion: 'Jugo natural, café premium, panes y mermeladas.', precio: 95.00, stock_disponible: 20, categoria_nombre: 'Hogar' },
                    { id: 5, nombre: 'Vino Tinto Reserva', descripcion: 'Vino tinto reserva especial 750ml.', precio: 65.00, stock_disponible: 30, categoria_nombre: 'Regalos' },
                    { id: 6, nombre: 'Pack Cervezas Artesanales', descripcion: '6 cervezas artesanales variadas.', precio: 45.00, stock_disponible: 25, categoria_nombre: 'Ofertas' }
                ]
            };
        }
        if (endpoint === '/auth/login' && method === 'POST') {
            return {
                status: 'success',
                data: {
                    token: 'mock-token-12345',
                    usuario: { id: 1, nombre: 'Usuario Demo', email: data?.email || 'demo@test.com', rol: 'cliente' }
                }
            };
        }
        if (endpoint === '/auth/register' && method === 'POST') {
            return { status: 'success', message: 'Registro exitoso (Simulado)' };
        }
        return { status: 'error', message: 'Ruta no encontrada en el mock.' };
    },

    get(endpoint, requireAuth = false) {
        return this.request(endpoint, 'GET', null, requireAuth);
    },

    post(endpoint, data, requireAuth = false) {
        return this.request(endpoint, 'POST', data, requireAuth);
    }
};
