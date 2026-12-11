import { onBeforeUnmount, ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';

export function useListe(url, initial = {}, options = {}) {
    const {
        cleRecherche = 'recherche',
        cleFiltre = 'filtre',
        clePage = 'page',
        delai = 300,
    } = options;

    const recherche = ref(initial.recherche ?? '');
    const filtre = ref(initial.filtre ?? '');
    let minuteur = null;

    function charger() {
        const params = Object.fromEntries(new URLSearchParams(window.location.search));

        delete params[clePage];

        if (recherche.value.trim() !== '') params[cleRecherche] = recherche.value.trim();
        else delete params[cleRecherche];

        if (filtre.value !== '') params[cleFiltre] = filtre.value;
        else delete params[cleFiltre];

        router.get(url, params, { preserveState: true, preserveScroll: true, replace: true });
    }

    watch(recherche, () => {
        clearTimeout(minuteur);
        minuteur = setTimeout(charger, delai);
    });
    watch(filtre, charger);

    onBeforeUnmount(() => clearTimeout(minuteur));

    return { recherche, filtre };
}