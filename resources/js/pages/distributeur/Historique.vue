<script setup>
import { computed, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { formatFcfa } from '@/lib/format';

const props = defineProps({
    operations: {
        type: Array,
        default: () => [],
    },
});

const filtre = ref('toutes');

const operationsFiltrees = computed(() => {
    if (filtre.value === 'toutes') {
        return props.operations;
    }

    return props.operations.filter(
        (operation) => operation.sens === filtre.value
    );
});

function formaterDate(date) {
    if (!date) return '';

    return new Intl.DateTimeFormat('fr-FR', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    }).format(new Date(date));
}

function titreOperation(operation) {
    if (operation.type === 'depot') {
        return operation.sens === 'envoye'
            ? 'Dépôt effectué'
            : 'Dépôt reçu';
    }

    return operation.sens === 'envoye'
        ? 'Transfert envoyé'
        : 'Transfert reçu';
}
</script>

<template>
    <div class="page-heading">
        <div>
            <span class="eyebrow">Espace distributeur</span>
            <h1>Historique</h1>
            <p>Retrouvez les opérations liées à votre comptoir.</p>
        </div>
    </div>

    <section class="panel">
        <div class="filter-row" aria-label="Filtrer les opérations">
            <button
                type="button"
                class="filter-chip"
                :class="{ selected: filtre === 'toutes' }"
                :aria-pressed="filtre === 'toutes'"
                @click="filtre = 'toutes'"
            >
                Toutes
            </button>

            <button
                type="button"
                class="filter-chip"
                :class="{ selected: filtre === 'envoye' }"
                :aria-pressed="filtre === 'envoye'"
                @click="filtre = 'envoye'"
            >
                Envoyées
            </button>

            <button
                type="button"
                class="filter-chip"
                :class="{ selected: filtre === 'recu' }"
                :aria-pressed="filtre === 'recu'"
                @click="filtre = 'recu'"
            >
                Reçues
            </button>
        </div>

        <div v-if="operationsFiltrees.length" class="transaction-list">
            <div
                v-for="operation in operationsFiltrees"
                :key="operation.reference"
                class="transaction-row"
            >
                <div class="transaction-left">
                    <span class="transaction-icon" aria-hidden="true">
                        {{ operation.sens === 'envoye' ? '↗' : '↙' }}
                    </span>

                    <div>
                        <div class="transaction-title">
                            {{ titreOperation(operation) }}
                        </div>

                        <div class="transaction-sub">
                            {{ operation.correspondant }}
                        </div>

                        <div class="transaction-sub">
                            {{ formaterDate(operation.date) }}
                        </div>
                    </div>
                </div>

                <div class="transaction-right">
                    <div
                        class="transaction-amount"
                        :class="{
                            negative: operation.sens === 'envoye',
                        }"
                    >
                        {{ operation.sens === 'envoye' ? '−' : '+' }}{{ formatFcfa(operation.montant) }}
                    </div>

                    <div class="transaction-sub transaction-reference">
                        {{ operation.reference }}
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="empty-state">
            <b>Aucune opération pour le moment</b>
            <p v-if="filtre === 'envoye'">
                Aucune opération sortante pour le moment.
            </p>
            <p v-else-if="filtre === 'recu'">
                Aucune opération entrante pour le moment.
            </p>
            <p v-else>
                Les opérations de votre comptoir apparaîtront ici.
            </p>
        </div>
    </section>


    <div class="actions">
        <Link href="/distributeur/accueil" class="action-card">
            <span>
                <span class="eyebrow">Votre comptoir</span>
                <b>Retour à l'accueil</b>
                <small>Consulter votre solde</small>
            </span>
            <span class="action-icon">←</span>
        </Link>

        <Link href="/distributeur/depot" class="action-card">
            <span>
                <span class="eyebrow">Pour un client</span>
                <b>Effectuer un dépôt</b>
                <small>Enregistrer une nouvelle opération</small>
            </span>
            <span class="action-icon">+</span>
        </Link>
    </div>
</template>