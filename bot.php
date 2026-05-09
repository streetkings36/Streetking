<?php
// STREETKINGS360 Demo Bot Backend
session_start();
header('Content-Type: application/json');

// Get JSON input
$data = json_decode(file_get_contents("php://input"), true);
$userMessage = strtolower(trim($data["message"]));

// Default reply
$reply = "Type 'hello' to start, 'game' for catalog, 'contact' for email, or 'bye' to exit.";

if(strpos($userMessage, "my name is") !== false){
    $name = ucfirst(trim(str_replace("my name is", "", $userMessage)));
    $_SESSION["username"] = $name;
    $reply = "Nice to meet you, $name 😎🔥!";
}
elseif(strpos($userMessage, "hello") !== false || strpos($userMessage, "hi") !== false){
    if(isset($_SESSION["username"])){
        $reply = "Hello 👋 " . $_SESSION["username"] . "! Welcome back to STREETKINGS360 🔥";
    } else {
        $reply = "Hello 👋! Welcome to STREETKINGS360 🔥";
    }
}
elseif(strpos($userMessage, "game") !== false){
    $reply = "We’ve got the hottest mobile games 🌍🔥 — check the STREETKINGS360 catalog!";
}
elseif(strpos($userMessage, "contact") !== false || strpos($userMessage, "email") !== false){
    $reply = "You can reach us at 📧 vannygeeh@gmail.com or use the contact form.";
}
elseif(strpos($userMessage, "bye") !== false){
    if(isset($_SESSION["username"])){
        $reply = "Goodbye " . $_SESSION["username"] . " 👋 — keep smiling 😅🔥!";
    } else {
        $reply = "Goodbye 👋 — keep smiling 😅🔥!";
    }
}

// Return JSON
echo json_encode(["reply" => $reply]);
?>