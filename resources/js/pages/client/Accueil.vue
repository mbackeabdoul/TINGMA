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
            <span class="eyebrow">Espace client</span>
            <h1>Votre portefeuille</h1>
            <p>Un aperçu clair de vos mouvements</p>
        </div>
    </div>

    <section class="balance-card" aria-label="Solde du compte">
        <span class="eyebrow">Solde de simulation</span>
        <div class="balance-amount">{{ formatFcfa(solde) }}</div>
        <div class="balance-label">Disponible dans votre portefeuille pédagogique</div>
        <div class="balance-foot"><span>FCFA simulés</span><span>Mis à jour à l’instant</span></div>
    </section>

    <div class="actions" >
        <Link class="action-card" href="/client/transfert">
            <span>
                <span class="eyebrow">Vers un autre compte</span>
                <b>Envoyer un transfert</b>
                <small>Vérifiez le destinataire avant l’envoi</small>
            </span>
            <span class="action-icon">→</span>
        </Link>
    </div>
    <!-- <section class="panel">
        <h2 class="panel-title">Opérations récentes</h2>
        <div class="empty-state"><b>Aucune opération pour le moment</b>Vos opérations apparaîtront ici.</div>
    </section> -->
</template>