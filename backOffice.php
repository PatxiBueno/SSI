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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!--JS y Bootstrap para ayudar con el modal-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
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
                    <button onclick="logout()">LOGOUT</button>
                </nav>

            </div>

        </div>
    </div>
</header>

<section id="banner">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="os-animation" data-os-animation="fadeIn" data-os-animation-delay="0.3s">Welcome to the Back-Office</h1>
                <p class="os-animation" data-os-animation="fadeIn" data-os-animation-delay="0.5s">Hello <?= $_SESSION['username'] ?> !</p>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <h2 class="mt-5" id="users">Registered Users</h2>
        <input type="text" id="search-users" class="form-control mb-3" placeholder="Search by username">
        <table class="table table-striped table-hover table-bordered mt-3">
            <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Password</th>
                <th>Admin</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody id="users-table-body">
            <!-- Las filas se rellenan dinámicamente -->
            </tbody>
        </table>
        <h2 class="mt-5" id="records">Database Records</h2>
        <table class="table table-striped table-hover table-bordered mt-3">
            <thead class="table-dark">
            <tr>
                <th>Table Name</th>
                <th>Record Count</th>
            </tr>
            </thead>
            <tbody id="records-table-body">
            <!-- Aqui tambien se rellenan dinamicamente -->
            </tbody>
        </table>
        <!-- Sección para poblar base de datos -->
        <h2 class="mt-5" id="populate">Populate Database</h2>
        <div class="input-group mb-3">
            <input type="number" id="number-of-games" class="form-control" placeholder="Number of games to fetch">
            <button class="btn btn-primary" type="button" onclick="populateDatabase()">Populate</button>
        </div>
    </div>
</section>
<!-- Modal para editar usuario -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 shadow">
            <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editUserForm">
                    <div class="mb-3">
                        <label for="editUsername" class="form-label">Username</label>
                        <input type="text" class="form-control" id="editUsername" required>
                    </div>
                    <div class="mb-3">
                        <label for="editPassword" class="form-label">Password</label>
                        <input type="text" class="form-control" id="editPassword" required>
                    </div>
                    <input type="hidden" id="editUserId">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitEditUser()">Save changes</button>
            </div>
        </div>
    </div>
</div>
</body>

<nav id="c-menu--slide-left" class="c-menu c-menu--slide-left">
    <button class="c-menu__close"><i class="fa fa-times fa-lg" aria-hidden="true"></i></button>
    <ul class="c-menu__items">
        <li class="c-menu__item"><a href="#users" class="c-menu__link">Users</a></li>
        <li class="c-menu__item"><a href="#records" class="c-menu__link">DB Records</a></li>
        <li class="c-menu__item"><a href="#populate" class="c-menu__link">Populate DB</a></li>
    </ul>
</nav><!-- /c-menu slide-left -->



<div id="c-mask" class="c-mask"></div><!-- /c-mask -->


<script src="https://code.jquery.com/jquery-2.1.4.min.js"></script>
<script src="js/menu.js"></script>
<script src="js/jquery.counterup.min.js"></script>
<script src="js/waypoints.min.js"></script>
<script src="js/script.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        loadUsers();
        loadRecordCounts();
    });
    document.getElementById('search-users').addEventListener('input', function () {
        loadUsers(this.value);
    });

    function loadUsers(name = '') {
        const xhr = new XMLHttpRequest();
        const url = `index.php?route=getUsers&userName=${encodeURIComponent(name)}`;
        xhr.open('GET', url, true);

        xhr.onload = function () {
            if (xhr.status === 200) {
                const users = JSON.parse(xhr.responseText);
                const tableBody = document.getElementById('users-table-body');
                tableBody.innerHTML = '';

                users.forEach(user => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                    <td>${user.user_id}</td>
                    <td class="username">${user.username}</td>
                    <td class="password">${user.password}</td>
                    <td>${user.admin}</td>
                    <td>
                      <button class="btn btn-sm btn-warning edit-btn" onclick="editUser(${user.user_id})">Edit</button>
                      <button class="btn btn-sm btn-danger" onclick="deleteUser(${user.user_id})">Delete</button>
                    </td>
                `;
                    tableBody.appendChild(row);
                });
            } else {
                console.error('Error al buscar usuarios:', xhr.status);
            }
        };

        xhr.send();
    }

    function logout() {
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
    }

    function deleteUser(userId) {
        if (confirm('Are you sure you want to delete this user?')) {
            const xhr = new XMLHttpRequest();
            const url = `index.php?route=deleteUser`;
            xhr.open('POST', url, true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function () {
                if (xhr.status === 200) {
                    alert('User deleted successfully');
                    loadUsers();
                } else {
                    console.error('Error deleting user:', xhr.status);
                }
            };

            xhr.send(`userId=${encodeURIComponent(userId)}`);
            console.log('AJAX REQUEST SENT TO DELETE USER');
        }
    }

    function loadRecordCounts() {
        const xhr = new XMLHttpRequest();
        xhr.open('GET', 'index.php?route=getRecordCounts', true);
        xhr.onload = function () {
            if (xhr.status === 200) {
                const counts = JSON.parse(xhr.responseText);
                const tableBody = document.getElementById('records-table-body');
                tableBody.innerHTML = '';

                for (const tableName in counts) {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${tableName}</td>
                        <td>${counts[tableName]}</td>
                    `;
                    tableBody.appendChild(row);
                }
            } else {
                console.error('Error fetching record counts:', xhr.status);
            }
        };
        xhr.send();
    }

    function populateDatabase() {
        const numGames = document.getElementById('number-of-games').value;
        if (!numGames || numGames <= 0) {
            alert('Please enter a valid number of games.');
            return;
        }

        const xhr = new XMLHttpRequest();
        xhr.open('GET', `index.php?route=poblarTablas&games=${numGames}`, true);
        xhr.onload = function () {
            if (xhr.status === 200) {
                alert('Database populated successfully!');
                loadRecordCounts(); // Actualizo la tabla de recuentos después de poblar
            } else {
                alert('Error populating database.');
            }
        };
        xhr.send();
    }
    function editUser(userId) {
        document.getElementById('editUserId').value = userId;

        const editModal = new bootstrap.Modal(document.getElementById('editUserModal'));
        editModal.show();
    }
    function submitEditUser() {
        const userId = document.getElementById('editUserId').value;
        const newUsername = document.getElementById('editUsername').value.trim();
        const newPassword = document.getElementById('editPassword').value.trim();

        if (newUsername === '' || newPassword === '') {
            alert('Please fill in all fields.');
            return;
        }

        const formData = new FormData();
        formData.append('userId', userId);
        formData.append('username', newUsername);
        formData.append('password', newPassword);

        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'index.php?route=editUser', true);

        xhr.onload = function () {
            if (xhr.status === 200) {
                alert('User updated successfully!');
                const editModal = bootstrap.Modal.getInstance(document.getElementById('editUserModal'));
                editModal.hide();
                loadUsers(); // Refrescar lista
            } else {
                console.error('Error updating user:', xhr.status, xhr.responseText);
                alert('Error updating user.');
            }
        };

        xhr.send(formData);
    }
</script>
