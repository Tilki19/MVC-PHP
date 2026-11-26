<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm mt-4">
                    <!-- Encabezado -->
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title mb-0">
                                Lista de Productos
                            </h3>

                            <a href="?c=products&a=formulario"
                               class="btn btn-primary btn-sm">
                                + Agregar Producto
                            </a>
                        </div>
                    </div>
                    <!-- Tabla -->
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Marca</th>
                                        <th>Precio</th>
                                        <th>Costo</th>
                                        <th>Cantidad</th>
                                        <th>Imagen</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php foreach ($products as $product): ?>
                                        <tr>
                                            <td><?= htmlspecialchars((string)$product->id) ?></td>
                                            <td><?= htmlspecialchars($product->nombre) ?></td>
                                            <td><?= htmlspecialchars($marca->TraerProId($product->marca)->nombre) ?></td>
                                            <td>$<?= number_format($product->precio, 0, ',', '.') ?></td>
                                            <td>$<?= number_format($product->costo, 0, ',', '.') ?></td>
                                            <td>
                                                <span class="badge bg-primary">
                                                    <?= htmlspecialchars((string)$product->cantidad) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if (!empty($product->imagen)): ?>
                                                    <img
                                                        src="<?= htmlspecialchars($product->imagen, ENT_QUOTES, 'UTF-8') ?>" alt="Producto" width="60" height="60" class="rounded object-fit-cover">
                                                <?php else: ?>
                                                    Sin imagen
                                                <?php endif; ?>
                                            </td>
                                            <td><a class="btn btn-primary btn-sm" href="?c=products&a=formulario&id=<?= $product->id?>">Editar</a></td>
                                            <td><a class="btn btn-danger btn-sm" href="?c=products&a=borrar&id=<?= $product->id?>">Eliminar</a></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>