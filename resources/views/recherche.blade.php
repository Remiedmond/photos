@extends("template")
    @section("content")
    <input placeholder="Rechercher une photo" id="search-input">
    <table id="tablestudents">
    </table>


<style>

/* Mise en page du formulaire de recherche */
#search-input {
    width: 90%;
    max-width: 400px;
    padding: 12px;
    margin: 20px auto;
    border: 1px solid #ddd;
    border-radius: 25px;
    font-size: 18px;
    background-color: #fff;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Focus sur l'input */
#search-input:focus {
    outline: none;
    border-color: black;
}

/* Mise en page du tableau */
#tablestudents {
    width: 90%;
    margin: 20px auto;
    border-collapse: collapse;
    background-color: #fff;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
}

#tablestudents th, #tablestudents td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

#tablestudents th {
    background-color: #efe035;
    color: #121213;
    font-family: 'Emblema One', system-ui;
    font-weight: bolder;
}

#tablestudents tr:hover {
    background-color: #f1f1f1;
}

/* Images dans la table */
#photo {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

#photo:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

/* Styles pour le tout l'écran d'image */
#toutlecran {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.8);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

#toutlecran img {
    max-width: 90%;
    max-height: 90%;
    object-fit: contain;
}

/* Mobile responsive */
@media (max-width: 768px) {
    #search-input {
        width: 80%;
        font-size: 16px;
    }

    #tablestudents {
        width: 95%;
    }
    
    #tablestudents th, #tablestudents td {
        padding: 12px;
        font-size: 14px;
    }

    #photo {
        width: 80px;
        height: 80px;
    }
}
</style>


<script>
 
document.addEventListener("DOMContentLoaded", () => {
    const photos = @json($recherche);

    function attachImageClickEvent() {
        const photoElements = document.querySelectorAll("#photo");
        photoElements.forEach(photo => {
            photo.addEventListener("click", () => {
                const toutlecran = document.createElement("div");
                toutlecran.style.position = "fixed";
                toutlecran.style.top = "0";
                toutlecran.style.left = "0";
                toutlecran.style.width = "100%";
                toutlecran.style.height = "100%";
                toutlecran.style.backgroundColor = "rgba(0, 0, 0, 0.8)";
                toutlecran.style.display = "flex";
                toutlecran.style.justifyContent = "center";
                toutlecran.style.alignItems = "center";
                toutlecran.style.zIndex = "1000";

                const toutlecranImage = document.createElement("img");
                toutlecranImage.src = photo.src;
                toutlecranImage.style.maxWidth = "90%";
                toutlecranImage.style.maxHeight = "90%";

                toutlecran.appendChild(toutlecranImage);

                toutlecran.addEventListener("click", () => {
                    document.body.removeChild(toutlecran);
                });

                document.body.appendChild(toutlecran);
            });
        });
    }

    function renderPhotos(photos) {
        const table = document.getElementById("tablestudents");
        table.innerHTML = '<tr><th>Titre</th><th>Note</th><th>Photo</th></tr>';

        photos.forEach(photo => {
            const row = document.createElement("tr");
            row.innerHTML = `
                <td>${photo.titre}</td>
                <td>${photo.note} / 5</td>
                <td><img src="${photo.url}" alt="${photo.titre}" id="photo" style="width:100px;height:100px;object-fit:cover;"></td>
            `;
            table.appendChild(row);
        });
        attachImageClickEvent();
    }

    renderPhotos(photos);

    const searchInput = document.getElementById("search-input");
    searchInput.addEventListener("keyup", () => {
        const query = searchInput.value.trim().toLowerCase();

        const filtrePhotos = photos.filter(photo =>
            photo.titre.toLowerCase().includes(query)
        );

        renderPhotos(filtrePhotos);
    });
});


</script>
    @endsection

