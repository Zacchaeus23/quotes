<?php
$title = "Amazing Quotes";
ob_start();
include __DIR__ ."/./template/home.html.php";
$output = ob_get_clean();
include __DIR__ ."/template/layout.html.php";