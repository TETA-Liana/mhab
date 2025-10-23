<?php
$host = 'localhost';  // or '127.0.0.1'
$dbname = 'mhatechr_1';
$user = 'mhatechr_1';
$pass = 'smZcG!!4UuP';
$port = 3306;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // show all errors

try {
    $mysqli = new mysqli($host, $user, $pass, $dbname, $port);
    echo "✅ Database connection works!\n";
} catch (mysqli_sql_exception $e) {
    echo "❌ Connection failed!\n";
    echo "Error code: " . $e->getCode() . "\n";
    echo "Error message: " . $e->getMessage() . "\n";

    // Analyze common errors
    if (strpos($e->getMessage(), 'Access denied') !== false) {
        echo "- This usually means the username or password is wrong, or the user does not have privileges.\n";
    } elseif (strpos($e->getMessage(), 'Unknown database') !== false) {
        echo "- The database name is wrong or does not exist.\n";
    } elseif (strpos($e->getMessage(), 'php_network_getaddresses') !== false) {
        echo "- The host is incorrect (localhost vs 127.0.0.1).\n";
    }
}
?>
