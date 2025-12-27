<?php

$email = $_POST["email"];

$token = bin2hex(random_bytes(16));

$token_hash = hash("sha256", $token);

$expiry = date("Y-m-d H:i:s", time() + 60 * 30);

$mysqli = require __DIR__ . "/database.php";

$sql = "UPDATE users 
            SET reset_token_hash = ?,
                reset_token_expires_at = ?
            WHERE email = ?";

$stmt = $mysqli->prepare($sql);

$stmt->bind_param("sss", $token_hash, $expiry, $email);

$stmt->execute();

if ($mysqli->affected_rows) {

  $mail = require __DIR__ . "/mailer.php";

  $mail->setFrom("24k.resort.25@gmail.com", "24K RESORT");
  $mail->addAddress($email);
  $mail->Subject = "PASSWORD RESET";
  $mail->Body = <<<END
        Hi there, Do you want to change your password? No worries!
        
        Just head over to our website, click on the "<a href="https://24kresortreservastion.000webhostapp.com/reset-password.php?token=$token">Change Password</a>" link, follow the prompts, and you'll be back in no time.

        If you need any help, feel free to reach out.
        END;

  try {

    $mail->send();

  } catch (Exception $e) {
    echo "Message could not be sent. Mailer error: {$mail->ErrorInfo}";
  }
}

echo " ";

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Email Sent!</title>

  <style>
    p {
      text-align: center;
      margin-top: 20%;
    }
  </style>
</head>

<body>
  <p>Message sent, please check your inbox.
    <br>
    <br>
    Redirecting to login page in <span id="countdown">10</span> seconds...
  </p>

  <script>
    let timeLeft = 10;
    const countdown = setInterval(function () {
      timeLeft--;
      document.getElementById('countdown').textContent = timeLeft;

      if (timeLeft <= 0) {
        clearInterval(countdown);
        window.location.href = 'login.php';

      }
    }, 1000);
  </script>
</body>

</html>