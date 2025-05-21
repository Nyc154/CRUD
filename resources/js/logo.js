import logo from '../images/adblogo.jpg';

document.addEventListener('DOMContentLoaded', () => {
    const logoImg = document.getElementById('vite-logo');

    if (logoImg) {
        logoImg.src = logo;
    }
});
