document.addEventListener("DOMContentLoaded", function () {
    const dropZone = document.getElementById("drop-zone");
    const fileInput = document.getElementById("file");
    const previewImage = document.getElementById("preview-image");
    
    function previewFile(file) {
        const reader = new FileReader();
        reader.readAsDataURL(file);
        reader.onload = function (e) {
            const imgElement = document.createElement("img");
            imgElement.src = e.target.result;
            imgElement.style.maxWidth = "200px";
            imgElement.style.height = "200px";
            previewImage.innerHTML = ""; // Clear previous content
            previewImage.appendChild(imgElement);
        };
    }
    
    // Gestion du drag & drop
    dropZone.addEventListener("dragover", function (e) {
        e.preventDefault();
        dropZone.classList.add("dragover");
    });
    
    dropZone.addEventListener("dragleave", function () {
        dropZone.classList.remove("dragover");
    });
    
    dropZone.addEventListener("drop", function (e) {
        e.preventDefault();
        dropZone.classList.remove("dragover");
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            previewFile(files[0]);
        }
    });
    
    // Gestion de l'input file
    fileInput.addEventListener("change", function () {
        if (fileInput.files.length > 0) {
            previewFile(fileInput.files[0]);
        }
    });
});