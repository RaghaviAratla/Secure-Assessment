let time = 600;

let timer = setInterval(function(){

let minutes = Math.floor(time / 60);
let seconds = time % 60;

document.getElementById("timer").innerHTML =
minutes + ":" + seconds;

time--;

if(time < 0){
clearInterval(timer);
alert("Time Up!");
document.getElementById("examForm").submit();
}

},1000);

document.addEventListener("visibilitychange", function(){

if(document.hidden){

alert("Tab switching detected! Exam will be submitted.");

document.getElementById("examForm").submit();

}

});