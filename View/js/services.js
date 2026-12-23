document.getElementById("searchForm").onsubmit = function() {

    var text = document.getElementById("searchBox").value.trim();

    var errorBox = document.getElementById("searchError");

    errorBox.innerHTML = "";

    if (text != "" && text.length < 2) {

        errorBox.innerHTML = "Search text must be at least 2 characters.";

        return false;

    }

    if (/[^A-Za-z0-9 \/-]/.test(text)) {

        errorBox.innerHTML = "Search text can contain only letters, numbers and spaces.";

        return false;

    }

    return true;

};

document.getElementById("servicesForm").onsubmit = function() {

    var hotel = document.querySelector('input[name="hotel"]:checked');

    var transport = document.querySelector('input[name="transport"]:checked');

    var meal = document.querySelector('input[name="meal"]:checked');

    var errorBox = document.getElementById("selectionError");

    errorBox.innerHTML = "";

    if (hotel == null && transport == null && meal == null) {

        errorBox.innerHTML = "Please select at least one hotel, transport or meal.";

        return false;

    }

    return true;

};

var subLinks = document.querySelectorAll(".sub-menu a");

for (var s = 0; s < subLinks.length; s++) {

    subLinks[s].onclick = function() {

        var id = this.getAttribute("href").split("#")[1];

        var section = document.getElementById(id);

        if (section) {

            window.scrollTo(0, section.offsetTop - 84);

        }

        return false;

    };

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
