var profile = document.getElementById("profile");

function loadData() {
    loadBookings(function (data) {
                var rows = "<tr><th>Package</th><th>Date</th><th>Status</th><th>Action</th></tr>";
                var paid = "<tr><th>Invoice</th><th>Method</th><th>Amount</th></tr>";
                for (var i = 0; i < data.bookings.length; i++) {
                    var b = data.bookings[i];
                    var link = "<a href='invoice.html?id=" + b.id + "'>";
                    var button = "";
                    if (data.canCancel.indexOf(b.status) > -1) {
                        button = "<button type='button' onclick='cancelBooking(" + b.id + ")'>Request cancel</button>";
                    }
                    rows += "<tr><td>" + link + b.package + "</a></td><td>" + b.travel_date + "</td><td><span class='tag " +
                        b.status + "'>" + b.status + "</span></td><td>" + button + "</td></tr>";
                    paid += "<tr><td>" + link + "#" + b.id + "</a></td><td>" + b.method + "</td><td>Tk " + b.total + "</td></tr>";
                }
                document.getElementById("bookings").innerHTML = rows;
            if (data.last_visit) {
                document.getElementById("msg").innerHTML = "Last visit: " + data.last_visit;
            }
                document.getElementById("payments").innerHTML = paid;
                document.getElementsByName("name")[0].value = data.profile.full_name;
                document.getElementsByName("phone")[0].value = data.profile.phone;
                document.getElementsByName("email")[0].value = data.profile.email;
});
}

function cancelBooking(id) {
    var form = new FormData();
    form.append("id", id);
    sendCancel(form, function (data) {
            loadData();
    });
}

profile.onsubmit = function () {
    sendProfile(new FormData(profile), function (data) {
            var text = "";
            for (var key in data.errors) {
                text += data.errors[key] + "<br>";
            }
            document.getElementById("msg").innerHTML = text || "Profile saved.";
    });
    return false;
};

var links = document.querySelectorAll(".side a");
for (var k = 0; k < 3; k++) {
    links[k].onclick = function () {
        for (var m = 0; m < 3; m++) {
            links[m].className = "";
        }
        this.className = "active";
        document.getElementById("paid").hidden = this.hash != "#paid";
        document.getElementById("list").hidden = this.hash == "#paid";
    };
}

loadData();
