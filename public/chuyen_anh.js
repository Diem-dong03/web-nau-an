let current=0;
function slide(delta){
 const slides=document.querySelectorAll('.hero section');
 current=(current+delta+slides.length)%slides.length;
 slides.forEach((s,i)=>s.hidden=i!==current);
}
