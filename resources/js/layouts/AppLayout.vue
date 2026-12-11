<script setup>
import { computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';

const page = usePage();
const user = computed(() => page.props.auth?.user);

const menus = {
    client: [
        { href: '/client/accueil', label: 'Accueil', mark: 'W' },
        { href: '/client/transfert', label: 'Transférer', mark: '→' },
        { href: '/client/historique', label: 'Historique', mark: 'H' },
        { href: '/mon-qr', label: 'Mon QR', mark: 'Q' },
        { href: '/aide', label: 'Aide', mark: '?' },
    ],
      distributeur: [
        { href: '/distributeur/accueil', label: 'Accueil', mark: 'W' },
        { href: '/distributeur/depot', label: 'Nouveau dépôt', mark: '+' },
        { href: '/distributeurs', label: 'Mes distributeurs', mark: 'D' },
        { href: '/demandes', label: 'Demandes', mark: '?' },
        { href: '/distributeur/historique', label: 'Historique', mark: 'H' },
    ],
        admin: [
        { href: '/admin/accueil', label: 'Accueil', mark: 'W' },
        { href: '/distributeurs', label: 'Distributeurs', mark: 'D' },
        { href: '/demandes', label: 'Demandes', mark: '?' },
        { href: '/admin/historique', label: 'Historique', mark: 'H' },
    ],
        
};


const liens = computed(() => menus[user.value?.role] ?? []);
const libelleRole = computed(() => roles[user.value?.role] ?? '');

const roles = { admin: 'Administrateur', distributeur: 'Distributeur', client: 'Client' };
const estActif = (href) => page.url.startsWith(href);
const quitter = () => router.post('/deconnexion');
</script>

<template>
    <div class="app-shell">
        <header class="topbar">
            <Link :href="liens[0]?.href ?? '/'">
                <span class="brand"><span class="mark" aria-hidden="true">T</span>TINGMA</span>
            </Link>
            <div class="top-right">
                <span class="user-mini">{{ user?.nom_complet }} · {{ libelleRole }}</span>
                <button class="logout" type="button" @click="quitter">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg>
                    <span class="desktop-only">Deconnexion</span>
                </button>
            </div>
        </header>

        <!-- <div class="notice" role="note">DÉMO ÉDUCATIVE · FCFA simulés uniquement · Aucun argent réel ni service de paiement n’est utilisé.</div> -->

        <div class="layout">
            <aside class="sidebar desktop-only">
                <div class="welcome"><small>Bonjour,</small><strong>{{ user?.nom_complet }}</strong></div>
                <nav class="nav-list" aria-label="Navigation principale">
                    <Link v-for="lien in liens" :key="lien.href" :href="lien.href" class="nav-link" :class="{ active: estActif(lien.href) }">
                        <span class="nav-mark">{{ lien.mark }}</span>{{ lien.label }}
                    </Link>
                </nav>
            </aside>

            <main class="main">
                <slot />
            </main>
        </div>

        <nav class="mobile-nav" aria-label="Navigation mobile">
            <Link v-for="lien in liens" :key="lien.href" :href="lien.href" class="nav-link" :class="{ active: estActif(lien.href) }">
                <span class="nav-mark">{{ lien.mark }}</span>{{ lien.label }}
            </Link>
        </nav>
    </div>
</template>