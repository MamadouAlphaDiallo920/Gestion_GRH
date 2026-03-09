// Attendre que le DOM soit chargé
document.addEventListener("DOMContentLoaded", function(){

    // Sélectionner tous les liens du menu
    const links = document.querySelectorAll(".menu-link");

    // Sélectionner la zone de contenu
    const content = document.getElementById("main-content");

    // Pour chaque lien
    links.forEach(link => {

        link.addEventListener("click", function(e){

            e.preventDefault(); // Empêche rechargement page

            // Récupérer le fichier à charger
            const page = this.getAttribute("data-page");

            // Charger le contenu en AJAX
            fetch(page)
            .then(response => response.text())
            .then(data => {
                content.innerHTML = data; // Injecter contenu
            });

            // Gérer le menu actif
            links.forEach(l => l.classList.remove("active"));
            this.classList.add("active");

        });

    });

});

// ===== AJOUT EMPLOYÉ DANS DASHBOARD =====
document.addEventListener("DOMContentLoaded", function(){

    const btnAdd = document.getElementById("btn-add-employe");
    const modal = document.getElementById("modal-add");
    const btnClose = document.getElementById("btn-close-modal");
    const form = document.getElementById("form-add-employe");
    const message = document.getElementById("add-message");

    // Ouvrir modal
    btnAdd.addEventListener("click", () => {
        modal.style.display = "flex";
    });

    // Fermer modal
    btnClose.addEventListener("click", () => {
        modal.style.display = "none";
        form.reset();
        message.innerText = "";
    });

    // Soumettre formulaire via AJAX
    form.addEventListener("submit", function(e){
        e.preventDefault();

        const data = new FormData(form);

        fetch("add_employe.php", {
            method: "POST",
            body: data
        })
        .then(resp => resp.text())
        .then(resp => {
            message.innerText = resp;
            if(resp.toLowerCase().includes("succès")){
                form.reset();
                // Optionnel : recharger liste des employés via AJAX
                setTimeout(() => location.reload(), 1000); // ou faire fetch liste employés
            }
        });
    });

});