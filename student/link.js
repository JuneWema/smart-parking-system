/* This javascript file disables the book now link if at all the status is occupied
   or if at all the status is booked not allowing the student to proceed with the process.
*/
const occupiedCards = document.querySelectorAll(".parking--card.occupied");
const bookedCards = document.querySelectorAll(".parking--card.booked")

occupiedCards.forEach(function (card) {
    const bookLink = card.querySelector(".book");

    bookLink.addEventListener("click", function (event) {
        event.preventDefault();
    });

    bookLink.textContent = "Space Occupied";
    bookLink.style.opacity = "0.5";
    bookLink.style.cursor = "not-allowed";
});
bookedCards.forEach(function (card){
    const link = card.querySelector(".book");

    link.addEventListener("click", function (event){
        event.preventDefault();
    });

    link.textContent = "Space Booked";
    link.style.opacity ="0.5";
    link.style.cursor = "not-allowed";
});