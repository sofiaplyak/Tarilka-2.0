function updateDishList(){
    const formData = new FormData(document.getElementById("menu_form"));

    fetch("menuShow.php", {
        method: "POST",
        body: formData,
    })
    .then((response) => {
        if (response.ok) {
            return response.text();
        }
        throw new Error("Network response was not ok...");
    })
    .then((data) => {
        // document.getElementById("menu_response").innerHTML = data;
        const out = document.getElementById("menu_response");
        out.innerHTML = data;

        const n = out.querySelectorAll(".card").length;
        document.getElementById("results_count").textContent = 
            n === 0 ? "No dishes found"
                    : "You found " + n + (n === 1 ? " option" : " options");
    })
    .catch((error) => {
        console.error("Some troubles: ", error);
    })
}

document.addEventListener("DOMContentLoaded", updateDishList);

let btn = document.getElementById("backToTop");

window.onscroll = function () {
  if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
    btn.style.display = "block";
  } else {
    btn.style.display = "none";
  }
};

function topFunction() {
  window.scrollTo({ top: 0, behavior: 'smooth' });
}
