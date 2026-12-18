// Etkinlik sayfasındaki paylaşım kutusu (components/share-event.blade.php).
document.querySelectorAll('[data-share]').forEach((box) => {
    const link = box.querySelector('[data-share-link]');
    const copied = box.querySelector('[data-share-copied]');
    const nativeShare = box.querySelector('[data-share-native]');

    box.querySelector('[data-share-copy]').addEventListener('click', async () => {
        // Tarayıcı kopyalamaya izin vermezse bağlantı seçili kalır, kullanıcı elle kopyalar.
        link.select();
        await navigator.clipboard.writeText(link.value);
        copied.textContent = copied.dataset.message;
    });

    // Telefonlarda WhatsApp gibi uygulamaları listeleyen paylaşım menüsünü açar.
    if (navigator.share) {
        nativeShare.hidden = false;
        nativeShare.addEventListener('click', () => {
            // Kullanıcının menüyü kapatması hata sayılmaz.
            navigator.share({ title: document.title, url: link.value }).catch(() => {});
        });
    }
});
