<?php
// إعدادات الاتصال
$serverName = "TEEFHP\SQLEXP2017"; // اسم الخادم كما يظهر في الصورة
$database = "KFMC_Workforce";      // اسم قاعدة البيانات

// إنشاء الاتصال باستخدام Windows Authentication
$connectionInfo = array("Database" => $database);
$conn = sqlsrv_connect($serverName, $connectionInfo);

// التحقق من الاتصال
if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}

echo "تم الاتصال بقاعدة البيانات بنجاح!";
?>