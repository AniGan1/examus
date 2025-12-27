<div class="row">
    <div class="col-1"></div>
    <div class="col-10">
        Личный профиль

        <form action="client/edit" method="post">
            <p><b>ФИО</b>: <?= $fio['fio'] ?></p>
            <div class="mb-2">
                <label for="">ФИО</label>
                <input type="text" name="fio" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Редактирвоать</button>
        </form>
        <h2>Заказы</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Наименование</th>
                    <th>Количество</th>
                    <th>Цена</th>
                    <th>Дата</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bascket as $row): ?>
                    <tr>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['count'] ?></td>
                        <td><?= $row['total_price'] ?></td>
                        <td><?= $row['date'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="col-1"></div>
</div>