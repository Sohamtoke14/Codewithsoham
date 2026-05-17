// Menu Toggle
document.getElementById("menuBtn").onclick = function () {
    let menu = document.getElementById("menu");
    menu.style.display = menu.style.display === "block" ? "none" : "block";
};

// 🔥 Change Hero Image
function changeHero() {
    const hero = document.querySelector(".hero");

    const images = [
        "https://images.unsplash.com/photo-1501785888041-af3ef285b470",
        "https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1",
        "https://images.unsplash.com/photo-1526778548025-fa2f459cd5c1"
    ];

    let random = Math.floor(Math.random() * images.length);
    hero.style.backgroundImage = `url(${images[random]})`;
}

// Booking Message
function bookTrip() {
    let name = document.getElementById("name").value;

    if(name === ""){
        alert("Please enter your name!");
    } else {
        alert("Thank you " + name + "! Your trip is booked ✈️");
    }
}