document.addEventListener("DOMContentLoaded", () => {
  // Sélecteurs basés sur create.twig
  const mots = document.querySelectorAll(".mot");
  const zoneCreation = document.getElementById("zone-creation");
  const btnSauvegarder = document.getElementById("btn-sauvegarder");
  const formUtilisateur = document.getElementById("form-utilisateur");
  const champContenuPoeme = document.getElementById("contenu_poeme_input");
  const champMotsSelectionnes = document.getElementById("mots_selectionnes_input");

  // Tableau pour stocker les mots utilisés
  let motsUtilises = [];

  // un mot cliqué
  mots.forEach((mot) => {
    mot.addEventListener("click", () => {
      const texteMot = mot.textContent.trim();

      // Ajoute le mot dans la zone
      zoneCreation.textContent += texteMot + " ";

      // Stocke le mot cliqué
      motsUtilises.push(texteMot);
    });
  });

  // clique sur “Sauvegarder”
  btnSauvegarder.addEventListener("click", () => {
    const contenu = zoneCreation.textContent.trim();

    if (!contenu) {
      alert("La zone de création est vide. Crée ton poème d'abord 💡");
      return;
    }

    // champs cachés dans le formulaire
    champContenuPoeme.value = contenu;
    champMotsSelectionnes.value = motsUtilises.join(",");

    // formulaire modal
    formUtilisateur.style.display = "block";

    // Centrer modal
    window.scrollTo({ top: 0, behavior: "smooth" });
  });

  // clic en dehors du formulaire = le fermer
  window.addEventListener("click", (e) => {
    if (e.target === formUtilisateur) {
      formUtilisateur.style.display = "none";
    }
  });
});