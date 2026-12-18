console.log("Manager.js Connected");

// Manager Home (V2): Home / Movies / Shows / Bookings — all data comes from the database (PHP controllers)

let managerMovies = [];
let managerShows = [];

function el(id) { return document.getElementById(id); }

function showMsg(id, text, ok)
{
    let m = el(id);
    if (!m) return;
    m.className = "msg " + (ok ? "success" : "failed");
    m.textContent = text;
}

function setErr(id, text)
{
    let e = el(id);
    if (e) e.textContent = text || "";
}

function todayStr()
{
    let d = new Date();
    function p(n) { return (n < 10 ? "0" : "") + n; }
    return d.getFullYear() + "-" + p(d.getMonth() + 1) + "-" + p(d.getDate());
}

function serverProblem(id)
{
    showMsg(id, "Server problem. Please check that Apache and MySQL are running in XAMPP, then try again.", false);
}

// ---------- Section switching (nav buttons) ----------
function switchSection(name)
{
    document.querySelectorAll(".navbtn").forEach(function (b)
    {
        b.classList.toggle("active", b.dataset.sec === name);
    });
    document.querySelectorAll(".section-page").forEach(function (s)
    {
        s.classList.toggle("open", s.id === "sec-" + name);
    });
    if (name === "bookings") loadBookings();
}

// ---------- Page load: session check + data ----------
function initManager()
{
    fetch("../Controller/getManagerData.php", { cache: "no-store" })
        .then(function (r)
        {
            if (r.status === 401) { window.location.href = "../ManagerLogin.html"; return null; }
            return r.json();
        })
        .then(function (data)
        {
            if (!data) return;
            if (data.error) { showMsg("movieListMsg", data.error, false); return; }
            fillPage(data);
        })
        .catch(function () { showMsg("movieListMsg", "Server problem. Please check that Apache and MySQL are running in XAMPP.", false); });

    fetch("../Controller/checkSession.php", { cache: "no-store" })
        .then(function (r) { return r.json(); })
        .then(function (d)
        {
            let p = el("welcomeName");
            if (d.loggedIn && p) p.textContent = "Welcome, " + d.name;
        })
        .catch(function () {});
}
window.addEventListener("pageshow", initManager);

function reloadData(done)
{
    fetch("../Controller/getManagerData.php", { cache: "no-store" })
        .then(function (r) { return r.json(); })
        .then(function (data)
        {
            if (data && !data.error) fillPage(data);
            if (done) done();
        })
        .catch(function () { if (done) done(); });
}

function fillPage(data)
{
    managerMovies = data.movies || [];
    managerShows  = data.shows || [];

    // Today's Summary
    el("statMovies").textContent  = data.summary.movies;
    el("statShows").textContent   = data.summary.shows;
    el("statTickets").textContent = data.summary.tickets;

    // Now Showing / Coming Soon poster cards
    fillPosterGrid(el("nowGrid"), managerMovies.filter(function (m) { return m.status === "now_showing"; }), true);
    fillPosterGrid(el("soonGrid"), managerMovies.filter(function (m) { return m.status === "coming_soon"; }), false);

    // Show Schedule (Home)
    let scheduleBody = el("scheduleBody");
    scheduleBody.innerHTML = "";
    managerShows.forEach(function (s)
    {
        let tr = document.createElement("tr");
        [s.date, s.hall, s.title, s.time, s.price + " BDT", s.seats_left].forEach(function (v)
        {
            let td = document.createElement("td");
            td.textContent = v;
            tr.appendChild(td);
        });
        scheduleBody.appendChild(tr);
    });
    if (!managerShows.length) scheduleBody.appendChild(emptyRow(6, "No upcoming shows. Add a new show from the Shows page."));

    // Dropdown populate (show movie select + booking movie filter)
    fillMovieSelect(el("showMovie"), false);
    fillMovieSelect(el("bkMovie"), true);

    renderMovieAdmin();
    renderShowsAdmin();
}

function emptyRow(cols, text)
{
    let tr = document.createElement("tr");
    let td = document.createElement("td");
    td.colSpan = cols;
    td.textContent = text;
    tr.appendChild(td);
    return tr;
}

