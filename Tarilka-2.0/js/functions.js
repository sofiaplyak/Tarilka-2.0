
    // function openModal(html){
    //   const modal = document.getElementById("login_modal");
    //   modal.innerHTML = html;
    //   modal.style.display = "block";
    //   document.getElementById("backdrop").style.display = "block";
    // }

    // function closeModal(){
    //   document.getElementById("login_modal").style.display = "none";
    //   document.getElementById("backdrop").style.display = "none";
    // }

    // function showLoginModal() {
    //   openModal(`
    //     <img src="images/logo.png" alt="Tarilka" width="120" onerror="this.remove()">
    //     <span class="close" onclick="closeModal()">&times;</span>
    //     <form id="loginForm" onsubmit="return loginUser()">
    //       <label for="login_full_name">Full name or email:</label><br>
    //         <input type="text" id="login_full_name" name="full_name" required><br>
    //       <label for="login_password">Password:</label><br>
    //         <input type="password" id="login_password" name="password" required><br>
    //         <input type="submit" value="Login">
    //     </form>
    //     <div id="login_response"><br></div>
    //     <button type="button" class="btn-book button3" onclick="showCreateUserModal()">Create User</button>
    //     `);
    // }

    // function showCreateUserModal(){
    //   openModal(`
    //   <img src="images/logo.png" alt="Tarilka" width="120" onerror="this.remove()">
    //     <span class="close" onclick="closeModal()">&times;</span>
    //     <form id="createForm" onsubmit="return createUser()">
    //       <label for="create_full_name">Full Name:</label><br>
    //         <input type="text" id="create_full_name" name="full_name" required><br>
    //       <label for="create_email">Email:</label><br>
    //         <input type="email" id="create_email" name="email" required><br>
    //       <label for="create_phone">Phone:</label><br>
    //         <input type="tel" id="create_phone" name="phone"><br>
    //       <label for="create_password">Password (min. 8):</label><br>
    //         <input type="password" id="create_password" name="password" minlength="8" required><br>
    //         <input type="submit" value="Create an Account">
    //     </form>
    //     <div id="create_response"><br></div>
    //     <button type="button" class="btn-book button3" onclick="showLoginModal()">Login</button>
    //     `);
    // }

    // function sendForm(url, formId, outId){
    //   const out = document.getElementById(outId);
    //   out.textContent = "Please wait...";

    //   fetch(url, {
    //     method: "POST",
    //     body: new FormData(document.getElementById(formId))
    //   })
    //     .then(response => {
    //       if(!response.ok) throw new Error("HTTP " + response.status);
    //       return response.json();
    //     })
    //     .then(data => {
    //       out.textContent = data.message;
    //       if(data.success) setTimeout(() => location.reload(), 600);
    //     })
    //     .catch(error => {
    //       console.error("Some troubles: ", error);
    //       out.textContent = "Something went wrong... Please try again!";
    //     });
    // }

    // function loginUser() {
    //   sendForm("login.php", "loginForm", "login_response");
    //   return false;
    // }

    // function createUser(){
    //   sendForm("createUsers.php", "createForm", "create_response");
    //   return false;
    // }

    // function logoutUser(){
    //   fetch("logout.php", {
    //     method: "POST"
    //   })
    //   .then(r => r.json())
    //   .then(() => location.reload())
    //   .catch(err => console.error("Logout error:", err));
    // }