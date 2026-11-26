<div class="app-content">
    <div class="container-fluid">

        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10 col-12">

                <!-- Tarjeta principal -->
                <div class="card shadow-sm mt-4">

                    <!-- Encabezado -->
                    <div class="card-header">
                        <h3 class="card-title mb-0">
                            Agregar Marca
                        </h3>
                    </div>

                    <!-- Formulario -->
                    <form action="?c=marcas&a=guardar" method="post">
                        
                        <div class="card-body p-4">

                            <div class="row g-3">
                                <input type="hidden" name="id" value="<?= $marca?->id ?? '' ?>">
                                <!-- Nombre -->
                                <div class="col-md-6">
                                    <label for="nombre" class="form-label">
                                        Nombre
                                    </label>
                                    <input type="text"id="nombre"name="nombre" class="form-control" placeholder="Nombre del producto" required value="<?= $marca?->nombre ?? '' ?>">
                                </div>

                                <!-- Marca -->
                                <div class="col-md-6">
                                    <label for="descripcion" class="form-label">
                                        Descripcion
                                    </label>
                                    <input
                                        type="text" id="descripcion" name="descripcion" class="form-control" placeholder="descripcion de marca" required value="<?= $marca?->descripcion ?? '' ?>">
                                </div>

                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="card-footer text-end">

                            <a href="?c=marcas&a=mostrarmarcas"
                               class="btn btn-secondary me-2">
                                Cancelar
                            </a>
                            <button type="submit"
                                    class="btn btn-primary">
                                Guardar Marca
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>