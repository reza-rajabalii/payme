
<?php 
    require_once "functions/pdo_conn.php"; 
    require_once "functions/hellpers.php"; 
    $name=$_POST['name'];

    if($_POST['submit']){
        // $queryinsert="INSERT INTO payment SET desc=?, money=? , cat_id=?,status=? ";
        $queryinsert="INSERT INTO `category`( `name` ) VALUES (?)";
        $stm=$conn->prepare($queryinsert);
        $stm->execute([$name]);
        Redirect('index.php');
    }
    else{
        echo "error";
    }

?>