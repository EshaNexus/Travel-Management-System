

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
