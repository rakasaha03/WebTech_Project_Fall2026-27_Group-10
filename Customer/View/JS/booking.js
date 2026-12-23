function loadShowtimes()
{
    let movieSelect = document.getElementById("movie_id");
    let dateInput = document.getElementById("show_date");
    let showSelect = document.getElementById("show_id");

    if (movieSelect == null || dateInput == null || showSelect == null) {
        return;
    }

    let movieId = movieSelect.value;
    let showDate = dateInput.value;

    if (movieId == "" || showDate == "") {
        showSelect.innerHTML = "<option value=''>Choose a movie and date first</option>";
        return;
    }

    showSelect.innerHTML = "<option value=''>Loading showtimes...</option>";
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            showSelect.innerHTML = this.responseText;
            let selectedShow = document.getElementById("selectedShow").value;
            let isPostback = document.getElementById("isPostback").value;
            if (isPostback == "yes" && selectedShow != "0") {
                showSelect.value = selectedShow;
            }
        }
        else if (this.readyState == 4) {
            showSelect.innerHTML = "<option value=''>Unable to load showtimes</option>";
        }
    };
    xhttp.open("POST", "../../Controller/GetShowtimes.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("movie_id=" + encodeURIComponent(movieId) + "&show_date=" + encodeURIComponent(showDate));
}

if (document.getElementById("movie_id") != null && document.getElementById("show_date") != null) {
    let dateInput = document.getElementById("show_date");
    if (dateInput.min != "" && (dateInput.value == "" || dateInput.value < dateInput.min)) {
        dateInput.value = dateInput.min;
    }
    if (document.getElementById("movie_id").value != "" && dateInput.value != "") {
        loadShowtimes();
    }
}
