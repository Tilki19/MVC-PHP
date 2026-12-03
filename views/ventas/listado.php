<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <div class="card shadow-sm mt-4">

                    <!-- Encabezado -->
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title mb-0">
                                Listado de ventas
                            </h3>

                            <a href="?c=venta&a=formulario"
                               class="btn btn-primary btn-sm">
                                + Nueva venta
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
                                        <th>Fecha</th>
                                        <th>Venta Total</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php foreach ($ventas as $venta): ?>
                                        <tr>
                                            <td><?= $venta->id ?></td>
                                            <td><?= $venta->fecha ?></td>
                                            <td><?= $venta->valor_total ?></td>
                                
                                            <td><a class="btn btn-primary btn-sm" href="?c=products&a=formulario&id=<?= $venta->id?>">Editar</a></td>
                                            <td><a class="btn btn-danger btn-sm" href="?c=products&a=borrar&id=<?= $venta->id?>">Eliminar</a></td>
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