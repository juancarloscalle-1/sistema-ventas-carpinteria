<script>
$(document).ready(function () {
    $('#productTable').DataTable();
    $(".nav-product").addClass("active");

    loadData();
    upload();

    // Manejo del evento change en el selector de categoría
    $("#category").on("change", function () {
        const selectedCategoryId = $(this).val(); // Obtener el ID de la categoría seleccionada
        const barcodeInput = $("input[name='barcode']"); // Campo de texto para IMEI

        // Llenar automáticamente el campo IMEI dependiendo del ID seleccionado
        if (selectedCategoryId == 3) {
            barcodeInput.val("ACC-");
        } else {
            barcodeInput.val("IMEI-");
        }
    });

    // Manejo de mensajes flash
    <?php if ($this->session->flashdata("success")) : ?>
        Swal.fire({
            position: 'top-end',
            type: 'success',
            title: '<?php echo $this->session->flashdata("success"); ?>',
            showConfirmButton: false,
            timer: 2000
        });
    <?php endif; ?>

    <?php if ($this->session->flashdata("error")) : ?>
        Swal.fire({
            type: 'error',
            title: 'Oops...',
            text: '<?php echo $this->session->flashdata("error") ?>',
        });
    <?php endif; ?>

    <?php $this->session->unset_userdata('success'); ?>
    <?php $this->session->unset_userdata('error'); ?>
});

function upload() {
    $('.custom-file-input').change(function (event) {
        var input = event.target;
        var file = input.files[0];
        var reader = new FileReader();
        var form = new FormData();

        reader.onload = function () {
            var dataURL = reader.result;
            $("#img-product").attr('src', dataURL);

            $('.custom-file-input').val(''); // Limpiar el campo después de la selección

            form.append('picture', file);

            $.ajax({
                url: '<?php echo base_url(); ?>nuevo-producto/upload',
                type: "POST",
                cache: false,
                contentType: false,
                processData: false,
                dataType: "json",
                data: form,
                success: function (resp) {
                    Swal.fire({
                        icon: resp.type,
                        title: resp.type,
                        text: resp.message
                    });
                }
            });
        };

        reader.readAsDataURL(file);
    });
}

function loadData() {
    $.ajax({
        url: "<?php echo base_url(); ?>product/Main/getData",
        type: "POST",
        dataType: "json",
        success: function (resp) {
            console.log(resp); // Verificar en la consola los datos devueltos

            // Cargar categorías
            if (resp.categorys) {
                var categoryHtml = [];
                categoryHtml.push('<option value="" disabled hidden selected>Seleccione la categoría</option>'); // Opción predeterminada

                // Obtener el ID de la categoría seleccionada
                var selectedCategoryId = <?php echo isset($selectedCategoryId) ? $selectedCategoryId : '0'; ?>;

                $.each(resp.categorys, function (key, value) {
                    var selected = value.id == selectedCategoryId ? 'selected' : '';
                    categoryHtml.push('<option value="' + value.id + '" ' + selected + '>' + (value.name || value.nombre) + '</option>');
                });

                $("#category").html(categoryHtml);
            }

            // Cargar marcas
            if (resp.marcas) {
                var marcaHtml = [];
                marcaHtml.push('<option value="" disabled hidden selected>Seleccione tipo de Mueble</option>'); // Opción predeterminada

                // Obtener el ID de la marca seleccionada
                var selectedMarcaId = <?php echo isset($selectedBrandId) ? $selectedBrandId : '0'; ?>;

                $.each(resp.marcas, function (key, value) {
                    var selected = value.id == selectedMarcaId ? 'selected' : '';
                    marcaHtml.push('<option value="' + value.id + '" ' + selected + '>' + value.nombre + '</option>');
                });

                $("#marca").html(marcaHtml);
            }
        }
    });
}

</script>
