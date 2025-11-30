document.addEventListener("DOMContentLoaded", function() {
  const loginForm = document.getElementById("loginForm");
  const usernameInput = document.getElementById("username");
  const passwordInput = document.getElementById("password");
  const submitButton = document.getElementById("loginBtn");
  const messageDiv = document.getElementById("message");

  submitButton.addEventListener("click", function(event) {
    event.preventDefault(); 

    const username = usernameInput.value.trim();
    const password = passwordInput.value.trim();

    messageDiv.className = "";
    messageDiv.textContent = "";

    if (username === "Rahmah" && password === "162189") {
      messageDiv.textContent = "Login successful!";
      messageDiv.classList.add("msg-success");
          
sessionStorage.setItem("loggedIn", "true");

      setTimeout(function() {
        window.location.href = "info.html"; 
      }, 1500);

    } else {
      messageDiv.textContent = "Incorrect username or password!";
      messageDiv.classList.add("msg-error");
      messageDiv.classList.add("shake"); 
    
      setTimeout(() => messageDiv.classList.remove("shake"), 400);
    }
  });
});
