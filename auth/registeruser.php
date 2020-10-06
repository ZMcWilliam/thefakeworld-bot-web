<?php
include $_SERVER['DOCUMENT_ROOT'] . '/templates/functions.php';
    $db = get_bot_db();

    if (isset($_POST['uob'])) {
        $uob = $_POST['uob'];
        $cob = $_POST['cob'];
        
        $uobd = json_decode($uob, false);
        $uid = $uobd->{'id'};
        
        $old = $db->query("SELECT * FROM user WHERE uid = '" . $uid . "'");
        
        foreach ($old as $oldone) {
            $db->query("DELETE FROM user WHERE uid = '" . $uid . "'");
        }
        
	    if (!($stmt = $db->prepare('INSERT INTO user (uid, uob, cob) VALUES (?, ?, ?)'))) {
	    	echo "Prepare failed: (" . $db->errno . ") " . $db->error;
	    }

	    if (!$stmt->bind_param("sss", $uid, $uob, $cob)) {
	    	echo "Binding parameters failed: (" . $stmt->errno . ") " . $stmt->error;
	    }

	    if (!$stmt->execute()) {
	    	echo "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
	    }
    }
?>