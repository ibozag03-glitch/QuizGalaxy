<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<link rel="stylesheet" href="http://localhost/QuizGalaxy/assets/css/style.css">

<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">QuizGalaxy</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Offcanvas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="http://localhost/QuizGalaxy/pages/messagerie/indexMessage.php">Messagerie</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="http://localhost/QuizGalaxy/pages/quiz/startQuiz.php">Quiz</a>
                    </li>
                </ul>
                <form class="d-flex me-auto col-5" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" style="width:100%;"/>
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
                <div class="btn-group dropstart me-5">
                    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php if(isset($_SESSION['login'])): echo $_SESSION['prenom'];?>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="http://localhost/QuizGalaxy/pages/user/profil.php">Profil</a></li>
                        <li><a class="dropdown-item" href="http://localhost/QuizGalaxy/pages/user/mes-favoris.php">Quiz Favoris</a></li>
                        <li><a class="dropdown-item" href="http://localhost/QuizGalaxy/pages/auth/logout.php">Déconnexion</a></li>
                    </ul>
                        <?php else:  echo "Compte"; ?>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="http://localhost/QuizGalaxy/pages/auth/login.php">Se connecter</a></li>
                        <li><a class="dropdown-item" href="http://localhost/QuizGalaxy/pages/auth/register.php">S'inscrire</a></li>
                    </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</nav>