function fillPosterGrid(grid, movies, isNow)
{
    if (!grid) return;
    grid.innerHTML = "";
    if (!movies.length)
    {
        let p = document.createElement("p");
        p.className = "empty-note";
        p.textContent = isNow ? "No movies are Now Showing right now." : "No movies are Coming Soon.";
        grid.appendChild(p);
        return;
    }
    movies.forEach(function (m)
    {
        let next = null;
        for (let i = 0; i < managerShows.length; i++)
        {
            if (managerShows[i].movie_id === m.id) { next = managerShows[i]; break; }
        }

        let div = document.createElement("div");
        div.className = "movie";

        let wrap = document.createElement("div");
        wrap.className = "poster-wrap";

        let badge = document.createElement("span");
        badge.className = "badge-status " + (isNow ? "now" : "soon");
        badge.textContent = isNow ? "Now Showing" : "Coming Soon";

        let img = document.createElement("img");
        img.src = "../Images/" + m.image;
        img.alt = m.title;

        wrap.appendChild(badge);
        wrap.appendChild(img);

        let h3 = document.createElement("h3");
        h3.textContent = m.title;

        let p = document.createElement("p");
        if (next) {
            p.textContent = next.date + " • " + next.time + " • " + next.hall;
        } else {
            p.textContent = isNow ? "No show scheduled" : "Show date coming soon";
        }

        div.appendChild(wrap);
        div.appendChild(h3);
        div.appendChild(p);
        grid.appendChild(div);
    });
}

function fillMovieSelect(sel, withAll)
{
    if (!sel) return;
    let current = sel.value;
    sel.innerHTML = "";
    if (withAll)
    {
        let o = document.createElement("option");
        o.value = "";
        o.textContent = "All Movies";
        sel.appendChild(o);
    }
    else
    {
        let o = document.createElement("option");
        o.value = "";
        o.textContent = "Select a movie";
        sel.appendChild(o);
    }
    managerMovies.forEach(function (m)
    {
        let o = document.createElement("option");
        o.value = m.id;
        o.textContent = m.title;
        sel.appendChild(o);
    });
    sel.value = current;
}

// ---------- Movies: list + status toggle + delete ----------
function statusPill(status)
{
    let s = document.createElement("span");
    if (status === "now_showing") { s.className = "pill pill-now"; s.textContent = "Now Showing"; }
    else { s.className = "pill pill-soon"; s.textContent = "Coming Soon"; }
    return s;
}

function renderMovieAdmin()
{
    let box = el("movieAdminList");
    box.innerHTML = "";
    if (!managerMovies.length)
    {
        let p = document.createElement("p");
        p.className = "empty-note";
        p.textContent = "No movies yet. Add a new movie using the form above.";
        box.appendChild(p);
        return;
    }

    managerMovies.forEach(function (m)
    {
        let row = document.createElement("div");
        row.className = "admin-row";

        let img = document.createElement("img");
        img.src = "../Images/" + m.image;
        img.alt = m.title;

        let info = document.createElement("div");
        let t = document.createElement("div");
        t.className = "a-title";
        t.textContent = m.title;
        let sub = document.createElement("div");
        sub.className = "a-sub";
        sub.textContent = m.show_count + " show(s)";
        info.appendChild(t);
        info.appendChild(sub);

        let actions = document.createElement("div");
        actions.className = "a-actions";

        let editBtn = document.createElement("button");
        editBtn.type = "button";
        editBtn.className = "btn btn-ghost btn-sm";
        editBtn.textContent = "Edit";
        editBtn.addEventListener("click", function () { openEdit(m); });

        let toggleBtn = document.createElement("button");
        toggleBtn.type = "button";
        if (m.status === "now_showing")
        {
            toggleBtn.className = "btn btn-amber btn-sm";
            toggleBtn.textContent = "Move to Coming Soon";
        }
        else
        {
            toggleBtn.className = "btn btn-green btn-sm";
            toggleBtn.textContent = "Now Showing";
        }
        toggleBtn.addEventListener("click", function () { toggleStatus(m); });

        let delBtn = document.createElement("button");
        delBtn.type = "button";
        delBtn.className = "btn btn-danger btn-sm";
        delBtn.textContent = "Delete";
        delBtn.addEventListener("click", function () { deleteMovie(m); });

        actions.appendChild(statusPill(m.status));
        actions.appendChild(editBtn);
        actions.appendChild(toggleBtn);
        actions.appendChild(delBtn);

        row.appendChild(img);
        row.appendChild(info);
        row.appendChild(actions);
        box.appendChild(row);
    });
}

