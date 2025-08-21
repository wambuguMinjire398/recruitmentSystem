<?php
require_once '../include/connectdb.php';


if(isset($_GET['decline']))
{
    $id = $_GET['decline'];
    mysqli_query($conn, "UPDATE nurse SET  apply_condition = 'decline' WHERE id = $id") or die($mysqli->error());



}
header ("Location: ../manage_applicants/viewNurse.php");

if(isset($_GET['accept']))
{
    $id = $_GET['accept'];
    mysqli_query($conn, "UPDATE nurse SET  apply_condition = 'accept' WHERE id = $id") or die($mysqli->error());



}
header ("Location: ../manage_applicants/viewNurse.php");
