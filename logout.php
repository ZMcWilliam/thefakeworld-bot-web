<?php

include $_SERVER['DOCUMENT_ROOT'] . "/templates/global.php";

session_start();
session_destroy();
redirect("/");

?>
