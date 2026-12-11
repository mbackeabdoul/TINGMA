<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { formatFcfa } from '@/lib/format';
import { resoudreQr } from '@/lib/qr';
import ScanneurQr from '@/components/ScanneurQr.vue';

const props = defineProps({
    solde: { type: Number, default: 0 },
});

const form = useForm({ telephone: '', montant: '', qr_token: '' });
const erreur = ref('');
const reussi = ref(false);
const scan = ref(false);
const client = ref(null);

async function apresScan(texte) {
    scan.value = false;
    try {
        const donnees = await resoudreQr(texte);

        if (donnees.role !== 'client') {
            erreur.value = 'Opération non autorisée.';
            return;
        }
        client.value = donnees;
        erreur.value = '';
    } catch (e) {
        erreur.value = e.message;
    }
}

function envoyer() {
    reussi.value = false;
    const telephone = form.telephone.replace(/\s/g, '');
    const montant = Number(form.montant);

    if (!client.value && !/^\+2217\d{8}$/.test(telephone)) {
        erreur.value = 'Numéro de téléphone invalide.';
        return;
    }
    if (!Number.isInteger(montant) || montant <= 0) {
        erreur.value = 'Entrez un montant valide.';
        return;
    }
    if (montant > props.solde) {
        erreur.value = 'Solde insuffisant.';
        return;
    }
    erreur.value = '';

    form.transform(() => ({
        telephone: client.value ? '' : telephone,
        qr_token: client.value ? client.value.ticket : '',
        montant,
    })).post('/distributeur/depot', {
        onSuccess: () => {
            reussi.value = true;
            form.reset();
            client.value = null;
        },
    });
}
</script>

<template>
    <div class="page-heading">
        <div>
            <span class="eyebrow">Distributeur</span>
            <h1>Nouveau dépôt</h1>
            <p>Créditez le compte d’un client</p>
        </div>
    </div>

    <section class="panel form-panel">
        <ScanneurQr v-if="scan" @scanne="apresScan" @ferme="scan = false" />

        <form v-else @submit.prevent="envoyer">
            <div v-if="client" class="success-box" role="status">
                Client : {{ client.nom }}
                <button class="button outline" type="button" style="margin-left:12px" @click="client = null">Changer</button>
            </div>

            <div v-else>
                <div class="field">
                    <label for="telephone">Numéro du client</label>
                    <input id="telephone" v-model="form.telephone" inputmode="tel" placeholder="+221 78  543 90 90" required>
                    <!-- <small class="hint">+221 suivi de neuf chiffres commençant par 7.</small> -->
                </div>
                <button class="button outline full" type="button" @click="scan = true">Scanner son QR code</button>
            </div>

            <div class="field" style="margin-top:16px">
                <label for="montant">Montant en FCFA</label>
                <input id="montant" v-model="form.montant" type="number" inputmode="numeric" min="1" step="1" placeholder="Ex. 5 000" required>
                <small class="hint">Solde disponible : {{ formatFcfa(solde) }}</small>
            </div>

            <div v-if="erreur" class="error-box" role="alert">{{ erreur }}</div>
            <div v-if="form.errors.telephone || form.errors.montant" class="error-box" role="alert">
                {{ form.errors.telephone ?? form.errors.montant }}
            </div>
            <div v-if="reussi" class="success-box" role="status">Dépôt effectué.</div>

            <button class="button full" type="submit" :disabled="form.processing" style="margin-top:16px">
                Déposer
            </button>
        </form>
    </section>
</template>