<div class="app-content">
    <div class="container-fluid">

        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10 col-12">

                <!-- Tarjeta principal -->
                <div class="card shadow-sm mt-4">

                    <!-- Encabezado -->
                    <div class="card-header">
                        <h3 class="card-title mb-0">
                            Crear Producto
                        </h3>
                    </div>

                    <!-- Formulario -->
                    <form action="?c=products&a=guardar" method="post" enctype="multipart/form-data">
                        
                        <div class="card-body p-4">

                            <div class="row g-3">
                                <input type="hidden" name="id" value="<?= $producto?->id ?? '' ?>">
                                <!-- Nombre -->
                                <div class="col-md-6">
                                    <label for="nombre" class="form-label">
                                        Nombre
                                    </label>
                                    <input type="text"id="nombre"name="nombre" class="form-control" placeholder="Nombre del producto" required value="<?= $producto?->nombre ?? '' ?>">
                                </div>

                                <!-- Marca -->
                                <div class="col-md-6">
                                    <label for="marca" class="form-label">
                                        <select name="marca" id="marca">
                                            <?php foreach($marca as $m): ?>
                                                <option value="<?=$m->id?>" <?= $m->id == $producto?->marca ? "selected" :""?> >
                                                    <?=$m->nombre?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </label>
                                </div>

                                <!-- Precio -->
                                <div class="col-md-6">
                                    <label for="precio" class="form-label">
                                        Precio
                                    </label>
                                    <input
                                        type="number" id="precio" name="precio" class="form-control" placeholder="0" min="0" step="0.01" required value="<?= $producto?->precio ?? '' ?>">
                                </div>

                                <!-- Costo -->
                                <div class="col-md-6">
                                    <label for="costo" class="form-label">
                                        Costo
                                    </label>
                                    <input
                                        type="number" id="costo" name="costo" class="form-control" placeholder="0" min="0" step="0.01" required value="<?= $producto?->costo ?? '' ?>">
                                </div>

                                <!-- Cantidad -->
                                <div class="col-md-6">
                                    <label for="cantidad" class="form-label">
                                        Cantidad
                                    </label>
                                    <input
                                        type="number" id="cantidad" name="cantidad" class="form-control" placeholder="Cantidad" min="0" step="1" required value="<?= $producto?->cantidad ?? '' ?>">
                                </div>
                                <!-- Imagen -->
                                <div class="col-md-6" id="cajaImagen">
                                    <label for="imagen" class="form-label">Imagen</label>
                                        <?php if($producto?->imagen!=""):?>
                                            <img src="<?= $producto->imagen?>" alt="" class="w-25" id="img-imagen">
                                            <button id="btn-cambiar" type="button">Cambiar Imagen</button>
                                        <?php else: ?>
                                            <input type="file" id="input-imagen" name="imagen" class="form-control" placeholder="Ruta o URL de imagen">
                                        <?php endif; ?>
                                </div>

                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="card-footer text-end">

                            <a href="?c=products&a=mostrartodo"
                               class="btn btn-secondary me-2">
                                Cancelar
                            </a>
                            <button type="submit"
                                    class="btn btn-primary">
                                Guardar Producto
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let btnCambiar = document.getElementById("btn-cambiar")
    let divImagen = document.getElementById("cajaImagen")
    let imgImagen = document.getElementById("img-imagen")

    btnCambiar.addEventListener("click", function(){
        imgImagen.style.display = "none"
        btnCambiar.style.display = "none"
        const inputImagen = document.createElement("input")
        inputImagen.className = "form-control"
        inputImagen.type = "file"
        inputImagen.name = "imagen"
        inputImagen.id = "inpunt-imagen"

        divImagen.appendChild(inputImagen)
    })
    

</script>