<?php
session_start();
$currency = strip_tags($_GET["currency"]);
//Turkish lira or European euro or American dollar
if ($currency == "TRY" || $currency == "EUR" || $currency == "USD") {
    $_SESSION["currency"] = $currency;
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
} else {
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}
