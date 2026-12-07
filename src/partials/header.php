<?php
require_once "config.php";
include_once "utils.php";
?>
<!DOCTYPE html>
<html lang="en" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jeu du Pendu</title>
    <link rel="stylesheet" href="./css/style.css">
    <link rel="icon" href="./images/hangled-icone.svg">
</head>
<body>
    <header class="header">
        <nav class="nav_bar">
            <img src="./images/hangled-icone.svg" alt="logo">
            <h1 class="title"><a href="index.php"><span style="color: #F2C14E">The</span> hangled </a></h1>
            <section class="option_bar">
                <ul>
                    <li><a href="./index.php">Home</a></li>
                    <?php if (is_admin($dbh, $_SESSION["user_id"] ?? '')): ?>
                        <li><a href="./admin.php">admin</a></li>
					<?php endif ; ?>
                    <li><a href="./rules.php">how to play</a></li>
                    <li><a href="./ranking.php">ranking</a></li>
                    <?php if (isset($_SESSION["user_id"])): ?>
                        <li><a href="./sign_out.php" class="bouton_nav">logout</a></li>
                    <?php else :?>
                        <li><a href="./login.php" class="bouton_nav">login</a></li>
                    <?php endif ; ?>
                </ul>
            </section>
        </nav>
    </header>
