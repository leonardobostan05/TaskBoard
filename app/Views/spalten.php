<div class="container mt-3">
    <div class="card">

        <div class="card-header">
            <h1 class="h4 mb-0">Spalten</h1>
        </div>

        <div class="card-body">

            <a href="<?= site_url('spalten-erstellen') ?>" class="btn btn-primary mb-3">Erstellen</a>

            <div class="table-responsive">
                <table class="table">

                    <tr>
                        <th>ID</th>
                        <th>Board</th>
                        <th>Sortid</th>
                        <th>Spalte</th>
                        <th>Spaltenbeschreibung</th>
                        <th>Bearbeiten</th>
                    </tr>

                    <tr>
                        <td>1</td>
                        <td>Allgemeine Todos</td>
                        <td>100</td>
                        <td>Zu bearbeiten</td>
                        <td>Noch offene Aufgaben</td>
                        <td>
                            <i class="fa-solid fa-pen"></i>
                            <i class="fa-solid fa-trash"></i>
                        </td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Allgemeine Todos</td>
                        <td>200</td>
                        <td>In Bearbeitung</td>
                        <td>Aufgaben in Bearbeitung</td>
                        <td>
                            <i class="fa-solid fa-pen"></i>
                            <i class="fa-solid fa-trash"></i>
                        </td>
                    </tr>

                </table>
            </div>

        </div>
    </div>
</div>
