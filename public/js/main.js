function passwordToText() {
    var x = document.getElementById("inputPassword");
    if (x.type === "password") {
        x.type = "text";
    } else {
        x.type = "password";
    }
}

function passwordToText1() {
    var x = document.getElementById("inputPassword1");
    if (x.type === "password") {
        x.type = "text";
    } else {
        x.type = "password";
    }
}

function bigText(x) {
    x.style.fontSize = "18px";
}
  
function normalText(x) {
    x.style.fontSize = "17px";
}

function bigText1(x) {
    x.style.fontSize = "16px";
    x.style.color = "#D0BB7E";
}
  
function normalText1(x) {
    x.style.fontSize = "15px";
    x.style.color = "white";
}

// Affiche les flèches du carousel en fonction de la taille de la fenêtre
if (window.innerWidth > 650) {
    $('#arrows').html(
        '<button style="color:#494848" class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">'+
        '<span class="carousel-control-prev-icon" aria-hidden="true"></span>'+
        '<span style="font-size:35px" class="visually"><strong><</strong></span></button>'+
        '<button style="color:#494848" class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">'+
        '<span class="carousel-control-next-icon" aria-hidden="true"></span>'+
        '<span style="font-size:35px" class="visually"><strong>></strong></span></button>'
        )
    }
