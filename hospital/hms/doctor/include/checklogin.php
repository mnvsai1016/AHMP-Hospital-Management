<?php
function check_login()
{
    if(strlen($_SESSION['dlogin']) == 0)
    {	
        header("Location: index.php");
        exit();
    }
}
?>