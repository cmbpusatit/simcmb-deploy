// File: atur_tanggal_default.js

document.addEventListener("DOMContentLoaded", function () {
    // Ambil elemen input tanggal awal dan akhir
    const tanggalAwal = document.querySelector('input[aria-label="Tanggal awal"]');
    const tanggalAkhir = document.querySelector('input[aria-label="Tanggal akhir"]');

    if (tanggalAwal && tanggalAkhir) {
        const sekarang = new Date();

        // Buat tanggal awal: tanggal 1 bulan ini
        const awalBulan = new Date(sekarang.getFullYear(), sekarang.getMonth(), 1);

        // Format tanggal ke yyyy-mm-dd
        const formatTanggal = (tanggal) => {
            const tahun = tanggal.getFullYear();
            const bulan = String(tanggal.getMonth() + 1).padStart(2, '0');
            const hari = String(tanggal.getDate()).padStart(2, '0');
            return `${tahun}-${bulan}-${hari}`;
        };

        // Set nilai input
        tanggalAwal.value = formatTanggal(awalBulan);
        tanggalAkhir.value = formatTanggal(sekarang);
    } else {
        console.warn("Input tanggal tidak ditemukan.");
    }
});
