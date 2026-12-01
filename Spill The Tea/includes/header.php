<?php
// header.php - same header for every page
// (set $page_title before including this file)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">

    <!-- shop awning (just a striped bar) -->
    <div class="awning"></div>

    <header>
        <div class="brand">
            <!-- Logo: milktea cup with pearls (plain SVG shapes) -->
            <svg class="logo" width="52" height="62" viewBox="0 0 56 66" xmlns="http://www.w3.org/2000/svg">
                <!-- straw -->
                <rect x="31" y="1" width="5" height="24" fill="#8fa66b" transform="rotate(12 33 13)"/>
                <!-- lid -->
                <rect x="7" y="17" width="42" height="8" rx="3" fill="#fbf5ea"/>
                <!-- cup -->
                <path d="M11 25 L45 25 L41 60 Q40.5 63 38 63 L18 63 Q15.5 63 15 60 Z" fill="#fbf5ea"/>
                <!-- milktea -->
                <path d="M12.6 34 L43.4 34 L41 60 Q40.5 63 38 63 L18 63 Q15.5 63 15 60 Z" fill="#c68a4e"/>
                <!-- pearls -->
                <circle cx="21" cy="57" r="3.3" fill="#3b2a20"/>
                <circle cx="28" cy="58" r="3.3" fill="#3b2a20"/>
                <circle cx="35" cy="57" r="3.3" fill="#3b2a20"/>
                <circle cx="24.5" cy="51" r="3.3" fill="#3b2a20"/>
                <circle cx="31.5" cy="51.5" r="3.3" fill="#3b2a20"/>
            </svg>
            <div>
                <h1><?php echo htmlspecialchars($shop_name); ?></h1>
                <p><?php echo $shop_tagline; ?> &nbsp;|&nbsp; <?php echo $owner_line; ?> &nbsp;|&nbsp; <?php echo $activity_line; ?></p>
            </div>
        </div>
    </header>

    <!-- navigation bar -->
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="index.php#menu">Menu</a>
        <a href="index.php#order">Order</a>
    </nav>

    <main>
