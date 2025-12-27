<div class="row">
    <div class="col-1"></div>
    <div class="col-10">
        <form action="" method="post">
            <div class="mb-2">
                <label for="">Дата</label>
                <input type="date" name="date" id="" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Фильтр</button>
        </form>
        <table class="table">
            <thead>
                <tr>
                    <th>ФИО</th>
                    <th>Наименование</th>
                    <th>Комапния</th>
                    <th>Материал</th>
                    <th>Цена</th>
                    <th>Дата</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bascket as $row): ?>
                    <tr>
                         <td><?= $row['fio'] ?></td>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['company'] ?></td>
                        <td><?= $row['material'] ?></td>
                        <td><?= $row['price'] ?></td>
                        <td><?= $row['date'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="col-1"></div>
</div>