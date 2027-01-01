
    function openModal(html){
      const modal = document.getElementById("login_modal");
      modal.innerHTML = html;
      modal.style.display = "block";
      document.getElementById("backdrop").style.display = "block";
    }

    function closeModal(){
      document.getElementById("login_modal").style.display = "none";
      document.getElementById("backdrop").style.display = "none";
    }

    function showLoginModal() {
      openModal(`
        <img src="images/logo.png" alt="Tarilka" width= "70" onerror="this.remove()">
        <span class="close" onclick="closeModal()">&times;</span>
        <form id="loginForm" onsubmit="return loginUser()">
          <label for="login_full_name">Full name or email:</label>
            <input type="text" id="login_full_name" name="full_name" required><br>
          <label for="login_password">Password:</label>
            <input type="password" id="login_password" name="password" required><br>
            
            <div class="modal-actions">
              <input type="submit" class="button3" value="Login">
              <button type="button" class="button3" onclick="showCreateUserModal()">Create User</button>
            </div>
        </form>
        <div id="login_response"><br></div>
        
        `);
    }

    function showCreateUserModal(){
      openModal(`
      <img src="images/logo.png" alt="Tarilka" width= "70" onerror="this.remove()">
        <span class="close" onclick="closeModal()">&times;</span>
        <form id="createForm" onsubmit="return createUser()">
          <label for="create_full_name">Full Name:</label>
            <input type="text" id="create_full_name" name="full_name" required><br>
          <label for="create_email">Email:</label>
            <input type="email" id="create_email" name="email" required><br>
          <label for="create_phone">Phone:</label>
            <input type="tel" id="create_phone" name="phone"><br>
          <label for="create_password">Password (min. 8):</label>
            <input type="password" id="create_password" name="password" minlength="8" required><br>
            
          <div class="modal-actions">
            <input type="submit" class="button3" value="Create an Account">
            <button type="button" class="button3" onclick="showLoginModal()">Login</button>
          </div>
        </form>
        <div id="create_response"><br></div>
       
        `);
    }

    function sendForm(url, formId, outId){
      const out = document.getElementById(outId);
      out.textContent = "Please wait...";

      fetch(url, {
        method: "POST",
        body: new FormData(document.getElementById(formId))
      })
        .then(response => {
          if(!response.ok) throw new Error("HTTP " + response.status);
          return response.json();
        })
        .then(data => {
          out.textContent = data.message;
          if(data.success) setTimeout(() => location.reload(), 600);
        })
        .catch(error => {
          console.error("Some troubles: ", error);
          out.textContent = "Something went wrong... Please try again!";
        });
    }

    function loginUser() {
      sendForm("login.php", "loginForm", "login_response");
      return false;
    }

    function createUser(){
      sendForm("createUsers.php", "createForm", "create_response");
      return false;
    }

    function logoutUser(){
      fetch("logout.php", {
        method: "POST"
      })
      .then(r => r.json())
      .then(() => location.reload())
      .catch(err => console.error("Logout error:", err));
    }

    let showModalImages = () => {
   let modal = document.getElementById("image_modal");
   modal.style.display = "block"; 
   document.getElementById("backdrop").style.display = "block";

//    modal_header = 
//    '<img src="db_images/avatar.jpg" alt="tst avatar" width="100px"><br>CHOOSE AVATAR' + 
//    '<span class="close cursor" onclick="closeImageModal()">&times;</span><br><div class="modal-content">';

//    modal_content = '<div class="image_grid" id="imageGrid"></div>';
//    modal.innerHTML = modal_header + modal_content;
//    const imageGrid = document.getElementById("imageGrid");

modal.innerHTML = '<h2 class="modal-title">Choose Your Avatar</h2>' + 
                '<span class="close cursor" onclick="closeImageModal()">&times;</span><br>'+
                '<div class="modal-content">'+
                    '<div class="image_grid" id="imageGrid"></div></div>';
    const imageGrid = document.getElementById("imageGrid");

   
//Fetch images from a php script
fetch("getImages.php")
  .then(response => response.json())
  .then(data => {
    // console.log("SCRIPT.JS HAS LOADED");
    // data.forEach((image, index) => {
    //     const imageDiv = document.createElement("div");
    //     const img = document.createElement("img");
    //     img.src = "db_images/" + image;
        if(data.length === 0){
            imageGrid.innerHTML = "<p> No avatars found. </p>";
            return;
        }
        data.forEach(item => {
            const img = document.createElement("img");
            img.src = "images/avatars/" + item.name + "?v=" + item.v;
            img.alt = item.name;


        img.onclick = () => {
            fetch("set_avatar.php?avatar=" + encodeURIComponent(item.name))
                .then(response => {
                    if (!response.ok) throw new Error("Could not save the avatar");
                    return response.text();
                })
                .then(html => {
                    document.getElementById("avatarimage").innerHTML = html;
                    closeImageModal();
                })
                .catch(error => console.error("Error:",error));
        // img.onclick = function() {
        //     console.log("SCRIPT.JS HAS LOADED");
        //     fetch("set_avatar_cookie.php?avatar=" + encodeURIComponent(image))
        //     .then(response => response.text())
        //     .then(data => {
        //         document.getElementById("avatarimage").innerHTML = data;
        //     })
        //     .catch(error => console.error("Error: ", error));
        };
    imageGrid.appendChild(img);
    // imageGrid.appendChild(imageDiv);    

    });
  })
  .catch(error => console.error("Error fetching image data:", error));

}

let closeImageModal = () => {
   let modal = document.getElementById("image_modal");
   modal.style.display = "none"; 
   document.getElementById("backdrop").style.display = "none";

}


// footer modals
document.querySelectorAll('[data-modal]').forEach(link => {
  link.addEventListener("click", e => {
    e.preventDefault();
    document.getElementById(link.dataset.modal).style.display = "block";
  });
});

document.querySelectorAll('.footer_modal').forEach(modal => {
  modal.querySelector('.close').addEventListener('click', () =>{
    modal.style.display = 'none';
  });
  //close the modal when the user clicks the are outside the modal
  modal.addEventListener("click", e => {
    if (e.target === modal) modal.style.display = 'none';
  });
});
