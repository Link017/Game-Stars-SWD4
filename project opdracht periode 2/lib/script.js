let spelEen = "Deep Rock Galactic";
let spelTwee = "Cyberpunk 2077";

let huidigReview = prompt("Welk review wil je bekijken?" , "Deep Rock Galactic")

switch(huidigReview){
    case spelEen:
        console.log("Huidige review: " + huidigeReview);
        document.getElementById("h1").innerHTML
        document.getElementById("p1").innerHTML
        break;
    case spelTwee:
        console.log("Huidige review: " + huidigeReview);
        break;
    default:
        console.log("Geen review");
        document.getElementById("h1").innerHTML = "Error 404 Page Not Found";
}
