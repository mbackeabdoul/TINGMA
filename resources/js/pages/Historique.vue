<script setup>
import { usePage } from '@inertiajs/vue3';
import { formatFcfa } from '@/lib/format';
import { useListe } from '@/composables/useListe';
import BarreFiltre from '@/components/BarreFiltre.vue';
import Pagination from '@/components/Pagination.vue';

const props = defineProps({
    operations: { type: Object, required: true },
    filtres: { type: Object, default: () => ({}) },
});

const url = usePage().url.split('?')[0];
const { recherche, filtre } = useListe(url, props.filtres);

const options = [
    { value: 'envoye', label: 'Envoyées' },
    { value: 'recu', label: 'Reçues' },
    { value: 'depot', label: 'Dépôts' },
    { value: 'transfert', label: 'Transferts' },
    { value: 'approvisionnement', label: 'Approvisionnements' },
];


const libelles = {
    depot: { envoye: 'Dépôt effectué', recu: 'Dépôt reçu' },
    transfert: { envoye: 'Transfert envoyé', recu: 'Transfert reçu' },
    approvisionnement: { envoye: 'Envoi à un distributeur', recu: 'Approvisionnement reçu' },
};

const titre = (op) => libelles[op.type]?.[op.sens] ?? op.type;

const dateLisible = (date) =>
    new Date(date).toLocaleString('fr-FR', { dateStyle: 'medium', timeStyle: 'short' });
</script>

<template>
    <div class="page-heading">
        <div>
            <h1>Historique</h1>
            <p>Retrouvez les opérations liées à votre compte.</p>
        </div>
    </div>

    <section class="panel">
        <BarreFiltre
            v-model:recherche="recherche"
            v-model:filtre="filtre"
            placeholder="Nom ou référence"
            etiquette-filtre="Toutes les opérations"
            :options="options"
        />

        <div v-if="operations.total === 0" class="empty-state">
            <b>{{ recherche || filtre ? 'Aucun résultat' : 'Aucune opération pour le moment' }}</b>
            {{ recherche || filtre ? 'Essayez une autre recherche.' : 'Vos opérations apparaîtront ici.' }}
        </div>

        <div v-else>
            <div class="transaction-list">
                <div v-for="op in operations.data" :key="op.reference" class="transaction-row">
                    <div class="transaction-left">
                        <span class="transaction-icon">{{ op.sens === 'envoye' ? '↗' : '↙' }}</span>
                        <div>
                            <div class="transaction-title">{{ titre(op) }}</div>
                            <div class="transaction-sub">{{ op.correspondant }} · {{ dateLisible(op.date) }}</div>
                        </div>
                    </div>
                    <div>
                        <div class="transaction-amount" :class="{ negative: op.sens === 'envoye' }">
                            {{ op.sens === 'envoye' ? '−' : '+' }}{{ formatFcfa(op.montant) }}
                        </div>
                        <div class="transaction-sub" style="text-align:right">{{ op.reference }}</div>
                    </div>
                </div>
            </div>

            <Pagination :liste="operations" />
        </div>
    </section>
</template>