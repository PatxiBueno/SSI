<?php
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Grupo 20 SIW</title>

    <!--META-->
    <meta name="viewport" content="width=device-width initial-scale=1.0">

    <!--FONTS-->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700" rel="stylesheet">


    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.linearicons.com/free/1.0.0/icon-font.min.css">
    <!--CSS-->
    <link rel="stylesheet" type="text/css" href="css/grid.css">
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="stylesheet" type="text/css" href="css/menu.css">
    <link rel="stylesheet" type="text/css" href="css/responsive.css">
    <link rel="stylesheet" type="text/css" href="css/animate.css">
    <!--JS y Bootstrap para ayudar con los formularios-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

    <!-- jsPDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <!-- autoTable plugin for jsPDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.18/jspdf.plugin.autotable.min.js"></script>

</head>

<body>
<!--
<div class="se-pre-con">
    <div class="cssload-container">
        <div class="cssload-loading"><i></i><i></i><i></i><i></i></div>
    </div>
</div>
-->
<header>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="menuside">
                    <div id="o-wrapper" class="o-wrapper">

                        <button id="c-button--slide-left"><i class="fa fa-bars fa-lg" aria-hidden="true"></i></button>

                    </div><!-- /o-wrapper -->
                </div>
                <div class="logo"><a href="#"><img src="images/logo.png" alt=""/></a></div>
                <nav id="topmenu">
                    <ul>
                        <?php if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true): ?>
                            <li><button id="register-btn">Register</button></li>
                            <li><button id="login-btn">Login</button></li>
                        <?php else: ?>
                            <li><span>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></span></li>
                            <li><button id="logout-btn">Logout</button></li>
                            <li><button id="modify-user-btn">Edit User</button></li>
                        <?php endif; ?>
                    </ul>
                </nav>

            </div>

        </div>
    </div>
</header>

<section id="banner">
    <div class="container" id="home">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="os-animation" data-os-animation="fadeIn" data-os-animation-delay="0.3s">Inspire your inspiration</h1>

                <p class="os-animation" data-os-animation="fadeIn" data-os-animation-delay="0.5s">Lorem ipsum dolor sit amet, consectetur adipiscing elit.<br> Praesent vitae eros eget tellus tristique bibendum. Donec <br>rutrum sed sem quis venenatis.</p>
                <a href="#" class="start os-animation" data-os-animation="fadeIn" data-os-animation-delay="0.7s">GET START</a>
                <a href="#" class="os-animation" data-os-animation="fadeIn" data-os-animation-delay="0.8s"><i class="fa fa-long-arrow-down" aria-hidden="true"></i></a>
            </div>
        </div>
    </div>
</section>

<div id="last-update"></div>

<section id="listados">
    <div class="container">

        <div class="mb-5">
            <h3 id="games">Videogames</h3>
            <input type="text" id="search-name" placeholder="Name of the videogame">
            <input type="date" id="search-date" placeholder="Released before">
            <input type="number" id="search-rating" placeholder="Rating greater than (0-100)..." min="0" max="100">
            <button onclick="buscarJuegos()">Search</button>
            <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
                <button onclick="exportToPDF('games-table', 'Videogames')">Export to PDF</button>
            <?php endif; ?>
            <table class="table table-striped table-hover table-bordered mt-3" id="games-table">
                <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Release Date</th>
                    <th>Rating</th>
                    <th>Description</th>
                </tr>
                </thead>
                <tbody id="games-table-body">
                <!-- Se rellenará dinámicamente -->
                </tbody>
            </table>
        </div>

        <div class="mb-5">
            <h3 id="companies">Developer Companies</h3>
            <input type="text" id="search-companies" placeholder="Name of the company">
            <button onclick="buscarCompanias()">Search</button>
            <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
                <button onclick="exportToPDF('companies-table', 'Developer Companies')">Export to PDF</button>
            <?php endif; ?>
            <table class="table table-striped table-hover table-bordered mt-3" id="companies-table">
                <thead class="table-dark">
                <tr>
                    <th>Company Name</th>
                    <th>Parent Company</th>
                    <th>Developed Games</th>
                </tr>
                </thead>
                <tbody id="companies-table-body">
                <!-- Se rellenará dinámicamente -->
                </tbody>
            </table>
        </div>

        <div class="mb-5">
            <h3 id="genres">Games by genres</h3>
            <input type="text" id="search-genres" placeholder="Name of the genre">
            <button onclick="buscarGeneros()">Search</button>
            <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
                <button onclick="exportToPDF('genres-table', 'Videogame Genres')">Export to PDF</button>
            <?php endif; ?>
            <table class="table table-striped table-hover table-bordered mt-3" id="genres-table">
                <thead class="table-dark">
                <tr>
                    <th>Genre Name</th>
                    <th>Videogames</th>
                </tr>
                </thead>
                <tbody id="genres-table-body">
                <!-- Se rellenará dinámicamente -->
                </tbody>
            </table>
        </div>

    </div>
