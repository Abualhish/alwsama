<?php
include "db.php";

$name = $_POST['name'];
$phone = $_POST['phone'];
$location = $_POST['location'];
$details = $_POST['details'];
$service = $_POST['service'];

$conn->query("INSERT INTO requests(name,phone,location,details,service,status)
VALUES('$name','$phone','$location','$details','$service','pending')");

echo "
<script>
alert('تم إرسال طلبك بنجاح');
window.location.href='index.php';
</script>
";
?>