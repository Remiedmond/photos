
let button = document.querySelector('img'); 
let x = document.querySelector('input');


button.addEventListener("click", (e) => {
    console.log(e);
    button.style.width = "100px"; 
   
});
button.addEventListener("dblclick", (e) => {
    button.style.backgroundColor = "#0000"; // fond en jaune
    let message = "bouton doublecliqué à cet endroit("+e.screenX+","+e.screenY+")";
     display(message); 
     console.log(message);
 });
 