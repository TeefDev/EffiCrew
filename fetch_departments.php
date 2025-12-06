<?php
$serverName = "TEEFHP\SQLEXP2017";
$database = "KFMC_Workforce";
$username = "TEEFHP\teefm";
$password = "2003";

// الاتصال بقاعدة البيانات
$conn = new mysqli($serverName, $username, $password, $database);

if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

$sql = "SELECT DepartmentID, DepartmentName FROM Departments";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<option value='{$row['DepartmentID']}'>{$row['DepartmentName']}</option>";
    }
} else {
    echo "<option value=''>لا توجد أقسام</option>";
}

$conn->close();
?>