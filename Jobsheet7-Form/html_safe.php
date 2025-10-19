<?php

$input = '';
$email = '';
$message = '';
$email_error = ''; 

if($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset ($_POST['input'])) {
        $input = $_POST['input'];
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');

        $message = "Input: " . $input;
    }
}


if (isset($_POST['email'])) {
        $email = $_POST['email'];

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message .= "Email **VALID** dan siap diproses: " . htmlspecialchars($email);
        } else {
            $email_error = "Alamat email tidak valid.";
            $message .= "Email TIDAK VALID.";
        }
    }

if (empty($message)) {
    $message = "Masukkan teks dan tekan Submit.";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>HTML injection</h2>
    <p><?php echo $message; ?></p>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label for="input_field">Nama:</label><br>
        <input type="text" id="input_field" name="input" size="50" value="<?php echo htmlspecialchars($input); ?>"> <br><br>
        <label for="email_field">Email:</label><br>
        <input type="text" id="email_field" name="email" size="50" value="<?php echo htmlspecialchars($email); ?>"> <br><br>
        
        
        <input type="submit" value="Submit">

    </form>
</body>
</html>