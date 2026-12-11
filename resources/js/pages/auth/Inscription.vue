<script setup>
import { Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    nom_complet: '',
    telephone: '',
    pin: '',
    pin_confirmation: '',
});

const envoyer = () => {
    form.post('/inscription');
};
</script>

<template>
    <form class="auth-form" @submit.prevent="envoyer">
        <span class="eyebrow">Un compte pour apprendre</span>
        <h2>Inscription</h2>
        <p>Créez votre espace de simulation.</p>

        <div v-if="form.errors.nom_complet" class="error-box" role="alert">{{ form.errors.nom_complet }}</div>
        <div v-if="form.errors.telephone" class="error-box" role="alert">{{ form.errors.telephone }}</div>
        <div v-if="form.errors.pin" class="error-box" role="alert">{{ form.errors.pin }}</div>

        <div class="field">
            <label for="register-name">Nom complet</label>
            <input id="register-name" v-model="form.nom_complet" name="nom_complet" autocomplete="name" required>
        </div>
        <div class="field">
            <label for="register-phone">Téléphone</label>
            <input id="register-phone" v-model="form.telephone" name="telephone" autocomplete="tel" inputmode="tel" placeholder="+221 78 543 90 90" required>
            <!-- <small class="hint">+221 suivi de neuf chiffres commenç
                ant par 7.</small> -->
        </div>
        <div class="field">
            <label for="register-pin">Choisissez un PIN à 4 chiffres</label>
            <input id="register-pin" v-model="form.pin" name="pin" type="password" inputmode="numeric" maxlength="20" minlength="6" required>
        </div>
        <div class="field">
            <label for="register-confirm">Confirmez le PIN</label>
            <input id="register-confirm" v-model="form.pin_confirmation" name="pin_confirmation" type="password" inputmode="numeric" maxlength="4" minlength="4" required>
        </div>

        <button class="button full" type="submit" :disabled="form.processing">Créer mon compte</button>
        <div class="auth-links">Déjà inscrit ? <Link href="/connexion">Se connecter</Link></div>
    </form>
</template>