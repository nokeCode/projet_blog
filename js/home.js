 // Fonction pour ouvrir le modal avec les données dynamiques
 function openModal(recette) {
    const modal = document.getElementById('recipeModal');
    document.getElementById('modalTitle').innerText = recette.title;
    document.getElementById('modalContent').innerText = recette.content;
    document.getElementById('modalImage').src = recette.images;
    modal.classList.remove('hidden');
}

// Fonction pour fermer le modal
function closeModal(event) {
    const modal = document.getElementById('recipeModal');
    if (!event || event.target === modal) {
        modal.classList.add('hidden');
    }
}