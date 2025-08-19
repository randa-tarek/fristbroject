<?php

// اغلاق قاعده البيانات مهمه
mysqli_free_result($result);// حرر هذا العلومات من الريسولت 
mysqli_close($conn);//اغلاق قاعده البيانت 

?>