<div class="row">
    <div class="col-1"></div>
    <div class="col-10">
        <h2>Услуги</h2>
        <form action="" method="post" class="ms-auto me-auto" style="width:400px;" enctype="multipart/form-data">
            <h3>Создать услугу</h3>
            <div class="mb-2">
                <label for="">Наименвоание</label>
                <input type="text" name="name" id="" class="form-control">
            </div>
            <div class="mb-2">
                <label for="">Компания</label>
                <input type="text" name="company" id="" class="form-control">
            </div>
            <div class="mb-2">
                <label for="">Материал</label>
                <input type="text" name="material" id="" class="form-control">
            </div>
            <div class="mb-2">
                <label for="">Размер</label>
                <input type="text" name="size" id="" class="form-control">
            </div>
            <div class="mb-2">
                <label for="">Цена</label>
                <input type="number" name="price" id="" class="form-control">
            </div>
            <div class="mb-2">
                <label for="">Фотография</label>
                <input type="file" name="img" id="" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Создать</button>
        </form>
        <table class="table">
            <thead>
                <tr>
                    <th>Наименование</th>
                    <th>Комапния</th>
                    <th>Материал</th>
                    <th>Цена</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $row): ?>
                    <tr>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['company'] ?></td>
                        <td><?= $row['material'] ?></td>
                        <td><?= $row['price'] ?></td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="manager/edit/<?= $row['id_product'] ?>" class="btn btn-primary">Редактировать</a>
                                <a href="manager/delete/<?= $row['id_product'] ?>" class="btn btn-danger">Удалить</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="col-1"></div>
</div>