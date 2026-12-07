<div class="container mt-3">
    <div class="card">
        <div class="card-header">
            <h1 class="h4 mb-0">Personen</h1>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <tr>
                        <th>ID</th>
                        <th>Vorname</th>
                        <th>Name</th>
                        <th>E-Mail</th>
                    </tr>

                    <?php foreach ($personen as $item): ?>
                        <tr>
                            <td><?= $item['id'] ?></td>
                            <td><?= $item['vorname'] ?></td>
                            <td><?= $item['name'] ?></td>
                            <td><?= $item['email'] ?></td>
                        </tr>
                    <?php endforeach; ?>

                </table>
            </div>
        </div>
    </div>
</div>
