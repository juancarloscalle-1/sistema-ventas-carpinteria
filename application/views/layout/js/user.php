<script>
    $(document).ready( function () {
        $('#userTable').DataTable();
        $(".nav-user").addClass("active");
        $("img-user").on("error", function () {
            $(this).attr("src", "");
        });

        rol(); // Cargar los roles

        upload();

        <?php if($this->session->flashdata("success")):?>
        Swal.fire({
            position: 'top-end',
            type: 'success',
            title: '<?php echo $this->session->flashdata("success"); ?>',
            showConfirmButton: true,
            timer: 2000
        });
        <?php endif; ?>

        <?php if($this->session->flashdata("error")):?>
            Swal.fire({
                type: 'error',
                title: 'Oops...',
                text: '<?php echo $this->session->flashdata("error") ?>',
            });
        <?php endif; ?>

        <?php $this->session->unset_userdata('success'); ?>
        <?php $this->session->unset_userdata('error'); ?>
    });

    // Función para cargar los roles de Administrador y Empleado
    function rol() {
        var roles = ["Administrador", "Empleado"]; // Roles en formato texto

        var selectedRole = '<?php echo set_value('rol') ? set_value('rol') : (!empty($rol) ? $rol : ""); ?>';
        
        var html = '';
        $.each(roles, function(key, value) {
            if(value == selectedRole) {
                html += '<option value="'+value+'" selected>'+value+'</option>';
            } else {
                html += '<option value="'+value+'">'+value+'</option>';
            }
        });

        $("#rol").html(html); // Insertar las opciones en el select de roles
    }

    // Función de subida de imagen
    function upload(){
        $('.custom-file-input').change(function() {
			var input = event.target;
			var reader = new FileReader();
			reader.onload = function(){

				var dataURL = reader.result;
				var file = input.files[0];
				var form = new FormData();

                $("#img-user").attr('src', dataURL);
                
                $('.custom-file-input').val('');  // Limpiar el campo de archivo
                
				form.append('picture', file);

                $.ajax({
                    url: '<?php echo base_url(); ?>nuevo-usuario/upload',
                    type: "POST",
                    cache: false,
                    contentType: false,
                    processData: false,
                    dataType:"json",
                    data : form,
                    success: function(resp){
                        Swal.fire({
                            type: resp.type,
                            title: resp.type,
                            text: resp.message
                        });
                    }
                });
			};
			reader.readAsDataURL(input.files[0]);
		});
    }
</script>
