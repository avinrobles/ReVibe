<?php
require_once 'includes/config_session.inc.php';

if (!isset($_SESSION["user_id"])) {
    header('Location: index.php');
}
$openSurvey = 'yes';
$now = time();
$birth = strtotime($_SESSION['birthdate']);
if (($now-$birth) < 432000 && $_SESSION['user_status'] == 'survey_pending') {
    $openSurvey = 'yes';
} elseif ($_SESSION['user_status'] == 'survey_done') {
    $openSurvey = 'done';
} 
// else {
//     $openSurvey = 'no';
// }

require_once 'includes/survey_view.inc.php';
#var_dump($_SESSION);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Survey | ReVibe</title>
    <link rel="stylesheet" href="css/reset.css">
    <?php require 'parts/css.parts.php';?>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

</head>
<body class="home-gradient">
    <div class="grid-main">
        <div class="grid-container header">
            <div class="title-header"><p class="bold">User Survey</p>
            </div>
        </div>
        <div class="grid-container main-content main">
            <div class="grid-box-static custom-size center">
                
            <?php 
            if ($openSurvey == 'yes') show_open($_SESSION["user_id"]);
            elseif ($openSurvey == 'done') show_done();
            else show_closed();
            ?>

            </div>
        </div>
    </div>
    <?php require 'parts/sidebar.parts.php';?>
</body>
<script>
    let burger = document.querySelector("#burger");
    let sidebar = document.querySelector('.sidebar');
    burger.onclick = function() {
        sidebar.classList.toggle('active');
    }

</script>
</html>