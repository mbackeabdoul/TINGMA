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
            <span class="eyebrow">Espace distributeur</span>
            <h1>Votre comptoir</h1>
            <p>Gérez les dépôts de vos clients en simulation.</p>
        </div>
    </div>

    <section class="balance-card" aria-label="Solde du compte">
        <span class="eyebrow">Solde de simulation</span>
        <div class="balance-amount">{{ formatFcfa(solde) }}</div>
        <div class="balance-label">Disponible dans votre portefeuille</div>
        <!-- <div class="balance-foot"><span>FCFA simulés</span><span>Mis à jour à l’instant</span></div> -->
    </section>

    <div class="actions">
        <Link class="action-card" href="/distributeur/depot" >
            <span>
                <span class="eyebrow">Pour un client</span>
                <b>Effectuer un dépôt</b>
                <small>Ajouter un solde de simulation</small>
            </span>
            <span class="action-icon">+</span>
        </Link>
    </div>


</template>