$(document).ready(function () {
    $("#signup-form").submit(function (event) {
        event.preventDefault();

        // Collect user input
        const firstName = $("#firstName").val();
        const lastName = $("#LastName").val();
        const email = $("#email").val();
        const password = $("#password").val();

        // Store data in variables
        const userData = {
            firstName: firstName,
            lastName: lastName,
            email: email,
            password: password
        };

        console.log("User Data:", userData);

        // Future step: send the userData to a database
        alert("Form submitted successfully!");
    });
});
