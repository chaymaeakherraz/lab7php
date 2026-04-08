<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion Étudiants</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">

<style>
.container {
    max-width: 900px;
    margin: auto;
}

h1, h2 {
    text-align: center;
}

table {
    margin-top: 20px;
}

.actions a {
    margin-right: 10px;
}

form {
    max-width: 500px;
    margin: auto;
}
</style>

</head>
<body>

<main class="container">

<nav>
<ul><li><strong>🎓 Gestion Étudiants</strong></li></ul>
<ul>
<li><a href="/etudiants">Liste</a></li>
<li><a href="/etudiants/create">Ajouter</a></li>
</ul>
</nav>

<?= $content ?>

</main>

</body>
</html>