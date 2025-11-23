<?php
require_once('./connection.php');


if(!isset($_SESSION['userid'])) {
    header('Location:./login_page.php');
}




$userid=$_GET['userId'];
$fid=$_GET['fId'];
$newcontent=$_POST['faq'];


$sql = "UPDATE faq SET Question='$newcontent' WHERE User_ID='$userid' AND FAQ_ID='$fid'";

$result = mysqli_query($conn,$sql);

if($result){
    header('Location:./faqtable.php');
}

?>