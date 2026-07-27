document.addEventListener("DOMContentLoaded", function () {
    const awal = document.querySelector('input[aria-label="Tanggal awal"]');
    const akhir = document.querySelector('input[aria-label="Tanggal akhir"]');
    const today = new Date();
    const awalBulan = new Date(today.getFullYear(), today.getMonth(), 1);

    function toISO(date) {
        return date.toISOString().split("T")[0];
    }

    awal.value = toISO(awalBulan);
    akhir.value = toISO(today);
});
