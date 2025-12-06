<?php
$serverName = "TEEFHP\SQLEXP2017";
$database = "KFMC_Workforce";
$username = "TEEFHP\teefm";
$password = "2003";

$conn = new mysqli($serverName, $username, $password, $database);

if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

$departmentID = $_POST['department'];
$jobID = $_POST['job'];

$sql = "SELECT COUNT(*) AS TotalEmployees FROM Employees 
        WHERE DepartmentID = ? AND JobID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $departmentID, $jobID);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

echo "<h2>عدد الموظفين: {$row['TotalEmployees']}</h2>";

$stmt->close();
$conn->close();
?>
