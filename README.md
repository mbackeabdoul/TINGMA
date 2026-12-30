# Tingma — Application de transfert d'argent

Application web de portefeuille mobile et de transfert d'argent inspirée des services de paiement mobile, développée à la **Sonatel Academy (P8)**.

## Fonctionnalités

- **Gestion des rôles** : espaces Client, Distributeur et Administrateur (`ClientController`, `DistributeurController`, `AdminController`, `GestionDistributeursController`).
- **Transferts & QR code** : génération et scan de QR code (`QrController`, `html5-qrcode`, `qrcode.vue`) pour envoyer ou recevoir de l'argent.
- **Comptes, demandes & transactions** : gestion des comptes (`Compte`), dépôts/retraits, demandes (`Demande`) et suivi complet des transactions (`Transaction`).
- **Historique filtrable** : consultation et recherche dans l'historique des opérations (`HistoriqueController`).
- **Authentification & paramètres** : routes dédiées (`routes/auth.php`, `routes/settings.php`).

## Stack technique

- **Back-end** : PHP 8.3+, Laravel 13, Inertia.js 3
- **Front-end** : Vue 3, TypeScript, Vite, Tailwind CSS, `html5-qrcode`, `qrcode.vue`
- **Base de données** : MySQL
- **Qualité & tests** : PHPUnit, Larastan (PHPStan), Laravel Pint, `vue-tsc`

## Installation locale

```bash
# 1. Cloner le dépôt
git clone https://github.com/mbackeabdoul/TINGMA.git
cd TINGMA

# 2. Installer les dépendances PHP et JS
composer install
npm install

# 3. Configurer l'environnement
cp .env.example .env
php artisan key:generate

# 4. Lancer les migrations (après configuration MySQL dans .env)
php artisan migrate

# 5. Démarrer les serveurs de développement
php artisan serve
npm run dev
```

## Qualité & vérifications

```bash
composer test          # Tests PHPUnit
npm run types:check    # Vérification TypeScript / Vue
npm run check          # Lint & formatage front-end
```

## Auteur

**Abdoul Khoudoss Mbacké** — [Portfolio](https://abdoulkhoudoss.netlify.app) · [LinkedIn](https://www.linkedin.com/in/abdou-khoudoss-mbacke-bb7746185/)
