<?php
require_once '../backend/connexionBD.php';

// Récupérer l'id de la recette depuis l'URL
$id_recette = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id_recette) {
    die("Aucune recette spécifiée.");
}

// Récupérer la recette spécifique avec les informations de l'auteur et catégorie
$sql_recette = "SELECT 
    r.*, 
    c.nom_categ,
    u.nom_user as auteur_nom
    FROM recettes r 
    LEFT JOIN categories c ON r.id_categ = c.id_categ
    LEFT JOIN users u ON r.id_user = u.id_user
    WHERE r.id_re = ?";
    
$stmt_recette = $pdo->prepare($sql_recette);
$stmt_recette->execute([$id_recette]);
$recette = $stmt_recette->fetch(PDO::FETCH_ASSOC);

// Vérifier si la recette existe
if (!$recette) {
    die("Recette non trouvée.");
}

// Récupérer les recettes similaires (même catégorie)
$sql_similaires = "SELECT 
    r.id_re, 
    r.title, 
    r.images, 
    r.date_post,
    c.nom_categ
    FROM recettes r 
    LEFT JOIN categories c ON r.id_categ = c.id_categ
    WHERE r.id_categ = ? AND r.id_re != ? 
    ORDER BY r.date_post DESC 
    LIMIT 3";
    
