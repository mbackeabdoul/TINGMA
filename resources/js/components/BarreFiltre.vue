<script setup>
defineProps({
    placeholder: { type: String, default: 'Rechercher...' },
    etiquetteFiltre: { type: String, default: 'Tous' },
    options: { type: Array, default: () => [] },
    avecRecherche: { type: Boolean, default: true },
});

const recherche = defineModel('recherche', { default: '' });
const filtre = defineModel('filtre', { default: '' });

const valeur = (o) => (typeof o === 'object' ? o.value : o);
const texte = (o) => (typeof o === 'object' ? o.label : o);
</script>

<template>
    <div class="barre-filtre">
        <input v-if="avecRecherche" v-model="recherche" type="search" :placeholder="placeholder" aria-label="Rechercher">
        <select v-if="options.length" v-model="filtre" aria-label="Filtrer">
            <option value="">{{ etiquetteFiltre }}</option>
            <option v-for="o in options" :key="valeur(o)" :value="valeur(o)">{{ texte(o) }}</option>
        </select>
    </div>
</template>