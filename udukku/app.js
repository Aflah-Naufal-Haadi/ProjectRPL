document.addEventListener("DOMContentLoaded", function () {
    // 1. Auto-hide alert sukses setelah 3 detik
    const alerts = document.querySelectorAll(".alert-success");
    alerts.forEach((alert) => {
        setTimeout(() => {
            alert.style.transition = "opacity 0.5s ease, transform 0.5s ease";
            alert.style.opacity = "0";
            alert.style.transform = "translateY(-8px)";
            setTimeout(() => alert.remove(), 500);
        }, 3000);
    });

    // 2. Kalkulator Total Otomatis di halaman Penjualan
    const inputJumlah = document.querySelector('input[name="jumlah"]');
    const inputHarga = document.querySelector('input[name="harga_satuan"]');
    const totalPreview = document.getElementById("total-preview");

    if (inputJumlah && inputHarga && totalPreview) {
        const hitungTotal = () => {
            const jml = parseFloat(inputJumlah.value) || 0;
            const hrg = parseFloat(inputHarga.value) || 0;
            const total = jml * hrg;
            totalPreview.textContent = "Rp " + total.toLocaleString("id-ID");
        };

        inputJumlah.addEventListener("input", hitungTotal);
        inputHarga.addEventListener("input", hitungTotal);
        hitungTotal(); // Jalankan saat halaman pertama kali dibuka
    }

    // 3. Cegah dobel-submit & beri feedback tombol saat menyimpan
    const forms = document.querySelectorAll("form");
    forms.forEach((form) => {
        form.addEventListener("submit", function () {
            const btn = form.querySelector('button[type="submit"]');
            if (btn && !btn.disabled) {
                btn.style.opacity = "0.75";
                btn.textContent = "Memproses...";
                setTimeout(() => {
                    btn.disabled = true;
                }, 10);
            }
        });
    });

    // 4. Filter pencarian cepat (jika ada input #search-item di Stok / Checklist)
    const searchInput = document.getElementById("search-item");
    if (searchInput) {
        searchInput.addEventListener("input", function () {
            const keyword = this.value.toLowerCase();
            const items = document.querySelectorAll(".stok-item, .check-item, .riwayat-item");
            items.forEach((item) => {
                const text = item.textContent.toLowerCase();
                item.style.display = text.includes(keyword) ? "flex" : "none";
            });
        });
    }
});