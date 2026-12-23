loadInvoice("../Model/invoice.php" + location.search, function (data) {
            var id = location.search.replace("?id=", "") || data.last_invoice;
            var b = data.bookings[0];
            for (var i = 0; i < data.bookings.length; i++) {
                if (data.bookings[i].id == id) {
                    b = data.bookings[i];
                }
            }
            if (!b) {
                document.getElementById("heading").innerHTML = "No invoice found";
                return;
            }
            var heading = data.headings[b.status] || b.status;
            var label = "Total paid";
            if (b.method == "Cash") {
                label = "Total due";
            }
            var rows = "<tr><th>Item</th><th>Qty</th><th>Amount</th></tr>";
            for (var item in b.details) {
                var qty = b.travelers;
                if (item == "Hotel and room") {
                    qty = 1;
                }
                if (item == "Discount") {
                    qty = "";
                }
                rows += "<tr><td>" + item + "</td><td>" + qty + "</td><td>Tk " + b.details[item] + "</td></tr>";
            }
            document.getElementById("heading").innerHTML = heading;
            document.getElementById("info").innerHTML = "Invoice #" + b.id + " | Date " + b.created;
            document.getElementById("items").innerHTML = rows;
            document.getElementById("total").innerHTML = "<span>" + label + "</span><span>Tk " + b.total + "</span>";
            document.getElementById("method").innerHTML = "Payment method: " + b.method;
});
