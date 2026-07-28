<?php
session_start();
unset($_SESSION['alogin']);
unset($_SESSION['arole']);
header("location:index.php");
