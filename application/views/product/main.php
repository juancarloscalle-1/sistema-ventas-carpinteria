<!-- Header -->
<div class="header bg-primary pb-6">
  <div class="container-fluid">
    <div class="header-body">
      <div class="row align-items-center py-4">
        <div class="col-lg-6 col-7">
          <h6 class="h2 text-white d-inline-block mb-0">Productos</h6>
          <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
            <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>"><i class="fas fa-home"></i></a></li>
              <li class="breadcrumb-item active">Productos</li>
            </ol>
          </nav>
        </div>
        <div class="col-lg-6 col-5 text-right">
          <?php if ($this->session->userdata('rol') === 'Administrador'): ?>
          <a href="<?php echo base_url(); ?>nuevo-producto" class="btn btn-secondary">Nuevo</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Page content -->
<div class="container-fluid mt--6">                     z
  <div class="row">
    <div class="col">
      <div class="card" style="transform: none !important;">
        <!-- Card header -->
        <div class="card-header border-0" style="background-color: transparent;">
          <h3 class="mb-0" style="font-size: 2rem;">Lista de Productos</h3>
        </div>
        <!-- Light table -->
        <div class="table-responsive">
          <table id="productTable" class="table align-items-center table-flush">
            <thead class="thead-light">
              <tr>
                <th scope="col" class="sort">N°</th>
                <th scope="col" class="sort">Imagen</th>
                <th scope="col" class="sort">Nombre</th>
                <th scope="col" class="sort">Descripción</th>
                <th scope="col" class="sort">Precio</th>
                <th scope="col" class="sort">Stock</th>
                <th scope="col" class="sort">Categoria</th>
                <th scope="col" class="sort">Acciones</th>
              </tr>
            </thead>
            <tbody class="list">
              <?php if (!empty($data)): ?>
                <?php $number = 1; foreach ($data as $value): ?>
                  <tr>
                    <td>
                      <span class="badge badge-dot mr-4">
                        <span class="status"><?php echo $number++; ?></span>
                      </span>
                    </td>

                    <!-- Imagen con ojo -->
                    <td style="position: relative; text-align: center;">
                      <!-- Icono del ojo arriba a la derecha -->
                      <a href="#" data-toggle="modal" data-target="#imgModal-<?php echo $value->id; ?>"
                         style="position: absolute; top: 5px; right: 5px;">
                        <i class="fas fa-eye text-primary" style="cursor: pointer; font-size: 16px;"></i>
                      </a>

                      <!-- Miniatura -->
                      <img id="img-product"
                           src="<?php echo base_url(); ?>assets/img/product/<?php echo $value->imagen; ?>"
                           alt="Imagen del producto"
                           width="50" height="40"
                           style="border-radius: 6px;">

                      <!-- Modal con imagen grande -->
                      <div class="modal fade" id="imgModal-<?php echo $value->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                          <div class="modal-content">
                            <div class="modal-body text-center">
                              <img src="<?php echo base_url(); ?>assets/img/product/<?php echo $value->imagen; ?>"
                                   alt="Imagen ampliada"
                                   style="max-width: 90%; max-height: 85vh; border-radius: 10px;">
                            </div>
                          </div>
                        </div>
                      </div>
                    </td>

                    <!-- Nombre -->
                    <td>
                      <span class="badge badge-dot mr-4">
                        <span class="status"><?php echo $value->nombre; ?></span>
                      </span>
                    </td>

                    <!-- Descripción -->
                    <td>
                      <span class="badge badge-dot mr-4">
                        <span class="status"><?php echo $value->descripcion; ?></span>
                      </span>
                    </td>

                    <!-- Precio -->
                    <td>
                      <span class="badge badge-dot mr-4">
                        <span class="status"><?php echo $value->precio . ' Bs.'; ?></span>
                      </span>
                    </td>

                    <!-- Stock -->
                    <td>
                      <span class="badge badge-dot mr-4">
                        <span class="status"><?php echo $value->stock; ?></span>
                      </span>
                    </td>

                    <!-- Categoria -->
                    <td>
                      <span class="badge badge-dot mr-4">
                        <span class="status"><?php echo $value->categoria; ?></span>
                      </span>
                    </td>

                    
                    

                    <!-- Acciones -->
                    <td class="text-right">
                      <div class="dropdown">
                        <a class="btn btn-sm btn-icon-only text-light" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          <i class="fas fa-ellipsis-v"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                          <a class="dropdown-item" href="<?php echo base_url() . "producto/" . $value->id; ?>">Editar</a>
                          <a class="dropdown-item" href="<?php echo base_url() . "producto/delete/" . $value->id; ?>">Eliminar</a>
                        </div>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="10" class="text-center">No hay productos disponibles.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

