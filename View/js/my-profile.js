document.getElementById("profileForm").onsubmit = function() {

    var name = document.getElementById("name").value.trim();

    var phone = document.getElementById("phone").value.trim();

    var email = document.getElementById("email").value.trim();

    var errorBox = document.getElementById("profileError");

    errorBox.innerHTML = "";

    if (name == "") {

        errorBox.innerHTML = "Please enter your name.";

        return false;

    }

    if (name.length < 3 || name.length > 50) {

        errorBox.innerHTML = "Name must be 3 to 50 characters.";

        return false;

    }

    if (/^[a-zA-Z .'-]+$/.test(name) == false) {

        errorBox.innerHTML = "Only letters, spaces, dot, apostrophe and hyphen are allowed.";

        return false;

    }

    if (phone == "") {

        errorBox.innerHTML = "Please enter your phone number.";

        return false;

    }

    if (/^01[3-9][0-9]{8}$/.test(phone) == false) {

        errorBox.innerHTML = "Phone must be 11 digits and start with 013 to 019.";

        return false;

    }

    if (email == "") {

        errorBox.innerHTML = "Please enter your email.";

        return false;

    }

    if (/^[^@ ]+@[^@ ]+\.[^@ ]+$/.test(email) == false) {

        errorBox.innerHTML = "Email is not valid (example: name@gmail.com).";

        return false;

    }

    return true;

};

// AJAX: when the email box is changed, ask email_json.php if the email is free
document.getElementById("email").onchange = function() {

    var email = this.value.trim();

    var emailError = document.getElementById("emailError");

    emailError.innerHTML = "";

    if (email == "") {

        return;

    }

    var xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function() {

        if (this.readyState == 4 && this.status == 200) {

            // turn the JSON text into a JavaScript object
            var data = JSON.parse(this.responseText);

            if (data.error) {

                emailError.style.color = "";

                emailError.innerHTML = data.error;

            } else if (data.available) {

                emailError.style.color = "green";

                emailError.innerHTML = "This email is available.";

            } else {

                emailError.style.color = "";

                emailError.innerHTML = "This email is already used by another account.";

            }

        }

    };

    xhttp.open("GET", "../../Controller/email_json.php?email=" + encodeURIComponent(email), true);

    xhttp.send();

};

document.getElementById("passwordForm").onsubmit = function() {

    var currentPassword = document.getElementById("current-password").value;

    var newPassword = document.getElementById("new-password").value;

    var confirmPassword = document.getElementById("confirm-password").value;

    var errorBox = document.getElementById("passwordError");

    errorBox.innerHTML = "";

    if (currentPassword == "") {

        errorBox.innerHTML = "Please enter your current password.";

        return false;

    }

    if (newPassword == "") {

        errorBox.innerHTML = "Please enter your new password.";

        return false;

    }

    if (newPassword.length < 8) {

        errorBox.innerHTML = "Password must be at least 8 characters.";

        return false;

    }

    if (/[A-Z]/.test(newPassword) == false) {

        errorBox.innerHTML = "Password must have at least one capital letter (A-Z).";

        return false;

    }

    if (/[a-z]/.test(newPassword) == false) {

        errorBox.innerHTML = "Password must have at least one small letter (a-z).";

        return false;

    }

    if (/[0-9]/.test(newPassword) == false) {

        errorBox.innerHTML = "Password must have at least one number (0-9).";

        return false;

    }

    if (/[^A-Za-z0-9]/.test(newPassword) == false) {

        errorBox.innerHTML = "Password must have at least one special character (@, #, $, ! etc).";

        return false;

    }

    if (newPassword == currentPassword) {

        errorBox.innerHTML = "New password must be different from the current password.";

        return false;

    }

    if (confirmPassword == "") {

        errorBox.innerHTML = "Please confirm your new password.";

        return false;

    }

    if (newPassword != confirmPassword) {

        errorBox.innerHTML = "New Password and Confirm Password do not match.";

        return false;

    }

    return true;

};

function goBack(fallbackPage) {

    if (window.history.length > 1) {

        window.history.back();

    } else {

        window.location.href = fallbackPage;

    }

}

function logout() {

    var answer = confirm("Are you sure you want to logout?");

    if (answer == true) {

        window.location.href = "../../Controller/logout.php";

    }

}
