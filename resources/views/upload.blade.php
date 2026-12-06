@extends('layouts.app')

@section('content')
<div class="page-card" style="text-align: center; max-width: 600px;">
    <h2 style="color: var(--primary-color); margin-bottom: 20px;">Upload Label Gizi (OCR)</h2>
    <p style="color: var(--text-muted); font-size: 15px; margin-bottom: 30px;">Unggah foto tabel Informasi Nilai Gizi dari kemasan produk makanan/minuman Anda.</p>

    <!-- Formulir Simulasi Upload -->
    <form action="{{ route('scan.simulate') }}" method="GET">
        <div id="upload-dropzone" style="border: 2px dashed #CBD5E1; padding: 40px 24px; border-radius: 16px; margin-bottom: 24px; background: #F8FAFC; cursor: pointer; position: relative; transition: all 0.2s;">
            <input type="file" id="label-photo-input" accept="image/*" style="position: absolute; width: 100%; height: 100%; top: 0; left: 0; opacity: 0; cursor: pointer;" required onchange="previewUploadedPhoto(this)" />
            <i id="upload-icon" class="fa-solid fa-cloud-arrow-up" style="font-size: 48px; color: #94A3B8; margin-bottom: 15px;"></i>
            <img id="upload-preview-img" src="" alt="Preview Foto Label" style="display: none; max-height: 180px; max-width: 100%; border-radius: 12px; margin: 0 auto 14px; object-fit: contain; border: 2px solid #E2E8F0;" />
            <h4 id="upload-title" style="color: var(--text-dark); font-weight: 700; margin-bottom: 5px;">Klik atau Tarik Foto Kesini</h4>
            <span id="upload-subtitle" style="color: var(--text-muted); font-size: 13px;">Format: JPG, PNG, WEBP</span>
        </div>
        
        <button type="submit" style="width: 100%; padding: 16px; background: var(--primary-color); color: white; border: none; border-radius: 12px; font-weight: 800; font-size: 16px; cursor: pointer; transition: transform 0.2s;">
            <i class="fa-solid fa-magnifying-glass-arrow-right"></i> Mulai Analisis Foto
        </button>
    </form>
</div>

<script>
    function previewUploadedPhoto(input) {
        if (!input.files || !input.files[0]) {
            return;
        }
        const file = input.files[0];
        const dropzone = document.getElementById('upload-dropzone');
        const icon = document.getElementById('upload-icon');
        const previewImg = document.getElementById('upload-preview-img');
        const title = document.getElementById('upload-title');
        const subtitle = document.getElementById('upload-subtitle');

        dropzone.style.borderColor = '#10B981';
        dropzone.style.background = '#ECFDF5';
        title.textContent = 'Foto Siap Dianalisis: ' + file.name;
        subtitle.textContent = 'Klik tombol "Mulai Analisis Foto" di bawah untuk melihat hasil.';

        const reader = new FileReader();
        reader.onload = function (e) {
            icon.style.display = 'none';
            previewImg.src = e.target.result;
            previewImg.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
</script>
@endsection
