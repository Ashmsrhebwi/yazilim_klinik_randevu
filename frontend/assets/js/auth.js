document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const logoutBtn = document.getElementById('logoutBtn');
    
    // Check if user is logged in
    const token = localStorage.getItem('api_token');
    if (token) {
        document.body.classList.add('logged-in');
        const userName = localStorage.getItem('user_name');
        if(document.getElementById('userNameDisplay')) {
            document.getElementById('userNameDisplay').textContent = userName;
        }
    } else {
        document.body.classList.add('logged-out');
        if(window.location.pathname.includes('appointments.html') || window.location.pathname.includes('create-appointment.html')) {
            window.location.href = 'login.html';
        }
    }

    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const msgEl = document.getElementById('loginMessage');
            
            try {
                const data = await ApiClient.post('/api/login', { email, password });
                if (data.success) {
                    localStorage.setItem('api_token', data.token);
                    localStorage.setItem('user_name', data.user.name);
                    window.location.href = 'index.html';
                }
            } catch (error) {
                msgEl.className = 'message error';
                msgEl.textContent = error.message;
            }
        });
    }

    if (registerForm) {
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const password_confirmation = document.getElementById('password_confirmation').value;
            const msgEl = document.getElementById('registerMessage');
            
            try {
                const data = await ApiClient.post('/api/register', { 
                    name, email, password, password_confirmation 
                });
                if (data.success) {
                    localStorage.setItem('api_token', data.token);
                    localStorage.setItem('user_name', data.user.name);
                    window.location.href = 'index.html';
                }
            } catch (error) {
                msgEl.className = 'message error';
                msgEl.textContent = error.message;
            }
        });
    }

    if (logoutBtn) {
        logoutBtn.addEventListener('click', (e) => {
            e.preventDefault();
            localStorage.removeItem('api_token');
            localStorage.removeItem('user_name');
            window.location.href = 'login.html';
        });
    }
});
