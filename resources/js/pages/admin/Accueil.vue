<script setup>
import { Link } from '@inertiajs/vue3';
import { formatFcfa } from '@/lib/format';

defineProps({
    solde: { type: Number, default: 0 },
});
</script>

<template>
    <div class="page-heading">
        <div>
            <span class="eyebrow">Administrateur</span>
            <h1>Tableau de bord</h1>
            <p>Créez des distributeurs et approvisionnez-les.</p>
        </div>
    </div>

    <section class="balance-card">
        <span class="eyebrow">Solde de simulation</span>
        <div class="balance-amount">{{ formatFcfa(solde) }}</div>
        <div class="balance-label">Réserve de l’administrateur</div>
    </section>

    <div class="actions">
        <Link class="action-card" href="/distributeurs">
            <span>
                <span class="eyebrow">Réseau</span>
                <b>Mes distributeurs</b>
                <small>Créer et approvisionner</small>
            </span>
            <span class="action-icon">D</span>
        </Link>
        <Link class="action-card" href="/demandes">
            <span>
                <span class="eyebrow">Approvisionnement</span>
                <b>Demandes</b>
                <small>Accepter les demandes d’argent</small>
            </span>
            <span class="action-icon">?</span>
        </Link>
    </div>
</template>