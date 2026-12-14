
document.addEventListener("DOMContentLoaded", function () {

    const form = document.querySelector("form");

    if (form) {
        form.addEventListener("submit", function (event) {

            const nom = document.querySelector('[name="nom"]');
            const prenom = document.querySelector('[name="prenom"]');
            const classe = document.querySelector('[name="classe"]');

            if (
                !nom.value.trim() ||
                !prenom.value.trim() ||
                !classe.value.trim()
            ) {
                event.preventDefault();
                alert("Remplis tous les champs !");
            }
        });
    }

});
