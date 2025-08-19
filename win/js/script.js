var countDownDate = new Date("Jan 2, 2027 15:3:25").getTime();
var x = setInterval(function() {
  var counter=  document.querySelector("#count_dawn") ;
  var now = new Date().getTime();
  var distance = countDownDate - now;
  var days = Math.floor(distance / (1000 * 60 * 60 * 24));
  var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  var seconds = Math.floor((distance % (1000 * 60)) / 1000);
  counter.innerHTML = days + "يوم " + hours + "ساعه "
  + minutes + "دقيقه " + seconds + "ثانيه ";
  if (distance < 0) {
    clearInterval(x);
    counterinnerHTML = "لقد وصلت متاخرا";
  }
}, 1000);




var myModal = new bootstrap.Modal(document.getElementById('Modal'), {
  Keyboard : false
})


const win = document .querySelector("#winner");

win.addEventListener('click', function(){
   alert('test');
});