cat > script.js <<'EOF'
$(document).ready(function () {

    $("#regForm").submit(function (event) {

        let name = $("#name").val().trim();
        let phone = $("#phone").val().trim();
        let age = Number($("#age").val());

        if (name.length < 3) {
            alert("Enter a valid name");
            event.preventDefault();
        }
        else if (!/^[0-9]{10}$/.test(phone)) {
            alert("Enter a valid 10-digit phone number");
            event.preventDefault();
        }
        else if (age < 10 || age > 100) {
            alert("Age must be between 10 and 100");
            event.preventDefault();
        }

    });

});
EOF