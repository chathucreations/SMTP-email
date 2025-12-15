<?php
// IMPORTANT: No spaces/newlines before this <?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

/* ================= HANDLE POST ================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send'])) {

    $host       = trim($_POST['host'] ?? '');
    $port       = (int)($_POST['port'] ?? 0);
    $encryption = $_POST['encryption'] ?? 'ssl';
    $username   = trim($_POST['username'] ?? '');
    $password   = $_POST['password'] ?? '';
    $from       = trim($_POST['from'] ?? '');
    $to         = trim($_POST['to'] ?? '');

    try {
        $mail = new PHPMailer(true);

        // FULL DEBUG (testing)
        $mail->SMTPDebug   = 3;
        $mail->Debugoutput = 'html';

        $mail->isSMTP();
        $mail->Host       = $host;
        $mail->SMTPAuth   = true;
        $mail->Username   = $username;
        $mail->Password   = $password;
        $mail->Port       = $port;
        $mail->SMTPSecure = $encryption;
        $mail->Timeout    = 30;

        // TEST ONLY: ignore cert mismatch / self-signed
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true,
            ],
        ];

        $mail->setFrom($from, 'SMTP Test Tool');
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = 'SMTP Test Email';
        $mail->Body    = '<h2>SMTP Test Successful ✅</h2>';

        $mail->send();

        // Flash message (store once)
        $_SESSION['flash_status'] = "<div class='success'>Email sent successfully ✅</div>";

        // Redirect with flag
        header("Location: " . $_SERVER['PHP_SELF'] . "?done=1");
        exit;

    } catch (Exception $e) {
        $_SESSION['flash_status'] = "<div class='error'><pre>{$mail->ErrorInfo}</pre></div>";
        header("Location: " . $_SERVER['PHP_SELF'] . "?done=1");
        exit;
    }
}

/* ================= SHOW FLASH ONCE ================= */
$status = '';
if (isset($_GET['done']) && !empty($_SESSION['flash_status'])) {
    $status = $_SESSION['flash_status'];
    unset($_SESSION['flash_status']); // ✅ after this, refresh won't show it again
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>SMTP Test Tool</title>
    <style>
        body { font-family: Arial; background: #f4f6f8; }
        .box {
            width: 520px; margin: 40px auto; background: #fff; padding: 20px;
            border-radius: 6px; box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        input, select, button { width: 100%; padding: 10px; margin-top: 8px; }
        button { background: #007bff; color: #fff; border: none; cursor: pointer; }
        .success { color: green; margin-top: 15px; }
        .error { color: red; margin-top: 15px; background:#fff5f5; padding:10px; border-radius:4px; overflow-x:auto; }
        label { font-weight: bold; margin-top: 10px; display: block; }
    </style>
</head>
<body>

<div class="box">
    <h2>SMTP Test Email</h2>

    <?= $status ?>

    <form method="post" action="" autocomplete="off">
        <label>SMTP Host</label>
        <input type="text" name="host" value="server.cloudmail.lk" required>

        <label>Port</label>
        <input type="number" name="port" value="465" required>

        <label>Encryption</label>
        <select name="encryption">
            <option value="ssl">SSL</option>
            <option value="tls">TLS</option>
        </select>

        <label>Username</label>
        <input type="text" name="username" value="info@scriptcottage.com" required>

        <label>Password</label>
        <input type="password" name="password" value="Chathu@22" required>

        <label>From Email</label>
        <input type="email" name="from" value="info@scriptcottage.com"  required>

        <label>To Email</label>
        <input type="email" name="to" required>

        <button type="submit" name="send" value="1">Send Test Email</button>
    </form>
</div>

<script>
// ✅ remove ?done=1 from URL so refresh is clean
if (window.location.search.includes('done=1')) {
  window.history.replaceState({}, document.title, window.location.pathname);
}
</script>

</body>
</html>
