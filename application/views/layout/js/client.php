<script>
    $(document).ready(function () {
        $('#clientTable').DataTable();
        $(".nav-client").addClass("active");

        // Initialize select options
        clients();
        documents();

        // Display success or error messages
        <?php if($this->session->flashdata("success")):?>
        Swal.fire({
            position: 'top-end',
            type: 'success',
            title: '<?php echo $this->session->flashdata("success"); ?>',
            showConfirmButton: false,
            timer: 2000
        }).then(() => {
            // Go back two pages in history
            history.go(-2); // This goes back two pages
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

    function clients() {
        // Define client types relevant to Bolivia
        const data = ["Particular", "Empresa"];
        const selectedValue = "<?php echo set_value('typeClient') ? set_value('typeClient') : (!empty($type_client) ? $type_client : ''); ?>";
        let html = [];

        data.forEach(value => {
            if (value === selectedValue) {
                html.push(`<option value="${value}" selected>${value}</option>`);
            } else {
                html.push(`<option value="${value}">${value}</option>`);
            }
        });

        $("#clients").html(html);
    }

    function documents() {
        // Define document types relevant to Bolivia
        const data = ["CI", "NIT"];
        const selectedValue = "<?php echo set_value('typeDocument') ? set_value('typeDocument') : (!empty($type_document) ? $type_document : ''); ?>";
        let html = [];

        data.forEach(value => {
            if (value === selectedValue) {
                html.push(`<option value="${value}" selected>${value}</option>`);
            } else {
                html.push(`<option value="${value}">${value}</option>`);
            }
        });

        $("#documents").html(html);
    }

    function saveData() {
        // Aquí puedes implementar tu lógica de guardado
        $.ajax({
            url: 'ruta/a/tu/guardar', // Reemplaza con la URL de tu controlador
            type: 'POST',
            data: $('#tuFormulario').serialize(), // Serializa el formulario
            success: function(response) {
                if (response.success) {
                    // Muestra un mensaje de éxito
                    Swal.fire({
                        position: 'top-end',
                        type: 'success',
                        title: 'Datos guardados exitosamente',
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        // Go back two pages in history
                        history.go(-2); // This goes back two pages
                    });
                } else {
                    // Manejo de errores
                    Swal.fire({
                        type: 'error',
                        title: 'Oops...',
                        text: response.message,
                    });
                }
            },
            error: function() {
                // Manejo de errores de red
                Swal.fire({
                    type: 'error',
                    title: 'Oops...',
                    text: 'Ocurrió un error al guardar los datos.',
                });
            }
        });
    }
</script>
