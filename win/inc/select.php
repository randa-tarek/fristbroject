<?php
// هنا بكتب الاستعلام: هاتلي صف واحد (LIMIT 1) عشوائي (ORDER BY RAND()) من جدول users
$sql = "SELECT * FROM users order by RAND() LIMIT 1  ";  

// هنا بنفذ الاستعلام على قاعدة البيانات من خلال الاتصال ($coon)
$result = mysqli_query($conn, $sql);  

// هنا بجيب نتيجة الاستعلام (صف واحد بس) في شكل Array مرتب بمفاتيح الأعمدة
// يعني هقدر أتعامل مع القيم كده: $user['fristname'], $user['lastname'], $user['email']
$user = mysqli_fetch_assoc($result); 
?>