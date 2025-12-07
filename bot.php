<?php

$config = json_decode(file_get_contents("venom/noob/here/yesme.json"), true);

$token = $config['token'];
$chat_id = $config['chat_id'];

$data = [
    'text' => $msg,
    'chat_id' => $chat_id
];

?>