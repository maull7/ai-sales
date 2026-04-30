import Alpine from 'alpinejs';

window.themeStore = () => ({
    theme: localStorage.getItem('theme') ?? 'dark',
    init() {
        this.apply(this.theme);
    },
    toggle() {
        this.theme = this.theme === 'dark' ? 'light' : 'dark';
        this.apply(this.theme);
    },
    apply(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
    },
});

window.Alpine = Alpine;
Alpine.start();
