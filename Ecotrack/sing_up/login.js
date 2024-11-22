$(document).ready(function () {
    // When the login form is submitted
    $("#login-form").submit(function (event) {
        event.preventDefault();

        // Collect user input (email and password)
        const email = $("#email").val();
        const password = $("#password").val();

        // Send the data to the server using AJAX
        $.ajax({
            type: "POST",
            url: "process_login.php",
            data: { email: email, password: password },
            success: function(response) {
                // Show a success message or handle the response
                alert(response);
            },
            error: function(xhr, status, error) {
                // Handle any errors
                console.error(error);
            }
        });
    });
});