function toggleStatus(m)
{
    let next = m.status === "now_showing" ? "coming_soon" : "now_showing";
    let fd = new FormData();
    fd.append("id", m.id);
    fd.append("status", next);
    fetch("../Controller/setMovieStatus.php", { method: "POST", body: fd })
        .then(function (r) { return r.json(); })
        .then(function (d)
        {
            if (d.success) { showMsg("movieListMsg", d.message, true); reloadData(); }
            else showMsg("movieListMsg", d.message || "Could not change the status.", false);
        })
        .catch(function () { serverProblem("movieListMsg"); });
}

function deleteMovie(m)
{
    if (!confirm('Delete "' + m.title + '"? All of its shows will be deleted too.'))
        return;
    let fd = new FormData();
    fd.append("id", m.id);
    fetch("../Controller/deleteMovie.php", { method: "POST", body: fd })
        .then(function (r) { return r.json(); })
        .then(function (d)
        {
            if (d.success)
            {
                showMsg("movieListMsg", d.message, true);
                el("editMovieCard").classList.remove("open");
                reloadData();
            }
            else showMsg("movieListMsg", d.message || "Could not delete the movie.", false);
        })
        .catch(function () { serverProblem("movieListMsg"); });
}

// ---------- Poster validation (JS side, checked again on the server) ----------
function posterError(file, required)
{
    if (!file || file.size === 0)
        return required ? "Poster is required" : "";
    let ext = file.name.split(".").pop().toLowerCase();
    if (["jpg", "jpeg", "png", "webp"].indexOf(ext) === -1)
        return "Only JPG, PNG or WEBP poster is allowed";
    if (file.size > 2 * 1024 * 1024)
        return "Poster must be within 2 MB";
    return "";
}

// ---------- Add Movie form ----------
function initMovieForms()
{
    el("addMovieForm").addEventListener("submit", function (e)
    {
        e.preventDefault();
        let title  = el("movieTitle").value.trim();
        let poster = el("moviePoster").files[0];
        let valid  = true;

        setErr("movieTitleErr", "");
        setErr("moviePosterErr", "");
        showMsg("movieMsg", "", true);

        if (title === "") { setErr("movieTitleErr", "Movie name is required"); valid = false; }
        else if (title.length < 2) { setErr("movieTitleErr", "Movie name must be at least 2 characters"); valid = false; }

        let pErr = posterError(poster, true);
        if (pErr) { setErr("moviePosterErr", pErr); valid = false; }

        if (!valid) return;

        let fd = new FormData();
        fd.append("title", title);
        fd.append("poster", poster);

        fetch("../Controller/addMovie.php", { method: "POST", body: fd })
            .then(function (r) { return r.json(); })
            .then(function (d)
            {
                if (d.success)
                {
                    showMsg("movieMsg", d.message + " (status: Coming Soon)", true);
                    el("addMovieForm").reset();
                    reloadData();
                }
                else
                {
                    if (d.errors)
                    {
                        setErr("movieTitleErr", d.errors.title || "");
                        setErr("moviePosterErr", d.errors.poster || "");
                    }
                    showMsg("movieMsg", d.message || "Could not add the movie.", false);
                }
            })
            .catch(function () { serverProblem("movieMsg"); });
    });

    // Edit Movie form
    el("editCancelBtn").addEventListener("click", function ()
    {
        el("editMovieCard").classList.remove("open");
    });

    el("editMovieForm").addEventListener("submit", function (e)
    {
        e.preventDefault();
        let id     = el("editId").value;
        let title  = el("editTitle").value.trim();
        let poster = el("editPoster").files[0];
        let valid  = true;

        setErr("editTitleErr", "");
        setErr("editPosterErr", "");
        showMsg("editMovieMsg", "", true);

        if (title === "") { setErr("editTitleErr", "Movie name is required"); valid = false; }
        else if (title.length < 2) { setErr("editTitleErr", "Movie name must be at least 2 characters"); valid = false; }

        let pErr = posterError(poster, false);
        if (pErr) { setErr("editPosterErr", pErr); valid = false; }

        if (!valid) return;

        let fd = new FormData();
        fd.append("id", id);
        fd.append("title", title);
        if (poster) fd.append("poster", poster);

        fetch("../Controller/editMovie.php", { method: "POST", body: fd })
            .then(function (r) { return r.json(); })
            .then(function (d)
            {
                if (d.success)
                {
                    showMsg("editMovieMsg", d.message, true);
                    el("editMovieCard").classList.remove("open");
                    reloadData();
                }
                else
                {
                    if (d.errors)
                    {
                        setErr("editTitleErr", d.errors.title || "");
                        setErr("editPosterErr", d.errors.poster || "");
                    }
                    showMsg("editMovieMsg", d.message || "Could not update the movie.", false);
                }
            })
            .catch(function () { serverProblem("editMovieMsg"); });
    });
}

