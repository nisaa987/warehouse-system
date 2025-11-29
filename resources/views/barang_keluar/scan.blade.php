@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card p-4">
        <h4><i class="fas fa-qrcode"></i> Scan Barang Keluar</h4>
        <p>Arahkan kamera ke QR Code barang.</p>

        <div class="mb-3">
            <label for="cameraSelect" class="form-label">Pilih Kamera</label>
            <select id="cameraSelect" class="form-select"></select>
        </div>

        <video id="preview" class="w-100 rounded" style="max-height:400px; border:1px solid #ddd;" autoplay></video>
        <div id="result" class="alert alert-info mt-3" style="display:none;"></div>

        <form id="formBarangKeluar" action="{{ route('barang_keluar.store') }}" method="POST" class="mt-4">
            @csrf
            <input type="hidden" id="kode_barang" name="kode_barang">
            
            <div class="mb-3">
                <label for="jumlah" class="form-label">Jumlah Keluar</label>
                <input type="number" id="jumlah" name="jumlah" class="form-control" min="1" required>
            </div>
            
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Simpan Barang Keluar
            </button>
        </form>
    </div>
</div>

<script src="https://unpkg.com/qr-scanner/qr-scanner.umd.min.js"></script>
<script>
    const videoElem = document.getElementById('preview');
    const resultElem = document.getElementById('result');
    const cameraSelect = document.getElementById('cameraSelect');
    const kodeBarangInput = document.getElementById('kode_barang');
    let qrScanner;

    async function initScanner() {
        try {
            // ambil daftar kamera
            const cameras = await QrScanner.listCameras(true);
            cameraSelect.innerHTML = "";
            cameras.forEach((camera, index) => {
                const option = document.createElement("option");
                option.value = camera.id;
                option.text = camera.label || `Camera ${index + 1}`;
                cameraSelect.appendChild(option);
            });

            let defaultCamera = cameras.find(c => c.label.toLowerCase().includes("back")) || cameras[0];

            qrScanner = new QrScanner(videoElem, result => {
                resultElem.style.display = 'block';
                resultElem.className = 'alert alert-info mt-3';
                resultElem.innerHTML = `⏳ QR terdeteksi: <b>${result}</b>`;

                // set hidden input
                kodeBarangInput.value = result;
            });

            await qrScanner.start();
            if (defaultCamera) {
                await qrScanner.setCamera(defaultCamera.id);
                cameraSelect.value = defaultCamera.id;
            }
        } catch (e) {
            console.error("Error init scanner:", e);
            resultElem.style.display = 'block';
            resultElem.className = 'alert alert-danger mt-3';
            resultElem.innerHTML = "❌ Gagal mengakses kamera. Pastikan izin sudah diberikan.";
        }
    }

    cameraSelect.addEventListener("change", async () => {
        if (qrScanner) {
            await qrScanner.setCamera(cameraSelect.value);
        }
    });

    initScanner();
</script>
@endsection
