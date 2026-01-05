<?php
include "auth.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- ADMIN CSS -->
    <link rel="stylesheet" href="assets/css/admin-core.css">
    <link rel="stylesheet" href="assets/css/admin-layout.css">
    <link rel="stylesheet" href="assets/css/admin-components.css">
</head>
<body>

<div class="admin-panel">
    <div class="admin-layout">

        <!-- SIDEBAR -->
        <aside class="admin-sidebar">
            <h2 class="logo">ADMIN</h2>

            <nav class="admin-menu">
                <a href="dashboard.php" class="menu-item">Dashboard</a>
                <a href="peserta.php" class="menu-item">Peserta</a>
                <a href="logout.php" class="menu-item logout">Logout</a>
            </nav>
        </aside>

        <!-- CONTENT -->
        <main class="admin-content">

            <!-- TOPBAR -->
            <header class="admin-topbar">
                <span>Panel Administrator</span>
            </header>

            <section class="admin-page">
