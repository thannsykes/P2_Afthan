document.addEventListener("DOMContentLoaded", () => {

    const bind = (inputId, previewId) => {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);

        if (input && preview) {
            input.addEventListener("input", () => {
                preview.textContent = input.value;
                toggleIdentitas();
            });
        }
    };

    function toggleIdentitas() {
        const nama = document.getElementById("nama").value.trim();
        const alamat = document.getElementById("alamat").value.trim();
        const identitas = document.getElementById("identitas");

        if (nama === "" && alamat === "") {
            identitas.style.display = "none";
        } else {
            identitas.style.display = "block";
        }
    }

    /* ======================
       BIND INPUT → PREVIEW
    ======================= */
    bind("nama", "pNama");
    bind("nama", "pNamaTtd");
    bind("alamat", "pAlamat");
    bind("tanggal", "pTanggal");
    bind("subjek", "pSubjek");
    bind("perusahaan", "pPerusahaan");
    bind("paragraf1", "pParagraf1");
    bind("paragraf2", "pParagraf2");
    bind("paragraf3", "pParagraf3");

    /* ======================
       CLEAR BUTTON
    ======================= */
    const btnClear = document.getElementById("btnClear");

    btnClear.addEventListener("click", () => {

        // 1. Kosongkan semua input & textarea
        document.querySelectorAll("input, textarea").forEach(el => {
            el.value = "";
        });

        // 2. Kosongkan semua preview
        document.querySelectorAll(
            "#pNama, #pNamaTtd, #pAlamat, #pTanggal, #pSubjek, #pPerusahaan, #pParagraf1, #pParagraf2, #pParagraf3"
        ).forEach(el => {
            el.textContent = "";
        });

        // 3. Sembunyikan identitas
        toggleIdentitas();
    });

    toggleIdentitas(); // initial check
});
