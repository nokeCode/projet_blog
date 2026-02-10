<?php
require_once '../backend/connexionBD.php';

// Récupérer l'id de la recette depuis l'URL
$id_recette = isset($_GET['id']) ? $_GET['id'] : null;

// Récupérer la recette spécifique à l'id
$sql_recette = "SELECT * FROM recettes WHERE id_re = ?";
$stmt_recette = $pdo->prepare($sql_recette);
$stmt_recette->execute([$id_recette]);
$recette = $stmt_recette->fetch(PDO::FETCH_ASSOC);

// Vérifier si la recette existe
if (!$recette) {
    die("Recette non trouvée.");
}

// Récupérer les catégories
$sql_categories = "SELECT id_categ, nom_categ FROM categories";
$stmt_categories = $pdo->query($sql_categories);
$categories = $stmt_categories->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/output.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>Modifier la recette - <?= htmlspecialchars($recette['title']) ?></title>
</head>

<body class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Modifier la recette</h1>
                    <p class="text-gray-600 mt-2">Apportez les modifications nécessaires à votre recette</p>
                </div>
                <a href="../backend/article.php?id=<?= $recette['id_re']; ?>" 
                   class="flex items-center gap-2 px-4 py-2 text-gray-700 hover:text-gray-900 transition-colors">
                    <i class="fas fa-arrow-left"></i>
                    Retour
                </a>
            </div>
            
            <!-- Card de la recette actuelle -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-8 border border-gray-200">
                <div class="flex items-start gap-6">
                    <div class="w-32 h-32 flex-shrink-0 rounded-lg overflow-hidden">
                        <img src="<?= htmlspecialchars($recette['images']); ?>" 
                             alt="<?= htmlspecialchars($recette['title']); ?>" 
                             class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900"><?= htmlspecialchars($recette['title']) ?></h3>
                        <p class="text-gray-600 mt-2 line-clamp-3"><?= htmlspecialchars($recette['content']) ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulaire de modification -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <form action="../backend/bk_modif_recette.php" method="POST" enctype="multipart/form-data" class="p-8">
                <!-- Champ hidden pour l'id -->
                <input type="hidden" name="id_recette" value="<?= $recette['id_re'] ?>">
                
                <!-- Section Titre -->
                <div class="mb-8">
                    <label for="title_recette" class="block text-sm font-medium text-gray-900 mb-2">
                        Titre de la recette *
                    </label>
                    <input type="text" 
                           id="title_recette" 
                           name="title_recette" 
                           value="<?= htmlspecialchars($recette['title']); ?>" 
                           required
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none">
                </div>

                <!-- Section Contenu -->
                <div class="mb-8">
                    <label for="contenu" class="block text-sm font-medium text-gray-900 mb-2">
                        Description de la recette *
                    </label>
                    <textarea id="contenu" 
                              name="contenu" 
                              rows="6" 
                              required
                              placeholder="Décrivez votre recette en détail..."
                              class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none resize-none"><?= htmlspecialchars($recette['content']); ?></textarea>
                </div>

                <!-- Section Image -->
                <div class="mb-8">
                    <label class="block text-sm font-medium text-gray-900 mb-4">
                        Image de la recette
                    </label>
                    
                    <div id="drop-zone" 
                         class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-blue-400 transition-colors cursor-pointer bg-gray-50 hover:bg-gray-100">
                        <!-- Preview de l'image actuelle -->
                        <div id="current-image" class="mb-6">
                            <p class="text-sm text-gray-600 mb-3">Image actuelle :</p>
                            <img src="<?= htmlspecialchars($recette['images']); ?>" 
                                 alt="<?= htmlspecialchars($recette['title']); ?>" 
                                 class="mx-auto max-h-48 rounded-lg shadow-md">
                        </div>
                        
                        <!-- Nouvelle image -->
                        <div id="new-image-preview" class="hidden mb-4">
                            <p class="text-sm text-gray-600 mb-3">Nouvelle image :</p>
                            <img id="preview" class="mx-auto max-h-48 rounded-lg shadow-md">
                        </div>
                        
                        <!-- Zone de téléchargement -->
                        <div class="space-y-4">
                            <div class="flex items-center justify-center gap-2">
                                <i class="fas fa-cloud-upload-alt text-3xl text-blue-500"></i>
                                <div class="text-left">
                                    <p class="font-medium text-gray-900">Cliquez pour changer l'image</p>
                                    <p class="text-sm text-gray-500">ou glissez-déposez</p>
                                </div>
                            </div>
                            
                            <input type="file" 
                                   id="file" 
                                   name="new_image" 
                                   accept=".jpg,.jpeg,.png,.heic,.tiff,.webp" 
                                   class="hidden">
                            
                            <div class="space-y-2">
                                <button type="button" 
                                        onclick="document.getElementById('file').click()"
                                        class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                    <i class="fas fa-image"></i>
                                    <span>Choisir une nouvelle image</span>
                                </button>
                                
                                <p class="text-xs text-gray-500">
                                    Formats supportés : PNG, JPG, JPEG, HEIC, TIFF, WEBP (max 10MB)
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section Catégorie -->
                <div class="mb-10">
                    <label for="categ" class="block text-sm font-medium text-gray-900 mb-2">
                        Catégorie *
                    </label>
                    <select name="categorie" 
                            id="categ" 
                            required
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors outline-none appearance-none bg-white">
                        <option value="" disabled selected>Sélectionnez une catégorie</option>
                        <?php foreach ($categories as $categorie): ?>
                            <option value="<?= $categorie['id_categ'] ?>" 
                                    <?= $recette['id_categ'] == $categorie['id_categ'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($categorie['nom_categ']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Boutons d'action -->
                <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-200">
                    <a href="../backend/article.php?id=<?= $recette['id_re']; ?>" 
                       class="px-8 py-3 text-gray-700 font-medium rounded-lg border border-gray-300 hover:bg-gray-50 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        Annuler
                    </a>
                    <button type="submit" 
                            class="px-8 py-3 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition-colors focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 flex items-center gap-2">
                        <i class="fas fa-save"></i>
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script pour la prévisualisation d'image -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('file');
            const dropZone = document.getElementById('drop-zone');
            const previewContainer = document.getElementById('new-image-preview');
            const previewImage = document.getElementById('preview');
            const currentImage = document.getElementById('current-image');
            
            // Gestion du clic sur la drop zone
            dropZone.addEventListener('click', function(e) {
                if (e.target !== fileInput) {
                    fileInput.click();
                }
            });
            
            // Gestion du drag & drop
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, preventDefaults, false);
            });
            
            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }
            
            ['dragenter', 'dragover'].forEach(eventName => {
                dropZone.addEventListener(eventName, highlight, false);
            });
            
            ['dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, unhighlight, false);
            });
            
            function highlight() {
                dropZone.classList.add('border-blue-500', 'bg-blue-50');
            }
            
            function unhighlight() {
                dropZone.classList.remove('border-blue-500', 'bg-blue-50');
            }
            
            // Gestion du drop
            dropZone.addEventListener('drop', handleDrop, false);
            
            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                fileInput.files = files;
                handleFiles(files);
            }
            
            // Gestion de la sélection de fichier
            fileInput.addEventListener('change', function() {
                handleFiles(this.files);
            });
            
            function handleFiles(files) {
                if (files.length > 0) {
                    const file = files[0];
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        previewContainer.classList.remove('hidden');
                        currentImage.classList.add('hidden');
                    }
                    
                    reader.readAsDataURL(file);
                }
            }
            
            // Validation du formulaire
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const title = document.getElementById('title_recette').value.trim();
                const content = document.getElementById('contenu').value.trim();
                const category = document.getElementById('categ').value;
                
                if (!title || !content || !category) {
                    e.preventDefault();
                    alert('Veuillez remplir tous les champs obligatoires (*)');
                }
            });
        });
    </script>
</body>

</html>