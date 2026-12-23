function updateSchedule() {
    var booking = document.getElementById("booking").value;
    var date = document.getElementById("date").value;
    var notes = document.getElementById("notes").value;
    if (booking == "" || date == "" || notes == "") {
        alert("Please fill in all the fields!");
    } else {
        var row = document.querySelector('tr[data-id="' + booking + '"]');
        var departure = new Date(date);
        row.querySelector(".departure").innerText = departure.toLocaleString();
        row.querySelector(".status").innerText = "Updated";
        row.querySelector(".status").className = "status updated";
        alert("Trip schedule updated successfully!");
        document.getElementById("booking").value = "";
        document.getElementById("date").value = "";
        document.getElementById("notes").value = "";
    }
}
function editSchedule(button) {
    var row = button.closest("tr");
    document.getElementById("booking").value = row.dataset.id;
    alert("You can now update this trip schedule.");
}
function logout() {
    window.location.href = "../Model/logout.php";
}
