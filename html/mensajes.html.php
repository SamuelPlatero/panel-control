<h1>Mensajes</h1>

<?php if(!empty($mensajes)): ?>
<table class="table">
    <tr>
        <th>Nombre completo</th>
        <th>Email</th>
        <th>Asunto</th>
        <th>Mensaje</th>
    </tr>
    <?php foreach($mensajes as $mensaje): ?>
    <tr class="<?= $mensaje['visto'] ? 'table-success' :  '' ?>">
        <td><?= htmlspecialchars($mensaje['nombre_completo']) ?></td>
        <td><?= $mensaje['email'] ?></td>
        <td><?= $mensaje['asunto'] ?></td>
        <td><?= htmlspecialchars($mensaje['mensaje']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php else: ?>
    <p>No hay mensajes</p>
<?php endif ?>