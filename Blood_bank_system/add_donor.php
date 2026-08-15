<?php
session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

include("config/db.php");

$message = "";

if(isset($_POST['save']))
{
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $blood_group = mysqli_real_escape_string($conn,$_POST['blood_group']);
    $gender = mysqli_real_escape_string($conn,$_POST['gender']);
    $age = mysqli_real_escape_string($conn,$_POST['age']);
    $phone = mysqli_real_escape_string($conn,$_POST['phone']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $city = mysqli_real_escape_string($conn,$_POST['city']);
    $status = mysqli_real_escape_string($conn,$_POST['status']);

    $sql = "INSERT INTO donors
    (name,blood_group,gender,age,phone,email,city,status)
    VALUES
    ('$name','$blood_group','$gender','$age','$phone','$email','$city','$status')";

    if(mysqli_query($conn,$sql))
    {
        header("Location: donors.php");
        exit();
    }
    else
    {
        $message = "Error : ".mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Add Donor</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
    font-family:Segoe UI;
}

.container{
    max-width:800px;
    margin-top:40px;
}

.card{
    border:none;
    border-radius:12px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
}

.card-header{
    background:#C0392B;
    color:white;
    font-size:22px;
    font-weight:bold;
}

.btn-danger{
    background:#C0392B;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<div class="card-header">

<i class="fa-solid fa-user-plus"></i>

Add New Donor

</div>

<div class="card-body">

<?php

if($message!="")
{
    echo "<div class='alert alert-danger'>$message</div>";
}

?>

<form method="POST">

<div class="row">

<div class="col-md-6 mb-3">

<label>Name</label>

<input
type="text"
name="name"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>Blood Group</label>

<select
name="blood_group"
class="form-control"
required>

<option value="">Select</option>

<option>A+</option>
<option>A-</option>
<option>B+</option>
<option>B-</option>
<option>AB+</option>
<option>AB-</option>
<option>O+</option>
<option>O-</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Gender</label>

<select
name="gender"
class="form-control"
required>

<option>Male</option>

<option>Female</option>

<option>Other</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Age</label>

<input
type="number"
name="age"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>Phone Number</label>

<input
type="text"
name="phone"
class="form-control"
maxlength="10"
required>

</div>

<div class="col-md-6 mb-3">

<label>Email Address</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>City</label>

<input
type="text"
name="city"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>Status</label>

<select
name="status"
class="form-control">

<option value="Active">Active</option>

<option value="Inactive">Inactive</option>

</select>

</div>

</div>

<hr>

<div class="text-center">

<button
type="submit"
name="save"
class="btn btn-danger">

<i class="fa-solid fa-floppy-disk"></i>

Save Donor

</button>

<a
href="donors.php"
class="btn btn-secondary">

<i class="fa-solid fa-arrow-left"></i>

Back

</a>

</div>

</form>

</div>

</div>

</div>

</body>

</html>