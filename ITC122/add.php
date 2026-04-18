<?php include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Title = $_POST['Title'];
    $FirstName = $_POST['FirstName'];
    $MiddleName = $_POST['MiddleName'];
    $LastName = $_POST['LastName'];
    $Suffix = $_POST['Suffix'];
    $DOB = $_POST['DOB'];
    $Address1 = $_POST['Address1'];
    $Address2 = $_POST['Address2'];
    $Barangay = $_POST['Barangay'];
    $City = $_POST['City'];
    $Province = $_POST['Province'];
    $Region = $_POST['Region'];
    $Contact = $_POST['Contact'];
    $Email = $_POST['Email'];
    $Status = $_POST['Status'];

    $stmt = $conn->prepare("INSERT INTO customer_raw (Title, FirstName, MiddleName, LastName, Suffix, DOB, Address1, Address2, Barangay, City, Province, Region, Contact, Email, Status) VALUES (:Title, :FirstName, :MiddleName, :LastName, :Suffix, :DOB, :Address1, :Address2, :Barangay, :City, :Province, :Region, :Contact, :Email, :Status)");
    
    $stmt->execute([
        ':Title' => $Title,
        ':FirstName' => $FirstName,
        ':MiddleName' => $MiddleName,
        ':LastName' => $LastName,
        ':Suffix' => $Suffix,
        ':DOB' => $DOB,
        ':Address1' => $Address1,
        ':Address2' => $Address2,
        ':Barangay' => $Barangay,
        ':City' => $City,
        ':Province' => $Province,
        ':Region' => $Region,
        ':Contact' => $Contact,
        ':Email' => $Email,
        ':Status' => $Status
    ]);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Add Customer</h2>

<form method="POST">
    <input class="form-control mb-2" name="Title" placeholder="Title">
    <input class="form-control mb-2" name="FirstName" placeholder="First Name" required>
    <input class="form-control mb-2" name="MiddleName" placeholder="Middle Name">
    <input class="form-control mb-2" name="LastName" placeholder="Last Name" required>
    <input class="form-control mb-2" name="Suffix" placeholder="Suffix">
    <input class="form-control mb-2" type="date" name="DOB" placeholder="yyyy/mm/dd">
    <input class="form-control mb-2" name="Address1" placeholder="Address Line 1">
    <input class="form-control mb-2" name="Address2" placeholder="Address Line 2">
    <input class="form-control mb-2" name="Barangay" placeholder="Barangay">
    <input class="form-control mb-2" name="City" placeholder="City">
    <input class="form-control mb-2" name="Province" placeholder="Province">
    <input class="form-control mb-2" name="Region" placeholder="Region">
    <input class="form-control mb-2" name="Contact" placeholder="Contact">
    <input class="form-control mb-2" type="email" name="Email" placeholder="Email">
    <input class="form-control mb-3" name="Status" placeholder="ACTIVE" value="ACTIVE">
    
    <button class="btn btn-success">Save</button>
    <a href="index.php" class="btn btn-secondary">Back</a>
</form>

</body>
</html>