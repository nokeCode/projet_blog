<?php
//session_start();
require '../backend/connexionBD.php';
require_once '../backend/auth.php';
require_auth();

if (isset($_SESSION['success_message'])) {
    $message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
} else {
    $message = '';
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - <?= htmlspecialchars($_SESSION['nom_user']) ?></title>
    <link rel="stylesheet" href="../css/output.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body { font-family: 'Inter', sans-serif; }
        
        .modal-animation {
            animation: modalFadeIn 0.3s ease-out;
        }
        
        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .recipe-card {
            transition: all 0.3s ease;
        }
        
        .recipe-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .sidebar {
            scrollbar-width: thin;
            scrollbar-color: #d1d5db #f3f4f6;
        }
        
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: #f3f4f6;
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background-color: #d1d5db;
            border-radius: 20px;
        }
        
        .highlight-date {
            border-left-color: #2563eb !important;
            background-color: #dbeafe !important;
        }
        
        .highlight-recipe {
            border: 2px solid #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .primary-bg {
            background-color: #2563eb;
        }
        
        .primary-hover:hover {
            background-color: #1d4ed8;
        }
        
        .primary-text {
            color: #2563eb;
        }
        
        .secondary-bg {
            background-color: #7c3aed;
        }
        
        .secondary-hover:hover {
            background-color: #6d28d9;
        }
        
        .success-bg {
            background-color: #059669;
        }
        
        .success-hover:hover {
            background-color: #047857;
        }
        
        .danger-bg {
            background-color: #dc2626;
        }
        
        .danger-hover:hover {
            background-color: #b91c1c;
        }
    </style>
</head>

