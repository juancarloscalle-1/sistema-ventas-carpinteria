<!-- Header -->
<div class="header bg-primary pb-6">
    <div class="container-fluid">
        <div class="header-body">
            <div class="row align-items-center py-4">
                <div class="col-lg-6 col-7">
                    <h6 class="h2 text-white d-inline-block mb-0"><?php echo $product->nombre; ?></h6>
                    <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                        <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>"><i class="fas fa-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>productos">Productos</a></li>
                            <li class="breadcrumb-item active"><?php echo $product->nombre; ?></li>
                        </ol>
                    </nav>
                </div>
                <div class="col-lg-6 col-5 text-right">
                    <a href="<?php echo base_url(); ?>productos" class="btn btn-secondary">Volver</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Page content -->
<div class="container-fluid mt--6">

    <div class="row">
        
        <!-- Formulario de Producto -->
        <div class="col-xl-8 order-xl-1">
            <div class="card" style="transform: none !important;">
                <div class="card-header" style="background-color: transparent;">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="mb-0">Actualizar datos</h3>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    
                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
                    <?php endif; ?>

                    <form action="<?php echo base_url(); ?>producto/update/<?php echo $product->id; ?>" method="POST" enctype="multipart/form-data">
                        
                        <div class="row">
                            <!-- 🔹 NOMBRE -->
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="form-control-label text-white">Nombre</label>
                                    <input type="text" name="name" class="form-control <?php echo form_error('name') ? 'is-invalid' : ''?>" placeholder="Nombre del producto" value="<?php echo form_error('name') ? set_value('name') : $product->nombre; ?>">
                                    <div class="invalid-feedback"><?php echo form_error('name'); ?></div>
                                </div>
                            </div>

                            <!-- 🔹 CATEGORÍA -->
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label text-white">Categoría</label>
                                    <select id="category" name="categoryId" class="form-control <?php echo form_error('categoryId') ? 'is-invalid' : ''?>">
                                        <!-- Opciones llenadas por JS -->
                                    </select>
                                    <div class="invalid-feedback"><?php echo form_error('categoryId'); ?></div>
                                </div>
                            </div>

                            <!-- 🔹 DESCRIPCIÓN -->
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="form-control-label text-white">Descripción</label>
                                    <textarea name="description" class="form-control <?php echo form_error('description') ? 'is-invalid' : ''?>" rows="5" placeholder="Descripción del producto"><?php echo form_error('description') ? set_value('description') : $product->descripcion; ?></textarea>
                                    <div class="invalid-feedback"><?php echo form_error('description'); ?></div>
                                </div>
                            </div>
                        </div>

                        <!-- 🔹 PRECIO y STOCK -->
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label text-white">Precio</label>
                                    <input type="text" name="price" class="form-control <?php echo form_error('price') ? 'is-invalid' : ''?>" placeholder="Precio del producto" value="<?php echo form_error('price') ? set_value('price') : $product->precio; ?>">
                                    <div class="invalid-feedback"><?php echo form_error('price'); ?></div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label text-white">Stock</label>
                                    <input type="text" name="stock" class="form-control <?php echo form_error('stock') ? 'is-invalid' : ''?>" placeholder="Stock del producto" value="<?php echo form_error('stock') ? set_value('stock') : $product->stock; ?>">
                                    <div class="invalid-feedback"><?php echo form_error('stock'); ?></div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group text-right">
                            <button type="submit" class="btn btn-success mt-4">Guardar Cambios</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        <!-- Imagen del Producto -->
        <div class="col-xl-4 order-xl-2">
            <div class="card" style="transform: none !important;">
                <div class="card-header" style="background-color: transparent;">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="mb-0">Imagen</h3>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="form-group">
                        <div class="custom-file">
                            <input type="file" name="picture" class="custom-file-input" id="customFileLang">
                            <label class="custom-file-label" for="customFileLang">Seleccionar archivo</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="text-center">
                            <?php if(file_exists("./assets/img/product/".$product->imagen)): ?>
                                <img id="img-product" src="<?php echo base_url(); ?>assets/img/product/<?php echo $product->imagen; ?>" class="img-full rounded">
                            <?php else: ?>
                                <img id="img-product" src="<?php echo base_url(); ?>assets/img/product/mueble3.png" class="img-full rounded">
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
