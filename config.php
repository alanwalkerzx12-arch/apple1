<?php

$email =""; //your email

$token = "5675144477:AAEGcWpcQP_5cCM-ReSfeuzgbyaQOYibbbk"; // Telegram token

$chatid = "-925624376";// chat id 


$url = "https://api.telegram.org/bot" . $token . "/sendMessage?chat_id=" . $chatid;
$url = $url . "&text=" . urlencode($messaggio);
$ch = curl_init();
$optArray = array(
CURLOPT_URL => $url,
CURLOPT_RETURNTRANSFER => true
);
curl_setopt_array($ch, $optArray);
$result = curl_exec($ch);
curl_close($ch);
return $result;


?>