<body class="bg-gray-50">
    <header class="fixed top-0 left-0 w-full shadow-md z-50 bg-white">
        <?php include "../views/header.php"; ?>
    </header>
    
    <!-- Notification de succès -->
    <?php if ($message): ?>
        <div id="alert-message" class="fixed top-20 right-4 z-50 animate-fade-in">
            <div class="bg-green-100 border border-green-400 p-4 rounded-lg shadow-lg">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800"><?php echo htmlspecialchars($message); ?></p>
                    </div>
                    <button onclick="this.parentElement.parentElement.parentElement.remove()" class="ml-auto pl-3">
                        <i class="fas fa-times text-green-600 hover:text-green-800"></i>
                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <main class="flex pt-16">
        <!-- Sidebar pour l'historique -->
        <div id="sidebar" class="sidebar bg-white w-64 h-[calc(100vh-4rem)] shadow-lg fixed transform -translate-x-full transition-transform duration-300 ease-in-out lg:translate-x-0 lg:top-16 overflow-y-auto">
            <div class="p-6">
                <!-- Bouton fermer sidebar mobile -->
                <button onclick="toggleSidebar()" class="lg:hidden absolute top-4 right-4 text-gray-600 hover:text-gray-900">
                    <i class="fas fa-times text-xl"></i>
                </button>
                
                <!-- Informations utilisateur -->
                <div class="flex items-center space-x-4 mb-8">
                    <div class="relative">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 text-2xl font-bold border-2 border-blue-200">
                            <?= strtoupper(substr($_SESSION['nom_user'], 0, 1)) ?>
                        </div>
                        <span class="absolute bottom-0 right-0 w-4 h-4 bg-green-500 border-2 border-white rounded-full"></span>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($_SESSION['nom_user']) ?></h1>
                        <p class="text-gray-600 text-sm"><?= htmlspecialchars($_SESSION['email']) ?></p>
                        <p class="text-blue-600 text-xs font-medium mt-1">
                            <i class="fas fa-calendar-alt mr-1"></i>
                            Membre depuis <?= date('m/Y', strtotime($_SESSION['date_inscription'] ?? 'now')) ?>
                        </p>
                    </div>
                </div>
                
                <!-- Statistiques -->
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div class="bg-blue-50 p-3 rounded-lg text-center border border-blue-100">
                        <div class="text-2xl font-bold text-blue-700"><?= count($users ?? []) ?></div>
                        <div class="text-xs text-blue-600 font-medium">Recettes</div>
                    </div>
                    <div class="bg-purple-50 p-3 rounded-lg text-center border border-purple-100">
                        <div class="text-2xl font-bold text-purple-700">0</div>
                        <div class="text-xs text-purple-600 font-medium">Favoris</div>
                    </div>
                </div>
                
                <!-- Historique -->
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-history mr-2 text-blue-600"></i>
                            Historique
                        </h4>
                        <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded"><?= count($users ?? []) ?></span>
                    </div>
                    <div class="space-y-2">
                        <?php
                        try {
                            $i_user = $_SESSION['nom_user'];
                            $sqlh = "SELECT r.*, DATE(r.date_post) as date_only FROM recettes r 
                                    JOIN users u ON r.id_user = u.id_user 
                                    WHERE u.nom_user = :nom
                                    ORDER BY r.date_post DESC";
                            $stmt = $pdo->prepare($sqlh);
                            $stmt->execute([':nom' => $i_user]);
                            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            
                            $groupedRecipes = [];
                            foreach ($users as $user) {
                                $date = $user['date_only'];
                                if (!isset($groupedRecipes[$date])) {
                                    $groupedRecipes[$date] = [];
                                }
                                $groupedRecipes[$date][] = $user;
                            }
                        } catch (PDOException $e) {
                            $_SESSION['error_message'] = "Erreur de connexion : " . $e->getMessage();
                            header("Location: ../views/login.php");
                            exit();
                        }

                        if (empty($groupedRecipes)) {
                            echo '<div class="bg-gray-50 p-4 rounded-lg border border-gray-200 text-center">
                                    <i class="fas fa-inbox text-gray-400 text-2xl mb-2"></i>
                                    <p class="text-gray-500 text-sm">Aucune recette publiée</p>
                                  </div>';
                        } else {
                            foreach ($groupedRecipes as $date => $recipes):
                                $dateFormatted = date('d/m/Y', strtotime($date));
                                $count = count($recipes);
                        ?>
                                <div onclick="selectDate('<?= $date ?>')" 
                                     class="history-item p-3 cursor-pointer rounded-lg border-l-4 border-transparent hover:bg-gray-50 transition-colors border border-gray-200">
                                    <div class="flex justify-between items-center">
                                        <div class="font-medium text-gray-900 text-sm"><?= $dateFormatted ?></div>
                                        <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded font-medium">
                                            <?= $count ?>
                                        </span>
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1 truncate">
                                        <?php 
                                        $titles = array_slice(array_map(function($r) { 
                                            return htmlspecialchars($r['title']); 
                                        }, $recipes), 0, 2);
                                        echo implode(', ', $titles);
                                        if ($count > 2) echo '...';
                                        ?>
                                    </div>
                                </div>
                        <?php endforeach;
                        }
                        ?>
                    </div>
                </div>
                
                <!-- Actions -->
                <div class="border-t border-gray-200 pt-6">
                    <a href="../backend/logout.php" 
                       class="flex items-center justify-center gap-2 w-full px-4 py-3 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-colors border border-red-200 font-medium">
                        <i class="fas fa-sign-out-alt"></i>
                        Déconnexion
                    </a>
                </div>
            </div>
        </div>

        <!-- Contenu principal -->
        <div class="flex-1 ml-0 lg:ml-64 p-4 lg:p-8">
            <!-- En-tête -->
            <div class="mb-8">
                <!-- Bouton sidebar mobile -->
                <button onclick="toggleSidebar()" class="lg:hidden mb-6 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                    <i class="fas fa-bars mr-2"></i>
                    Menu
                </button>
                
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Mes recettes</h1>
                        <p class="text-gray-600 mt-2">Gérez toutes vos recettes publiées</p>
                    </div>
                    <button onclick="toggleModal()" 
                            class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white font-bold rounded-lg shadow hover:bg-blue-700 transition-colors">
                        <i class="fas fa-plus-circle"></i>
                        Nouvelle recette
                    </button>
                </div>
            </div>

            <!-- Section des recettes -->
            <div>
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">Recettes publiées</h2>
                    <div class="text-gray-600">
                        <span class="text-blue-700 font-bold"><?= count($users ?? []) ?></span> recette<?= count($users ?? []) > 1 ? 's' : '' ?>
                    </div>
                </div>
                
                <?php if (empty($users)): ?>
                    <!-- État vide -->
                    <div class="bg-white rounded-xl border border-gray-200 p-12 text-center">
                        <div class="w-24 h-24 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6 border-2 border-blue-100">
                            <i class="fas fa-utensils text-blue-600 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Aucune recette publiée</h3>
                        <p class="text-gray-600 mb-8 max-w-md mx-auto">
                            Commencez votre parcours culinaire en publiant votre première recette !
                        </p>
                        <button onclick="toggleModal()" 
                                class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-plus"></i>
                            Créer ma première recette
                        </button>
                    </div>
                <?php else: ?>
                    <!-- Grille de recettes -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        <?php foreach ($users as $user): ?>
                            <div data-date="<?= date('Y-m-d', strtotime($user['date_post'])) ?>" 
                                 class="recipe-card bg-white rounded-lg border border-gray-200 overflow-hidden hover:border-blue-300">
                                <!-- Image -->
                                <div class="relative h-48 overflow-hidden bg-gray-100">
                                    <img class="w-full h-full object-cover hover:scale-105 transition-transform duration-300" 
                                         src="<?= htmlspecialchars($user['images']) ?>" 
                                         alt="<?= htmlspecialchars($user['title']) ?>"
                                         onerror="this.src='https://via.placeholder.com/400x300?text=Image+non+disponible'">
                                    <div class="absolute top-3 right-3">
                                        <span class="px-2 py-1 bg-black/80 text-white text-xs rounded font-medium">
                                            <?= date('d/m/Y', strtotime($user['date_post'])) ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- Contenu -->
                                <div class="p-4">
                                    <h3 class="font-bold text-gray-900 mb-2 line-clamp-1"><?= htmlspecialchars($user['title']) ?></h3>
                                    <p class="text-gray-600 text-sm mb-4 line-clamp-2"><?= htmlspecialchars(substr($user['content'], 0, 100)) ?>...</p>
                                    
                                    <!-- Actions -->
                                    <div class="flex gap-2">
                                        <a href="../backend/article.php?id=<?= $user['id_re'] ?>" 
                                           class="flex-1 flex items-center justify-center gap-1 px-3 py-2 bg-gray-100 text-gray-700 rounded hover:bg-gray-200 transition-colors text-sm font-medium">
                                            <i class="fas fa-eye"></i>
                                            Voir
                                        </a>
                                        <a href="../views/modif_recette.php?id=<?= $user['id_re'] ?>" 
                                           class="flex-1 flex items-center justify-center gap-1 px-3 py-2 bg-blue-100 text-blue-700 rounded hover:bg-blue-200 transition-colors text-sm font-medium">
                                            <i class="fas fa-edit"></i>
                                            Modifier
                                        </a>
                                        <a href="../backend/delete_recette.php?id=<?= $user['id_re'] ?>" 
                                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette recette ? Cette action est irréversible.');"
                                           class="flex-1 flex items-center justify-center gap-1 px-3 py-2 bg-red-100 text-red-700 rounded hover:bg-red-200 transition-colors text-sm font-medium">
                                            <i class="fas fa-trash"></i>
                                            Supprimer
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Modal pour ajouter une recette -->
    <div id="add-recipe-modal" class="hidden fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4">
        <div class="modal-animation bg-white rounded-xl shadow-xl w-full max-w-4xl max-h-[90vh] overflow-hidden flex flex-col border border-gray-200">
            <!-- En-tête fixe -->
            <div class="sticky top-0 z-10 bg-white border-b border-gray-200 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Nouvelle recette</h2>
                        <p class="text-gray-600 text-sm mt-1">Remplissez les informations pour créer votre recette</p>
                    </div>
                    <button onclick="toggleModal()" class="text-gray-500 hover:text-gray-700 transition-colors p-1 hover:bg-gray-100 rounded">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Contenu scrollable -->
            <div class="flex-1 overflow-y-auto">
                <form action="../backend/bk_ajout.php" method="POST" enctype="multipart/form-data" class="p-6 space-y-8">
                    <!-- Section 1: Informations de base -->
                    <div class="space-y-6">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <span class="w-8 h-8 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-info text-sm"></i>
                            </span>
                            Informations de base
                        </h3>
                        
                        <!-- Titre -->
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                Titre de la recette <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="title" 
                                   name="title" 
                                   required 
                                   placeholder="Ex: Tarte aux pommes maison"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors outline-none">
                        </div>

                        <!-- Catégorie -->
                        <div>
                            <label for="categ" class="block text-sm font-medium text-gray-700 mb-2">
                                Catégorie <span class="text-red-500">*</span>
                            </label>
                            <select id="categ" 
                                    name="categorie" 
                                    required 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors outline-none appearance-none bg-white">
                                <option value="">Sélectionnez une catégorie</option>
                                <?php
                                $sql = "SELECT id_categ, nom_categ FROM categories ORDER BY nom_categ";
                                $stmt = $pdo->query($sql);
                                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
                                ?>
                                    <option value="<?= $row['id_categ'] ?>"><?= htmlspecialchars($row['nom_categ']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Section 2: Description -->
                    <div class="space-y-6">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <span class="w-8 h-8 bg-purple-100 text-purple-700 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-align-left text-sm"></i>
                            </span>
                            Description
                        </h3>
                        
                        <!-- Contenu -->
                        <div>
                            <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                                Description détaillée <span class="text-red-500">*</span>
                            </label>
                            <textarea id="content" 
                                      name="content" 
                                      required 
                                      rows="6"
                                      placeholder="Décrivez votre recette en détail, partagez votre histoire, vos astuces..."
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-colors outline-none resize-none"></textarea>
                            <p class="text-xs text-gray-500 mt-2">Minimum 100 caractères recommandé</p>
                        </div>
                    </div>

                    <!-- Section 3: Image -->
                    <div class="space-y-6">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <span class="w-8 h-8 bg-green-100 text-green-700 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-image text-sm"></i>
                            </span>
                            Image de la recette
                        </h3>
                        
                        <!-- Zone de téléchargement -->
                        <div id="drop-zone" 
                             class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-green-400 transition-colors cursor-pointer bg-gray-50">
                            
                            <!-- Preview de l'image -->
                            <div id="preview-container" class="hidden mb-6">
                                <p class="text-sm text-gray-600 mb-3 font-medium">Image sélectionnée :</p>
                                <div class="relative inline-block">
                                    <img id="preview-image" class="mx-auto max-h-48 rounded-lg border border-gray-200">
                                    <button type="button" 
                                            onclick="clearImage()"
                                            class="absolute top-2 right-2 w-8 h-8 bg-red-500 text-white rounded-full hover:bg-red-600 flex items-center justify-center">
                                        <i class="fas fa-times text-sm"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Zone de téléchargement par défaut -->
                            <div id="upload-area" class="space-y-4">
                                <div class="flex items-center justify-center gap-3">
                                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-cloud-upload-alt text-green-600 text-xl"></i>
                                    </div>
                                    <div class="text-left">
                                        <p class="font-medium text-gray-900">Cliquez pour téléverser une image</p>
                                        <p class="text-sm text-gray-500">ou glissez-déposez votre fichier</p>
                                    </div>
                                </div>
                                
                                <input type="file" 
                                       id="file" 
                                       name="images[]"
                                       accept=".jpg,.jpeg,.png,.webp"
                                       class="hidden">
                                
                                <div class="space-y-2">
                                    <button type="button" 
                                            onclick="document.getElementById('file').click()"
                                            class="inline-flex items-center gap-2 px-6 py-3 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition-colors">
                                        <i class="fas fa-image mr-2"></i>
                                        Sélectionner une image
                                    </button>
                                    
                                    <p class="text-xs text-gray-500">
                                        Formats supportés : JPG, PNG, WEBP (max. 10MB)
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-200">
                        <button type="button" 
                                onclick="toggleModal()"
                                class="px-6 py-3 text-gray-700 font-medium rounded-lg border border-gray-300 hover:bg-gray-50 transition-colors">
                            Annuler
                        </button>
                        <button type="submit" 
                                name="submit"
                                class="px-8 py-3 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition-colors shadow-sm">
                            <i class="fas fa-plus-circle mr-2"></i>
                            Publier la recette
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Fonction pour basculer la sidebar
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
            sidebar.classList.toggle('translate-x-0');
        }

        // Fonction pour basculer le modal
        function toggleModal() {
            const modal = document.getElementById('add-recipe-modal');
            modal.classList.toggle('hidden');
            document.body.style.overflow = modal.classList.contains('hidden') ? 'auto' : 'hidden';
            
            // Réinitialiser le formulaire quand on ouvre le modal
            if (!modal.classList.contains('hidden')) {
                document.getElementById('title').focus();
            }
        }

        // Fermer le modal avec Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('add-recipe-modal');
                if (!modal.classList.contains('hidden')) {
                    toggleModal();
                }
            }
        });

        // Fermer le modal en cliquant à l'extérieur
        document.getElementById('add-recipe-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                toggleModal();
            }
        });

        // Gestion des dates dans l'historique
        function selectDate(date) {
            // Retirer la classe highlight de tous les éléments
            document.querySelectorAll('.history-item').forEach(item => {
                item.classList.remove('highlight-date');
            });
            
            // Ajouter la classe highlight à l'élément cliqué
            event.currentTarget.classList.add('highlight-date');
            
            // Highlight des recettes correspondantes
            document.querySelectorAll('.recipe-card').forEach(card => {
                if (card.getAttribute('data-date') === date) {
                    card.classList.add('highlight-recipe');
                    // Scroll doucement vers la recette
                    setTimeout(() => {
                        card.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }, 100);
                } else {
                    card.classList.remove('highlight-recipe');
                }
            });
        }

        // Gestion du drag & drop pour l'image
        const dropZone = document.getElementById('drop-zone');
        const fileInput = document.getElementById('file');
        const previewContainer = document.getElementById('preview-container');
        const previewImage = document.getElementById('preview-image');
        const uploadArea = document.getElementById('upload-area');

        // Prévisualisation d'image
        fileInput.addEventListener('change', function(e) {
            handleFiles(this.files);
        });

        function handleFiles(files) {
            if (files.length > 0) {
                const file = files[0];
                
                // Validation de la taille (10MB max)
                if (file.size > 10 * 1024 * 1024) {
                    alert('Le fichier est trop volumineux. Maximum 10MB autorisé.');
                    return;
                }
                
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                    uploadArea.classList.add('hidden');
                }
                
                reader.onerror = function() {
                    alert('Erreur lors de la lecture du fichier.');
                }
                
                reader.readAsDataURL(file);
            }
        }

        function clearImage() {
            fileInput.value = '';
            previewContainer.classList.add('hidden');
            uploadArea.classList.remove('hidden');
        }

        // Drag & drop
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
            dropZone.classList.add('border-green-500', 'bg-green-50');
            dropZone.style.borderStyle = 'solid';
        }

        function unhighlight() {
            dropZone.classList.remove('border-green-500', 'bg-green-50');
            dropZone.style.borderStyle = 'dashed';
        }

        dropZone.addEventListener('drop', function(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            fileInput.files = files;
            handleFiles(files);
        });

        // Validation du formulaire
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const title = document.getElementById('title').value.trim();
            const content = document.getElementById('content').value.trim();
            const categ = document.getElementById('categ').value;
            
            if (!title || !content || !categ) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs obligatoires (*)');
                return false;
            }
            
            if (content.length < 100) {
                if (!confirm('La description est assez courte. Voulez-vous continuer ?')) {
                    e.preventDefault();
                    return false;
                }
            }
        });

        // Fermer automatiquement la notification après 5 secondes
        setTimeout(() => {
            const alert = document.getElementById('alert-message');
            if (alert) {
                alert.remove();
            }
        }, 5000);
    </script>
</body>
</html>