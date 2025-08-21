<?php
require_once '../include/connectdb.php';


if(isset($_GET['delete']))
{
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM adminusers WHERE usersId = $id") or die($mysqli->error());



}
header ("Location: ../admin/admin_staff.php");

