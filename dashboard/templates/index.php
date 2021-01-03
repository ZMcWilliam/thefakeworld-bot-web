<?php

include $_SERVER['DOCUMENT_ROOT'] . "/templates/global.php";

if (!isset($_SESSION["state"])) { 
    redirect("/login"); 
    die();
}

redirect("/servers");