document.getElementById("registerForm").onsubmit = function() {

    var name = document.getElementById("name").value.trim();

    var phone = document.getElementById("phone").value.trim();

    var email = document.getElementById("email").value.trim();

    var password = document.getElementById("password").value;

    var confirmPassword = document.getElementById("confirm-password").value;

    var nameError = document.getElementById("nameError");

    var phoneError = document.getElementById("phoneError");

    var emailError = document.getElementById("emailError");

    var passwordError = document.getElementById("passwordError");

    var confirmError = document.getElementById("confirmError");

    var ok = true;

    nameError.innerHTML = "";

    phoneError.innerHTML = "";

    emailError.innerHTML = "";

    passwordError.innerHTML = "";

    confirmError.innerHTML = "";

    if (name == "") {

        nameError.innerHTML = "Please enter your name.";

        ok = false;

    } else if (name.length < 3 || name.length > 50) {

        nameError.innerHTML = "Name must be 3 to 50 characters.";

        ok = false;

    } else if (/^[a-zA-Z .'-]+$/.test(name) == false) {

        nameError.innerHTML = "Only letters, spaces, dot, apostrophe and hyphen are allowed.";

        ok = false;

    }

    if (phone == "") {

        phoneError.innerHTML = "Please enter your phone number.";

        ok = false;

    } else if (/^01[3-9][0-9]{8}$/.test(phone) == false) {

        phoneError.innerHTML = "Phone must be 11 digits and start with 013 to 019.";

        ok = false;

    }

    if (email == "") {

        emailError.innerHTML = "Please enter your email.";

        ok = false;

    } else if (/^[^@ ]+@[^@ ]+\.[^@ ]+$/.test(email) == false) {

        emailError.innerHTML = "Email is not valid (example: name@gmail.com).";

        ok = false;

    }

    if (password == "") {

        passwordError.innerHTML = "Please enter a password.";

        ok = false;

    } else if (password.length < 8) {

        passwordError.innerHTML = "Password must be at least 8 characters.";

        ok = false;

    } else if (/[A-Z]/.test(password) == false) {

        passwordError.innerHTML = "Password must have at least one capital letter (A-Z).";

        ok = false;

    } else if (/[a-z]/.test(password) == false) {

        passwordError.innerHTML = "Password must have at least one small letter (a-z).";

        ok = false;

    } else if (/[0-9]/.test(password) == false) {

        passwordError.innerHTML = "Password must have at least one number (0-9).";

        ok = false;

    } else if (/[^A-Za-z0-9]/.test(password) == false) {

        passwordError.innerHTML = "Password must have at least one special character (@, #, $, ! etc).";

        ok = false;

    }

    if (confirmPassword == "") {

        confirmError.innerHTML = "Please confirm your password.";

        ok = false;

    } else if (password != confirmPassword) {

        confirmError.innerHTML = "Password and Confirm Password do not match.";

        ok = false;

    }

    return ok;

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

document.getElementById("toggleConfirm").onclick = function() {

    var confirmBox = document.getElementById("confirm-password");

    if (confirmBox.type == "password") {

        confirmBox.type = "text";

        this.innerHTML = "Hide";

    } else {

        confirmBox.type = "password";

        this.innerHTML = "Show";

    }

};
