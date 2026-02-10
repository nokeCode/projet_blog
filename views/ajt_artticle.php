<?php
require_once '../backend/connexionBD.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout recette</title>
    <link rel="stylesheet" href="../css/output.css">
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Style personnalisé pour l'image de fond */
        .food-bg {
            background-image: url('"C:/Users/Gerùain/Downloads/Telegram Desktop/photo_2024-12-22_18-15-10.jpg"'); /* Remplacez par votre image */
            background-size: cover;
            background-position: center;
        }   
    </style>
</head>

<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center p-6">
        <!-- Conteneur principal -->
        <div class="w-full max-w-6xl bg-white rounded-lg shadow-xl overflow-hidden flex flex-col md:flex-row">
            <!-- Formulaire à gauche -->
            <div class="w-full md:w-1/2 p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Ajouter une recette</h2>
                <form action="../backend/bk_ajout.php" method="POST" enctype="multipart/form-data">
                    <!-- Titre -->
                    <div class="mb-6">
                        <label for="title" class="block text-sm font-medium text-gray-700">Titre :</label>
                        <input type="text" id="title" name="title" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <!-- Contenu -->
                    <div class="mb-6">
                        <label for="content" class="block text-sm font-medium text-gray-700">Contenu :</label>
                        <textarea id="content" name="content" required placeholder="Description ..."
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                    </div>

                    <!-- Upload d'image -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700">Téléverser l'image :</label>
                        <div class="mt-2 flex justify-center rounded-lg border-2 border-dashed border-gray-300 px-6 py-10"
                            id="drop-zone">
                            <div class="text-center">
                                <div id="preview-image">
                                    <svg class="mx-auto size-12 text-gray-300" viewBox="0 0 24 24" fill="currentColor"
                                        aria-hidden="true">
                                        <path fill-rule="evenodd"
                                            d="M1.5 6a2.25 2.25 0 0 1 2.25-2.25h16.5A2.25 2.25 0 0 1 22.5 6v12a2.25 2.25 0 0 1-2.25 2.25H3.75A2.25 2.25 0 0 1 1.5 18V6ZM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0 0 21 18v-1.94l-2.69-2.689a1.5 1.5 0 0 0-2.12 0l-.88.879.97.97a.75.75 0 1 1-1.06 1.06l-5.16-5.159a1.5 1.5 0 0 0-2.12 0L3 16.061Zm10.125-7.81a1.125 1.125 0 1 1 2.25 0 1.125 1.125 0 0 1-2.25 0Z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="mt-4 flex text-sm text-gray-600">
                                    <label for="file"
                                        class="relative cursor-pointer rounded-md bg-white font-semibold text-indigo-600 hover:text-indigo-500">
                                        <span>Upload a file</span>
                                        <input type="file" id="file" name="images[]"
                                            accept=".jpg,.jpeg,.png,.heic,.tiff,.webp" multiple required
                                            class="sr-only">
                                    </label>
                                    <p class="pl-1">or drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-600">PNG, JPG, GIF up to 10MB</p>
                            </div>
                        </div>
                    </div>

                    <!-- Catégorie -->
                    <div class="mb-6">
                        <label for="categ" class="block text-sm font-medium text-gray-700">Catégorie :</label>
                        <select id="categ" name="categorie" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">Sélectionner une catégorie</option>
                            <?php
                            $sql = "SELECT id_categ, nom_categ FROM categories";
                            $stmt = $pdo->query($sql);
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                echo "<option value='" . $row['id_categ'] . "'>" . htmlspecialchars($row['nom_categ']) . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Bouton de soumission -->
                    <div class="mt-6">
                        <button type="submit" name="submit"
                            class="w-full px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            Ajouter la recette
                        </button>
                    </div>
                </form>
            </div>

            <!-- Image de nourriture à droite -->
            <div class="hidden md:block md:w-1/2 food-bg">
                <img src="../images/classeS.jpg" alt="classe S" class="food-bg">
            </div>
        </div>
    </div>

    <script src="../js/upload_image.js"></script>
    <script src="../js/general.js"></script>
</body>

</html>