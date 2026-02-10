<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recettes</title>
    <link rel="stylesheet" href="../css/output.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Description limitée à une ligne */
        .description-limit {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            /* Affiche une seule ligne */
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: normal;
        }

        /* Gestion des images trop grandes dans le modal */
        .scrollable-image {
            max-width: 672px;
            max-height: 447px;
            overflow: auto;
        }

        .scrollable-image img {
            display: block;
            max-width: 100%;
            height: auto;
        }
    </style>
</head>

<body class="bg-gray-100">

    <?php
    require_once '../backend/connexionBD.php';

    // Récupérer toutes les catégories
    $sql_categories = "SELECT * FROM categories";
    $stmt_categories = $pdo->prepare($sql_categories);
    $stmt_categories->execute();
    $categories = $stmt_categories->fetchAll(PDO::FETCH_ASSOC);


    // Fetch all recipes for search functionality
    $sql_all_recipes = "SELECT * FROM recettes";
    $stmt_all_recipes = $pdo->query($sql_all_recipes);
    $all_recipes = $stmt_all_recipes->fetchAll(PDO::FETCH_ASSOC);

    // Handle search query
    $search_query = $_GET['search'] ?? '';
    $filtered_recipes = [];
    if (!empty($search_query)) {
        foreach ($all_recipes as $recipe) {
            if (stripos($recipe['title'], $search_query) !== false || stripos($recipe['content'], $search_query) !== false) {
                $filtered_recipes[] = $recipe;
            }
        }
    }
    ?>

    <!-- Galerie d'images -->
    <div class="container mx-auto px-4 flex justify-between items-center w-full">
        <form method="GET" action="" class="relative flex w-full">
            <input type="text" name="search" placeholder="Rechercher une recette..." value="<?= htmlspecialchars($search_query); ?>" class="border rounded-l-lg px-4 py-2 w-64 focus:ring-2 focus:ring-blue-400 outline-none">
            <button type="submit" class="bg-blue-600 text-white px-4 rounded-r-lg hover:bg-blue-700 transition">
                Rechercher
            </button>
        </form>
    </div>

    <?php if (!empty($search_query)): ?>
      <div class="container mx-auto px-4">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Résultats de la recherche pour : "<?= htmlspecialchars($search_query); ?>"</h2>
        <?php if (!empty($filtered_recipes)): ?>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($filtered_recipes as $recipe): ?>
              <div class="relative shadow-lg w-72 h-auto overflow-hidden rounded-lg hover:scale-105 transition-transform cursor-pointer bg-white p-4">
                <img src="<?= htmlspecialchars('../uploads/' . $recipe['images']); ?>"
                  alt="<?= htmlspecialchars($recipe['title']); ?>"
                  class="w-full h-40 object-cover rounded-md">
                <h3 class="mt-4 text-lg font-bold text-gray-900"><?= htmlspecialchars($recipe['title']); ?></h3>
                <p class="mt-2 text-sm text-gray-700 description-limit"><?= htmlspecialchars($recipe['content']); ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p class="text-gray-600 text-center">Aucune recette ne correspond à votre recherche.</p>
        <?php endif; ?>
      </div>
    <?php else: ?>
        <?php
        // Pagination globale des recettes
        $perPage = 12;
        $page = max(1, intval($_GET['page'] ?? 1));

        // compter le nombre total de recettes
        $countStmt = $pdo->query("SELECT COUNT(*) FROM recettes");
        $total = (int)$countStmt->fetchColumn();
        $totalPages = (int)ceil($total / $perPage);
        $offset = ($page - 1) * $perPage;

        $sql_page = "SELECT * FROM recettes ORDER BY id_re DESC LIMIT :limit OFFSET :offset";
        $stmt_page = $pdo->prepare($sql_page);
        $stmt_page->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt_page->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt_page->execute();
        $recettes_page = $stmt_page->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <div class="container mx-auto px-4 py-8">
            <h2 class="text-2xl font-bold mb-6">Toutes les recettes</h2>
            <?php if (!empty($recettes_page)): ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <?php foreach ($recettes_page as $recette): ?>
                        <?php
                        $imgField = $recette['images'] ?? '';
                        if (strpos($imgField, '../uploads/') === 0 || strpos($imgField, 'uploads/') === 0) {
                            $imgSrc = $imgField;
                        } else {
                            $imgSrc = '../uploads/' . $imgField;
                        }
                        ?>
                        <div class="relative shadow-lg overflow-hidden rounded-lg hover:scale-105 transition-transform cursor-pointer bg-white p-4"
                             onclick="openModal(<?= htmlspecialchars(json_encode($recette)) ?>)">
                            <img src="<?= htmlspecialchars($imgSrc); ?>"
                                 alt="<?= htmlspecialchars($recette['title']); ?>"
                                 class="w-full h-40 object-cover rounded-md">
                            <h3 class="mt-4 text-lg font-bold text-gray-900"><?= htmlspecialchars($recette['title']); ?></h3>
                            <p class="mt-2 text-sm text-gray-700 description-limit"><?= htmlspecialchars($recette['content']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination links -->
                <div class="mt-8 flex justify-center space-x-2">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page-1 ?>" class="px-3 py-1 bg-gray-200 rounded">&laquo; Précédent</a>
                    <?php endif; ?>

                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <a href="?page=<?= $p ?>" class="px-3 py-1 rounded <?= $p === $page ? 'bg-blue-600 text-white' : 'bg-gray-200' ?>"><?= $p ?></a>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?= $page+1 ?>" class="px-3 py-1 bg-gray-200 rounded">Suivant &raquo;</a>
                    <?php endif; ?>
                </div>

            <?php else: ?>
                <p class="text-gray-600">Aucune recette disponible.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    <!-- Modal -->
    <div id="recipeModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" onclick="closeModal(event)">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-3xl p-6 relative" onclick="event.stopPropagation()">
            <!-- Bouton pour fermer -->
            <button class="absolute top-2 right-2 text-gray-600 hover:text-gray-900" onclick="closeModal()">

                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            <!-- Contenu du modal -->
            <h2 id="modalTitle" class="text-2xl font-bold text-gray-900 mb-4"></h2>
            <div class="scrollable-image">
                <img id="modalImage" src="" alt="Image Recette" class="rounded-md">
            </div>
            <p id="modalContent" class="mt-4 text-gray-700 text-justify"></p>
        </div>
    </div>

    <script src="../js/home.js"></script>
</body>

</html>