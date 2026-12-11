<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import QrcodeVue from 'qrcode.vue';

const props = defineProps({
    jeton: { type: String, required: true },
    secondes: { type: Number, default: 60},
});

const user = computed(() => usePage().props.auth?.user);

const contenu = computed(() => 'tingma:' + props.jeton);

const restant = ref(props.secondes);
let minuteur = null;
let enCours = false;

function renouveler() {
    if (enCours) return;
    enCours = true;
    router.reload({
        only: ['jeton', 'secondes'],
        onFinish: () => { enCours = false; },
    });
}

onMounted(() => {
    minuteur = setInterval(() => {
        restant.value = Math.max(0, restant.value - 1);
        if (restant.value === 0) renouveler();
    }, 1000);
});

onBeforeUnmount(() => clearInterval(minuteur));

watch(() => props.jeton, () => {
    restant.value = props.secondes;
});
</script>

<template>
    <div class="page-heading">
        <div>
            <h1>Mon QR code</h1>
            <p>Faites-le scanner pour recevoir de l’argent.</p>
        </div>
    </div>

    <section class="panel form-panel">
        <div class="qr-box">
            <div class="qr-cadre">
                <QrcodeVue :value="contenu" :size="240" level="M" />
            </div>
            <b>{{ user?.nom_complet }}</b>
            <!-- <span class="hint">Nouveau code dans {{ restant }} s</span> -->
            <!-- <small class="hint">
                Ce code change toutes les minutes. Il permet seulement de recevoir de l’argent, jamais d’en retirer.
            </small> -->
        </div>
    </section>
</template>