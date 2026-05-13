document.addEventListener('DOMContentLoaded', () => {
    // Manejo de UI según estado de autenticación
    const navLinks = document.getElementById('nav-links');
    
    if (navLinks) {
        if (Auth.isAuthenticated()) {
            const user = Auth.getUser();
            const loginBtn = document.getElementById('nav-login');
            
            if (loginBtn) {
                loginBtn.outerHTML = `
                    <div style="display: flex; gap: 1rem; align-items: center;">
                        <span style="font-weight: 500; color: var(--primary);">Hola, ${user.nombre || 'Usuario'}</span>
                        ${user.rol === 'admin' ? '<a href="admin.html">Panel Admin</a>' : ''}
                        <button onclick="Auth.logout()" class="btn btn-outline" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">Salir</button>
                    </div>
                `;
            }
        }
    }

    let lastScrollY = window.scrollY;
    const navbar = document.querySelector('.navbar');

    const handleScroll = () => {
        const currentScrollY = window.scrollY;
        if (!navbar) return;

        if (currentScrollY > lastScrollY && currentScrollY > 100) {
            navbar.classList.add('hidden');
        } else {
            navbar.classList.remove('hidden');
        }

        lastScrollY = currentScrollY;
    };

    window.addEventListener('scroll', handleScroll);

    const contactForm = document.getElementById('contact-form');
    const contactSend = document.getElementById('contact-send');

    if (contactSend && contactForm) {
        contactSend.addEventListener('click', () => {
            const name = document.getElementById('contact-name').value.trim();
            const email = document.getElementById('contact-email').value.trim();
            const message = document.getElementById('contact-message').value.trim();

            if (!name || !email || !message) {
                alert('Por favor completa todos los campos del formulario de contacto.');
                return;
            }

            alert('Gracias, ' + name + '! Hemos recibido tu mensaje y nos pondremos en contacto contigo pronto.');
            contactForm.reset();
        });
    }
});
