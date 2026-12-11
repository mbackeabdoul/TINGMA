<script setup>
import { Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    telephone: '',
    pin: '',
});

const envoyer = () => {
    console.log('1. Clic sur Se connecter, données :', {
        telephone: form.telephone,
        pin: form.pin,
    });

    form.post('/connexion', {
        onStart: () => console.log('2. Requête partie vers /connexion'),
        onSuccess: (page) => console.log('3. Réponse reçue, page affichée :', page.url, page.component),
        onError: (erreurs) => console.log('3. Erreurs de Laravel :', erreurs),
        onFinish: () => console.log('4. Terminé'),
    });
};

console.log()
</script>

<template>
    <form class="auth-form" @submit.prevent="envoyer">
        <span class="eyebrow">Votre espace Tingma</span>
        <h2>Connexion</h2>
        <p>Connectez-vous pour continuer votre simulation.</p>

        <div v-if="form.errors.telephone" class="error-box" role="alert">
            {{ form.errors.telephone }}
        </div>
        <div v-if="form.errors.pin" class="error-box" role="alert">
            {{ form.errors.pin }}
        </div>

        <div class="field">
            <label for="login-phone">Numéro de téléphone</label>
            <input id="login-phone" v-model="form.telephone" name="telephone" autocomplete="tel" inputmode="tel" placeholder="+221 77 543 90 90" required>
        </div>
        <div class="field">
            <label for="login-pin">Code PIN</label>
            <input id="login-pin" v-model="form.pin" name="pin" type="password" inputmode="numeric" maxlength="4" minlength="4" autocomplete="current-password" placeholder="••••" required>
        </div>

        <button class="button full" type="submit" :disabled="form.processing">Se connecter</button>
        <div class="auth-links">Pas encore de compte ? <Link href="/inscription">Créer un compte</Link></div>
    </form>
</template>