function openEdit(m)
{
    el("editId").value    = m.id;
    el("editTitle").value = m.title;
    el("editPoster").value = "";
    setErr("editTitleErr", "");
    setErr("editPosterErr", "");
    showMsg("editMovieMsg", "", true);

    let thumb = el("editPosterThumb");
    thumb.src = "../Images/" + m.image;
    thumb.classList.add("show");

    let card = el("editMovieCard");
    card.classList.add("open");
    card.scrollIntoView({ behavior: "smooth", block: "center" });
}

// ---------- Shows: add + list + delete ----------
function renderShowsAdmin()
{
    let body = el("showsBody");
    body.innerHTML = "";
    if (!managerShows.length)
    {
        body.appendChild(emptyRow(7, "No upcoming shows. Add a new show using the form above."));
        return;
    }
    managerShows.forEach(function (s)
    {
        let tr = document.createElement("tr");
        [s.date, s.hall, s.title, s.time, s.price + " BDT", s.seats_left + " / " + s.total_seats].forEach(function (v)
        {
            let td = document.createElement("td");
            td.textContent = v;
            tr.appendChild(td);
        });

        let td = document.createElement("td");
        let del = document.createElement("button");
        del.type = "button";
        del.className = "btn btn-danger btn-sm";
        del.textContent = "Delete";
        del.addEventListener("click", function () { deleteShow(s); });
        td.appendChild(del);
        tr.appendChild(td);
        body.appendChild(tr);
    });
}

function deleteShow(s)
{
    if (!confirm("Delete show?\n" + s.title + " — " + s.date + ", " + s.time + ", " + s.hall))
        return;
    let fd = new FormData();
    fd.append("id", s.id);
    fetch("../Controller/deleteShow.php", { method: "POST", body: fd })
        .then(function (r) { return r.json(); })
        .then(function (d)
        {
            if (d.success) { showMsg("showsMsg", d.message, true); reloadData(); }
            else showMsg("showsMsg", d.message || "Could not delete the show.", false);
        })
        .catch(function () { serverProblem("showsMsg"); });
}

