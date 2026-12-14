<div class="container mt-3">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h1 class="h4 mb-0">Tasks</h1>
            <a href="<?= site_url('tasks/neu') ?>" class="btn btn-success">Neu</a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <tr>
                        <th>Task</th>
                        <th>Taskart</th>
                        <th>Person</th>
                        <th>Spalte</th>
                        <th>Erinnerungsdatum</th>
                        <th>Erinnerung</th>
                        <th>Notiz</th>
                        <th></th>
                    </tr>

                    <?php foreach ($tasks as $item): ?>
                        <tr>
                            <td><?= $item['tasks'] ?></td>
                            <td><?= $item['taskartenid'] ?></td>
                            <td><?= $item['personenid'] ?></td>
                            <td><?= $item['spaltenid'] ?></td>
                            <td><?= date('d.m.Y H:i', strtotime($item['erinnerungsdatum'])) ?></td>
                            <td><?= $item['erinnerung'] == 1 ? 'Ja' : 'Nein' ?></td>
                            <td><?= $item['notizen'] ?></td>
                            <td class="text-nowrap">
                                <a href="<?= site_url('tasks/bearbeiten/' . $item['id']) ?>" class="btn btn-sm btn-primary" title="Bearbeiten"><i class="fa-solid fa-pen"></i></a>
                                <a href="<?= site_url('tasks/kopieren/' . $item['id']) ?>" class="btn btn-sm btn-secondary" title="Kopieren"><i class="fa-solid fa-copy"></i></a>
                                <a href="<?= site_url('tasks/loeschen/' . $item['id']) ?>" class="btn btn-sm btn-danger" title="Löschen"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                </table>
            </div>
        </div>
    </div>
</div>
