PHP
<?php
$botToken = "8707194811:AAEgh-QRcBM8gmisXP35ADtKpYUUclPT7e4";
$website = "https://api.telegram.org/bot".$botToken;

$content = file_get_contents("php://input");
$update = json_decode($content, TRUE);

if (isset($update["message"])) {
    $chatId = $update["message"]["chat"]["id"];
    $mensaje = mb_strtolower(trim($update["message"]["text"]), 'UTF-8');

    if($mensaje == "carne" || $mensaje == "queso" || $mensaje == "jamon" || $mensaje == "jamón") {
        $res = "El producto se encuentra en el Pasillo 1.";
    } elseif($mensaje == "leche" || $mensaje == "yogurth" || $mensaje == "cereal") {
        $res = "El producto se encuentra en el Pasillo 2.";
    } elseif($mensaje == "bebidas" || $mensaje == "jugos") {
        $res = "El producto se encuentra en el Pasillo 3.";
    } elseif($mensaje == "pan" || $mensaje == "pasteles" || $mensaje == "tortas") {
        $res = "El producto se encuentra en el Pasillo 4.";
    } elseif($mensaje == "detergente" || $mensaje == "lavaloza") {
        $res = "El producto se encuentra en el Pasillo 5.";
    } else {
        $res = "Lo siento, no entiendo la pregunta. Prueba con: carne, leche o pan.";
    }
    file_get_contents($website."/sendMessage?chat_id=".$chatId."&text=".urlencode($res));
}
?>