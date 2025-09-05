<?php
$conn=mysqli_connect("localhost","root","", "tutty");
if($conn) {
    echo "Connected";
} else {
    echo "Failed";
}


$username=$_POST['althea'];
$password=$_POST['tutty'];

$data = "INSERT INTO login VALUES('',$'althea','tutty,)";
$check = mysqli_query($conn,$data);
if($check){
    echo "Data sended";
}
else{
    echo "Data not send";
}

?>