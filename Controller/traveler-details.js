function getTraveler() {
    var id = document.getElementById("booking").value;
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            var data = JSON.parse(this.responseText);
            if (data.error) {
                document.getElementById("msg").textContent = data.error;
                document.getElementById("tName").textContent = "--";
                document.getElementById("tPhone").textContent = "--";
                document.getElementById("tPeople").textContent = "--";
                document.getElementById("tHotel").textContent = "--";
                document.getElementById("tMeal").textContent = "--";
                document.getElementById("tTransport").textContent = "--";
                document.getElementById("tActivities").textContent = "--";
                document.getElementById("tRequirements").textContent = "--";
            } else {
                document.getElementById("msg").textContent = "";
                document.getElementById("tName").textContent = data.name;
                document.getElementById("tPhone").textContent = data.phone;
                document.getElementById("tPeople").textContent = data.people;
                document.getElementById("tHotel").textContent = data.hotel;
                document.getElementById("tMeal").textContent = data.meal;
                document.getElementById("tTransport").textContent = data.transport;
                document.getElementById("tActivities").textContent = data.activities;
                document.getElementById("tRequirements").textContent = data.requirements;
            }
        }
    };
    xhttp.open("GET", "../Model/traveler_json.php?id=" + id, true);
    xhttp.send();
}
function saveChecklist() {
    var items = ["hotel", "meals", "transport", "pickup", "activities"];
    var done = 0;
    for (var i = 0; i < items.length; i++) {
        if (document.getElementById(items[i]).checked) {
            done++;
        }
    }
    alert("Checklist saved successfully! " + done + " of " + items.length + " arrangements are done.");
}
function logout() {
    window.location.href = "../Model/logout.php";
}
