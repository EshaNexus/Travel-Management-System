var form = document.getElementById("form");
var prices;
var id = location.search.replace("?id=", "");

function calculate() {
    var n = Number(form.travelers.value);
    var extra = 0;
    var boxes = document.getElementsByName("extras[]");
    for (var i = 0; i < boxes.length; i++) {
        if (boxes[i].checked) {
            extra += prices.extras[boxes[i].value];
        }
    }
    var lines = {
        "Package": prices.packages[id].price * n,
        "Hotel and room": prices.room[form.room.value] || 0,
        "Meals": (prices.meal[form.meal.value] || 0) * n,
        "Transport": (prices.transport[form.transport.value] || 0) * n,
        "Extras": extra * n,
        "Discount": 0
    };
    var total = 0;
    for (var key in lines) {
        total += lines[key];
    }
    if (n >= 4) {
        lines["Discount"] = -Math.round(total * 0.10);
        total += lines["Discount"];
    }
    var rows = "";
    for (var item in lines) {
        rows += "<tr><td>" + item + "</td><td>Tk " + lines[item] + "</td></tr>";
    }
    rows += "<tr><td>Total</td><td>Tk " + total + "</td></tr>";
    document.getElementById("summary").innerHTML = rows;
}

loadPrices(function (data) {
            prices = data;
            if (!prices.packages[id]) {
                id = "beach";
            }
            document.getElementsByName("id")[0].value = id;
            document.getElementById("title").innerHTML = "Book: " + prices.packages[id].name;
            var lists = ["room", "meal", "transport"];
            for (var i = 0; i < lists.length; i++) {
                for (var name in prices[lists[i]]) {
                    document.getElementById(lists[i]).add(new Option(name, name));
                }
            }
            calculate();
            form.oninput = calculate;
});

document.getElementById("next").onclick = function () {
    saveBooking(new FormData(form), function (data) {
            var text = "";
            for (var key in data.errors) {
                text += data.errors[key] + "<br>";
            }
            document.getElementById("msg").innerHTML = text;
            if (text == "") {
                location.href = "payment.html";
            }
    });
};
