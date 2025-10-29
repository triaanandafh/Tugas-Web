<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: survey.php');
    exit;
}

// Helper: ambil dan sanitize
function get_post($k) {
    return isset($_POST[$k]) ? trim($_POST[$k]) : '';
}
function esc($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// Ambil data
$fullname  = get_post('fullname');
$email     = get_post('email');
$mobile    = get_post('mobile');
$birthdate = get_post('birthdate');
$gender    = get_post('gender');
$address   = get_post('address');
$submitted = date('Y-m-d H:i:s');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Registration Result</title>
  <style>
    body{ 
        font-family: Arial, sans-serif; 
        background:#f6f8ff; 
        padding:24px; 
    }
    .wrap{ 
        max-width:900px; 
        margin:0 auto; 
    }
    .header{ 
        text-align:center; 
        margin-bottom:18px; 
    }
    table{ 
        width:100%; 
        border-collapse:collapse; 
        background:#fff; 
        border-radius:8px; 
        overflow:hidden; 
        box-shadow:0 8px 30px rgba(0,0,0,0.06); 
    }
    th, td{ 
        padding:12px 14px; 
        border-bottom:1px solid #eee; 
        text-align:left; 
        vertical-align:top; 
    }
    th{ 
        background:#fafafa; 
        width:35%; 
        color:#666; 
    }
    .controls{ 
        margin-top:12px; 
        display:flex; 
        gap:10px; 
    }
    .btn{ 
        padding:10px 14px; 
        border-radius:8px; 
        border:0; 
        cursor:pointer; 
        font-weight:600; 
    }
    .btn-back{ 
        background:#fff; 
        border:1px solid #e6e6f0; 
        color:#333; 
        align-items: center;
    }
    .btn-clear{ 
        background:linear-gradient(90deg,#6c5ce7,#5a2fd6); 
        color:#fff; 
    }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="header">
      <h1>Registration Received</h1>
      <p style="color:#666;">The following is the data you entered.</p>
    </div>

    <table>
      <tr><th>Full name</th><td><?php echo esc($fullname); ?></td></tr>
      <tr><th>Email</th><td><?php echo esc($email); ?></td></tr>
      <tr><th>Mobile</th><td><?php echo esc($mobile); ?></td></tr>
      <tr><th>Birth date</th><td><?php echo esc($birthdate); ?></td></tr>
      <tr><th>Gender</th><td><?php echo esc($gender); ?></td></tr>
      <tr><th>Address</th><td><?php echo esc($address); ?></td></tr>
      <tr><th>Submitted at</th><td><?php echo esc($submitted); ?></td></tr>
    </table>

    
  </div>
</body>
</html>
