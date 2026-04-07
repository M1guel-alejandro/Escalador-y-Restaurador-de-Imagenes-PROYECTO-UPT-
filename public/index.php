<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Image Upscaler | Pro</title>
    <link rel="stylesheet" href="assets/css/style.css">
    
</head>
<body>

<div class="container">
    <h1>Escalador de Imágenes IA</h1>
    <p class="subtitle">Aumenta la resolución de tus fotos usando Real-ESRGAN v4</p>

    <div class="upload-zone" id="dropZone">
        <p>Arrastra tu imagen aquí o haz clic para seleccionar</p>
        <input type="file" id="fileInput" accept="image/*" hidden>
    </div>

    <div class="preview-container" id="previewContainer">
        <h3>Vista previa original:</h3>
        <img id="imagePreview" src="" alt="Preview">
        <br>
        <button class="btn-upscale" id="upscaleBtn">Escalar Imagen (4x)</button>
    </div>

    <div class="loading" id="loader">
        <p>Procesando imagen con IA... Esto puede tardar unos segundos.</p>
        <progress value="0" max="100" id="progressBar" style="width: 100%;"></progress>
    </div>

    <div id="resultContainer" style="margin-top: 30px;"></div>
</div>

<script>
    // 1. REFERENCIAS A ELEMENTOS DEL DOM
const fileInput = document.getElementById('fileInput');
const dropZone = document.getElementById('dropZone');
const previewContainer = document.getElementById('previewContainer');
const imagePreview = document.getElementById('imagePreview');
const upscaleBtn = document.getElementById('upscaleBtn');
const loader = document.getElementById('loader');
const resultContainer = document.getElementById('resultContainer');
const progressBar = document.getElementById('progressBar');

// --- 2. LÓGICA DE DRAG & DROP ---

// Prevenir que el navegador abra la imagen al soltarla
['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
    dropZone.addEventListener(eventName, e => {
        e.preventDefault();
        e.stopPropagation();
    }, false);
});

// Efectos visuales de "Scanner Activado" al arrastrar
['dragenter', 'dragover'].forEach(eventName => {
    dropZone.addEventListener(eventName, () => {
        dropZone.style.borderColor = "var(--primary-red)";
        dropZone.style.background = "rgba(255, 7, 58, 0.1)";
        dropZone.style.boxShadow = "var(--glow-red)";
    }, false);
});

['dragleave', 'drop'].forEach(eventName => {
    dropZone.addEventListener(eventName, () => {
        dropZone.style.borderColor = "var(--border-color)";
        dropZone.style.background = "rgba(255, 255, 255, 0.02)";
        dropZone.style.boxShadow = "none";
    }, false);
});

// Manejar la caída del archivo
dropZone.addEventListener('drop', (e) => {
    const dt = e.dataTransfer;
    const files = dt.files;
    if (files.length > 0) {
        fileInput.files = files; // Sincroniza el input invisible
        handleFile(files[0]);
    }
});

// --- 3. MANEJO DE ARCHIVOS Y VISTA PREVIA ---

// Abrir selector de archivos al hacer clic en la zona
dropZone.onclick = () => fileInput.click();

fileInput.onchange = (e) => {
    if (e.target.files.length > 0) {
        handleFile(e.target.files[0]);
    }
};

function handleFile(file) {
    // Validar que sea imagen
    if (!file.type.startsWith('image/')) {
        alert("SISTEMA: El archivo no es una imagen válida.");
        return;
    }

    const reader = new FileReader();
    reader.onload = (event) => {
        imagePreview.src = event.target.result;
        previewContainer.style.display = 'block';
        resultContainer.innerHTML = ''; // Limpiar resultados anteriores
        previewContainer.scrollIntoView({ behavior: 'smooth' });
    };
    reader.readAsDataURL(file);
}

// --- 4. ENVÍO AL SERVIDOR (UPSCALING) ---

upscaleBtn.onclick = async () => {
    const file = fileInput.files[0];
    if (!file) return;

    const formData = new FormData();
    formData.append('image', file);

    // Estado de la UI: Bloquear botones y mostrar carga
    upscaleBtn.disabled = true;
    loader.style.display = 'block';
    resultContainer.innerHTML = '<p style="color:var(--tech-gray)">Iniciando protocolos de escalado...</p>';

    try {
        // Simulación de progreso (opcional para estética)
        progressBar.value = 30;

        const response = await fetch('upload.php', {
            method: 'POST',
            body: formData
        });

        // Verificamos si la respuesta es OK antes de intentar leer el JSON
        if (!response.ok) throw new Error('Error en la respuesta del servidor');

        const data = await response.json();
        progressBar.value = 100;

        if (data.success) {
            resultContainer.innerHTML = `
                <h3 style="color:var(--primary-red); margin-bottom:15px;">ESCALADO COMPLETADO</h3>
                <img src="${data.url}" style="max-width: 100%; border: 2px solid var(--primary-red); box-shadow: var(--glow-red);">
                <br>
                <a href="${data.url}" download class="btn-upscale" style="display:inline-block; text-decoration:none;">DESCARGAR ARCHIVO FINAL</a>
            `;
        } else {
            resultContainer.innerHTML = `<p style="color:var(--primary-red)">ERROR: ${data.message}</p>`;
        }
    } catch (error) {
        console.error('Error:', error);
        alert('SISTEMA: Error crítico en la comunicación con el servidor.');
    } finally {
        loader.style.display = 'none';
        upscaleBtn.disabled = false;
    }
};
</script>
<footer>
    Made with ♥
</footer>
</body>
</html>