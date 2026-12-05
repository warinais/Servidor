<h1>Usuarios</h1>

<table border="1" cellpadding="10" cellspacing="0">

    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Teléfono</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($usuarios as $u): ?>

            <tr>
                <td><?= htmlspecialchars($u['id']) ?></td>
                <td><?= htmlspecialchars($u['nombre']) ?></td>
                <td><?= htmlspecialchars($u['telf']) ?></td>
            </tr>

        <?php endforeach; ?>
    </tbody>

</table>