$stmt_similaires = $pdo->prepare($sql_similaires);
$stmt_similaires->execute([$recette['id_categ'], $id_recette]);
$recettes_similaires = $stmt_similaires->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($recette['title']) ?> - Recette détaillée</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-50">
    <header class="fixed top-0 left-0 w-full shadow-sm z-50 bg-white border-b">
        <?php include "../views/header.php"; ?>
    </header>
    
    <!-- Hero Section -->
    <div class="pt-16">
        <div class="container mx-auto px-4 py-8">
            <div class="flex flex-col lg:flex-row items-center gap-8">
                <!-- Image principale -->
                <div class="lg:w-1/2">
                    <div class="rounded-lg overflow-hidden border">
                        <img src="<?= htmlspecialchars($recette['images']) ?>" 
                             alt="<?= htmlspecialchars($recette['title']) ?>" 
                             class="w-full h-auto object-cover"
                             onerror="this.src='https://via.placeholder.com/800x600?text=Image+non+disponible'">
                    </div>
                </div>
                
                <!-- Infos recette -->
                <div class="lg:w-1/2 lg:pl-8">
                    <!-- Catégorie -->
                    <div class="inline-flex items-center gap-2 bg-gray-100 px-3 py-1 rounded mb-4">
                        <i class="fas fa-tag text-gray-600"></i>
                        <span class="text-gray-700 font-medium"><?= htmlspecialchars($recette['nom_categ'] ?? 'Non catégorisé') ?></span>
                    </div>
                    
                    <!-- Titre -->
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">
                        <?= htmlspecialchars($recette['title']) ?>
                    </h1>
                    
                    <!-- Date et auteur -->
                    <div class="flex items-center gap-6 mb-6 text-gray-600 text-sm">
                        <div class="flex items-center gap-2">
                            <i class="far fa-calendar"></i>
                            <span><?= date('d/m/Y', strtotime($recette['date_post'])) ?></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="far fa-user"></i>
                            <span><?= htmlspecialchars($recette['auteur_nom'] ?? 'Auteur inconnu') ?></span>
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex flex-wrap gap-3 mb-6">
                        <button onclick="toggleFavorite()" id="favorite-btn" class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 rounded hover:bg-gray-50 text-sm">
                            <i class="far fa-heart text-gray-600"></i>
                            <span>Ajouter aux favoris</span>
                        </button>
                        <button onclick="shareRecipe()" class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 rounded hover:bg-gray-50 text-sm">
                            <i class="fas fa-share-alt text-gray-600"></i>
                            <span>Partager</span>
                        </button>
                        <button onclick="window.print()" class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 rounded hover:bg-gray-50 text-sm">
                            <i class="fas fa-print text-gray-600"></i>
                            <span>Imprimer</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu principal -->
    <main class="container mx-auto px-4 py-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Colonne gauche : Infos rapides -->
            <div class="lg:col-span-1">
                <div class="bg-white border rounded p-5">
                    <h2 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">
                        <i class="fas fa-info-circle mr-2 text-gray-600"></i>
                        Informations
                    </h2>
                    
                    <!-- Catégorie -->
                    <div class="mb-3">
                        <div class="text-xs text-gray-500 mb-1">Catégorie</div>
                        <div class="font-medium text-gray-900"><?= htmlspecialchars($recette['nom_categ'] ?? 'Non catégorisé') ?></div>
                    </div>
                    
                    <!-- Date -->
                    <div class="mb-3">
                        <div class="text-xs text-gray-500 mb-1">Publié le</div>
                        <div class="font-medium text-gray-900"><?= date('d/m/Y à H:i', strtotime($recette['date_post'])) ?></div>
                    </div>
                    
                    <!-- Auteur -->
                    <div class="mb-5">
                        <div class="text-xs text-gray-500 mb-1">Auteur</div>
                        <div class="font-medium text-gray-900"><?= htmlspecialchars($recette['auteur_nom'] ?? 'Auteur inconnu') ?></div>
                    </div>
                    
                    <!-- Catégories populaires -->
                    <div class="border-t pt-5">
                        <h3 class="font-medium text-gray-900 mb-3 text-sm">Explorer</h3>
                        <div class="flex flex-wrap gap-2">
                            <?php
                            // Récupérer toutes les catégories
                            $sql_all_categories = "SELECT * FROM categories ORDER BY nom_categ";
                            $stmt_categories = $pdo->query($sql_all_categories);
                            $all_categories = $stmt_categories->fetchAll(PDO::FETCH_ASSOC);
                            
                            foreach ($all_categories as $categorie):
                            ?>
                            <a href="../categories.php?id=<?= $categorie['id_categ'] ?>" 
                               class="px-2 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded text-xs">
                                <?= htmlspecialchars($categorie['nom_categ']) ?>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Colonne droite : Contenu de la recette -->
            <div class="lg:col-span-2">
                <div class="bg-white border rounded p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2">
                        Description
                    </h2>
                    
                    <!-- Contenu de la recette -->
                    <div class="text-gray-700 mb-6 leading-relaxed">
                        <?= nl2br(htmlspecialchars($recette['content'])) ?>
                    </div>
                    
                    <!-- Section commentaires -->
                    <div class="border-t pt-6 mt-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">
                            Commentaires
                        </h3>
                        
                        <!-- Formulaire commentaire -->
                        <div class="mb-6">
                            <form id="commentForm" class="space-y-3">
                                <textarea placeholder="Partagez votre avis sur cette recette..." 
                                          class="w-full px-3 py-2 border rounded focus:border-gray-400 outline-none text-sm resize-none" 
                                          rows="3"></textarea>
                                <div class="flex justify-end">
                                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-900 text-sm">
                                        Publier le commentaire
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Liste des commentaires -->
                        <div class="space-y-4">
                            <?php for ($i = 1; $i <= 3; $i++): ?>
                            <div class="border rounded p-4">
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-gray-600 font-medium text-sm">
                                            U<?= $i ?>
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-900 text-sm">Utilisateur <?= $i ?></div>
                                            <div class="text-xs text-gray-500">Il y a <?= rand(1, 30) ?> jours</div>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-gray-700 text-sm">
                                    Excellent recette ! J'ai adoré la préparation. Le résultat était délicieux et ma famille a beaucoup apprécié.
                                </p>
                            </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Recettes similaires -->
                <?php if (!empty($recettes_similaires)): ?>
                    <div class="mt-6">
                        <h2 class="text-lg font-bold text-gray-900 mb-4">
                            Recettes similaires
                        </h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <?php foreach ($recettes_similaires as $similaire): ?>
                                <a href="article.php?id=<?= $similaire['id_re'] ?>" 
                                   class="group bg-white border rounded overflow-hidden hover:border-gray-400">
                                    <div class="h-40 overflow-hidden bg-gray-100">
                                        <img src="<?= htmlspecialchars($similaire['images']) ?>" 
                                             alt="<?= htmlspecialchars($similaire['title']) ?>" 
                                             class="w-full h-full object-cover"
                                             onerror="this.src='https://via.placeholder.com/400x300?text=Image+non+disponible'">
                                    </div>
                                    <div class="p-3">
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs">
                                                <?= htmlspecialchars($similaire['nom_categ']) ?>
                                            </span>
                                        </div>
                                        <h3 class="font-medium text-gray-900 group-hover:text-gray-700 text-sm line-clamp-2">
                                            <?= htmlspecialchars($similaire['title']) ?>
                                        </h3>
                                        <div class="flex items-center gap-2 mt-2 text-gray-500 text-xs">
                                            <i class="far fa-calendar"></i>
                                            <span><?= date('d/m/Y', strtotime($similaire['date_post'])) ?></span>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="mt-6 text-center py-6 bg-gray-50 border rounded">
                        <i class="fas fa-utensils text-gray-400 text-2xl mb-3"></i>
                        <h3 class="text-base font-medium text-gray-700 mb-2">Aucune recette similaire</h3>
                        <p class="text-gray-500 text-sm">Découvrez d'autres catégories.</p>
                    </div>
                <?php endif; ?>
                
                <!-- CTA pour créer une recette -->
                <?php if (isset($_SESSION['user_id'])): ?>
                <div class="mt-6 bg-gray-800 border rounded p-6 text-center text-white">
                    <h3 class="text-lg font-bold mb-3">Inspiré par cette recette ?</h3>
                    <p class="text-gray-300 text-sm mb-4">Partagez votre propre version ou créez une nouvelle recette !</p>
                    <a href="creer_recette.php" class="inline-flex items-center gap-2 px-4 py-2 bg-white text-gray-800 font-medium rounded hover:bg-gray-100 text-sm">
                        <i class="fas fa-plus"></i>
                        Créer une nouvelle recette
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-6 mt-8 border-t">
        <div class="container mx-auto px-4">
            <div class="text-center">
                <p class="mb-3 text-sm">© 2024 FoodBlog. Tous droits réservés.</p>
                <div class="flex justify-center gap-4">
                    <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-pinterest"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Gestion des favoris
        function toggleFavorite() {
            const btn = document.getElementById('favorite-btn');
            const icon = btn.querySelector('i');
            if (icon.classList.contains('far')) {
                icon.classList.replace('far', 'fas');
                icon.classList.add('text-red-500');
                console.log('Recette ajoutée aux favoris');
            } else {
                icon.classList.replace('fas', 'far');
                icon.classList.remove('text-red-500');
                console.log('Recette retirée des favoris');
            }
        }

        // Partage de la recette
        function shareRecipe() {
            if (navigator.share) {
                navigator.share({
                    title: '<?= addslashes($recette['title']) ?>',
                    text: 'Découvrez cette recette sur FoodBlog',
                    url: window.location.href,
                })
                .then(() => console.log('Partage réussi'))
                .catch(console.error);
            } else {
                navigator.clipboard.writeText(window.location.href)
                    .then(() => alert('Lien copié dans le presse-papier'))
                    .catch(console.error);
            }
        }

        // Gestion des commentaires
        document.getElementById('commentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const textarea = this.querySelector('textarea');
            const comment = textarea.value.trim();
            
            if (comment) {
                console.log('Commentaire posté :', comment);
                textarea.value = '';
                alert('Merci pour votre commentaire');
            } else {
                alert('Veuillez écrire un commentaire');
            }
        });
    </script>
</body>
</html>