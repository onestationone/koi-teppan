<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Stock Report</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item active">Stock</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <!-- FILTER UNIT -->
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="filterUnit">Filter by Unit</label>
                    <select id="filterUnit" class="form-control">
                        <option value="">-- All Units --</option>
                        <?php foreach ($units as $unit) : ?>
                            <option value="<?= $unit['id'] ?>"><?= $unit['unit_name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="filterWilayah">Filter by Wilayah</label>
                    <select id="filterWilayah" class="form-control">
                        <option value="">-- All Wilayah --</option>
                        <?php foreach ($wilayah as $w) : ?>
                            <option value="<?= $w['id'] ?>"><?= $w['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group d-none mb-3" id="kota-group">
                    <label for="kota">Kota/Kabupaten</label>
                    <div class="input-group">

                        <!-- Select Kota -->
                        <select id="kota" name="kota" class="form-control">
                            <option value="">Pilih Kota Tempat Anda Tinggal</option>
                        </select>

                    </div>
                </div>

                <!-- tanggal start enddate di satuin saja -->
                <div class="col-md-8">
                    <div class="col-md-4">
                        <label for="startDate">Start Date</label>
                        <input type="date" id="startDate" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label for="endDate">End Date</label>
                        <input type="date" id="endDate" class="form-control">
                    </div>
                </div>


            </div>




            <!-- DATA TABLE -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Stock List</h3>
                        </div>
                        <div class="card-body">
                            <table id="reportStockTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Wilayah</th>
                                        <th>Item Code</th>
                                        <th>Item Name</th>
                                        <th>Unit</th>
                                        <th>total</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th colspan="5" style="text-align:right">Total:</th>
                                        <th id="totalQty">0</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    $(document).ready(function() {
        $('#filterWilayah').change(function() {
            $.ajax({
                type: "GET",
                url: "<?= base_url('data/wilayah/get_kota/') ?>" + $(this).val(),
                dataType: "json",
                success: function(response) {
                    console.log(response);
                    // mau buat selection options berdasarkan data yang diambil dari server
                    $('#kota-group').removeClass('d-none');
                    $('#kota').empty();
                    $('#kota').append('<option value="">Pilih Kota/Kab</option>');
                    $.each(response, function(index, value) {
                        $('#kota').append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops!',
                        text: xhr.responseJSON.message,
                    });
                }
            });
        });


    });
</script>

<?= include('js/index.js.php') ?>