import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

const applyTheme = (theme) => {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('gamestore-theme', theme);
};

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const current = document.documentElement.getAttribute('data-theme') || 'dark';
            applyTheme(current === 'dark' ? 'light' : 'dark');
        });
    });
});

// Fallback local para portadas externas no disponibles.
(() => {
    const fallback = document.documentElement.dataset.coverFallback;
    if (!fallback) return;
    const replaceCover = (img) => {
        if (img instanceof HTMLImageElement && img.hasAttribute('data-game-cover') && img.src !== fallback) img.src = fallback;
    };
    document.addEventListener('error', (event) => replaceCover(event.target), true);
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('img[data-game-cover]').forEach((img) => { if (img.complete && !img.naturalWidth) replaceCover(img); });
    });
})();
