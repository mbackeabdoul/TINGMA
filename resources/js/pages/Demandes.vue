<script setup>
import { useForm } from '@inertiajs/vue3';
import { formatFcfa } from '@/lib/format';
import { useListe } from '@/composables/useListe';
import BarreFiltre from '@/components/BarreFiltre.vue';
import Pagination from '@/components/Pagination.vue';

const props = defineProps({
    solde: { type: Number, default: 0 },
    peutDemander: { type: Boolean, default: false },
    mesDemandes: { type: Object, required: true },
    demandesRecues: { type: Object, required: true },
    filtres: { type: Object, default: () => ({}) },
});

const { recherche: rechercheRecues } = useListe(
    '/demandes',
    { recherche: props.filtres.recherche_recues },
    { cleRecherche: 'recherche_recues', clePage: 'page_recues' },
);
const { filtre: filtreMes } = useListe(
    '/demandes',
    { filtre: props.filtres.filtre_mes },
    { cleFiltre: 'filtre_mes', clePage: 'page_mes' },
);

const optionsStatut = [
    { value: 'en_attente', label: 'En attente' },
    { value: 'acceptee', label: 'Acceptée' },
];
const statuts = { en_attente: 'En attente', acceptee: 'Acceptée' };
const date = (d) => new Date(d).toLocaleDateString('fr-FR');

const demande = useForm({ montant: '' });
const action = useForm({});

function demander() {
    demande.post('/demandes', { onSuccess: () => demande.reset() });
}

function accepter(d) {
    action.post(`/demandes/${d.id}/accepter`);
}
</script>

<template>
    <div class="page-heading">
        <div>
            <h1>Demandes d’argent</h1>
            <p>Votre solde : {{ formatFcfa(solde) }}</p>
        </div>
    </div>

    <section class="panel">
        <h2 class="panel-title">Demandes reçues</h2>

            <BarreFiltre
                v-if="mesDemandes.total > 0 || filtreMes"
                v-model:filtre="filtreMes"
                :avec-recherche="false"
                etiquette-filtre="Tous les statuts"
                :options="optionsStatut"
            />
        <div v-if="action.errors.montant" class="error-box" role="alert">{{ action.errors.montant }}</div>

        <div v-if="demandesRecues.total === 0" class="empty-state">
            <b>{{ rechercheRecues ? 'Aucun résultat' : 'Aucune demande en attente' }}</b>
        </div>
        <div v-else>
            <div class="transaction-list">
                <div v-for="d in demandesRecues.data" :key="d.id" class="transaction-row">
                    <div class="transaction-left">
                        <div>
                            <div class="transaction-title">{{ d.demandeur }}</div>
                            <div class="transaction-sub">{{ date(d.date) }}</div>
                        </div>
                    </div>
                    <div>
                        <div class="transaction-amount">{{ formatFcfa(d.montant) }}</div>
                        <button class="button" type="button" :disabled="action.processing" @click="accepter(d)">
                            Envoyer la somme
                        </button>
                    </div>
                </div>
            </div>
            <Pagination :liste="demandesRecues" />
        </div>
    </section>

    <section v-if="peutDemander" class="panel form-panel">
        <h2 class="panel-title">Faire une demande</h2>
        <form @submit.prevent="demander">
            <div class="field">
                <label for="demande-montant">Montant en FCFA</label>
                <input id="demande-montant" v-model="demande.montant" type="number" min="1" step="1" placeholder="Ex. 500 000" required>
            </div>
            <div v-if="demande.errors.montant" class="error-box" role="alert">{{ demande.errors.montant }}</div>
            <button class="button full" type="submit" :disabled="demande.processing">Envoyer la demande</button>
        </form>

        <h2 class="panel-title" style="margin-top:24px">Mes demandes</h2>

        <BarreFiltre
            v-model:filtre="filtreMes"
            :avec-recherche="false"
            etiquette-filtre="Tous les statuts"
            :options="optionsStatut"
        />

        <div v-if="mesDemandes.total === 0" class="empty-state">
            <b>{{ filtreMes ? 'Aucun résultat' : 'Aucune demande' }}</b>
        </div>
        <div v-else>
            <div class="transaction-list">
                <div v-for="d in mesDemandes.data" :key="d.id" class="transaction-row">
                    <div class="transaction-title">{{ formatFcfa(d.montant) }}</div>
                    <div class="transaction-sub">{{ statuts[d.statut] }} · {{ date(d.date) }}</div>
                </div>
            </div>
            <Pagination :liste="mesDemandes" />
        </div>
    </section>
</template>