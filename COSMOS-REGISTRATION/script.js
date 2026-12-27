
$(document).ready(function () {

    $("#registrationForm").submit(function (event) {

        let name = $("#name").val().trim();
        let email = $("#email").val().trim();
        let phone = $("#phone").val().trim();
        let age = parseInt($("#age").val());

        if (name.length < 3) {
            alert("Name must contain at least 3 characters.");
            event.preventDefault();
            return;
        }

        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailPattern.test(email)) {
            alert("Please enter a valid email address.");
            event.preventDefault();
            return;
        }

        let phonePattern = /^[0-9]{10}$/;

        if (!phonePattern.test(phone)) {
            alert("Please enter a valid 10-digit phone number.");
            event.preventDefault();
            return;
        }

        if (isNaN(age) || age < 10 || age > 100) {
            alert("Age must be between 10 and 100.");
            event.preventDefault();
            return;
        }

        alert("Form validated successfully!");

    });

});
