var bookingForm = document.getElementById("bookingForm");

// The form is not on the page when the package id is wrong
if (bookingForm != null) {

    bookingForm.onsubmit = function() {

        var packageId = document.getElementById("packageId").value;

        var boxes = document.getElementsByName("extras[]");

        var errorBox = document.getElementById("bookingError");

        errorBox.innerHTML = "";

        if (packageId == "" || isNaN(packageId) || Number(packageId) < 1) {

            errorBox.innerHTML = "Package is not valid. Please go back and choose a package.";

            return false;

        }

        for (var i = 0; i < boxes.length; i++) {

            if (boxes[i].checked && boxes[i].value != "Riding" && boxes[i].value != "Bungee jumping" && boxes[i].value != "Paragliding") {

                errorBox.innerHTML = "Please choose valid extra activities only.";

                return false;

            }

        }

        return true;

    };

}

// The price line changes when an extra activity is ticked (AJAX)
var extraBoxes = document.getElementsByName("extras[]");

for (var k = 0; k < extraBoxes.length; k++) {

    extraBoxes[k].onclick = function() {

        showPrice();

    };

}

// AJAX: ask price_json.php for the price, then change the price line
function showPrice() {

    var packageId = document.getElementById("packageId").value;

    var boxes = document.getElementsByName("extras[]");

    var errorBox = document.getElementById("bookingError");

    var totalText = document.getElementById("totalText");

    // the chosen extras are sent in the address (GET)
    var url = "../../Controller/price_json.php?id=" + encodeURIComponent(packageId);

    for (var i = 0; i < boxes.length; i++) {

        if (boxes[i].checked) {

            url += "&" + encodeURIComponent("extra[]") + "=" + encodeURIComponent(boxes[i].value);

        }

    }

    var xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function() {

        if (this.readyState == 4 && this.status == 200) {

            // turn the JSON text into a JavaScript object
            var data = JSON.parse(this.responseText);

            if (data.error) {

                errorBox.innerHTML = data.error;

                return;

            }

            errorBox.innerHTML = "";

            if (data.extras == 0) {

                totalText.innerHTML = "Package price: Tk " + data.base_text + " per person";

            } else {

                totalText.innerHTML = "Package price: Tk " + data.base_text + " + extras Tk " + data.extras_text + " = Tk " + data.total_text + " per person";

            }

        }

    };

    xhttp.open("GET", url, true);

    xhttp.send();

}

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
