// Used only when the page is opened without XAMPP (no PHP). Data stays in localStorage.
var PRICES = {
  "packages": {
    "beach": {
      "name": "Beach weekend",
      "price": 5000
    },
    "hill": {
      "name": "Hill adventure",
      "price": 6500
    },
    "tea": {
      "name": "Tea garden trip",
      "price": 4500
    },
    "island": {
      "name": "Island escape",
      "price": 8000
    }
  },
  "room": {
    "Standard room": 2000,
    "Deluxe room": 3500,
    "Sea view suite": 6000
  },
  "meal": {
    "No meal": 0,
    "Breakfast": 500,
    "Full board": 1500
  },
  "transport": {
    "Bus": 1000,
    "Train": 800,
    "Air": 4500
  },
  "extras": {
    "Riding": 500,
    "Bungee": 1500,
    "Paragliding": 2500
  }
};

function offline(url, form) {
    var db = JSON.parse(localStorage.getItem("m3_data")) || {
        draft: null, bookings: [], last_method: "Card",
        profile: { full_name: "Rahim Uddin", phone: "01712345678", email: "rahim@gmail.com" }
    };
    function get(key) { return String(form.get(key) || "").trim(); }
    function save() {
        localStorage.setItem("m3_data", JSON.stringify(db));
        return { ok: true };
    }
    if (url.indexOf("prices.json") > -1) return PRICES;
    if (url.indexOf("get_data") > -1) return db;

    if (url.indexOf("save_booking") > -1) {
        var n = Number(get("travelers"));
        var pack = PRICES.packages[get("id")];
        var room = PRICES.room[get("room")];
        var meal = PRICES.meal[get("meal")];
        var ride = PRICES.transport[get("transport")];
        var today = new Date().toLocaleDateString("en-CA");
        if (!get("date") || get("date") < today) return { error: "Select today or a future date." };
        if (!Number.isInteger(n) || n < 1 || n > 20) return { error: "Travelers must be 1 to 20." };
        if (room === undefined || meal === undefined || ride === undefined) return { error: "Choose room, meal plan and transport." };
        var extra = 0;
        form.getAll("extras[]").forEach(function (x) { extra += PRICES.extras[x] * n; });
        var lines = { "Package": pack.price * n, "Hotel and room": room, "Meals": meal * n, "Transport": ride * n, "Extras": extra };
        var sum = pack.price * n + room + meal * n + ride * n + extra;
        lines["Discount"] = n >= 4 ? -Math.round(sum * 0.10) : 0;
        db.draft = { package: pack.name, travel_date: get("date"), travelers: n, details: lines, total: sum + lines["Discount"] };
        return save();
    }
    if (url.indexOf("pay.php") > -1) {
        var how = get("method");
        if (!db.draft) return { error: "No booking found. Book a package first." };
        if (how == "bKash" && (!/^01[3-9][0-9]{8}$/.test(get("bkash")) || !/^[A-Za-z0-9]{8,12}$/.test(get("trx")))) {
            return { error: "Enter a valid bKash number and transaction ID (8-12)." };
        }
        if (how == "Card") {
            var exp = get("expiry").replace(/ /g, "");
            var month = new Date().toLocaleDateString("en-CA").slice(0, 7);
            if (!/^[a-zA-Z .'-]{3,50}$/.test(get("holder"))) return { error: "Enter the card holder name." };
            if (!/^[0-9]{16}$/.test(get("card").replace(/ /g, ""))) return { error: "Card number must be 16 digits." };
            if (!/^(0[1-9]|1[0-2])\/[0-9]{2}$/.test(exp) || "20" + exp.slice(3) + "-" + exp.slice(0, 2) < month) return { error: "Expiry must be MM/YY and not expired." };
            if (!/^[0-9]{3}$/.test(get("cvv"))) return { error: "CVV must be 3 digits." };
        }
        var b = db.draft;
        b.id = db.bookings.length + 1;
        b.method = how;
        b.status = how == "Cash" ? "Pending" : "Confirmed";
        b.created = new Date().toLocaleDateString("en-CA");
        db.bookings.unshift(b);
        db.draft = null;
        db.last_method = how;
        save();
        return { ok: true, id: b.id };
    }
    if (url.indexOf("cancel") > -1) {
        db.bookings.forEach(function (row) { if (row.id == get("id")) row.status = "Cancel requested"; });
        return save();
    }
    if (!/^[a-zA-Z .'-]{3,50}$/.test(get("name"))) return { error: "Name must be 3-50 letters." };
    if (!/^01[3-9][0-9]{8}$/.test(get("phone"))) return { error: "Enter a valid 11 digit phone." };
    if (!/^\S+@\S+\.\S+$/.test(get("email"))) return { error: "Invalid email format." };
    db.profile = { full_name: get("name"), phone: get("phone"), email: get("email") };
    return save();
}

// only when a page is opened by double click (no PHP server)
if (location.protocol == "file:") {
    var answer = function (url, form) {
        var r = offline(url, form);
        return { errors: r.error ? { e: r.error } : {}, id: r.id };
    };
    var getData = function () {
        var d = offline("get_data");
        d.headings = { "Confirmed": "Booking confirmed", "Pending": "Booking pending" };
        d.canCancel = ["Confirmed", "Pending"];
        return d;
    };
    loadPrices = function (done) { done(PRICES); };
    loadOrder = loadBookings = function (done) { done(getData()); };
    loadInvoice = function (url, done) { done(getData()); };
    saveBooking = function (form, done) { done(answer("save_booking", form)); };
    sendPayment = function (form, done) { done(answer("pay.php", form)); };
    sendCancel = function (form, done) { done(answer("cancel", form)); };
    sendProfile = function (form, done) { done(answer("profile", form)); };
    var out = document.querySelector("a[href='../Model/logout.php']");
    if (out) out.href = "index.html";
}
