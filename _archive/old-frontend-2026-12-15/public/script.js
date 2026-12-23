const carousel = document.querySelector(".carousel");
const arrowBtns = document.querySelectorAll(".wrapper i");
const firstCardWidth = carousel.querySelector(".card1").offsetWidth ;
arrowBtns.forEach(btn => {
    btn.addEventListener("click",() =>{
    carousel.scrollLeft += btn.id === "left" ? -firstCardWidth : firstCardWidth ;
}) 
});

