console.log("Login.js Connected");


// Email and password are checked by PHP + the database (Controller/loginCheck.php)


function validateLoginForm()
{
    let email    = document.getElementById("Email").value.trim();
    let password = document.getElementById("Password").value;
    let result   = document.getElementById("ResultText");

    let validEmail    = true;
    let validPassword = true;


    document.getElementById("EmailError").innerHTML = "";
    document.getElementById("PasswordError").innerHTML = "";
    result.className = "";
    result.innerHTML = "";

    if (email === "")
    {
        document.getElementById("EmailError").innerHTML = "Please enter the email";
        validEmail = false;
    }
    if (password === "")
    {
        document.getElementById("PasswordError").innerHTML = "Please enter the password";
        validPassword = false;
    }

    // The form is sent to PHP only if the JS validation passes
    return validEmail && validPassword;
}


// On page load: show errors sent back by PHP + fill the email from the cookie
window.onload = function ()
{
    let params = new URLSearchParams(window.location.search);

    if (params.has("emailError"))    document.getElementById("EmailError").innerHTML    = params.get("emailError");
    if (params.has("passwordError")) document.getElementById("PasswordError").innerHTML = params.get("passwordError");

    if (params.get("resultError"))
    {
        let result = document.getElementById("ResultText");
        result.className = "failed";
        result.innerHTML = params.get("resultError");
    }

    if (params.has("email"))
    {
        document.getElementById("Email").value = params.get("email");
    }
    else
    {
        let match = document.cookie.match(/(?:^|; )cinebook_email=([^;]*)/);
        if (match)
        {
            document.getElementById("Email").value = decodeURIComponent(match[1]);
            document.getElementById("Remember").checked = true;
        }
    }

    // Check that the PHP server is running (warn if Apache is off or the page was opened via file://)
    fetch("Controller/checkSession.php", { cache: "no-store" })
        .then(function (r) { return r.json(); })
        .catch(function ()
        {
            let result = document.getElementById("ResultText");
            result.className = "failed";
            result.innerHTML = "Server is not reachable. Make sure Apache and MySQL are running in XAMPP, then open http://localhost/CineBook/ManagerLogin.html";
        });
};
