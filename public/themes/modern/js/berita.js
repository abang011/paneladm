// public/themes/modern/js/berita.js

// Inisialisasi Tooltip Bootstrap
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
})

$(document).ready(function() {

    // Ambil base_url dari tag <base> atau definisikan
    var base_url = $('base').attr('href'); 
    
    // =========================================================================
    // 1. Inisialisasi Flatpickr (Date Picker)
    // Digunakan pada input tgl_berita di berita-form.php
    // =========================================================================
    flatpickr(".flatpickr-date", {
        enableTime: false,
        dateFormat: "Y-m-d",
        // Anda bisa tambahkan locale jika dibutuhkan, misalnya: locale: "id"
    });


    // =========================================================================
    // 2. Inisialisasi TinyMCE (Rich Text Editor)
    // Digunakan pada textarea konten di berita-form.php
    // =========================================================================
    tinymce.init({
        selector: '.tinymce',
        plugins: 'image paste advlist lists link wordcount codesample fullscreen',
        toolbar: 'styleselect | bold italic underline strikethrough | forecolor | numlist bullist | image codesample | fullscreen',
        branding: false,
        image_title: true,
        image_description: true,
        statusbar: false,
        image_caption: true,
        
        // URL Fallback (akan ditimpa oleh handler di bawah)
        automatic_uploads: true,
        images_upload_url: base_url + 'artikel/upload-image',
        
        // FORCE HANDLER: Logika kustom untuk unggah gambar (termasuk Drag & Drop)
        images_upload_handler: function (blobInfo, success, failure) {
            var xhr, formData;

            xhr = new XMLHttpRequest();
            xhr.withCredentials = false;
            // Panggil Controller Berita::uploadImage melalui route yang sudah kita sepakati (artikel/upload-image)
            xhr.open('POST', base_url + 'artikel/upload-image'); 

            xhr.onload = function() {
                var json;

                if (xhr.status != 200) {
                    failure('HTTP Error: ' + xhr.status + ' - Gagal mengunggah file.');
                    return;
                }

                try {
                    json = JSON.parse(xhr.responseText);
                } catch (e) {
                    failure('Invalid JSON response: ' + xhr.responseText);
                    return;
                }

                // Pastikan Controller mengembalikan properti 'location'
                if (!json || typeof json.location != 'string') {
                    failure('Upload failed. Server did not return a valid location URL.');
                    return;
                }

                // Sukses, berikan URL gambar ke TinyMCE
                success(json.location);
            };
            
            xhr.onerror = function() {
                 failure('Connection error. Could not reach the server.');
            };

            formData = new FormData();
            // Field harus 'file' sesuai dengan Controller Berita::uploadImage
            formData.append('file', blobInfo.blob(), blobInfo.filename()); 

            xhr.send(formData);
        },
        
        // Konfigurasi file picker kustom (untuk tombol "Image" di toolbar)
        file_picker_types: 'image',
        file_picker_callback: (cb, value, meta) => {
            const input = document.createElement('input');
            input.setAttribute('type', 'file');
            input.setAttribute('accept', 'image/*');
        
            input.addEventListener('change', (e) => {
                const file = e.target.files[0];
                const reader = new FileReader();
                reader.addEventListener('load', () => {
                    const id = 'blobid' + (new Date()).getTime();
                    const blobCache = tinymce.activeEditor.editorUpload.blobCache;
                    const base64 = reader.result.split(',')[1];
                    const blobInfo = blobCache.create(id, file, base64);
                    blobCache.add(blobInfo);
                    cb(blobInfo.blobUri(), { title: file.name });
                });
                reader.readAsDataURL(file);
            });
            input.click();
        },
        
        codesample_content_css: base_url + "public/vendors/prism/themes/prism-dark.css",

        // Logika dark mode untuk TinyMCE (sesuai referensi artikel.js)
    }).then(function(editors) {
        if ($('html').attr('data-bs-theme') == 'dark') {
            var iframe = editors[0].iframeElement; 
            if (iframe) {
                var $iframe_content = $(iframe).contents();
                // Mengatur warna latar belakang dan teks di editor agar sesuai mode gelap
                $iframe_content.find("head").append('<style id="theme-style">body{color: #adb5bd; background-color: #212529;}::-webkit-scrollbar { width: 15px; height: 3px;}::-webkit-scrollbar-button {  background-color: #141925;height: 0; }::-webkit-scrollbar-track {  background-color: #646464;}::-webkit-scrollbar-track-piece { background-color: #202632;}::-webkit-scrollbar-thumb { height: 35px; background-color: #181c26;border-radius: 0;}::-webkit-scrollbar-corner { background-color: #646464;}}::-webkit-resizer { background-color: #666;}</style>');   
            }
        }
    });

});
