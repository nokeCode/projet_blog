// Fonction pour afficher/masquer la sidebar
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('-translate-x-full');
}

// Fonction pour sélectionner une date et afficher les recettes correspondantes
function selectDate(date) {
    // Enlever la sélection précédente
    document.querySelectorAll('.history-item').forEach(item => {
        item.classList.remove('bg-blue-100', 'border-blue-500');
    });

    // Ajouter la sélection à l'élément cliqué
    const selectedItem = document.getElementById(`date-${date}`);
    selectedItem.classList.add('bg-blue-100', 'border-blue-500');

    // Filtrer les recettes par date (à implémenter côté serveur ou via JavaScript)
    filterRecipesByDate(date);
}

// Fonction pour filtrer les recettes par date (exemple basique)
function filterRecipesByDate(date) {
    const recipes = document.querySelectorAll('.recipe-item');
    recipes.forEach(recipe => {
        const recipeDate = recipe.getAttribute('data-date');
        if (recipeDate === date) {
            recipe.classList.remove('hidden');
        } else {
            recipe.classList.add('hidden');
        }
    });
}

// Fonction pour afficher/masquer la modale
function toggleModal() {
    const modal = document.getElementById('add-recipe-modal');
    modal.classList.toggle('hidden');
}

// Fermer la modale si on clique en dehors
document.addEventListener('click', function(event) {
    const modal = document.getElementById('add-recipe-modal');
    const modalContent = document.getElementById('modal-content');
    if (!modalContent.contains(event.target) && !event.target.closest('#add-recipe-btn')) {
        modal.classList.add('hidden');
    }
});

// Fonction pour faire disparaître la boîte après 5 secondes
setTimeout(() => {
    const alertBox = document.getElementById('alert-message');
    if (alertBox) {
        alertBox.style.opacity = '0'; // Transition progressive
        setTimeout(() => {
            alertBox.remove(); // Supprime le message de la page après la transition
        }, 150); // Délai après l'animation
    }
}, 5000); // Disparition après 5 secondes