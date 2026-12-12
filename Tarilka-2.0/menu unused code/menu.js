function updateMenu() {
    const category = document.getElementById("category").value;
    const availability = document.getElementById("availability").value;
    const exclude = Array.from(document.querySelectorAll('input[name="allergens"]:checked'))
                         .map(cb => cb.value);

    const params = new URLSearchParams({
        category: category,
        availability: availability,
        exclude: exclude.join(",")
    });

    fetch("getMenu.php?" + params.toString())
        .then(response => response.text())
        .then(html => {
            document.getElementById("menu_response").innerHTML = html;
        })
        .catch(err => console.error("Menu error:", err));
}

// load the full menu on page load
document.addEventListener("DOMContentLoaded", updateMenu);