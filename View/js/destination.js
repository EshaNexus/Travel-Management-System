document.getElementById("searchForm").onsubmit = function() {

    var text = document.getElementById("searchBox").value.trim();

    var type = document.getElementById("typeBox").value;

    var errorBox = document.getElementById("message");

    errorBox.innerHTML = "";

    if (text != "" && text.length < 2) {

        errorBox.innerHTML = "Destination name must be at least 2 letters.";

        return false;

    }

    if (/[^A-Za-z ]/.test(text)) {

        errorBox.innerHTML = "Destination name can contain only letters and spaces.";

        return false;

    }

    if (type != "All" && type != "Beach" && type != "Hills" && type != "Tea garden" && type != "Forest" && type != "Island") {

        errorBox.innerHTML = "Please choose a valid destination type.";

        return false;

    }

    // the search is done with AJAX, so the page is not reloaded
    loadDestinations(text, type);

    return false;

};

// Choosing a type starts the same search (same checks as the Search button)
document.getElementById("typeBox").onchange = function() {

    document.getElementById("searchForm").onsubmit();

};

// AJAX: ask destination_json.php for the destinations, then show them as cards
function loadDestinations(text, type) {

    var errorBox = document.getElementById("message");

    var cardRow = document.getElementById("cardRow");

    var xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function() {

        if (this.readyState == 4 && this.status == 200) {

            // turn the JSON text into a JavaScript object
            var data = JSON.parse(this.responseText);

            if (data.error) {

                errorBox.innerHTML = data.error;

                return;

            }

            var cards = "";

            if (data.count == 0) {

                cards = "<p class=\"empty\">No destination found. Try another name or type.</p>";

            }

            // one card for each destination: use the values with a dot
            for (var i = 0; i < data.destinations.length; i++) {

                var d = data.destinations[i];

                cards += "<article class=\"card\">" +
                    "<figure class=\"photo\">" +
                    "<figcaption>" + d.name + "</figcaption>" +
                    "<img src=\"../images/" + d.image + "\" alt=\"" + d.name + " - " + d.type + "\" onerror=\"this.style.display='none'\">" +
                    "</figure>" +
                    "<h3>" + d.name + "</h3>" +
                    "<p class=\"type\">" + d.type_upper + "</p>" +
                    "<p>" + d.description + "</p>" +
                    "<a href=\"../php/package.php?destination=" + d.link + "\" class=\"btn btn-outline\">View packages</a>" +
                    "</article>";

            }

            cardRow.innerHTML = cards;

        }

    };

    xhttp.open("GET", "../../Controller/destination_json.php?search=" + encodeURIComponent(text) + "&type=" + encodeURIComponent(type), true);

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
