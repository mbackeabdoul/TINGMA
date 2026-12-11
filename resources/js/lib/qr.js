export async function resoudreQr(contenu) {
    const marque = 'XSRF-TOKEN=';
    const cookie = document.cookie.split('; ').find((c) => c.startsWith(marque));
    const jeton = cookie ? decodeURIComponent(cookie.substring(marque.length)) : '';

    const reponse = await fetch('/qr/resoudre', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-XSRF-TOKEN': jeton,
        },
        body: JSON.stringify({ contenu }),
    });

    
    const donnees = await reponse.json().catch(() => ({}));

    if (!reponse.ok) {
        throw new Error(donnees.message ?? 'QR code invalide.');
    }

    return donnees;
}