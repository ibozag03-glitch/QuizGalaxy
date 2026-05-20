Quiz_js_file
// Effet simple avant de lancer le quiz(pour le fichier view)

function startQuiz(event) {
    event.preventDefault();

    const btn = document.getElementById("startBtn");
    btn.innerHTML = "Lancement...";
    btn.disabled = true;

    setTimeout(() => {
        document.getElementById("quizForm").submit();
    }, 1000);
}