export function createWhatsAppUrl(number, message) {
    const normalizedNumber = String(number ?? '').replace(/\D/g, '');

    if (!normalizedNumber) {
        return null;
    }

    return `https://wa.me/${normalizedNumber}?text=${encodeURIComponent(String(message ?? ''))}`;
}

export function initializeWhatsAppLinks(root = document) {
    root.querySelectorAll('[data-whatsapp-number][data-whatsapp-message]').forEach((link) => {
        const url = createWhatsAppUrl(link.dataset.whatsappNumber, link.dataset.whatsappMessage);

        if (url) {
            link.href = url;
        }
    });
}
