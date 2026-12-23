var form = document.getElementById("form");

function showFields() {
    var names = ["bKash", "Card", "Cash"];
    var radios = document.getElementsByName("method");
    for (var i = 0; i < names.length; i++) {
        document.getElementById(names[i]).hidden = !radios[i].checked;
    }
}
form.onchange = showFields;

loadOrder(function (data) {
            var radios = document.getElementsByName("method");
            for (var i = 0; i < radios.length; i++) {
                if (radios[i].value == data.last_method) {
                    radios[i].checked = true;
                }
            }
            showFields();

            var b = data.draft;
            if (b) {
                document.getElementById("order").innerHTML = "<b>" + b.package + "</b><p>Date: " + b.travel_date +
                    " | Travelers: " + b.travelers + "</p><h3>Total Tk " + b.total + "</h3>";
            } else {
                document.getElementById("order").innerHTML = "No booking yet.";
            }
});

document.getElementById("pay").onclick = function () {
    sendPayment(new FormData(form), function (data) {
            var text = "";
            for (var key in data.errors) {
                text += data.errors[key] + "<br>";
            }
            document.getElementById("msg").innerHTML = text;
            if (text == "") {
                location.href = "invoice.html?id=" + data.id;
            }
    });
};
