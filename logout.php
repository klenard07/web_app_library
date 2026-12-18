<?php
// Καταστροφή του session και επιστροφή στη δημόσια αρχική σελίδα
session_start();
session_unset();
session_destroy();
header("Location: index.php");
exit();
?>