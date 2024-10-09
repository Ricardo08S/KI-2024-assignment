import './bootstrap';
import 'flowbite';

const currentPage = window.location.pathname; // Get the current page URL
const buttonLink = document.getElementById('navbarLoginButton');

if (currentPage === '/login' || currentPage === '/register') { // Adjust pages
    buttonLink.classList.add('invisible', 'pointer-events-none');
    buttonLink.href = 'javascript:void(0)';

    const button = buttonLink.querySelector('button'); 
    if (button) {
        button.setAttribute('aria-disabled', 'true');
    }
}