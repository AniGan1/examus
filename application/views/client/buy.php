<div class="row">
    <div class="col-1"></div>
    <div class="col-10">
        <form action="" method="post" class="ms-auto me-auto" style="width: 400px;">
            <div class="mb-2">
                <label for="">Наименование:</label>
                <input type="text" name="name" value="<?= $product['name'] ?>" class="form-control">
                <input type="text" name="id_product" value="<?= $product['id_product'] ?>" hidden class="form-control">
                <input type="text" name="price" value="<?= $product['price'] ?>" hidden class="form-control">
            </div>
            <div class="mb-2">
                <label for="">Количество:</label>
                <input type="number" name="count"  class="form-control">
            </div>
            <button type="submit" class="btn btn-success">Купить</button>
        </form>
    </div>
    <div class="col-1"></div>
</div>