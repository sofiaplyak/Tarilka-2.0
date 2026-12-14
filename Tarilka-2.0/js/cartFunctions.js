function addtoCart(id) {
  const formData = new FormData();
  formData.append("id", id);

  fetch("cart_codes/cartCount.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => {
      if (response.ok) {
        return response.text();
      }
      throw new Error("Network response was not ok.");
    })
    .then((data) => {
      document.getElementById("cart_response").innerHTML = data;
      
    })
    .catch((error) => {
      console.error("Error:", error);
    });
}
function changeCartValue(id,value){
    const formData = new FormData();
    formData.append("id", id);
    formData.append("value", value);

    fetch("cart_codes/newCartItem.php",{
        method: "POST",
        body: formData,
    })
    .then((response) => {
        if(response.ok){
             return response.text();
        }
        throw new Error("Network repsonse was not ok"); 
    })
    .then((data) => {
        document.getElementById("cart_response").innerHTML = data;
        showShoppingBasket();
    })
    .catch((error) => {
        console.error("Error:", error);
    });
    
}

let showShoppingBasket = () => {
    fetch("cart_codes/updateCart.php")
        .then((response) => response.text())
        .then((data) => {
            let modal = document.getElementById("basket_modal");
            modal.innerHTML = data;
            modal.style.display = "block";
            document.getElementById("backdrop").style.display = "block";
        })
        .catch((error) => {
            console.error("Error", error);
        });
}


let closeBasketModal = () => {
    document.getElementById("basket_modal").style.display = "none";
    document.getElementById("backdrop").style.display = "none";
}

// let placeOrder = () => {
//     const formData = new FormData(document.getElementById("booking_form"));

//     // Clear old error messages
//     document.querySelectorAll("#booking_form .error").forEach((span) => {
//         span.innerHTML = "";
//     });

//     fetch("cart_codes/place_order.php", {
//         method: "POST",
//         body: formData,
//     })
//         .then((response) => response.json())
//         .then((data) => {
//             let box = document.getElementById("booking_result");

//             if (data.status === "success") {
//                 box.innerHTML = data.html;
//                 document.getElementById("booking_form").style.display = "none";
//                 document.getElementById("booking_cart_summary").style.display = "none";
//                 let cart = document.getElementById("cart_response");
//                 if (cart) cart.innerHTML = "";
//             } else if (data.status === "invalid") {
//                 for (const field in data.errors) {
//                     let span = document.getElementById("error-" + field);
//                     if (span) span.innerHTML = data.errors[field];
//                 }
//             } else {
//                 box.innerHTML = data.html;
//             }
//         })
//         .catch((error) => {
//             console.error("Error:", error);
//         });
// }

// function printCart(session_cart){
//     console.log(session_cart);
// }

// function updateCart(){
//     fetch("cart_codes/updateCart.php",{
//         method: "POST",
//     })
//     .then((response) => {
//         if(response.ok){
//             return response.text();
//         }
//         throw new Error("Network response was not ok.");
//     })
//     .then((data) => {
//         document.getElementById("basket_modal").innerHTML = data;
//     })
//     .catch((error) => {
//         console.error("Error: ", error);
//     });
// }

// updateCart();

