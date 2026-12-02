<div class="container mt-3">
    <div class="card">

        <div class="card-header">
            <h1 class="h4 mb-0">Spalten erstellen</h1>
        </div>

        <div class="card-body">

            <form action="#" method="post">
                <div class="mb-3">
                    <label for="spaltenbezeichnung" class="form-label">Spaltenbezeichnung</label>
                    <input type="text" class="form-control" id="spaltenbezeichnung" name="spaltenbezeichnung">
                </div>

                <div class="mb-3">
                    <label for="spaltenbeschreibung" class="form-label">Spaltenbeschreibung</label>
                    <textarea class="form-control" id="spaltenbeschreibung" name="spaltenbeschreibung" rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label for="sortid" class="form-label">Sortid</label>
                    <input type="text" class="form-control" id="sortid" name="sortid">
                </div>

                <div class="mb-3">
                    <label for="board" class="form-label">Board</label>
                    <select class="form-select" id="board" name="board">
                        <option value="1">Allgemeine Todos</option>
                        <option value="2">Schwerwiegende Porta Todos</option>
                        <option value="3">Haushalt Todos</option>
                    </select>
                </div>


                <button type="submit" class="btn btn-success">Speichern</button>
                <a href="<?= site_url('spalten') ?>" class="btn btn-secondary">Abbrechen</a>

            </form>


        </div>
    </div>
</div>
