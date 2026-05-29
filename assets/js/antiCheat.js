/* envoie une alerte au serveur PHP */

function alerte(type) {

    var xhr = new XMLHttpRequest();

    xhr.open("POST", "../../pages/quiz/antiCheatService.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function () {

        if (xhr.readyState == 4 && xhr.status == 200) {

            var reponse = JSON.parse(xhr.responseText);

            // avertissement reçu
            if (reponse.status == "warning") {
                alert("⚠️ Avertissement " + reponse.warnings);
            }

            // blocage utilisateur
            if (reponse.status == "blocked") {
                alert("❌ Tu as été bloqué pour triche");
                window.location.href = "../../index.php";
            }
        }
    };

    xhr.send("type=" + type);
}


/* passage en plein écran */

function fullscreen() {
    if (document.documentElement.requestFullscreen) {
        document.documentElement.requestFullscreen();
    }
}


/* sortie du plein écran */

document.addEventListener("fullscreenchange", function () {
    if (!document.fullscreenElement) {
        alerte("fullscreen_exit");
    }
});


/* changement d’onglet */

document.addEventListener("visibilitychange", function () {
    if (document.hidden == true) {
        alerte("tab_switch");
    }
});


/* clic droit bloqué */

document.addEventListener("contextmenu", function (e) {
    e.preventDefault();
    alerte("right_click");
});


/* copier */

document.addEventListener("copy", function (e) {
    e.preventDefault();
    alerte("copy_attempt");
});


/* coller */

document.addEventListener("paste", function (e) {
    e.preventDefault();
    alerte("copy_attempt");
});


/* timer 10 minutes */

var temps = 600;

function timer() {

    var interval = setInterval(function () {

        var min = Math.floor(temps / 60);
        var sec = temps % 60;

        var affichage = document.getElementById("timer");

        if (affichage) {
            affichage.innerHTML = min + ":" + (sec < 10 ? "0" + sec : sec);
        }

        temps = temps - 1;

        // temps écoulé
        if (temps < 0) {
            clearInterval(interval);
            alerte("timeout");
        }

    }, 1000);
}


/* lancement automatique */

document.addEventListener("click", function init() {
    fullscreen();
    timer();
    document.removeEventListener("click", init);
});