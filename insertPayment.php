
<?php 
    require_once "functions/pdo_conn.php"; 
    require_once "functions/hellpers.php"; 
$desc=$_POST['desc'];
$money=$_POST['money'];
$cat_id=$_POST['cat_id'];
$status=$_POST['status'];

    if($_POST['submit']){
        // $queryinsert="INSERT INTO payment SET desc=?, money=? , cat_id=?,status=? ";
        $queryinsert="INSERT INTO `payment`( `desc`, `money`, `cat_id`, `status`) VALUES (?,?,?,?)";
        $stm=$conn->prepare($queryinsert);
        $stm->execute([$desc , $money ,$cat_id , $status]);
        Redirect('index.php');
    }
    else{
        echo "error";
    }

?>