</section>


<?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
    <section id="graphics" class="container">
        <h2>Graphics</h2>

        <!-- Gráfico de mejores juegos por año -->
        <div class="grafico">
            <h3>Best Game by Year</h3>
            <canvas id="mejor-juego-por-ano"></canvas>
        </div>

        <!-- Gráfico de compañías padres con sus juegos desarrollados -->
        <div class="grafico">
            <h3>Most Developed Games by Company</h3>
            <canvas id="companias-desarrolladoras"></canvas>
        </div>

        <!-- Gráfico de distribución de géneros -->
        <div class="grafico grafico-tarta">
            <h3>Game-Genre Chart</h3>
            <canvas id="distribucion-generos" width="300" height="300"></canvas>
        </div>
    </section>

<?php endif; ?>

<nav id="c-menu--slide-left" class="c-menu c-menu--slide-left">
    <button class="c-menu__close"><i class="fa fa-times fa-lg" aria-hidden="true"></i></button>
    <ul class="c-menu__items">
        <li class="c-menu__item"><a href="#home" class="c-menu__link">Home</a></li>
        <li class="c-menu__item"><a href="#games" class="c-menu__link">Videogames</a></li>
        <li class="c-menu__item"><a href="#companies" class="c-menu__link">Companies</a></li>
        <li class="c-menu__item"><a href="#genres" class="c-menu__link">Genres</a></li>
        <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
            <li class="c-menu__item"><a href="#graphics" class="c-menu__link">Graphics</a></li>
        <?php endif; ?>
    </ul>
</nav><!-- /c-menu slide-left -->



<div id="c-mask" class="c-mask"></div><!-- /c-mask -->

<!-- Modal Bootstrap -->
<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-3 shadow-lg">
            <div class="modal-header">
                <h5 class="modal-title" id="userModalLabel">User Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <!-- Dynamic Form Content Here -->
                <form id="userForm">
                    <div id="modal-extra-text" class="mb-2 text-muted small"></div>

                    <div class="mb-3">
                        <label for="modal-username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="modal-username" name="username" required>
                    </div>

                    <div class="mb-3">
                        <label for="modal-password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="modal-password" name="password" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100" id="modal-submit-button">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>

