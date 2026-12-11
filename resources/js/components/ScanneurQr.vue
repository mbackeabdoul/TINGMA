<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { Html5Qrcode } from 'html5-qrcode';

const emit = defineEmits(['scanne', 'ferme']);

const erreur = ref('');
let scanner = null;
let termine = false;

async function arreter() {
    try {
        if (scanner?.isScanning) await scanner.stop();
        scanner?.clear();
    } catch (e) {
    }
}

async function recu(texte) {
    if (termine) return;
    termine = true;
    await arreter();
    emit('scanne', texte);
}

onMounted(async () => {
    scanner = new Html5Qrcode('zone-scan');
    try {
        await scanner.start(
            { facingMode: 'environment' },
            { fps: 10, qrbox: { width: 220, height: 220 } },
            recu,
            () => {},
        );
    } catch (e) {
        erreur.value = 'Caméra indisponiblee. Autorisez le caméra, ou importez une image du QR code.';
    }
});

onBeforeUnmount(arreter);

async function depuisImage(evenement) {
    const fichier = evenement.target.files?.[0];
    if (!fichier) return;
    try {
        const texte = await scanner.scanFile(fichier, false);
        await recu(texte);
    } catch (e) {
        erreur.value = 'Aucun QR code lisible dans cette image.';
    }
}
</script>

<template>
    <div>
        <div id="zone-scan" style="width:100%;min-height:260px"></div>

        <div v-if="erreur" class="error-box" role="alert">{{ erreur }}</div>

        <div class="field" style="margin-top:12px">
            <label for="image-qr">Ou importez une image du QR code</label>
            <input id="image-qr" type="file" accept="image/*" @change="depuisImage">
        </div>

        <button class="button outline full" type="button" @click="emit('ferme')">Annuler</button>
    </div>
</template>