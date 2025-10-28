<?php 
define('BASE_URL' , "http://localhost/payme/");

function Redirect($url)
{
    header('Location:'.trim(BASE_URL , "/ ")."/".trim($url , "/ "));
}
function assets($file)
{
   return trim(BASE_URL , "/ ")."/".trim($file , "/ ");
}
?>




<?php




?>