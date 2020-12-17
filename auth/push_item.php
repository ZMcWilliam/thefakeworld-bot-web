<?php
include $_SERVER['DOCUMENT_ROOT'] . '/templates/functions.php';

$db = get_bot_high_db();

    if (isset($_POST['is_bug'])) {
        $origin = "web";
        $type = "bug";
        $data = $_POST['data'];
        $user = $_POST['user'];
        
	    if (!($stmt = $db->prepare('INSERT INTO events (origin, type, data, data_user) VALUES (?, ?, ?, ?)'))) {
	    	echo "Prepare failed: (" . $db->errno . ") " . $db->error;
	    }

	    if (!$stmt->bind_param("ssss", $origin, $type, $data, $user)) {
	    	echo "Binding parameters failed: (" . $stmt->errno . ") " . $stmt->error;
	    }

	    if (!$stmt->execute()) {
	    	echo "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
	    }
    }
    
    if (isset($_POST['is_suggestion'])) {
        $origin = "web";
        $type = "suggestion";
        $data = $_POST['data'];
        $user = $_POST['user'];
        
	    if (!($stmt = $db->prepare('INSERT INTO events (origin, type, data, data_user) VALUES (?, ?, ?, ?)'))) {
	    	echo "Prepare failed: (" . $db->errno . ") " . $db->error;
	    }

	    if (!$stmt->bind_param("ssss", $origin, $type, $data, $user)) {
	    	echo "Binding parameters failed: (" . $stmt->errno . ") " . $stmt->error;
	    }

	    if (!$stmt->execute()) {
	    	echo "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
	    }
    }
        
    if (isset($_POST['is_town'])) {
        $origin = "web";
        $type = "town";
        $data = $_POST['data'];
        $user = $_POST['user'];
        
	    if (!($stmt = $db->prepare('INSERT INTO events (origin, type, data, data_user) VALUES (?, ?, ?, ?)'))) {
	    	echo "Prepare failed: (" . $db->errno . ") " . $db->error;
	    }

	    if (!$stmt->bind_param("ssss", $origin, $type, $data, $user)) {
	    	echo "Binding parameters failed: (" . $stmt->errno . ") " . $stmt->error;
	    }

	    if (!$stmt->execute()) {
	    	echo "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
	    }
    }
    
    echo "<script>window.location.replace('https://bot.thefakeworld.net/auth/?option=done')</script>";
?>