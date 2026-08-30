<?php
echo '<h1>Session page 2:</h1>';
 session_start();

?>
<html>
<head>
<title>Session2</title>
</head>
<body>
<?php

echo "Welcome " . $_SESSION['name'] . "<br>";
echo "Email: " . $_SESSION['email'] . "<br>";
echo "Role: " . $_SESSION['role'];
?>
</body>
</html>