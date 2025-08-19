<!-- <?php
error_reporting(0); // السطر ده والي تحته من شات علشان يمسح التحذيرات
ini_set('display_errors', 0);

include './inc/db.php';
$fristname = $_POST["fristname"];
$lastname = $_POST["lastname"];
$email = $_POST["email"];

if (isset($_POST['submit'])) {
    $sql = "INSERT INTO users(fristname,lastname,email) 
            VALUES('$fristname','$lastname','$email')";

    if (empty($fristname)) {
        echo 'يرجي ادخال الاسم الاول';

    } elseif (empty($lastname)) {
        echo 'يرجي ادخال الاسم الاخير';
    } elseif (empty($email)) {
        echo 'يرجي ادخال الاميل';
    } else {

        if (mysqli_query($coon, $sql)) {
            header("location: randa.php");


        } else {
            echo 'ERROR:' . mysqli_error($coon);
        }
    }

}


$sql = 'SELECT * FROM users';
$result = mysqli_query($coon, $sql);
$users = mysqli_fetch_all($result);

/* cho '<pre>';
print_r($users);

echo '</pre>';
 */


mysqli_free_result($result);
mysqli_close($coon);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css">
    <title>Document</title>
</head>

<body style="background-color: white;">
    <form action="Ammar.php" method="POST">
        <input type="text" name="fristname" placeholder="Frist Name">
        <input type="text" name="lastname" placeholder="Last Name">
        <input type="email" name="email" placeholder="Email">
        <input type="submit" value="sent" name="submit">

    </form>



    <script src="./js/script.js"></script>
</body>

</html> -->