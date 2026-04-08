<h2>📋 Liste des étudiants</h2>

<a href="/etudiants/create" role="button">➕ Ajouter étudiant</a>

<table>
<thead>
<tr>
<th>ID</th>
<th>CNE</th>
<th>Nom</th>
<th>Prénom</th>
<th>Email</th>
<th>Actions</th>
</tr>
</thead>

<tbody>
<?php foreach($data as $e): ?>
<tr>
<td><?= $e['id'] ?></td>
<td><?= $e['cne'] ?></td>
<td><?= $e['nom'] ?></td>
<td><?= $e['prenom'] ?></td>
<td><?= $e['email'] ?></td>

<td class="actions">
<a href="#">👁️</a>
<a href="#">✏️</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>