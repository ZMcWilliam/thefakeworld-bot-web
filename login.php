<?php
 
include $_SERVER['DOCUMENT_ROOT'] . "/templates/global.php";

if (isset($_GET["guild_id"])) {
    redirect("/manage/" . $_GET["guild_id"]);
    die();
}
if (!isset($_GET['code']) OR !isset($_GET['state'])) {
    redirect(discord_url("398344371201769473", "http://dev.bot.thefakeworld.net/login.php", "identify guilds"));
    die();
}

discord_init("http://dev.bot.thefakeworld.net/login.php", "398344371201769473", "SdeymqSVOeVQd4jDs9OprJPrEppfJ6Tt");
discord_get_user();
 
redirect("/servers");

?>
 
 
