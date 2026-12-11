export function formatFcfa(montant) {
    return new Intl.NumberFormat('fr-FR').format(montant) + ' FCFA';
}