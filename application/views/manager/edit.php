<div class="row">
    <div class="col-1"></div>
    <div class="col-10">
        <h2>Редактирвоание</h2>
        <form action="" method="post">
                    <div class="mb-2">
                <label for="">Наименвоание</label>
                <input type="text" name="name" id="" class="form-control" require>
                <input type="text" name="id_product" id="" hidden value="<?= $id_product ?>">
            </div>
            <div class="mb-2">
                <label for="">Компания</label>
                <input type="text" name="company" id="" class="form-control" require>
            </div>
            <div class="mb-2">
                <label for="">Материал</label>
                <input type="text" name="material" id="" class="form-control" require>
            </div>
            <div class="mb-2">
                <label for="">Цена</label>
                <input type="number" name="price" id="" class="form-control" require>
            </div>
            <button type="submit" class="btn btn-primary">Редактировать</button>

        </form>
    </div>
    <div class="col-1"></div>
</div>