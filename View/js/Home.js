document.getElementById("searchForm").onsubmit = function() {

    var text = document.getElementById("searchText").value.trim();

    var errorBox = document.getElementById("error");

    errorBox.innerHTML = "";

    if (text == "") {

        errorBox.innerHTML = "Please type a destination name.";

        return false;

    }

    if (text.length < 2) {

        errorBox.innerHTML = "Destination name must be at least 2 letters.";

        return false;

    }

    if (/[^A-Za-z ]/.test(text)) {

        errorBox.innerHTML = "Destination name can contain only letters and spaces.";

        return false;

    }

    return true;

};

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
