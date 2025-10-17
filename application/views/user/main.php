<!-- Header -->
<div class="header bg-primary pb-6">
  <div class="container-fluid">
    <div class="header-body">
      <div class="row align-items-center py-4">
        <div class="col-lg-6 col-7">
          <h6 class="h2 text-white d-inline-block mb-0">Usuarios</h6>
          <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
            <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
              <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>"><i class="fas fa-home"></i></a></li>
              <li class="breadcrumb-item active">Usuarios</li>
            </ol>
          </nav>
        </div>
        <div class="col-lg-6 col-5 text-right">
          <?php if ($this->session->userdata('rol') === 'Administrador'): ?>
            <a href="<?php echo base_url(); ?>nuevo-usuario" class="btn btn-secondary">Nuevo</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Page content -->
<div class="container-fluid mt--6">
  <div class="row">
    <div class="col">
      <div class="card" style="transform: none !important;">
        <!-- Card header -->
        <div class="card-header border-0" style="background-color: transparent;">
          <h3 class="mb-0" style="font-size: 2rem; color: white;">Lista de Usuarios</h3>
        </div>
        <!-- Light table -->
        <div class="table-responsive">
          <table id="userTable" class="table align-items-center table-flush">
            <thead class="thead-light">
              <tr>
                <th scope="col" class="sort">N°</th>
                <th scope="col" class="sort">Nombre</th>
                <th scope="col" class="sort">Primer Apellido</th>
                <th scope="col" class="sort">Segundo Apellido</th>
                <th scope="col" class="sort">Email</th>
                <th scope="col" class="sort">N° Celular</th>
                <th scope="col" class="sort">Rol</th>
                <th scope="col"></th>
              </tr>
            </thead>
            <tbody class="list" style="background-color: white;">
              <?php if (!empty($data)): ?>
                <?php $number = 1; foreach ($data as $value): ?>
                  <tr>
                    <td>
                      <span class="badge badge-dot mr-4">
                        <span class="status"><?php echo $number++; ?></span>
                      </span>
                    </td>
                    <td>
                      <span class="badge badge-dot mr-4">
                        <span class="status"><?php echo $value->nombre; ?></span>
                      </span>
                    </td>
                    <td>
                      <span class="badge badge-dot mr-4">
                        <span class="status"><?php echo $value->primerApellido; ?></span>
                      </span>
                    </td>
                    <td>
                      <span class="badge badge-dot mr-4">
                        <span class="status"><?php echo $value->segundoApellido; ?></span>
                      </span>
                    </td>
                    <td>
                      <span class="badge badge-dot mr-4">
                        <span class="status"><?php echo $value->email; ?></span>
                      </span>
                    </td>
                    <td>
                      <span class="badge badge-dot mr-4">
                        <span class="status"><?php echo $value->telefono; ?></span>
                      </span>
                    </td>
                    <td>
                      <span class="badge badge-dot mr-4">
                        <span class="status"><?php echo $value->rol; ?></span>
                      </span>
                    </td>
                    <td class="text-right">
                      <div class="dropdown">
                        <a class="btn btn-sm btn-icon-only text-light" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          <i class="fas fa-ellipsis-v"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                          <a class="dropdown-item" href="<?php echo base_url() . "usuario/" . $value->id; ?>">Editar</a>
                          <a class="dropdown-item" href="<?php echo base_url() . "usuario/delete/" . $value->id; ?>">Eliminar</a>
                        </div>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="8" class="text-center">No hay usuarios disponibles</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
