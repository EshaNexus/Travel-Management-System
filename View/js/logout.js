// Logout page: counts down 5 seconds, then opens the sign in page.
// The same file is used by View/html/logout.html and Controller/logout.php
// (the "Sign in again" link already has the correct page name).

var seconds = 5;

var countBox = document.getElementById("count");

var countText = document.getElementById("countText");

var signinLink = document.getElementById("signinLink");

var stopButton = document.getElementById("stopBtn");

var timer = setInterval(function() {

    seconds = seconds - 1;

    countBox.innerHTML = seconds;

    if (seconds <= 0) {

        clearInterval(timer);

        window.location.href = signinLink.getAttribute("href");

    }

}, 1000);

stopButton.onclick = function() {

    clearInterval(timer);

    countText.innerHTML = "Automatic redirect is stopped.";

    this.style.display = "none";

};
