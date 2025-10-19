<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form input dengan validasi</title>
    <script src="/Jobsheet6/jquery-3.7.1.js"></script>
</head>
<body>
    <h1>Form input dengan validasi</h1>
    <form action="proses_validasi.php" method="post" id="myForm">
        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama">
        <span id="nama-error" style="color:red"></span><br>

        <label for="email">Email:</label>
        <input type="text" id="email" name="email">
        <span id="email-error" style="color:red;"></span><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password">
        <span id="password-error" style="color: red;"></span>

        <input type="submit" value="Submit">
    </form>

    <div id="result"></div>
    <script>
        $(document).ready(function() {
            $("#myForm").submit(function(event) {
                event.preventDefault();  
                var nama = $("#nama").val();
                var email = $("#email").val();
                var password = $("#password").val();
                var valid = true;

                $("#nama-error").text("");
                $("#email-error").text("");
                $("#password-error").text("");
                $("#result").html("");

                if (nama === "") {
                    $("#nama-error").text("Nama harus diisi.");
                    valid = false;
                } else {
                    $("#nama-error").text("");
                }

                if (email === "") {
                    $("#email-error").text("Email harus diisi.");
                    valid = false;
                } else {
                    $("#email-error").text("");
                }

                if(password.length < 8) {
                    $("#password-error").text("Password minimal 8 karakter.");
                    valid = false;
                }

                if (valid) {
                    $.ajax({
                        url: "proses_validasi.php",
                        type: "POST",
                        data: $("#myForm").serialize(),
                        dataType: "json",
                        success: function(response) {
                            if (response.success) {
                                $("#result").html('<p style="color: green;">' + response.message);
                            } else {
                                if(response.errors.nama) {
                                    $("#nama-error").text(Response.errors.nama);}
                                if (response.errors.email) {
                                    $("#email-error").text(response.errors.email);}
                                if(response.errors.password) {
                                    $("#password-error").text(response.errors.password);}
                                $("#result").html('<p style="color:red; "> Validasi gagal di server.</p>');
                        }
                    }},)
                }
            });
        })
    </script>
</body>
</html>