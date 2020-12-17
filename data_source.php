<?php
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');

include $_SERVER['DOCUMENT_ROOT'] . "/templates/global.php";

echo "data: " . get_bot_data() . "\n\n";

flush();
