document.getElementById("signinForm").onsubmit = function() {

    var email = document.getElementById("email").value.trim();

    var password = document.getElementById("password").value;

    var role = document.querySelector('input[name="role"]:checked');

    var emailError = document.getElementById("emailError");

    var passwordError = document.getElementById("passwordError");

    emailError.innerHTML = "";

    passwordError.innerHTML = "";

    if (role == null) {

        alert("Please select a role.");

        return false;

    }

    if (email == "") {

        emailError.innerHTML = "Email is required.";

        return false;

    }

    if (/^[^@ ]+@[^@ ]+\.[^@ ]+$/.test(email) == false) {

        emailError.innerHTML = "Enter a valid email address.";

        return false;

    }

    if (password == "") {

        passwordError.innerHTML = "Password is required.";

        return false;

    }

    return true;

};

document.getElementById("togglePass").onclick = function() {

    var passwordBox = document.getElementById("password");

    if (passwordBox.type == "password") {

        passwordBox.type = "text";

        this.innerHTML = "Hide";

    } else {

        passwordBox.type = "password";

        this.innerHTML = "Show";

    }

};

document.getElementById("forgotLink").onclick = function() {

    alert("Password reset is not available. Please contact the admin.");

    return false;

};
