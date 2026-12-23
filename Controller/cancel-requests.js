function confirmRequest(action) {
    var answer = confirm("Are you sure you want to " + action + " this cancellation request?");
    if (answer) {
        alert("Your " + action + " request is confirmed. Further processing is not available yet.");
    }
}
function logout() {
    var answer = confirm("Are you sure you want to logout?");
    if (answer) {
        window.location.href = "../Model/logout.php";
    }
}
