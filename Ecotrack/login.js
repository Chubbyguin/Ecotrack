$(document).ready(function () {
    // When the login form is submitted
    $("#login-form").submit(function (event) {
        event.preventDefault();

        // Collect user input (email and password)
        const email = $("#email").val();
        const password = $("#password").val();

        // Store the login data in a variable
        const loginData = {
            email: email,
            password: password
        };

        console.log("Login Data:", loginData);

        // Future step: send the loginData to a database or authenticate the user

        // Show a success message (optional)
        alert("Login successful!");
    });
});
