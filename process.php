<?php

$name = $_POST['username'];

header("Location: greet.php?name=".$name);

exit();

?>