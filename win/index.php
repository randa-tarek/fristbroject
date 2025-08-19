<?php
include './inc/db.php'; //هنا انكلود بتنادي ع المف الحساس الي فيه البياناتinclude
include './inc/form.php';// عملنا ملف خارجي زدا استدعا لي الغرض منه التنظيم
include './inc/select.php';// عملنا ملف خارجي زدا استدعا لي الغرض منه التنظيم
include './inc/db_close.php';// عملنا ملف خارجي زدا استدعا لي الغرض منه التنظيم
?>
 
 <?php  include_once './parts/header.php';
 include './parts/footer.php'?>
 

    <div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
    <div class="col-md-5 p-lg-5 mx-auto my-5">
      <img src="images\images.png" >
      <h1 class="display-4 fw-normal">Win with randa🎖️🏆</h1>
      <p class="lead fw-normal">باقي على فتح التسجيل</p>
      <h3 id="count_dawn"></h3>
      <p class="lead fw-normal">للسحب على ربح نسخه مجانية</p>
      <a class="btn btn-outline-secondary" href="#">Coming soon</a>
    </div> 
   <ul class="list-group list-group-flush">
  <li class="list-group-item">تابع البث المباشر على صفحتي على الفيسبوك ب التاريخ المذكور اعلاه</li>
  <li class="list-group-item">ببث مباشر لمدة ساعه عبارة عن اسئله واجوبه حره للجميع</li>
  <li class="list-group-item">تم فتح صفحه التسجيل هنا حيث ستقوم بتسجيل اسمك وايميلك</li>
  <li class="list-group-item">تم اختيار اسم واحد من قاعدة البيانات بشكل عشوائي</li>
  <li class="list-group-item">الرابح سيحصل على نسخه مجانيه من برنامج كامتريا</li>
</ul>  

    <div class="position-relative text-center bg-light">
    <div class="col-md-5 p-lg-5 mx-auto my-5"> 
  <form class="mt-5"  action="<?php echo $_SERVER["PHP_SELF"]?>" method="POST">
    <h3 >please enter your information</h3>

  <div class="mb-3">
    <label for="firstname" class="form-label">الاسم الاول</label>
    <input type="text" class="form-control"name="frirtname" id="firstname" value ="<?php echo $firstname?>"aria-describedby="emailHelp">
    <div id="emailHelp" class="form-text error"><?php echo $errors['firstnameerror']?></div>
  </div>
  <div class="mb-3">
    <label for="lastname" class="form-label">الاسم الاخير</label>
    <input type="text" class="form-control" name="lastname" id="lastname"value ="<?php echo $lastname?>" aria-describedby="emailHelp">
    <div id="emailHelp" class="form-text error"> <?php echo $errors['lastnameerror']?> </div>
  </div>
  <div class="mb-3">
    <label for="email" class="form-label">البريد الاكنروني </label>
    <input type="email" class="form-control" name="email"id="email" value ="<?php  echo $email?>"aria-describedby="emailHelp">
    <div id="emailHelp" class="form-text error"><?php echo $errors['emailerror']?></div>
    </div>
  </div>
  <button type="submit" name="submit" class="btn btn-primary"> Submit </button>

</form> 


<div id="loeder">
  <canvas id="circularloader" width="200" height="200"></canvas>
</div>

<!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal">
 اختيار الرابح
</button>

<!-- Modal -->
<div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog  modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
      
        <h5 class="modal-title" id="modalLabel">الرابح ف المسابقة</h5>
        <p class="card-text"></p>
      
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
         
            <h1 class="display-3 text-center modal-title" id="examplemodallabel"> <?php echo htmlspecialchars($user['firstname']) .'  ' .  htmlspecialchars($user['lastname']); ?></h1>
              

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>

<div class="row mp-5 pb-5 " id="cards">


<!--  
   <div class="col-sm-6">
    <div class="card my-2 bg-light bg-light">
      <div class="card-body">
        <h5 class="card-title">

          <?php echo htmlspecialchars($user['email']); ?>
        </p>
      </div>
    </div>
   </div>
  
</div> -->
