<?php
header('Content-Type:application/json');

$errors = [];
$response = ['success' => false, 'errors' => []];
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST["nama"];
    $email = $_POST["email"];
    $password = $_POST['password'];
    $errors = array();

    if(empty($nama)) {
        $errors[] = "Nama harus diisi.";
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }

    if(empty($password)) {
        $errors['password'] = "Password harus diisi.";
    } elseif (strlen($password) < 8) {
        $errors['password'] = "Password minimal 8 karakter";
    }

    if (empty($errors)) {
        foreach ($errors as $error) {
            echo $error . "<br>";
        }
    }else {
        echo "Data berhasil dikirim: Nama = $nama, Email = $email";
    }
}

echo json_encode($response);
?>