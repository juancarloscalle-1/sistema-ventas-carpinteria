<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
    
    $(document).ready(function () {
        $('#saleTable').DataTable();
        $('#credictTable').DataTable();
        $(".nav-sale").addClass("active");

        // Deshabilitar los campos que no deben ser editables
        $("#subtotal, #total, #clientId").prop("disabled", true);

        <?php if($this->session->flashdata("success")):?>
        Swal.fire({
            position: 'top-end',
            type: 'success',
            title: '<?php echo $this->session->flashdata("success"); ?>',
            showConfirmButton: false,
            timer: 2000
        })
        <?php endif; ?>

        <?php if($this->session->flashdata("error")):?>
            Swal.fire({
                type: 'error',
                title: 'Oops...',
                text: '<?php echo $this->session->flashdata("error") ?>',
            })
        <?php endif; ?>

        <?php $this->session->unset_userdata('success'); ?>
        <?php $this->session->unset_userdata('error'); ?>
        
        search();

        // Eliminar un producto de la lista y actualizar el subtotal
        $(document).on("click", ".btn-remove", function () {
            $(this).closest("tr").remove();
            update();
        });

        // Validar cambios en el descuento
        $(document).on("keyup", "#discount", function () {
            let descuento = Number($(this).val());
            let subtotal = Number($("#subtotal").data("value"));
            let maxDescuento = subtotal * 0.10;

            if (descuento > maxDescuento) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error en el descuento',
                    text: 'El descuento ingresado no es válido. Por favor, revise el monto e intente nuevamente.'
                });
                $(this).val(maxDescuento.toFixed(2)); // Restablece el descuento al máximo permitido
            }
            update();
        });

        // Función para seleccionar un cliente
        $(".list-client tr").on("click", function () {
            $(".btn-inner--text").html($(this).find("td:eq(0)").text());
            $("#clientId").val(this.id);
        });

        // Función para guardar la venta
        $("#btnSave").on("click", function () {
    let subtotal = $("#subtotal").data("value");
    let discount = $("#discount").val();
    let total = $("#total").data("value");
    let clientId = $("#clientId").val();
    let estado = $("#tipo_venta").val();

    let ids = [];
    let prices = [];
    let cants = [];
    let importes = [];  // Añadimos el array para los importes
    let invalidStock = false;

    $(".list-product").find('tr').each(function () {
        let cant = Number($(this).find(".quantity").text());
        let stock = Number($(this).find("td:eq(3)").text());
        let price = Number($(this).find("td:eq(2)").text().replace("Bs. ", "")); // Precio del producto
        let importe = cant * price; // Calculamos el importe

        if (cant > stock) {
            invalidStock = true;
        }
        
        ids.push($(this).find("td:eq(0)").text());
        prices.push(price);  // Guardamos el precio
        cants.push(cant);  // Guardamos la cantidad
        importes.push(importe);  // Guardamos el importe
    });

    if (invalidStock) {
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: 'La cantidad de un producto sobrepasa el stock disponible.',
        });
    } else {
        sale(subtotal, discount, total, clientId, estado, ids, prices, cants, importes); // Enviamos los importes
    }
});

    });

function search() {
    $("#search-product").autocomplete({
        source: function (request, response) {
            $.ajax({
                url: "<?php echo base_url(); ?>sale/Main/getData",
                type: "POST",
                dataType: "json",
                data: { name: request.term },
                success: function (data) {
                    response(data);
                }
            });
        },
        appendTo: "body", // 👈 saca el dropdown al body
      position: {
          my: "left top",
          at: "left bottom+15" // 👈 baja 15px el cuadro
        },
        select: function (event, ul) {
            let productId = ul.item.id;
            let productPrice = ul.item.price;
            let imei = ul.item.imei;
            let stock = ul.item.stock;
            let exists = false;

            $(".list-product tr").each(function () {
                if ($(this).find("td:eq(0)").text() === productId) {
                    exists = true;
                    let currentQuantity = Number($(this).find(".quantity").text());
                    
                    if (stock > 1 && currentQuantity < stock) {
                        currentQuantity += 1;
                        $(this).find(".quantity").text(currentQuantity);
                        let newImporte = currentQuantity * productPrice;
                        $(this).find("td:eq(5)").text(`Bs. ${newImporte.toFixed(2)}`);
                        update();
                    }
                    return false;
                }
            });

            if (!exists) {
                var html = '<tr>' +
                    '<td style="display:none;">' + ul.item.id + '</td>' +
                    '<td>' + ul.item.label + '</td>' +
                    '<td>Bs. ' + productPrice + '</td>' +
                    '<td>' + stock + '</td>' +
                    '<td><span class="quantity">1</span></td>' +
                    '<td>Bs. ' + productPrice + '</td>' +
                    '<td><button class="btn btn-icon btn-danger btn-remove" type="button"><span class="btn-inner--icon"><i class="ni ni-fat-remove ni-lg"></i></span></button></td>' +
                    '</tr>';
                $(".list-product").append(html);
                update();
            }
        }
    })
    .autocomplete("instance")._renderItem = function (ul, item) {
        return $("<li>")
            .append(`
                <div style="display:flex; justify-content:space-between; width:100%;">
                    <span>
                        <strong>${item.label}</strong> 
                        <small style="color:#999;">[${item.id}]</small>
                    </span>
                    <span style="color:green;">Bs. ${item.price}</span>
                </div>
            `)
            .appendTo(ul);
    };
}




    function update() {
        let subtotal = 0;

        $(".list-product tr").each(function () {
            let quantity = Number($(this).find(".quantity").text());
            let price = Number($(this).find("td:eq(2)").text().replace("Bs. ", ""));
            let importe = quantity * price;
            $(this).find("td:eq(5)").text(`Bs. ${importe.toFixed(2)}`);
            subtotal += importe;
        });

        $("#subtotal").data("value", subtotal).val(`Bs. ${subtotal.toFixed(2)}`);

        let descuento = Number($("#discount").val());
        let total = subtotal - descuento;
        $("#total").data("value", total).val(`Bs. ${total.toFixed(2)}`);
    }

    function sale(subtotal, discount, total, clientId, estado, ids, prices, cants) {
        $.ajax({
            url: "<?php echo base_url();?>nuevo-venta/save",
            type: "POST",
            dataType: "json",
            data: { subtotal, discount, total, clientId, estado, ids, prices, cants },
            success: function (resp) {
                Swal.fire({
                    icon: resp.type,
                    title: resp.title || 'Oops...',
                    text: resp.message
                });
            },
            error: function () {
                window.location = "<?php echo base_url(); ?>ventas";
            }
        });
    }
</script>
