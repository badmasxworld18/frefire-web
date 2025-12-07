<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location:venomlogin.php');
    die;
} else {
    $username = $_SESSION['username'];
}
$file = 'venom/noob/here/yesme.json';
$jsonString = file_get_contents('venom/noob/here/yesme.json');
$data = json_decode($jsonString);
$content = json_decode($jsonString, true);
$hNumber = trim(file_get_contents("result_counter.txt")) -1;

$chat_id = $data->chat_id;
$token = $data->token;
$sender = $data->sender;
$pass = $data->password;

if(isset($_POST['chatUpdate'])){
    $newChatId = $_POST['newChatId'];
    $content['chat_id'] = $newChatId;
    $updatedJsonData = json_encode($content);
    file_put_contents($file , $updatedJsonData);
    header('Location:data.php');
    exit;
}

if(isset($_POST['tokenUpdate'])){
    $newToken = $_POST['newToken'];
    $content['token'] = $newToken;
    $updatedJsonData = json_encode($content);
    file_put_contents($file , $updatedJsonData);
    header('Location:data.php');
    exit;
}

if(isset($_POST['senderUpdate'])){
    $newSenderMail = $_POST['newSender'];
    $content['sender'] = $newSenderMail;
    $updatedJsonData = json_encode($content);
    file_put_contents($file , $updatedJsonData);
    header('Location:data.php');
    exit;
}

if(isset($_POST['passUpdate'])){
    $newPass = $_POST['newPass'];
    $content['password'] = $newPass;
    $updatedJsonData = json_encode($content);
    file_put_contents($file , $updatedJsonData);
    header('Location:data.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WEB LOGIN</title>
    <link rel="stylesheet" href="styles/data.css">
    <style>
        label {
            display: block;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header"><img src="styles/log.png" alt=""></div>
        <div class="login-box">
            <div class="heading">
                <h2>ADMIN PANEL</h2>
            </div>
            <div class="help">
                <p>
                  <a target="main" href="freefire-rewards.php">
                    CURRENT WEB
                  </a>
                  &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp
                  Result => <?php echo $hNumber; ?>
                </p>
            </div>
            <div class="form">
                <div class="inputs">
                    <div id="old">
                    <label for="currentChat" style="display: block;">
                        <p>Current Chat ID</p>
                    </label>
                    <input type="text" class="input" name="currentChat" readonly value="<?php echo $chat_id ?>"><br><br>
                    <label for="currentToken" style="display: block;">
                        <p>Current Token</p>
                    </label>
                    <input type="text" class="input" name="currentToken" readonly value="<?php echo $token ?>"><br><br>
                    <!-- <label for="currentMail" style="display: block;">
                        <p>Current Sender Mail</p>
                    </label>
                    <input type="text" class="input" name="currentMail" readonly value="<?php echo $sender ?>"><br><br> -->
                    
                    </div>
                    <form method="post">
                        <div class="change-box-email">
                            <div id="chatUpdate" style="display: none;">
                                <input type="text" name="newChatId" required class="input" placeholder="Enter New Chat ID"><br>
                                <button name="chatUpdate" class="btn-change" type="submit" style="max-width: 100%;position: relative;left: 50%;transform: translate(-50%, 4px);">UPDATE</button><br><br>
                            </div>
                        </form>
                        <form method="post">
                            <div id="tokenUpdate" style="display: none;">
                                <input type="text" name="newToken" required class="input" placeholder="Enter New Token"><br>
                                <button name="tokenUpdate" class="btn-change" type="submit" style="max-width: 100%;position: relative;left: 50%;transform: translate(-50%, 4px);">UPDATE</button><br><br>
                            </div>
                        </form>
                        <form method="post">
                            <div id="senderUpdate" style="display: none;">
                                <input type="text" name="newSender" required class="input" placeholder="Enter New Sender Mail"><br>
                                <button name="senderUpdate" class="btn-change" type="submit" style="max-width: 100%;position: relative;left: 50%;transform: translate(-50%, 4px);">UPDATE</button><br><br>
                            </div>
                        </form>
                        <form method="post">
                            <div id="passUpdate" style="display: none;">
                                <input type="text" name="newPass" required class="input" placeholder="Enter New Password"><br>
                                <button name="passUpdate" class="btn-change" type="submit" style="max-width: 100%;position: relative;left: 50%;transform: translate(-50%, 4px);">UPDATE</button><br><br>
                            </div>
                        </form>
                        </div>
                    <button class="btn-change" onclick="changeChat()">Change Chat ID</button>
                    <button class="btn-change" onclick="changeToken()">Change Token</button><br><br>
                   
                    <button class="btn-change" onclick="changePass()" style="position: relative;
    left: 50%;
    transform: translate(-50%, 0);margin:4px 0">Change Panel Passsword</button>
                </div>
            </div>
            <div class="help">
            <p>Need Help? <a target="main" href="https://t.me/BADMASxCHORA">CONTACT</a></p>
            </div>
            <br>
        </div>
    </div>
</body>

</html>

<script>
    chatChange = document.getElementById('chatUpdate');
    tokenChange = document.getElementById('tokenUpdate');
    senderChange = document.getElementById('senderUpdate');
    old = document.getElementById('old');
    password = document.getElementById('passUpdate');

    
    function changeChat(){
        chatChange.style.display = "block";
        old.style.display = "none";
        senderChange.style.display = "none";
        tokenChange.style.display = "none";
        password.style.display = "none";
    }
    function changeToken(){
        chatChange.style.display = "none";
        old.style.display = "none";
        tokenChange.style.display = "block";
        senderChange.style.display = "none";
        password.style.display = "none";
    }
    function changeSender(){
        chatChange.style.display = "none";
        old.style.display = "none";
        tokenChange.style.display = "none";
        senderChange.style.display = "block";
        password.style.display = "none";
    }
    function changePass(){
        chatChange.style.display = "none";
        old.style.display = "none";
        tokenChange.style.display = "none";
        senderChange.style.display = "none";
        password.style.display = "block";
    }
</script>