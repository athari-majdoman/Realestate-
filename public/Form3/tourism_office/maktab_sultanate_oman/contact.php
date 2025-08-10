
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = htmlspecialchars($_POST["name"]);
    $email   = htmlspecialchars($_POST["email"]);
    $message = htmlspecialchars($_POST["message"]);

    $to = "your@email.com";
    $subject = "رسالة من موقع مكتب سلطنة عمان";
    $body = "الاسم: $name\nالبريد الإلكتروني: $email\nالرسالة:\n$message";

    mail($to, $subject, $body);
    header("Location: thankyou.html");
    exit;
}
?>
