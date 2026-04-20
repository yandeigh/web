<?php

setcookie("first_name", "Ayanda", time() + (86400 * 30), "/");
setcookie("last_name", "Rikhotso", time() + (86400 * 30), "/");
setcookie("student_number", "12345678", time() + (86400 * 30), "/");
setcookie("time",date("Y-m-d H:i:s"), time() + (86400 * 30), "/");
?>

<!DOCTYPE html>
<html>
<body>

<?php

if(isset($_COOKIE["first_name"])) {
    echo "First Name: " . $_COOKIE["first_name"] . "<br>";
} else {
    echo "First Name cookie not set<br>";
}

if(isset($_COOKIE["last_name"])) {
    echo "Last Name: " . $_COOKIE["last_name"] . "<br>";
} else {
    echo "Last Name cookie not set<br>";
}

if(isset($_COOKIE["student_number"])) {
    echo "Student Number: " . $_COOKIE["student_number"] . "<br>";
} else {
    echo "Student Number cookie not set<br>";
}

if(isset($_COOKIE["time"])) {
    echo "Cookie Created At: " . $_COOKIE["time"] . "<br>";
} else {
    echo "Time cookie not set <br>";
}
?>

</body>
</html>