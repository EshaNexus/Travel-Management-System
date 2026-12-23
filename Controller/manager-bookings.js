function viewBooking(button) {
    var row = button.closest("tr");
    var id = row.cells[0].innerText;
    var customer = row.cells[1].innerText;
    var packageName = row.cells[2].innerText;
    var date = row.cells[3].innerText;
    var booking = row.cells[4].innerText;
    var payment = row.cells[5].innerText;
    alert(
        "Booking ID: " + id +
        "\nCustomer: " + customer +
        "\nPackage: " + packageName +
        "\nDate: " + date +
        "\nBooking Status: " + booking +
        "\nPayment: " + payment
    );
}
function confirmBooking(button) {
    var row = button.closest("tr");
    var bookingStatus = row.cells[4].querySelector(".status");
    if (bookingStatus.innerText == "Confirmed") {
        alert("This booking is already confirmed.");
    } else {
        bookingStatus.innerText = "Confirmed";
        bookingStatus.className = "status confirmed";
        alert("Booking confirmed successfully!");
    }
}
function removeBooking(button) {
    var row = button.closest("tr");
    var answer = confirm("Are you sure you want to remove this booking?");
    if (answer == true) {
        row.remove();
        alert("Booking removed successfully!");
    }
}
function logout() {
    window.location.href = "../Model/logout.php";
}