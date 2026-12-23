function loadOrder(done) {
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
    xhttp.open("GET", "../Model/payment-data.php", true);
    xhttp.send();
}

function sendPayment(form, done) {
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
    xhttp.open("POST", "../Model/payment.php", true);
    xhttp.send(form);
}
