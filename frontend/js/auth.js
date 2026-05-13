const Auth = {
    async login(email, password) {
        const response = await API.post('/auth/login', { email, password });
        if (response && response.status === 'success') {
            localStorage.setItem('token', response.data.token);
            localStorage.setItem('usuario', JSON.stringify(response.data.usuario));
            return true;
        }
        return false;
    },

    async register(nombre, email, password, telefono) {
        const response = await API.post('/auth/register', { nombre, email, password, telefono });
        if (response && response.status === 'success') {
            return true;
        }
        return false;
    },

    logout() {
        localStorage.removeItem('token');
        localStorage.removeItem('usuario');
        window.location.reload();
    },

    isAuthenticated() {
        return !!localStorage.getItem('token');
    },

    getUser() {
        const userStr = localStorage.getItem('usuario');
        return userStr ? JSON.parse(userStr) : null;
    }
};
