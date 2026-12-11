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
    { value: 'depot', label: 'Dépôts' },
    { value: 'transfert', label: 'Transferts' },
    { value: 'approvisionnement', label: 'Approvisionnements' },
];

const types = { depot: 'Dépôt', transfert: 'Transfert', approvisionnement: 'Approvisionnement' };
const dateLisible = (d) => new Date(d).toLocaleString('fr-FR', { dateStyle: 'medium', timeStyle: 'short' });
</script>

<template>
    <div class="page-heading">
        <div>
            <span class="eyebrow">Administrateur</span>
            <h1>Toutes les opérations</h1>
            <p>Vue globale de tout le réseau Tingma.</p>
        </div>
    </div>

    <section class="panel">
        <BarreFiltre
            v-model:recherche="recherche"
            v-model:filtre="filtre"
            placeholder="Nom ou référence"
            etiquette-filtre="Tous les types"
            :options="options"
        />

        <div v-if="operations.total === 0" class="empty-state">
            <b>{{ recherche || filtre ? 'Aucun résultat' : 'Aucune opération pour le moment' }}</b>
        </div>

        <div v-else>
            <div class="transaction-list">
                <div v-for="op in operations.data" :key="op.reference" class="transaction-row">
                    <div class="transaction-left">
                        <div>
                            <div class="transaction-title">{{ types[op.type] ?? op.type }}</div>
                            <div class="transaction-sub">{{ op.de }} → {{ op.vers }} · {{ dateLisible(op.date) }}</div>
                        </div>
                    </div>
                    <div>
                        <div class="transaction-amount">{{ formatFcfa(op.montant) }}</div>
                        <div class="transaction-sub" style="text-align:right">{{ op.reference }}</div>
                    </div>
                </div>
            </div>

            <Pagination :liste="operations" />
        </div>
    </section>
</template>