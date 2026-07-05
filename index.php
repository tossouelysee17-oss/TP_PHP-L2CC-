<?php
session_start();

if (isset($_SESSION["user_id"])) {
    header("Location: posts/posts.php");
} else {
    header("Location: auth/login.php");
}
exit;