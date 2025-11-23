<?php
require_once('./connection.php');

$userid=$_GET['userId'];
$fid=$_GET['fId'];

$sql = "DELETE FROM feedback WHERE User_ID='$userid'AND Feedback_ID='$fid'";

$result = mysqli_query($conn,$sql);

if($result){
    header('Location:feedbacktable.php');
}

?>