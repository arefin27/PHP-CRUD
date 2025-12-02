<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP CRUD Application</title>

    <!-- Main styles -->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style-feed.css">

    <style>
        
        .topbar {
            width: 100%;
            background: #ffffff;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .topbar .logo {
            font-size: 22px;
            font-weight: 700;
            background: linear-gradient(90deg,#4f46e5,#7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .topbar .search-box {
            width: 360px;
            max-width: 100%;
            padding: 10px 14px;
            border-radius: 20px;
            border: 1px solid #e5e7eb;
            background: #f9fafb;
            font-size: 14px;
        }

        .topbar .top-right {
            display: flex;
            gap: 14px;
            align-items: center;
        }

        .top-icon {
            font-size: 20px;
            text-decoration: none;
            color: #4b5563;
            padding: 6px 10px;
            border-radius: 8px;
            transition: 0.15s;
        }

        .top-icon:hover {
            background: #f3f4f6;
        }

      
        .page-wrapper {
            width: 100%;
            padding: 20px;
        }
    </style>
</head>

<body>


<div class="topbar">
    <!-- LEFT -->
    <div class="top-left">
        <div class="logo">CRUD</div>
    </div>

    <!-- CENTER -->
    <div class="top-center">
        <input type="search" class="search-box" placeholder="Search…">
    </div>

    <!-- RIGHT -->
    <div class="top-right">
        <a href="index.php" class="top-icon">🏠</a>
        <a href="read.php" class="top-icon">👥</a>
        <a href="create.php" class="top-icon">➕</a>
        <a href="#" class="top-icon">🔔</a>
        <a href="#" class="top-icon">⚙️</a>
    </div>
</div>


<div class="page-wrapper">
