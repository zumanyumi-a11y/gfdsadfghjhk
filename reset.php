<?php
ini_set("display_errors", 0);
unlink('xzw.json');
If (unlink('xzw.json')) {
  
} else {

}
header('Location: indexpanel.php');
?>