function initShowForm()
{
    el("showDate").min = todayStr();

    el("addShowForm").addEventListener("submit", function (e)
    {
        e.preventDefault();
        let movieId = el("showMovie").value;
        let date    = el("showDate").value;
        let time    = el("showTime").value;
        let hall    = el("showHall").value.trim();
        let price   = el("showPrice").value.trim();
        let seats   = el("showSeats").value.trim();
        let valid   = true;

        ["showMovieErr", "showDateErr", "showTimeErr", "showHallErr", "showPriceErr", "showSeatsErr"].forEach(function (id) { setErr(id, ""); });
        showMsg("showMsg", "", true);

        if (!movieId) { setErr("showMovieErr", "Please select a movie"); valid = false; }
        if (!date) { setErr("showDateErr", "Show date is required"); valid = false; }
        else if (date < todayStr()) { setErr("showDateErr", "Show date cannot be in the past"); valid = false; }
        if (!time) { setErr("showTimeErr", "Show time is required"); valid = false; }
        if (hall === "") { setErr("showHallErr", "Hall is required"); valid = false; }
        if (price === "" || !/^\d+$/.test(price) || parseInt(price, 10) <= 0)
        { setErr("showPriceErr", "Ticket price must be a positive number"); valid = false; }
        if (seats !== "" && (!/^\d+$/.test(seats) || parseInt(seats, 10) <= 0 || parseInt(seats, 10) > 1000))
        { setErr("showSeatsErr", "Total seats must be between 1 and 1000"); valid = false; }

        if (!valid) return;

        let fd = new FormData();
        fd.append("movie_id", movieId);
        fd.append("show_date", date);
        fd.append("show_time", time);
        fd.append("hall", hall);
        fd.append("price", price);
        fd.append("total_seats", seats === "" ? "100" : seats);

        fetch("../Controller/addShow.php", { method: "POST", body: fd })
            .then(function (r) { return r.json(); })
            .then(function (d)
            {
                if (d.success)
                {
                    showMsg("showMsg", d.message, true);
                    el("addShowForm").reset();
                    el("showSeats").value = "100";
                    el("showDate").min = todayStr();
                    reloadData();
                }
                else
                {
                    if (d.errors)
                    {
                        setErr("showMovieErr", d.errors.movie_id || "");
                        setErr("showDateErr", d.errors.show_date || "");
                        setErr("showTimeErr", d.errors.show_time || "");
                        setErr("showHallErr", d.errors.hall || "");
                        setErr("showPriceErr", d.errors.price || "");
                        setErr("showSeatsErr", d.errors.total_seats || "");
                    }
                    showMsg("showMsg", d.message || "Could not add the show.", false);
                }
            })
            .catch(function () { serverProblem("showMsg"); });
    });
}

// ---------- Bookings: filter + list + cancel/refund ----------
function paymentPill(v)
{
    let s = document.createElement("span");
    let map = {
        "Paid":     "pill pill-paid",
        "Pending":  "pill pill-pending",
        "Failed":   "pill pill-failed",
        "Refunded": "pill pill-refunded"
    };
    s.className = map[v] || "pill pill-pending";
    s.textContent = v;
    return s;
}

function bookingStatusPill(v)
{
    let s = document.createElement("span");
    let map = {
        "Confirmed":        "pill pill-confirmed",
        "Cancelled":        "pill pill-cancelled",
        "Refund Requested": "pill pill-refundreq"
    };
    s.className = map[v] || "pill pill-pending";
    s.textContent = v;
    return s;
}

function loadBookings()
{
    let params = new URLSearchParams();
    if (el("bkDate").value)     params.append("date", el("bkDate").value);
    if (el("bkMovie").value)    params.append("movie_id", el("bkMovie").value);
    if (el("bkCustomer").value.trim()) params.append("customer", el("bkCustomer").value.trim());

    fetch("../Controller/getBookings.php?" + params.toString(), { cache: "no-store" })
        .then(function (r)
        {
            if (r.status === 401) { window.location.href = "../ManagerLogin.html"; return null; }
            return r.json();
        })
        .then(function (d)
        {
            if (!d) return;
            renderBookings(d.bookings || []);
            el("bkCount").textContent = (d.count || 0) + " booking(s) found";
        })
        .catch(function () { serverProblem("bkMsg"); });
}

