

<?php

$firstname= $_POST["firstname"]??'';  
$lastname= $_POST["lastname"]??''; 
$email    = $_POST["email"]??'';

$errors = [
    'firstnameerror' => '',
    'lastnameerror'  => '',
    'emailerror'     => ''
];

if(isset($_POST["submit"])){   // هنا عملنا الشرط وقولنا متتنفزش غير لما اضغط على زرار سيبمت
   
     if(empty($firstname)){ //هنا قولناله لو الاسم الاول فارغ قولنا
        $errors ['firstnameerror'] ='enter the first name ';
     
     }if(empty($lastname)){ //نفس نظام الاولي 
         $errors ['lastnameerror'] ='enter the last name ';
     
     }if(empty($email)){ // نفس نظام الاتنين التانيين
         $errors ['emailerror'] ='enter the email';
     
     }if(!filter_var($email,FILTER_VALIDATE_EMAIL)){ // هنا بنتأكد إن الاميل صحيح 
         $errors ['emailerror'] ='يرجي ادخال بريد الكتروني صحيح ';
     }

     // هنا بقى لو مفيش أي أخطاء (يعني الاراي كلها فاضيه) نعمل عملية الإدخال
     if(!array_filter($errors)){
       
       $firstname= mysqli_real_escape_string($conn, $_POST["firstname"]);
       $lastname= mysqli_real_escape_string($conn,$_POST["lastname"]);
       $email   = mysqli_real_escape_string($conn,$_POST["email"]);

       $sql = "INSERT INTO users(firstname,lastname,email) 
               VALUES('$firstname','$lastname','$email')";// عملنا متغير وقولنا هندخل ف الجدوال القيم دي  

       if(mysqli_query($conn ,$sql)){  // هنا عملنا التنفيذ 
         header('location:'. $_SERVER["PHP_SELF"]) ; // هنا بنعمل تحديث للبيانات علطول 
       } else{
         echo 'ERROR: ' . mysqli_error($conn); // لو الاستعلام طلع غلط بينلي نوع الايرور 
       }
     }
}
?>