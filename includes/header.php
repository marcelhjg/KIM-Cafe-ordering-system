<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>KIM CAFÉ | Cozy Café Menu</title>
    <link rel="stylesheet" href="css/style.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
</head>
<body>
<header class="site-header">
    <div class="topbar container">
        <div class="brand">
            <a href="index.php">KIM CAFÉ</a>
        </div>
        <nav class="site-nav">
            <a href="index.php">Home</a>
            <a href="menu.php">Menu</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
            <a href="cart.php" class="button button-alt">Cart</a>
        </nav>
        <button class="nav-toggle" id="navToggle">Menu</button>
    </div>
</header>
<div class="mobile-menu" id="mobileMenu">
    <a href="index.php">Home</a>
    <a href="menu.php">Menu</a>
    <a href="#about">About</a>
    <a href="#contact">Contact</a>
    <a href="cart.php">Cart</a>
</div>
<main>
