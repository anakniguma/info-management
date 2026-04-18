<?php include 'db.php';

$id = $_GET['ID'];

$stmt = $conn->prepare("SELECT * FROM customer_raw WHERE ID = :ID");
$stmt->execute([':ID' => $id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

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

    $stmt = $conn->prepare("UPDATE customer_raw SET Title=:Title, FirstName=:FirstName, MiddleName=:MiddleName, LastName=:LastName, Suffix=:Suffix, DOB=:DOB, Address1=:Address1, Address2=:Address2, Barangay=:Barangay, City=:City, Province=:Province, Region=:Region, Contact=:Contact, Email=:Email, Status=:Status WHERE ID=:ID");
    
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
        ':Status' => $Status,
        ':ID' => $id
    ]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Edit Customer</h2>

<form method="POST">
    <label class="form-label">Title</label>
    <input class="form-control mb-2" name="Title" value="<?php echo htmlspecialchars($row['Title'] ?? ''); ?>">
    <label class="form-label">First Name</label>
    <input class="form-control mb-2" name="FirstName" value="<?php echo htmlspecialchars($row['FirstName'] ?? ''); ?>" required>
    <label class="form-label">Middle Name</label>
    <input class="form-control mb-2" name="MiddleName" value="<?php echo htmlspecialchars($row['MiddleName'] ?? ''); ?>">
    <label class="form-label">Last Name</label>
    <input class="form-control mb-2" name="LastName" value="<?php echo htmlspecialchars($row['LastName'] ?? ''); ?>" required>
    <label class="form-label">Suffix</label>
    <input class="form-control mb-2" name="Suffix" value="<?php echo htmlspecialchars($row['Suffix'] ?? ''); ?>">
    <label class="form-label">Date of Birth</label>
    <input class="form-control mb-2" type="date" name="DOB" value="<?php echo htmlspecialchars($row['DOB'] ?? ''); ?>">
    <label class="form-label">Address 1</label>
    <input class="form-control mb-2" name="Address1" value="<?php echo htmlspecialchars($row['Address1'] ?? ''); ?>">
    <label class="form-label">Address 2</label>
    <input class="form-control mb-2" name="Address2" value="<?php echo htmlspecialchars($row['Address2'] ?? ''); ?>">
    <label class="form-label">Barangay</label>
    <input class="form-control mb-2" name="Barangay" value="<?php echo htmlspecialchars($row['Barangay'] ?? ''); ?>">
    <label class="form-label">City</label>
    <input class="form-control mb-2" name="City" value="<?php echo htmlspecialchars($row['City'] ?? ''); ?>">
    <label class="form-label">Province</label>
    <input class="form-control mb-2" name="Province" value="<?php echo htmlspecialchars($row['Province'] ?? ''); ?>">
    <label class="form-label">Region</label>
    <input class="form-control mb-2" name="Region" value="<?php echo htmlspecialchars($row['Region'] ?? ''); ?>">
    <label class="form-label">Contact</label>
    <input class="form-control mb-2" name="Contact" value="<?php echo htmlspecialchars($row['Contact'] ?? ''); ?>">
    <label class="form-label">Email</label>
    <input class="form-control mb-2" type="email" name="Email" value="<?php echo htmlspecialchars($row['Email'] ?? ''); ?>">
    <label class="form-label">Status</label>
    <input class="form-control mb-3" name="Status" value="<?php echo htmlspecialchars($row['Status'] ?? ''); ?>">
    
    <button class="btn btn-warning">Update</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
</form>

</body>
</html>