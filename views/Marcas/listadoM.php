<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <div class="card shadow-sm mt-4">

                    <!-- Encabezado -->
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title mb-0">
                                Lista de Marcas
                            </h3>

                            <a href="?c=marcas&a=formularioM"
                               class="btn btn-primary btn-sm">
                                + Agregar Marca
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
                                        <th>Descripcion</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php foreach ($marcas as $marca): ?>
                                        <tr>
                                            <td><?= htmlspecialchars((string)$marca->id) ?></td>
                                            <td><?= htmlspecialchars($marca->nombre) ?></td>
                                            <td><?= htmlspecialchars($marca->descripcion) ?></td>
                                
                                            <td><a class="btn btn-primary btn-sm" href="?c=products&a=formulario&id=<?= $marca->id?>">Editar</a></td>
                                            <td><a class="btn btn-danger btn-sm" href="?c=products&a=borrar&id=<?= $marca->id?>">Eliminar</a></td>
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