function loadBookings(done) {
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            var data = JSON.parse(this.responseText);
            if (data.login) {
                location.href = "index.html";
            } else {
                done(data);
            }
        }
    };
    xhttp.open("GET", "../Model/dashboard.php", true);
    xhttp.send();
}

function sendCancel(form, done) {
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            var data = JSON.parse(this.responseText);
            if (data.login) {
                location.href = "index.html";
            } else {
                done(data);
            }
        }
    };
    xhttp.open("POST", "../Model/cancel.php", true);
    xhttp.send(form);
}

function sendProfile(form, done) {
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            var data = JSON.parse(this.responseText);
            if (data.login) {
                location.href = "index.html";
            } else {
                done(data);
            }
        }
    };
    xhttp.open("POST", "../Model/profile.php", true);
    xhttp.send(form);
}
