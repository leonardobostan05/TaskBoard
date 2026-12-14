<?php
if ($modus == 'neu') {
    $titel = 'Neue Task anlegen';
    $ziel = site_url('tasks/neu');
} elseif ($modus == 'kopieren') {
    $titel = 'Task kopieren';
    $ziel = site_url('tasks/neu');
} elseif ($modus == 'bearbeiten') {
    $titel = 'Task bearbeiten';
    $ziel = site_url('tasks/bearbeiten/' . $task['id']);
} else {
    $titel = 'Task löschen';
    $ziel = site_url('tasks/loeschen/' . $task['id']);
}

$gesperrt = '';
if ($modus == 'loeschen') {
    $gesperrt = 'disabled';
}

$datum = '';
if ($task['erinnerungsdatum'] != '') {
    $datum = date('Y-m-d\TH:i', strtotime($task['erinnerungsdatum']));
}
?>

<div class="container mt-3">
    <div class="card">
        <div class="card-header">
            <h1 class="h4 mb-0"><?= $titel ?></h1>
        </div>

        <div class="card-body">
            <?php if ($modus == 'loeschen'): ?>
                <div class="alert alert-danger">Soll diese Task wirklich gelöscht werden?</div>
            <?php endif; ?>

            <form action="<?= $ziel ?>" method="post">
                <div class="mb-3">
                    <label for="tasks" class="form-label">Bezeichnung</label>
                    <input type="text" class="form-control" id="tasks" name="tasks" value="<?= $task['tasks'] ?>" required <?= $gesperrt ?>>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="taskartenid" class="form-label">ID der Taskart</label>
                        <input type="number" class="form-control" id="taskartenid" name="taskartenid" value="<?= $task['taskartenid'] ?>" required <?= $gesperrt ?>>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="personenid" class="form-label">ID der Person</label>
                        <input type="number" class="form-control" id="personenid" name="personenid" value="<?= $task['personenid'] ?>" required <?= $gesperrt ?>>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label for="spaltenid" class="form-label">ID der Spalte</label>
                        <input type="number" class="form-control" id="spaltenid" name="spaltenid" value="<?= $task['spaltenid'] ?>" required <?= $gesperrt ?>>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="erinnerungsdatum" class="form-label">Erinnerungsdatum</label>
                        <input type="datetime-local" class="form-control" id="erinnerungsdatum" name="erinnerungsdatum" value="<?= $datum ?>" required <?= $gesperrt ?>>
                    </div>

                    <div class="col-md-6 mb-3 d-flex align-items-end">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="erinnerung" name="erinnerung" value="1" <?= $task['erinnerung'] == 1 ? 'checked' : '' ?> <?= $gesperrt ?>>
                            <label for="erinnerung" class="form-check-label">Erinnerung</label>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="notizen" class="form-label">Notiz</label>
                    <textarea class="form-control" id="notizen" name="notizen" rows="3" <?= $gesperrt ?>><?= $task['notizen'] ?></textarea>
                </div>

                <?php if ($modus == 'loeschen'): ?>
                    <button type="submit" class="btn btn-danger">Löschen</button>
                <?php else: ?>
                    <button type="submit" class="btn btn-success">Speichern</button>
                <?php endif; ?>
                <a href="<?= site_url('/') ?>" class="btn btn-secondary">Abbrechen</a>
            </form>
        </div>
    </div>
</div>
