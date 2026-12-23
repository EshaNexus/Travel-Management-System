document.getElementById("filterForm").onsubmit = function() {

    var destination = document.getElementById("destination").value;

    var price = document.getElementById("price").value;

    var duration = document.getElementById("duration").value;

    var boxes = document.getElementsByName("activity[]");

    var errorBox = document.getElementById("message");

    errorBox.innerHTML = "";

    if (destination != "" && destination != "Cox Bazar" && destination != "Sajek" && destination != "Sylhet" && destination != "Bandarban" && destination != "Sundarbans" && destination != "Saint Martin") {

        errorBox.innerHTML = "Please choose a valid destination.";

        return false;

    }

    if (price != "" && price != "Low" && price != "Medium" && price != "High") {

        errorBox.innerHTML = "Please choose a valid price range.";

        return false;

    }

    if (duration != "" && duration != "2 days" && duration != "3 days" && duration != "4 days or more") {

        errorBox.innerHTML = "Please choose a valid duration.";

        return false;

    }

    for (var i = 0; i < boxes.length; i++) {

        if (boxes[i].checked && boxes[i].value != "Riding" && boxes[i].value != "Bungee jumping" && boxes[i].value != "Paragliding") {

            errorBox.innerHTML = "Please choose valid activities only.";

            return false;

        }

    }

    // the search is done with AJAX, so the page is not reloaded
    loadPackages(destination, price, duration, boxes);

    return false;

};

// AJAX: ask package_json.php for the packages, then show them as cards
function loadPackages(destination, price, duration, boxes) {

    var errorBox = document.getElementById("message");

    var countText = document.getElementById("countText");

    var cardGrid = document.getElementById("cardGrid");

    // the filters are sent in the address (GET)
    var url = "../../Controller/package_json.php?destination=" + encodeURIComponent(destination) + "&price=" + encodeURIComponent(price) + "&duration=" + encodeURIComponent(duration);

    for (var i = 0; i < boxes.length; i++) {

        if (boxes[i].checked) {

            url += "&" + encodeURIComponent("activity[]") + "=" + encodeURIComponent(boxes[i].value);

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

            countText.innerHTML = "Showing " + data.count + " of " + data.total + " packages";

            var cards = "";

            if (data.count == 0) {

                cards = "<p class=\"message\">No package matches your filters. Try other filters.</p>";

            }

            // one card for each package: use the values with a dot
            for (var j = 0; j < data.packages.length; j++) {

                var p = data.packages[j];

                cards += "<article class=\"card\">" +
                    "<figure class=\"photo\">" +
                    "<figcaption>Photo</figcaption>" +
                    "<img src=\"../images/" + p.image + "\" alt=\"" + p.name + " in " + p.destination + "\" onerror=\"this.style.display='none'\">" +
                    "</figure>" +
                    "<h3>" + p.name + "</h3>" +
                    "<p>" + p.destination + " | " + p.days + " days, hotel + meals</p>" +
                    "<p>Tk " + p.price_text + " per person</p>" +
                    "<div class=\"actions\">" +
                    "<a href=\"../php/package-details.php?id=" + p.id + "\" class=\"btn btn-outline\">Details</a>" +
                    "<a href=\"../php/package-details.php?id=" + p.id + "#bookingForm\" class=\"btn\">Book now</a>" +
                    "</div>" +
                    "</article>";

            }

            cardGrid.innerHTML = cards;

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
