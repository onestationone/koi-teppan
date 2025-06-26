<script>
    let table;

    $(document).ready(function() {
        table = $('#reportStockTable').DataTable({
            processing: true,
            serverSide: true,
            paging: false,
            ajax: {
                url: "<?= base_url('/report/stock/read') ?>",
                type: "GET",
                data: function(d) {
                    d.unit = $('#filterUnit').val();
                    d.wilayah = $('#filterWilayah').val();
                    d.kota = $('#kota').val();
                    d.startDate = $('#startDate').val();   // ⬅️ tambah startDate
                    d.endDate = $('#endDate').val();       // ⬅️ tambah endDate
                },
                dataSrc: function(json) {
                    return json.data || [];
                }
            },
            columns: [
                {
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                { data: "city_name" },
                { data: "item_code" },
                { data: "item_name" },
                { 
                    data: null,
                    render: function(data, type, row) {
                        return row.unit_name + ' (' + row.unit_code + ')';
                    }
                },
                { data: "total_item_used" }
            ],
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'csvHtml5',
                    title: 'Stock_Report',
                    text: 'Export CSV',
                    className: 'btn btn-success mb-2'
                }
            ],
            footerCallback: function(row, data, start, end, display) {
                let api = this.api();
                let totalQty = 0;
                data.forEach(function(rowData) {
                    totalQty += parseFloat(rowData.total_item_used) || 0;
                });
                $(api.column(5).footer()).html(totalQty);
            }
        });

        // Trigger filter
        $('#filterUnit, #filterWilayah, #startDate, #kota, #endDate').on('change', function() {
            table.ajax.reload();
        });
    });
</script>
