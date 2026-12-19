import Alpine from 'alpinejs';

/**
 * Tab bagian fitur.
 */
Alpine.data('produk', () => ({
    tab: 'kasir',
    choose(tab) {
        this.tab = tab;
    },
}));

window.Alpine = Alpine;

Alpine.start();
