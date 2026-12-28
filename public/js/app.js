// Cegah data tersimpan dua kali karena tombol diklik ganda.
document.addEventListener('submit', (event) => {
    if (event.target.method === 'post' && event.submitter) {
        event.submitter.disabled = true;
    }
});

// Saat pengguna menekan "Kembali", muat ulang agar tombol aktif lagi.
window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        location.reload();
    }
});
