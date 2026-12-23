const form = document.getElementById("loginForm");

document.getElementById("showPassword").addEventListener("change", function () {
  let password = document.getElementById("password");
  password.type = this.checked ? "text" : "password";
});

// Quick browser-side checks. The real login check + the 3-attempt lock now happen in login.php (server).
form.addEventListener("submit", function (event) {
  event.preventDefault();
  clearErrors();

  let role = document.querySelector('input[name="role"]:checked');
  let username = document.getElementById("username");
  let password = document.getElementById("password");

  let valid = true;

  if (role === null) {
    document.getElementById("roleError").innerHTML = "Please select who you are.";
    valid = false;
  }

  if (username.value.trim() === "") {
    showError(username, "usernameError", "Username is required.");
    valid = false;
  } else if (username.value.trim().length < 3) {
    showError(username, "usernameError", "Username must be at least 3 characters.");
    valid = false;
  } else {
    showSuccess(username);
  }

  if (password.value === "") {
    showError(password, "passwordError", "Password is required.");
    valid = false;
  } else if (password.value.length < 6) {
    showError(password, "passwordError", "Password must be at least 6 characters.");
    valid = false;
  } else {
    showSuccess(password);
  }

  if (valid === false) {
    return;
  }

  form.submit();   // send to login.php
});

function showError(input, errorId, message) {
  input.classList.add("errorBorder");
  input.classList.remove("successBorder");
  document.getElementById(errorId).innerHTML = message;
}

function showSuccess(input) {
  input.classList.remove("errorBorder");
  input.classList.add("successBorder");
}

function clearErrors() {
  let errors = document.querySelectorAll(".error");
  errors.forEach(function (item) {
    item.innerHTML = "";
  });

  let fields = document.querySelectorAll("input");
  fields.forEach(function (field) {
    field.classList.remove("errorBorder");
    field.classList.remove("successBorder");
  });
}
