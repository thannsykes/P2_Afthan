<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Lamaran Kerja</title>
    @vite('resources/js/app.js')

    <style>
        body {
            font-family: "Times New Roman", serif;
            background: #f1f5f9;
            padding: 30px;
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
        }

        .container {
            display: grid;
            grid-template-columns: 380px 1fr;
            gap: 30px;
            max-width: 1300px;
            margin: auto;
        }

        /* FORM */
        .form-box {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,.1);
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 12px;
        }

        input, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            font-family: inherit;
        }

        textarea {
            min-height: 80px;
        }

        /* PREVIEW */
        .preview-wrapper {
            display: flex;
            justify-content: center;
        }

        .preview {
            background: white;
            width: 210mm;
            min-height: 297mm;
            padding: 25mm;
            box-shadow: 0 8px 20px rgba(0,0,0,.2);
            font-size: 12pt;
            line-height: 1.8;
        }

        .right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        
.button-group {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}

.preview-paragraf,
.preview-text {
    word-wrap: break-word;
    overflow-wrap: break-word;
    white-space: pre-wrap;
}


    </style>
</head>
<body>

<h1>Web Surat Lamaran Kerja</h1>

<div class="container">

    <!-- FORM KIRI -->
    <div class="form-box">
        <label>Nama Lengkap</label>
        <input type="text" id="nama">

        <label>Kota & Tanggal</label>
        <input type="text" id="tanggal" placeholder="Bandung, 30 Januari 2026">

        <label>Subjek Surat</label>
        <input type="text" id="subjek" placeholder="Lamaran Pekerjaan">

        <label>Nama Perusahaan Tujuan</label>
        <input type="text" id="perusahaan" class="form-control" placeholder="Contoh: PT Maju Jaya Sejahtera">


        <label>Paragraf 1 (Pembukaan)</label>
        <textarea id="paragraf1"></textarea>

        <label>Paragraf 2 (Isi)</label>
        <textarea id="paragraf2"></textarea>

        <label>Paragraf 3 (Penutup)</label>
        <textarea id="paragraf3"></textarea>

        <div class="button-group">
        <button type="button" id="btnSave" class="btn btn-primary"> Simpan</button>
        <button type="button" id="btnPrint" class="btn btn-secondary"> Cetak</button>
        <button type="button" id="btnClear" class="btn btn-danger"> Clear</button>
        <script>
document.getElementById("btnClear").addEventListener("click", function () {
    document.querySelectorAll("input, textarea").forEach(el => el.value = "");
    alert("CLEAR JALAN");
});
</script>

        </div>

    </div>

    <!-- PREVIEW KANAN -->
    <div class="preview-wrapper">
        <div class="preview">

            <div class="right" id="pTanggal"></div>
            <br>

            <div class="bold">Perihal : <span id="pSubjek"></span></div>
            <br>

            <p>Kepada Yth.</p>
            <p><strong id="pPerusahaan">HRD</strong></p>
            <p>di Tempat</p>


            


            <p>Dengan hormat,</p>

            <p id="pParagraf1" class="preview-paragraf"></p>
<p id="pParagraf2" class="preview-paragraf"></p>
<p id="pParagraf3" class="preview-paragraf"></p>

            <br>
            Hormat saya,<br><br><br>

            <span class="bold" id="pNamaTtd"></span>

        </div>
    </div>

</div>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const btnClear = document.getElementById("btnClear");

    btnClear.addEventListener("click", function () {

        // 1. kosongkan FORM kiri
        document.querySelectorAll("input, textarea").forEach(function (el) {
            el.value = "";
        });

        // 2. kosongkan PREVIEW kanan
        const previewIds = [
            "pNama",
            "pNamaTtd",
            "pAlamat",
            "pTanggal",
            "pSubjek",
            "pPerusahaan",
            "pParagraf1",
            "pParagraf2",
            "pParagraf3"
        ];

        previewIds.forEach(function (id) {
            const el = document.getElementById(id);
            if (el) el.textContent = "";
        });

        // 3. sembunyikan identitas (kalau ada)
        const identitas = document.getElementById("identitas");
        if (identitas) identitas.style.display = "none";
    });
});
</script>

</body>
</html>
