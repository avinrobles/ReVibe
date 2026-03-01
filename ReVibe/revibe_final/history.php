<?php
require_once 'includes/config_session.inc.php';

if (!isset($_SESSION["user_id"])) {
    header('Location: index.php');
}

require_once 'includes/show_history.inc.php';
require_once 'includes/recos_view.inc.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recommendation History | ReVibe</title>
    <link rel="stylesheet" href="css/reset.css">
    <?php require 'parts/css.parts.php';?>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

</head>
<body class="home-gradient">
    <div class="grid-main">
        <div class="grid-container header">
            <div class="title-header"><p class="bold">Recommendation History</p>
            </div>
        </div>
        <div class="grid-container main-content main">
            <div class="grid-box-static">
                <p class="big bold">All the recommendations you have made can be accessed here.</p><br>
                    <?php 
                    if($history) {
                        display_history($history);
                    } else {
                        display_default();
                    }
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