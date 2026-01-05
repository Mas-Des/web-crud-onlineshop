<?php
session_start();

if (isset($_POST['selected'])) {
    $_SESSION['selected_items'] = $_POST['selected'];
} else {
    $_SESSION['selected_items'] = [];
}

echo "OK";
