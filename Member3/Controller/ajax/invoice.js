function loadInvoice(url, done) {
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
    xhttp.open("GET", url, true);
    xhttp.send();
}
