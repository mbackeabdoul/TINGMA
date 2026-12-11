<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { formatFcfa } from '@/lib/format';
import { useListe } from '@/composables/useListe';
import BarreFiltre from '@/components/BarreFiltre.vue';
import Pagination from '@/components/Pagination.vue';

const props = defineProps({
    solde: { type: Number, default: 0 },
    distributeurs: { type: Object, required: true },
    quartiers: { type: Array, default: () => [] },
    filtres: { type: Object, default: () => ({}) },
});

const { recherche, filtre } = useListe('/distributeurs', props.filtres);

const creation = useForm({
    nom_complet: '',
    telephone: '',
    pin: '',
    nom_point_de_vente: '',
    quartier: '',
});
const envoi = useForm({ montant: '' });
const choisi = ref(null);
const erreur = ref('');

function creer() {
    creation.post('/distributeurs', { onSuccess: () => creation.reset() });
}

function ouvrirEnvoi(id) {
    envoi.reset();
    envoi.clearErrors();
    erreur.value = '';
    choisi.value = id;
}

function envoyer(d) {
    const m = Number(envoi.montant);

    if (!Number.isInteger(m) || m <= 0) {
        erreur.value = 'Entrez un montant valide.';
        return;
    }
    if (m > props.solde) {
        erreur.value = 'Solde insuffisant.';
        return;
    }
    erreur.value = '';

    envoi.transform(() => ({ montant: m })).post(`/distributeurs/${d.id}/envoyer`, {
        onSuccess: () => {
            choisi.value = null;
            envoi.reset();
        },
    });
}
</script>

<template>
    <div class="page-heading">
        <div>
            <h1>Distributeurs</h1>
            <p>Votre solde : {{ formatFcfa(solde) }}</p>
        </div>
    </div>

    <section class="panel form-panel">
        <h2 class="panel-title">Créer un distributeur</h2>
        <form @submit.prevent="creer">
            <div class="field">
                <label for="d-nom">Nom complet</label>
                <input id="d-nom" v-model="creation.nom_complet" required>
            </div>
            <div class="field">
                <label for="d-tel">Téléphone</label>
                <input id="d-tel" v-model="creation.telephone" inputmode="tel" placeholder="+221 78 543 90 90" required>
            </div>
            <div class="field">
                <label for="d-pin">PIN</label>
                <input id="d-pin" v-model="creation.pin" type="password" inputmode="numeric" maxlength="4" required>
            </div>
            <div class="field">
                <label for="d-pdv">Point de vente</label>
                <input id="d-pdv" v-model="creation.nom_point_de_vente" required>
            </div>
            <div class="field">
                <label for="d-quartier">Quartier</label>
                <input id="d-quartier" v-model="creation.quartier">
            </div>

            <div v-for="(message, champ) in creation.errors" :key="champ" class="error-box" role="alert">
                {{ message }}
            </div>

            <button class="button full" type="submit" :disabled="creation.processing">Créer le distributeur</button>
        </form>
    </section>

    <section class="panel">
        <h2 class="panel-title">Mes distributeurs</h2>

        <BarreFiltre
            v-model:recherche="recherche"
            v-model:filtre="filtre"
            placeholder="Nom, téléphone ou point de vente"
            etiquette-filtre="Tous les quartiers"
            :options="quartiers"
        />

        <div v-if="distributeurs.total === 0" class="empty-state">
            <b>{{ recherche || filtre ? 'Aucun résultat' : 'Aucun distributeur pour le moment' }}</b>
            {{ recherche || filtre ? 'Essayez une autre recherche.' : 'Créez-en un avec le formulaire.' }}
        </div>

        <div v-else>
            <div class="transaction-list">
                <div v-for="d in distributeurs.data" :key="d.id" class="transaction-row" style="flex-wrap:wrap">
                    <div class="transaction-left">
                        <div>
                            <div class="transaction-title">{{ d.nom_complet }}</div>
                            <div class="transaction-sub">{{ d.nom_point_de_vente }} · {{ d.telephone }}</div>
                        </div>
                    </div>
                    <div>
                        <div class="transaction-amount">{{ formatFcfa(d.solde) }}</div>
                        <button v-if="choisi !== d.id" class="button outline" type="button" @click="ouvrirEnvoi(d.id)">
                            Envoyer de l’argent
                        </button>
                    </div>

                    <form v-if="choisi === d.id" style="width:100%" @submit.prevent="envoyer(d)">
                        <div class="field">
                            <label :for="'m-' + d.id">Montant en FCFA</label>
                            <input :id="'m-' + d.id" v-model="envoi.montant" type="number" min="1" step="1" required>
                        </div>
                        <div v-if="erreur || envoi.errors.montant" class="error-box" role="alert">
                            {{ erreur || envoi.errors.montant }}
                        </div>
                        <div class="btn-row">
                            <button class="button outline" type="button" @click="choisi = null">Annuler</button>
                            <button class="button grow" type="submit" :disabled="envoi.processing">Envoyer</button>
                        </div>
                    </form>
                </div>
            </div>

            <Pagination :liste="distributeurs" />
        </div>
    </section>
</template>