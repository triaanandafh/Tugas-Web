<?php
session_start();
$answers = isset($_SESSION['survey_answers']) ? $_SESSION['survey_answers'] : [];

// Helper safe
function old($key, $default = '') {
    global $answers;
    if (isset($answers[$key])) {
        if (is_array($answers[$key])) {
            return $answers[$key];
        }
        return htmlspecialchars($answers[$key], ENT_QUOTES, 'UTF-8');
    }
    return $default;
}

function checked($key, $value) {
    $v = old($key);
    if (is_array($v)) return in_array($value, $v) ? 'checked' : '';
    return ($v !== '' && $v === $value) ? 'checked' : '';
}

function selected($key, $value) {
    $v = old($key);
    return ($v !== '' && $v === $value) ? 'selected' : '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survey Registration</title>
    <link rel="stylesheet" href="survey.css">
</head>
<body>
    <div class="card">
        <h1>Survey Registration Form</h1>
        <div class="form-card">
            <form action="results.php" method="post">
                <div class="field">
                    <label for="fullname">Name : </label>
                    <input class="input" type="text" id="fullname" name="fullname" placeholder="Enter your name" required>
                </div>

                <div class="field">
                    <label for="email">Email : </label>
                    <input class="input" type="text" id="email" name="email" placeholder="Enter email address" required>
                </div>

                <div class="two-up">
                    <div class="field">
                        <label for="number">Mobile Number : </label>
                        <input class="input" type="tel" id="mobile" name="mobile" placeholder="Enter your mobile number" required>
                    </div>
                    <div class="field">
                        <label for="birthdate">Birth Date: </label>
                        <input class="input" type="date" id="birthdate" name="birthdate" placeholder="mm-dd-yyyy" required>
                    </div>
                </div>

                <div class="field">
                    <label for="email">Gender : </label>
                    <div class="gender-row">
                        <label><input type="radio" name="gender" value="Male" required>Male</label>
                        <label><input type="radio" name="gender" value="Female" required>Female</label>
                    </div>
                </div>

                 <div class="field">
                    <label for="address">Address : </label>
                    <input class="input" type="text" id="address" name="address" placeholder="Enter address" required>
                </div>

                 <div class="submit-wrap">
                    <button type="submit">Submit</button>
                 </div>
            </form>
        </div>
    </div>
</body>
</html>