<script>
    function buscarJuegos() {
        var gameName = document.getElementById("search-name").value;
        var releaseDate = document.getElementById("search-date").value;
        var rating = document.getElementById("search-rating").value;

        var xhr = new XMLHttpRequest();
        var url = "https://webalumnos.tlm.unavarra.es:10820/final/index.php?route=juegos&gameName=" + gameName + "&gameReleaseDate=" + releaseDate + "&gameRating=" + rating;
        console.log("AJAX REQUEST: " + url);
        xhr.open("GET", url, true);

        xhr.onload = function () {
            if (xhr.status === 200) {
                const juegos = JSON.parse(xhr.responseText);
                const tbody = document.getElementById('games-table-body');
                tbody.innerHTML = ''; // Limpiar tabla antes de agregar nuevas filas

                juegos.forEach((juego, index) => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                    <td>${juego.game_name}</td>
                    <td>${juego.game_release}</td>
                    <td>${juego.game_rating}</td>
                    <td>
                        <div id="description-${index}" class="truncated-text">
                            ${juego.game_summary}
                        </div>
                        <span id="read-more-${index}" class="read-more" onclick="toggleDescription(${index})">Read more...</span>
                    </td>
                `;
                    tbody.appendChild(row);

                    setTimeout(() => {
                        const descriptions = document.querySelectorAll('.truncated-text');
                        descriptions.forEach((description) => {
                            const computedStyle = window.getComputedStyle(description);
                            //console.log('Computed Style for description:', computedStyle);
                            // Verifica si el texto tiene el max-height
                            if (computedStyle.maxHeight === '3em') {
                                console.log('Truncamiento aplicado correctamente');
                            }
                        });
                    }, 100);
                });
            } else {
                console.error("Error en la solicitud AJAX: " + xhr.status);
                document.getElementById("games-list").innerHTML = "Error en la carga de datos" + xhr.status;
            }
        };
        xhr.send();
        console.log("AJAX REQUEST SENT TO SEARCH GAMES");
    }

    function actualizarFecha() {
        var xhr = new XMLHttpRequest();
        var url = "https://webalumnos.tlm.unavarra.es:10820/final/index.php?route=actualizarFecha";
        console.log("AJAX REQUEST: " + url);
        xhr.open("GET", url, true);
        xhr.onload = function () {
            if (xhr.status === 200) {
                document.getElementById("last-update").innerHTML = xhr.responseText;;
            } else {
                console.error("Error en la solicitud AJAX: " + xhr.status);
                document.getElementById("last-update").innerHTML = "Error en la carga de datos" + xhr.status;
            }
        };
        xhr.send();
        console.log("AJAX REQUEST SENT TO UPDATE DATE");
    }

    function buscarCompanias() {
        var companyName = document.getElementById("search-companies").value;

        var xhr = new XMLHttpRequest();
        var url = "https://webalumnos.tlm.unavarra.es:10820/final/index.php?route=companias&companyName=" + companyName;
        console.log("AJAX REQUEST: " + url);
        xhr.open("GET", url, true);

        xhr.onload = function () {
            if (xhr.status === 200) {
                const companias = JSON.parse(xhr.responseText);
                const tbody = document.getElementById('companies-table-body');
                tbody.innerHTML = '';

                companias.forEach(compania => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                    <td>${compania.company_name}</td>
                    <td>${compania.parent_company || 'None'}</td>
                    <td>${compania.developed_games.join(', ')}</td>
                `;
                    tbody.appendChild(row);
                });
            } else {
                console.error("Error en la solicitud AJAX: " + xhr.status);
                document.getElementById("companies-list").innerHTML = "Error en la carga de datos" + xhr.status;
            }
        };
        xhr.send();
        console.log("AJAX REQUEST SENT TO SEARCH COMPANIES");
    }

    function buscarGeneros () {
        var genreName = document.getElementById("search-genres").value;

        var xhr = new XMLHttpRequest();
        var url = "https://webalumnos.tlm.unavarra.es:10820/final/index.php?route=generos&genreName=" + genreName;
        console.log("AJAX REQUEST: " + url);
        xhr.open("GET", url, true);

        xhr.onload = function () {
            if (xhr.status === 200) {
                const generos = JSON.parse(xhr.responseText);
                const tbody = document.getElementById('genres-table-body');
                tbody.innerHTML = '';

                generos.forEach(genero => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                    <td>${genero.genre_name}</td>
                    <td>${genero.games.join(', ')}</td>
                `;
                    tbody.appendChild(row);
                });
            } else {
                console.error("Error en la solicitud AJAX: " + xhr.status);
                document.getElementById("genres-list").innerHTML = "Error en la carga de datos" + xhr.status;
            }
        };
        xhr.send();
        console.log("AJAX REQUEST SENT TO SEARCH GENRES");
    }

    window.onload = function () {
        if (document.getElementById('logout-btn')) {
            document.getElementById('logout-btn').addEventListener('click', function () {
                console.log('Pulsado boton logout');
                var xhr = new XMLHttpRequest();
                var url = "https://webalumnos.tlm.unavarra.es:10820/final/index.php?route=logout";
                xhr.open('POST', url, true);
                xhr.onload = function() {
                    if (xhr.status === 200) {
                        alert('Logout exitoso');
                        window.location.href = 'index.php';
                    } else {
                        alert('Error en el logout');
                    }
                };
                xhr.send();
                console.log("AJAX REQUEST SENT TO LOGOUT");
            });
        }

        actualizarFecha();
        buscarJuegos();
        buscarCompanias();
        buscarGeneros();

        if (document.getElementById('mejor-juego-por-ano')) {
            getBestGamesByYear();
        }
        if (document.getElementById('companias-desarrolladoras')) {
            getGamesByCompany();
        }
        if (document.getElementById('distribucion-generos')) {
            getGenreDistribution();
        }

        document.addEventListener("click", function (event) {
            if (event.target.classList.contains("game-summary")) {
                event.target.classList.toggle("expanded");
            }
        });

        if (document.getElementById('register-btn')) {
            document.getElementById('register-btn').addEventListener('click', function () {
                console.log('Se ha pulsado el boton de registro');
                openUserModal('register')
            });
        }
        if (document.getElementById('login-btn')) {
            document.getElementById('login-btn').addEventListener('click', function() {
                console.log('Se ha pulsado el boton de login');
                openUserModal('login')
            });
        }
        if (document.getElementById('modify-user-btn')) {
            document.getElementById('modify-user-btn').addEventListener('click', function () {
                console.log('Se ha pulsado el boton de editar usuario.');
                const userId = <?= isset($_SESSION['userId']) ? $_SESSION['userId'] : 'null' ?>;
                openUserModal('edit', userId);
            });
        }
    }
    function toggleDescription(index) {
        const descriptionElement = document.getElementById("description-" + index);
        const readMoreElement = document.getElementById("read-more-" + index);

        if (descriptionElement.classList.contains("truncated-text")) {
            descriptionElement.classList.remove("truncated-text");
            readMoreElement.textContent = "Read less...";
        } else {
            descriptionElement.classList.add("truncated-text");
            readMoreElement.textContent = "Read more...";
        }
    }
    function getBestGamesByYear() {
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "index.php?route=getBestGames", true);

        xhr.onload = function() {
            if (xhr.status === 200) {
                const mejoresJuegos = JSON.parse(xhr.responseText);

                const juegosPorAnio = {
                    labels: mejoresJuegos.map(item => item.year),
                    datasets: [{
                        label: 'Best Game of Year',
                        data: mejoresJuegos.map(item => item.game_rating),
                        backgroundColor: 'rgba(255, 235, 59, 0.5)',
                        borderColor: '#FBC02D',
                        borderWidth: 2,
                        fill: false,
                        tension: 0.2,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    }]
                };

                const ctxMejoresJuegos = document.getElementById('mejor-juego-por-ano').getContext('2d');
                new Chart(ctxMejoresJuegos, {
                    type: 'line',
                    data: juegosPorAnio,
                    options: {
                        responsive: true,
                        scales: {
                            x: {
                                title: {
                                    display: true,
                                    text: 'Year'
                                }
                            },
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Rating'
                                }
                            }
                        },
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const game = mejoresJuegos[context.dataIndex];
                                        return ` ${game.game_name} (${game.game_rating})`;
                                    }
                                }
                            }
                        }
                    }
                });
            } else {
                console.error("Error en la solicitud AJAX: " + xhr.status);
            }
        };

        xhr.send();
    }


    function getGamesByCompany() {
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "index.php?route=getGamesByCompany", true);

        xhr.onload = function () {
            if (xhr.status === 200) {
                const data = JSON.parse(xhr.responseText);

                const labels = data.map(item => item.company_name);
                const values = data.map(item => item.game_count);

                const ctx = document.getElementById('companias-desarrolladoras').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Games Developed',
                            data: values,
                            backgroundColor: '#4CAF50',
                            borderColor: '#388E3C',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            x: {
                                title: {
                                    display: true,
                                    text: 'Company'
                                }
                            },
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Number of Games'
                                }
                            }
                        },
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        return `Games Developed: ${context.raw}`;
                                    }
                                }
                            }
                        }
                    }
                });
            } else {
                console.error("Error en la solicitud AJAX: " + xhr.status);
            }
        };

        xhr.send();
    }

    function getGenreDistribution() {
        const xhr = new XMLHttpRequest();
        xhr.open("GET", "index.php?route=getGenreDistribution", true); // ajusta la ruta según tu router

        xhr.onload = function () {
            if (xhr.status === 200) {
                const data = JSON.parse(xhr.responseText);

                const labels = data.map(item => item.genre);
                const counts = data.map(item => item.count);
                const colors = labels.map(() => '#' + Math.floor(Math.random()*16777215).toString(16)); // Colores aleatorios

                const ctx = document.getElementById('distribucion-generos').getContext('2d');

                new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: counts,
                            backgroundColor: colors
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const value = context.raw;
                                        const percent = ((value / total) * 100).toFixed(1);
                                        return `${context.label}: ${value} juegos (${percent}%)`;
                                    }
                                }
                            },
                            legend: {
                                position: 'right'
                            }
                        }
                    }
                });
            } else {
                console.error("Error en la carga de géneros para el gráfico:", xhr.status);
            }
        };

        xhr.send();
    }
    function exportToPDF(tableId, headerTitle) {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        // Define el logotipo
        const logo = 'Logo_UPNA.svg.png';  // Cambia esta ruta según corresponda

        // Función que se ejecuta al inicio de cada página
        doc.autoTable({
            html: `#${tableId}`,
            startY: 40,  // Asegúrate de que la tabla no se solape con el encabezado
            styles: {
                fontSize: 8
            },
            didDrawPage: function (data) {
                // Agregar el logotipo y el encabezado en cada página
                doc.addImage(logo, 'PNG', 10, 8, 50, 20);  // Logotipo
                doc.setFontSize(18);
                doc.text(headerTitle, 75, 15);  // Título del encabezado
                doc.setFontSize(12);
                doc.text('Grupo 20 Sistemas de Información Web', 75, 25);  // Puedes agregar más texto al encabezado

                // Agregar el pie de página (en cada página)
                doc.setFontSize(10);
                doc.text(`Página ${data.pageNumber}`, data.settings.margin.left, doc.internal.pageSize.height - 10);
            },
            margin: { top: 40 },
        });

        // Descarga el PDF
        doc.save(tableId + '.pdf');
    }



</script>
<script>
    let userModal = new bootstrap.Modal(document.getElementById('userModal'));

    function openUserModal(mode, userId = null) {
        console.log('openUserModal called with mode:', mode, 'userId:', userId);
        const modalTitle = document.getElementById('userModalLabel');
        const modalUsername = document.getElementById('modal-username');
        const modalPassword = document.getElementById('modal-password');
        const modalSubmitButton = document.getElementById('modal-submit-button');
        const modalExtraText = document.getElementById('modal-extra-text');

        modalUsername.value = '';
        modalPassword.value = '';
        modalUsername.required = true;
        modalPassword.required = true;
        modalExtraText.textContent = '';

        if (mode === 'register') {
            modalTitle.textContent = 'Register';
            modalSubmitButton.textContent = 'Register';
        } else if (mode === 'login') {
            modalTitle.textContent = 'Login';
            modalSubmitButton.textContent = 'Login';
        } else if (mode === 'edit') {
            modalTitle.textContent = 'Edit User';
            modalSubmitButton.textContent = 'Update';
            modalUsername.required = false;
            modalPassword.required = false;
            modalExtraText.textContent = "Empty fields won't be modified.";
        }

        // Guardamos el modo y el userId en atributos del formulario
        const userForm = document.getElementById('userForm');
        userForm.dataset.mode = mode;
        userForm.dataset.userId = userId || '';

        userModal.show();
    }

    // Manejador del submit del formulario
    document.getElementById('userForm').addEventListener('submit', function(event) {
        event.preventDefault();

        const mode = event.target.dataset.mode;
        const userId = event.target.dataset.userId;
        const username = document.getElementById('modal-username').value;
        const password = document.getElementById('modal-password').value;

        if (mode === 'register') {
            registerUser(username, password);
        } else if (mode === 'login') {
            loginUser(username, password);
        } else if (mode === 'edit') {
            editUser(userId, username, password);
        }

        userModal.hide();
    });

    // Funciones AJAX separadas
    function registerUser(username, password) {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'index.php?route=register', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onload = function () {
            alert(xhr.responseText);
        };
        xhr.send(`username=${encodeURIComponent(username)}&password=${encodeURIComponent(password)}`);
    }

    function loginUser(username, password) {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'index.php?route=login', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onload = function () {
            alert(xhr.responseText);
            if (xhr.status === 200) {
                location.reload();
            }
        };
        xhr.send(`username=${encodeURIComponent(username)}&password=${encodeURIComponent(password)}`);
    }

    function editUser(userId, username, password) {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'index.php?route=editUser', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onload = function () {
            alert(xhr.responseText);
        };
        let params = [];
        if (username) params.push(`username=${encodeURIComponent(username)}`);
        if (password) params.push(`password=${encodeURIComponent(password)}`);
        if (userId) params.push(`userId=${encodeURIComponent(userId)}`);
        xhr.send(params.join('&'));
    }
</script>
<script src="https://code.jquery.com/jquery-2.1.4.min.js"></script>
<script src="js/menu.js"></script>
<script src="js/jquery.counterup.min.js"></script>
<script src="js/waypoints.min.js"></script>
<script src="js/script.js"></script>
</html>