function renderBookings(bookings)
{
    let body = el("bkBody");
    body.innerHTML = "";
    if (!bookings.length)
    {
        body.appendChild(emptyRow(9, "No bookings found for this filter. Change the filter and search again."));
        return;
    }

    bookings.forEach(function (b)
    {
        let tr = document.createElement("tr");

        // Booking
        let td1 = document.createElement("td");
        td1.innerHTML = "";
        let idLine = document.createElement("div");
        idLine.textContent = "#" + b.id;
        let onLine = document.createElement("div");
        onLine.style.color = "var(--muted)";
        onLine.style.fontSize = "12px";
        onLine.textContent = b.booked_on;
        td1.appendChild(idLine);
        td1.appendChild(onLine);

        // Customer
        let td2 = document.createElement("td");
        let nameLine = document.createElement("div");
        nameLine.textContent = b.customer_name;
        let mailLine = document.createElement("div");
        mailLine.style.color = "var(--muted)";
        mailLine.style.fontSize = "12.5px";
        mailLine.textContent = b.customer_email;
        td2.appendChild(nameLine);
        td2.appendChild(mailLine);

        // Movie
        let td3 = document.createElement("td");
        td3.textContent = b.movie_title;

        // Show
        let td4 = document.createElement("td");
        td4.textContent = b.date + " • " + b.time + " • " + b.hall;

        // Seats
        let td5 = document.createElement("td");
        td5.textContent = b.seats + " (" + b.seat_count + ")";

        // Amount
        let td6 = document.createElement("td");
        td6.textContent = b.total_amount + " BDT";

        // Payment pill
        let td7 = document.createElement("td");
        td7.appendChild(paymentPill(b.payment_status));

        // Status pill
        let td8 = document.createElement("td");
        td8.appendChild(bookingStatusPill(b.booking_status));

        // Actions
        let td9 = document.createElement("td");
        if (b.booking_status !== "Cancelled")
        {
            let cancelBtn = document.createElement("button");
            cancelBtn.type = "button";
            cancelBtn.className = "btn btn-danger btn-sm";
            cancelBtn.textContent = "Cancel";
            cancelBtn.addEventListener("click", function () { bookingAction(b, "cancel"); });
            td9.appendChild(cancelBtn);

            if (b.payment_status === "Paid")
            {
                let refundBtn = document.createElement("button");
                refundBtn.type = "button";
                refundBtn.className = "btn btn-amber btn-sm";
                refundBtn.textContent = "Approve Refund";
                refundBtn.style.marginLeft = "7px";
                refundBtn.addEventListener("click", function () { bookingAction(b, "refund"); });
                td9.appendChild(refundBtn);
            }
        }
        else
        {
            let dash = document.createElement("span");
            dash.style.color = "var(--muted)";
            dash.textContent = "—";
            td9.appendChild(dash);
        }

        [td1, td2, td3, td4, td5, td6, td7, td8, td9].forEach(function (td) { tr.appendChild(td); });
        body.appendChild(tr);
    });
}

function bookingAction(b, action)
{
    let msg = action === "refund"
        ? "Approve refund?\nBooking #" + b.id + " (" + b.customer_name + ") — the payment will be marked as Refunded and the seats will become available again."
        : "Cancel booking?\nBooking #" + b.id + " (" + b.customer_name + ") — the seats will become available again.";
    if (!confirm(msg)) return;

    let fd = new FormData();
    fd.append("id", b.id);
    fd.append("action", action);

    fetch("../Controller/bookingAction.php", { method: "POST", body: fd })
        .then(function (r) { return r.json(); })
        .then(function (d)
        {
            if (d.success)
            {
                showMsg("bkMsg", d.message, true);
                loadBookings();
                reloadData();
            }
            else showMsg("bkMsg", d.message || "The action could not be completed.", false);
        })
        .catch(function () { serverProblem("bkMsg"); });
}

function initBookings()
{
    el("bkSearchBtn").addEventListener("click", loadBookings);
    el("bkResetBtn").addEventListener("click", function ()
    {
        el("bkDate").value = "";
        el("bkMovie").value = "";
        el("bkCustomer").value = "";
        showMsg("bkMsg", "", true);
        loadBookings();
    });
    el("bkCustomer").addEventListener("keydown", function (e)
    {
        if (e.key === "Enter") { e.preventDefault(); loadBookings(); }
    });
}

// ---------- Nav + init on DOM ready ----------
document.addEventListener("DOMContentLoaded", function ()
{
    document.querySelectorAll(".navbtn").forEach(function (b)
    {
        b.addEventListener("click", function () { switchSection(b.dataset.sec); });
    });
    initMovieForms();
    initShowForm();
    initBookings();
});

function logout()
{
    if (confirm("Do you want to logout?"))
    {
        window.location.href = "../Controller/logout.php";
    }
    return false;
}
