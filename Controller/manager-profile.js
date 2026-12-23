document.getElementById("profileForm").onsubmit = function() {
    var name = document.getElementById("name").value;
    var email = document.getElementById("email").value;
    var phone = document.getElementById("phone").value;
    var errorBox = document.getElementById("profileError");
    errorBox.innerHTML = "";
    if (name.trim() == "") {
        errorBox.innerHTML = "Please enter your name.";
        return false;
    }
    if (phone.trim() == "") {
        errorBox.innerHTML = "Please enter your phone number.";
        return false;
    }
    if (isNaN(phone) || phone.length != 11) {
        errorBox.innerHTML = "Phone number must be 11 digits.";
        return false;
    }
    if (email.trim() == "") {
        errorBox.innerHTML = "Please enter your email.";
        return false;
    }
    if (email.indexOf("@") == -1 || email.indexOf(".") == -1) {
        errorBox.innerHTML = "Email is not valid.";
        return false;
    }
    alert("Profile updated successfully!");
    return true;
};
document.getElementById("passwordForm").onsubmit = function() {
    var currentPassword = document.getElementById("currentPassword").value;
    var newPassword = document.getElementById("newPassword").value;
    var confirmPassword = document.getElementById("confirmPassword").value;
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
    if (confirmPassword == "") {
        errorBox.innerHTML = "Please confirm your new password.";
        return false;
    }
    if (newPassword != confirmPassword) {
        errorBox.innerHTML = "New password and confirm password do not match.";
        return false;
    }
    if (currentPassword == newPassword) {
        errorBox.innerHTML = "New password must be different from current password.";
        return false;
    }
    alert("Password updated successfully!");
    document.getElementById("passwordForm").reset();
    return false;
};
function logout() {
    var answer = confirm("Are you sure you want to logout?");
    if (answer == true) {
        alert("You have successfully logged out.");
        window.location.href = "../Model/logout.php";
    }
}
