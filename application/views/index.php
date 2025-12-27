<div class="row">
	<div class="col-1"></div>
	<div class="col-10">
		<div class="row row-cols-1 row-cols-md-3 g-4">
			<?php foreach($products as $row): ?>
			<div class="col">
				<div class="card">
					<img src="img/<?= $row['img'] ?>" class="card-img-top w-50" alt="...">
					<div class="card-body">
						<h5 class="card-title"><?= $row['name'] ?></h5>
						<p class="card-text">
							<ul>
								<li><?= $row['company'] ?></li>
								<li><?= $row['size'] ?></li>
								<li><?= $row['material'] ?></li>
								<li><?= $row['price'] ?></li>
							</ul>
						</p>
					</div>
					<div class="card-footer">
						<a href="client/buy/<?= $row['id_product'] ?>" class="btn btn-primary">Купить</a>
					</div>
				</div>
			</div>
			<?php endforeach;?>
		</div>
	</div>
	<div class="col-1"></div>
</div>