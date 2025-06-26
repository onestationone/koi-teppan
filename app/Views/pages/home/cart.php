
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Reservation</title>

    <!-- google font DM sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <!-- daterange picker -->
    <link rel="stylesheet" href="<?= base_url("assets/plugins/daterangepicker/daterangepicker.css") ?>">
    <link rel="stylesheet" href="<?= base_url('assets/plugins/fontawesome-free/css/all.min.css') ?>">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= base_url('assets/dist/css/adminlte.min.css') ?>">

    <!-- custom css -->
    <link rel="stylesheet" href="<?= base_url('assets/dist/css/custom.css') ?>">

    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet" href="<?= base_url("assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css") ?>">
    <!-- Select2 -->
    <link rel="stylesheet" href="<?= base_url("assets/plugins/select2/css/select2.min.css") ?>">
    <link rel="stylesheet" href="<?= base_url("assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css") ?>">
    <!-- Bootstrap4 Duallistbox -->
    <link rel="stylesheet" href="<?= base_url("assets/plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css") ?>">
    <!-- BS Stepper -->
    <link rel="stylesheet" href="<?= base_url("assets/plugins/bs-stepper/css/bs-stepper.min.css") ?>">
    <!-- dropzonejs -->
    <link rel="stylesheet" href="<?= base_url("assets/plugins/dropzone/min/dropzone.min.css") ?>">
    <!-- iCheck -->
    <link rel="stylesheet" href="<?= base_url("assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css") ?>">
    <!-- Bootstrap Color Picker -->
    <link rel="stylesheet" href="<?= base_url("assets/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css") ?>">
    <!-- JQVMap -->
    <link rel="stylesheet" href="<?= base_url("assets/plugins/jqvmap/jqvmap.min.css") ?>">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="<?= base_url("assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css") ?>">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="<?= base_url("assets/plugins/daterangepicker/daterangepicker.css") ?>">
    <!-- summernote -->
    <link rel="stylesheet" href="<?= base_url("assets/plugins/summernote/summernote-bs4.min.css") ?>">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="<?= base_url("assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css") ?>">
    <!-- Toastr -->
    <link rel="stylesheet" href="<?= base_url("assets/plugins/toastr/toastr.min.css") ?>">
    <!-- DataTables -->
    <link rel="stylesheet" href="<?= base_url('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') ?>">


    <!-- jQuery -->
    <script src="<?= base_url('assets/plugins/jquery/jquery.min.js') ?> "></script>
    <script src="<?= base_url("assets/plugins/jquery-ui/jquery-ui.min.js") ?> "></script>

    <!-- Bootstrap 4 -->
    <script src="<?= base_url('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <!-- Select2 -->
    <script src="<?= base_url("assets/plugins/select2/js/select2.full.min.js") ?>"></script>

    <!-- Bootstrap4 Duallistbox -->
    <script src="<?= base_url("assets/plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js") ?>"></script>
    <!-- InputMask -->
    <script src="<?= base_url("assets/plugins/inputmask/jquery.inputmask.min.js") ?>"></script>
    <!-- bootstrap color picker -->
    <script src="<?= base_url("assets/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js") ?>"></script>
    <!-- Bootstrap Switch -->
    <script src="<?= base_url("assets/plugins/bootstrap-switch/js/bootstrap-switch.min.js") ?>"></script>
    <!-- BS-Stepper -->
    <script src="<?= base_url("assets/plugins/bs-stepper/js/bs-stepper.min.js") ?>"></script>
    <!-- dropzonejs -->
    <script src="<?= base_url("assets/plugins/dropzone/min/dropzone.min.js") ?>"></script>

    <script src="<?= base_url("assets/plugins/chart.js/Chart.min.js")  ?>"></script>
    <!-- Sparkline -->
    <script src="<?= base_url("assets/plugins/sparklines/sparkline.js") ?>"></script>
    <!-- JQVMap -->
    <script src="<?= base_url("assets/plugins/jqvmap/jquery.vmap.min.js")  ?>"></script>
    <script src="<?= base_url("assets/plugins/jqvmap/maps/jquery.vmap.usa.js")  ?>"></script>
    <!-- jQuery Knob Chart -->
    <script src="<?= base_url("assets/plugins/jquery-knob/jquery.knob.min.js")  ?>"></script>
    <!-- daterangepicker -->
    <script src="<?= base_url("assets/plugins/moment/moment.min.js")  ?>"></script>
    <script src="<?= base_url("assets/plugins/daterangepicker/daterangepicker.js")  ?>"></script>
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="<?= base_url("assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js")  ?>"></script>
    <!-- Summernote -->
    <script src="<?= base_url("assets/plugins/summernote/summernote-bs4.min.js")  ?>"></script>
    <!-- overlayScrollbars -->
    <script src="<?= base_url("assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js")  ?>"></script>


    <!-- AdminLTE App -->
    <script src="<?= base_url('assets/dist/js/adminlte.min.js') ?>"></script>
    <!-- <script src="<?= base_url("assets/dist/js/demo.js")  ?>"></script> -->
    <!-- <script src="<?= base_url("assets/dist/js/pages/dashboard.js")  ?>"></script> -->


    <!-- DataTables  & Plugins -->
    <script src="<?= base_url("assets/plugins/datatables/jquery.dataTables.min.js") ?>"></script>
    <script src="<?= base_url("assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js") ?>"></script>
    <script src="<?= base_url("assets/plugins/datatables-responsive/js/dataTables.responsive.min.js") ?>"></script>
    <script src="<?= base_url("assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js") ?>"></script>
    <script src="<?= base_url("assets/plugins/datatables-buttons/js/dataTables.buttons.min.js") ?>"></script>
    <script src="<?= base_url("assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js") ?>"></script>
    <script src="<?= base_url("assets/plugins/jszip/jszip.min.js") ?>"></script>
    <script src="<?= base_url("assets/plugins/pdfmake/pdfmake.min.js") ?>"></script>
    <script src="<?= base_url("assets/plugins/pdfmake/vfs_fonts.js") ?>"></script>
    <script src="<?= base_url("assets/plugins/datatables-buttons/js/buttons.html5.min.js") ?>"></script>
    <script src="<?= base_url("assets/plugins/datatables-buttons/js/buttons.print.min.js") ?>"></script>
    <script src="<?= base_url("assets/plugins/datatables-buttons/js/buttons.colVis.min.js") ?>"></script>

    <!-- SweetAlert2 -->
    <script src="<?= base_url("assets/plugins/sweetalert2/sweetalert2.min.js") ?>"></script>
    <!-- Toastr -->
    <script src="<?= base_url("assets/plugins/toastr/toastr.min.js") ?>"></script>

    <!-- jQuery Mapael -->
    <script src="<?= base_url('assets/plugins/jquery-mousewheel/jquery.mousewheel.js') ?>"></script>
    <script src="<?= base_url('assets/plugins/raphael/raphael.min.js') ?>"></script>
    <script src="<?= base_url('assets/plugins/jquery-mapael/jquery.mapael.min.js') ?>"></script>
    <script src="<?= base_url('assets/plugins/jquery-mapael/maps/usa_states.min.js') ?>"></script>
    <!-- ChartJS -->
    <script src="<?= base_url('assets/plugins/chart.js/Chart.min.js') ?>"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.2/jspdf.min.js"></script>

    <style>
        body {
            font-family: "DM Sans", sans-serif;
            font-optical-sizing: auto;
            font-style: normal;
        }

        .menu-scroll-wrapper {
            display: flex;
            overflow-x: auto;
            gap: 1rem;
            padding-bottom: 0.5rem;
            scrollbar-color: red transparent;
            /* Firefox */
        }

        /* WebKit browsers (Chrome, Edge, Safari) */
        .menu-scroll-wrapper::-webkit-scrollbar {
            height: 20px;
            /* Increased height for a larger scrollbar */
        }

        .menu-scroll-wrapper::-webkit-scrollbar-track {
            background: transparent;
            /* Transparent background */
            border: none;
            /* Remove border for a cleaner look */
        }

        .menu-scroll-wrapper::-webkit-scrollbar-thumb {
            background-color: red;
            /* Red thumb */
            border-radius: 10px;
            /* Rounded thumb */
            border: none;
            /* No border */
        }

        /* Remove arrows for WebKit browsers (Chrome, Edge, Safari) */
        .menu-scroll-wrapper::-webkit-scrollbar-button {
            display: none;
            /* Hide the scrollbar buttons (arrows) */
        }


        .menu-column {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            min-width: 200px;
        }

        .custom-select-dish:hover,
        .custom-select-dish:focus {
            background-color: #A90F0F !important;
            color: white !important;
            border-color: #A90F0F !important;
            box-shadow: 0 0 0 0.2rem rgba(255, 0, 0, 0.25);
        }

        .custom-select-dish:valid {
            background-color: #A90F0F !important;
            color: white !important;
            border-color: #A90F0F !important;
        }

        .custom-select-dessert:hover,
        .custom-select-dessert:focus {
            background-color: #A90F0F !important;
            color: white !important;
            border-color: #A90F0F !important;
            box-shadow: 0 0 0 0.2rem rgba(255, 0, 0, 0.25);
        }

        .custom-select-dessert:valid {
            background-color: #A90F0F !important;
            color: white !important;
            border-color: #A90F0F !important;
        }

        .custom-select-base:hover,
        .custom-select-base:focus {
            background-color: #1A1A1A !important;
            color: white !important;
            border-color: #1A1A1A !important;
            box-shadow: 0 0 0 0.2rem rgba(255, 0, 0, 0.25);
        }

        .custom-select-base:valid {
            background-color: #1A1A1A !important;
            color: white !important;
            border-color: #1A1A1A !important;
        }

        .custom-select-soup:hover,
        .custom-select-soup:focus {
            background-color: #1A1A1A !important;
            color: white !important;
            border-color: #1A1A1A !important;
            box-shadow: 0 0 0 0.2rem rgba(255, 0, 0, 0.25);
        }

        .custom-select-soup:valid {
            background-color: #1A1A1A !important;
            color: white !important;
            border-color: #1A1A1A !important;
        }

        .custom-select-sayuran:hover,
        .custom-select-sayuran:focus {
            background-color: #3E8600 !important;
            color: white !important;
            border-color: #3E8600 !important;
            box-shadow: 0 0 0 0.2rem rgba(255, 0, 0, 0.25);
        }

        .custom-select-sayuran:valid {
            background-color: #3E8600 !important;
            color: white !important;
            border-color: #3E8600 !important;
        }
    </style>

</head>

<body>
    <header class="position-relative p-3">
        <span class="border-line"></span>
        <nav class="d-flex justify-content-between">
            <div>
                <a href="<?php echo base_url(); ?>">
                    <img class="img-fluid" src="<?php echo base_url('assets/dist/img/logo-koi-teppayanki.png'); ?>" alt="logo-koi-teppayanki">
                </a>
                <h3 class="text-gray fs-9 font-weight-normal">
                    #1 TEPPAYANKI BRAND SINCE 1997
                </h3>
            </div>
            <div class="dropdown d-flex align-items-center">
                <img src="<?php echo base_url('assets/dist/img/icons/telp.svg') ?>" alt="Icon Telp" class="img-fluid">

                <button class="btn dropdown-toggle border-0 px-2 py-1 text-dark d-flex align-items-center gap-1 font-weight-medium fs-12" type="button"
                    id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Hubungi Kami
                    <i class="fas fa-chevron-down ml-2 fs-12"></i>
                </button>

                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="background-color: #f8f9fa;">
                    <a class="dropdown-item py-2 d-flex align-items-center font-weight-medium fs-12" href="#">
                        <img src="<?php echo base_url('assets/dist/img/icons/instagram.svg') ?>" alt="Icon Instagram" class="mr-2" width="16">
                        @koi.teppanyaki
                    </a>
                    <a class="dropdown-item py-2 d-flex align-items-center font-weight-medium fs-12" href="https://wa.me/6285954321475">
                        <img src="<?php echo base_url('assets/dist/img/icons/whatsapp.svg') ?>" alt="Icon WhatsApp" class="mr-2" width="16">
                        0812-8881-6061
                    </a>
                </div>
            </div>


        </nav>

    </header>

    <main class="px-4">
        <div class="mt-4 container">
            <div class="d-flex align-items-center mb-3">
                <!-- Back Button -->
                <a class="me-3 text-decoration-none text-muted" href="<?php echo base_url('menu_list'); ?>">
                    <img src="<?php echo base_url('assets/dist/img/icons/chevron-left.svg'); ?>" alt="Back">
                </a>

                <!-- Title untuk mobile: flex-grow -->
                <h4 class="m-0 text-center font-weight-bold flex-grow-1 d-block d-md-none">
                    Keranjang
                </h4>

                <!-- Title untuk tablet ke atas: margin start -->
                <h4 class="m-0 text-center font-weight-bold ml-md-4 d-none d-md-block">
                    Keranjang
                </h4>
            </div>


        </div>

        <section class="container mt-4 mb-5">
            <div class="bg-secondary rounded-top-10 p-3">
                <h4 class="m-0 flex-grow-1 text-center font-weight-bold">KOI Teppanyaki Home Service</h4>
            </div>

            <?php foreach ($cart as $item) :
                $modalId = 'modal_' . $item['package_id'];
            ?>
                <div class="container border rounded-bottom-10 py-3 px-4 mb-4 cart-card" data-packageid="<?= $item['package_id'] ?>">
                    <div class="row">
                        <div class="col" style="max-width: 150px;">
                            <!-- Optional: Ganti sesuai strukturmu, kalau gak ada image bisa fallback -->
                            <img class="img-fluid" src="<?php echo $item['menu_image'] ?? 'default.jpg' ?>" alt="">
                        </div>
                        <div class="col-8">
                            <h3><?php echo $item['menu_name'] ?></h3>
                            <p class=""> | <span class="clr-primary "><?php echo number_format($item['price'], 0, ',', '.') ?></span></p>
                            <p>
                                <?php
                                if (!empty($item['details'])) {
                                    $names = array_map(fn($d) => $d['item_detail']['menu_name'] ?? '', $item['details']);
                                    echo implode(', ', array_filter($names));
                                }
                                ?>
                            </p>
                        </div>
                    </div>

                    <div class="border-bottom my-3"></div>

                    <div class="row justify-content-between">
                        <button class="col col-md-2 btn custom_menu btn-custom-primary font-weight-bold rounded px-4 mx-2"
                            data-toggle="modal"
                            data-target="#<?php echo $modalId; ?>" id="<?php echo $item['package_id'] ?>">Custom Menu</button>
                        <div class="row justify-content-between align-items-center">
                            <div class=" mx-2 d-flex justify-content-between align-items-center border rounded p-2" style="background-color: #f1f1f1;">
                                <button data-packageid="<?= $item['package_id'] ?>" type="button" class="btn btn-sm btn-outline-primary rounded-circle btn-decrease"><i class="fa fa-minus"></i></button>
                               <span class="orderQty mx-4" data-packageid="<?= $item['package_id'] ?>"><?= $item['qty'] ?></span>
                                <button data-packageid="<?= $item['package_id'] ?>" type="button" class="btn btn-sm btn-outline-primary rounded-circle btn-increase"><i class="fa fa-plus"></i></button>
                            </div>
                            <button class="btn btn-remove-package" data-packageid="<?= $item['package_id'] ?>">
                                <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M20.25 5H16.5V4.25C16.5 3.65326 16.2629 3.08097 15.841 2.65901C15.419 2.23705 14.8467 2 14.25 2H9.75C9.15326 2 8.58097 2.23705 8.15901 2.65901C7.73705 3.08097 7.5 3.65326 7.5 4.25V5H3.75C3.55109 5 3.36032 5.07902 3.21967 5.21967C3.07902 5.36032 3 5.55109 3 5.75C3 5.94891 3.07902 6.13968 3.21967 6.28033C3.36032 6.42098 3.55109 6.5 3.75 6.5H4.5V20C4.5 20.3978 4.65804 20.7794 4.93934 21.0607C5.22064 21.342 5.60218 21.5 6 21.5H18C18.3978 21.5 18.7794 21.342 19.0607 21.0607C19.342 20.7794 19.5 20.3978 19.5 20V6.5H20.25C20.4489 6.5 20.6397 6.42098 20.7803 6.28033C20.921 6.13968 21 5.94891 21 5.75C21 5.55109 20.921 5.36032 20.7803 5.21967C20.6397 5.07902 20.4489 5 20.25 5ZM9 4.25C9 4.05109 9.07902 3.86032 9.21967 3.71967C9.36032 3.57902 9.55109 3.5 9.75 3.5H14.25C14.4489 3.5 14.6397 3.57902 14.7803 3.71967C14.921 3.86032 15 4.05109 15 4.25V5H9V4.25ZM18 20H6V6.5H18V20ZM10.5 10.25V16.25C10.5 16.4489 10.421 16.6397 10.2803 16.7803C10.1397 16.921 9.94891 17 9.75 17C9.55109 17 9.36032 16.921 9.21967 16.7803C9.07902 16.6397 9 16.4489 9 16.25V10.25C9 10.0511 9.07902 9.86032 9.21967 9.71967C9.36032 9.57902 9.55109 9.5 9.75 9.5C9.94891 9.5 10.1397 9.57902 10.2803 9.71967C10.421 9.86032 10.5 10.0511 10.5 10.25ZM15 10.25V16.25C15 16.4489 14.921 16.6397 14.7803 16.7803C14.6397 16.921 14.4489 17 14.25 17C14.0511 17 13.8603 16.921 13.7197 16.7803C13.579 16.6397 13.5 16.4489 13.5 16.25V10.25C13.5 10.0511 13.579 9.86032 13.7197 9.71967C13.8603 9.57902 14.0511 9.5 14.25 9.5C14.4489 9.5 14.6397 9.57902 14.7803 9.71967C14.921 9.86032 15 10.0511 15 10.25Z" fill="#EC2428" />
                                </svg>
                            </button>
                        </div>
                    </div>

                </div>

                <div class="modal fade" id="<?php echo $modalId; ?>" tabindex="-1" role="dialog" aria-labelledby="<?php echo $modalId; ?>Label" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="<?php echo $modalId; ?>Label"><?php echo $item['menu_name']; ?></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form id="order-form-<?php echo $item['package_id']; ?>">
                                    <!-- Tampilkan detail item -->
                                    <?php if (!empty($item['details'])): ?>
                                        <?php foreach ($item['details'] as $detail): ?>
                                            <div class="mb-2">
                                                <strong><?= ucfirst($detail['item_type']) ?>:</strong>
                                                <?= $detail['item_detail']['menu_name'] ?? 'Item tidak ditemukan' ?>
                                                <small>(Rp <?= number_format($detail['item_detail']['price'], 0, ',', '.') ?>)</small>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>




            <div class="container border rounded-10 py-3 px-4 mb-4">
                <div class="row">
                    <div class="col-7">
                        <h5 class="font-weight-bold">Ada lagi pesanan lainnya?</h5>
                        <div>
                            <p>silahkan klik tombol tambah menu untuk menambahkan menu lainnya </p>
                        </div>
                    </div>
                    <div class="col-5 align-self-center">
                        <a type="button" href="<?php echo base_url('menu_list') ?>" class="col btn btn-custom-primary font-weight-bold rounded px-4 mx-2">Tambah Menu</a>
                    </div>
                </div>
            </div>

            <div class="container border rounded-bottom py-3 px-4 mb-4">
                <div class="row">
                    <h4 class="font-weight-bold">Rincian Pesanan</h4>
                    <?php
                    $session = session();
                    $cart = $session->get('cart') ?? [];
                    $totalPrice = $session->get('cart_total') ?? 0;
                    ?>

                    <div class="container">
                        <h5 class="font-weight-bold">KOI Teppayanki</h5>

                        <?php foreach ($cart as $item) :
                        ?>
                            <div class="row justify-content-between align-items-center mb-2" id="sub-detail-<?php echo $item['package_id']; ?>">
                                <div class="col-md-6">
                                    
                                    <p class="mb-0"><?= $item['menu_name'] ?> <span id="sub-qty-<?= $item['package_id'] ?>">(<?= $item['qty'] ?> pax)</span></p>
                                </div>
                                <div class="col-md-6 text-right">
                                    
                                   <p class="mb-0 text-gray item-subtotal" id="subtotal-<?= $item['package_id'] ?>" data-packageid="<?= $item['package_id'] ?>">
                                        Rp. <?= number_format($item['price'], 0, ',', '.') ?>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <div class="border-bottom my-3"></div>

                        <div class="row justify-content-between font-weight-bold">
                            <p class="mb-0">Pembelian KOI Teppayanki</p>
                            <p class="mb-0 text-gray" id="total-pembelian">Rp. <?= number_format($totalPrice, 0, ',', '.') ?></p>
                        </div>

                        <h4 class="font-weight-bold mt-4">Rincian Pembayaran</h4>
                        <div class="container">
                            <div class="row justify-content-between font-weight-bold">
                                <p class="mb-0">Total Pembelian KOI</p>
                                <p class="mb-0" id="sub-total-pembelian">Rp. <?= number_format($totalPrice, 0, ',', '.') ?></p>
                            </div>

                            <p class="text-primary font-weight-bold mt-3">Diskon</p>
                            <div class="row justify-content-between text-primary font-weight-bold">
                                <p class="mb-0">Total Diskon</p>
                                <p class="mb-0">Rp. 0</p>
                            </div>

                            <div class="row justify-content-between font-weight-bold mt-3">
                                <p class="mb-0">Sub Total Pembelian KOI</p>
                                <p class="mb-0" id="sub-total-pembelian-2">Rp. <?= number_format($totalPrice, 0, ',', '.') ?></p>
                            </div>

                            <p class="text-primary font-weight-bold mt-3">Charge</p>
                            <div class="row justify-content-between text-primary font-weight-bold">
                                <p class="mb-0">Total Charge</p>
                                <p class="mb-0">Rp. 0</p>
                            </div>
                        </div>

                        <div class="border-bottom my-3"></div>

                        <div class="row justify-content-between">
                            <h5 class="font-weight-bold">Total Pembayaran</h5>
                            <h5 class="font-weight-bold" id="total-pembayaran">Rp. <?= number_format($totalPrice, 0, ',', '.') ?></h5>
                        </div>
                    </div>
                </div>
            </div>


            <div class="container">
                <div class="card d-flex flex-row align-items-center bg-secondary p-3" style="border-radius: 15px 15px 0 0;">
                    <!-- Left Side (Image and Text) -->
                    <div class=" d-flex align-items-center">
                        <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M12 2.25C10.0716 2.25 8.18657 2.82183 6.58319 3.89317C4.97982 4.96451 3.73013 6.48726 2.99218 8.26884C2.25422 10.0504 2.06114 12.0108 2.43735 13.9021C2.81355 15.7934 3.74215 17.5307 5.10571 18.8943C6.46928 20.2579 8.20656 21.1865 10.0979 21.5627C11.9892 21.9389 13.9496 21.7458 15.7312 21.0078C17.5127 20.2699 19.0355 19.0202 20.1068 17.4168C21.1782 15.8134 21.75 13.9284 21.75 12C21.7473 9.41498 20.7192 6.93661 18.8913 5.10872C17.0634 3.28084 14.585 2.25273 12 2.25ZM12 20.25C10.3683 20.25 8.77326 19.7661 7.41655 18.8596C6.05984 17.9531 5.00242 16.6646 4.378 15.1571C3.75358 13.6496 3.5902 11.9908 3.90853 10.3905C4.22685 8.79016 5.01259 7.32015 6.16637 6.16637C7.32016 5.01259 8.79017 4.22685 10.3905 3.90852C11.9909 3.59019 13.6497 3.75357 15.1571 4.37799C16.6646 5.00242 17.9531 6.05984 18.8596 7.41655C19.7661 8.77325 20.25 10.3683 20.25 12C20.2475 14.1873 19.3775 16.2843 17.8309 17.8309C16.2843 19.3775 14.1873 20.2475 12 20.25ZM13.5 16.5C13.5 16.6989 13.421 16.8897 13.2803 17.0303C13.1397 17.171 12.9489 17.25 12.75 17.25C12.3522 17.25 11.9706 17.092 11.6893 16.8107C11.408 16.5294 11.25 16.1478 11.25 15.75V12C11.0511 12 10.8603 11.921 10.7197 11.7803C10.579 11.6397 10.5 11.4489 10.5 11.25C10.5 11.0511 10.579 10.8603 10.7197 10.7197C10.8603 10.579 11.0511 10.5 11.25 10.5C11.6478 10.5 12.0294 10.658 12.3107 10.9393C12.592 11.2206 12.75 11.6022 12.75 12V15.75C12.9489 15.75 13.1397 15.829 13.2803 15.9697C13.421 16.1103 13.5 16.3011 13.5 16.5ZM10.5 7.875C10.5 7.6525 10.566 7.43499 10.6896 7.24998C10.8132 7.06498 10.9889 6.92078 11.1945 6.83564C11.4001 6.75049 11.6263 6.72821 11.8445 6.77162C12.0627 6.81502 12.2632 6.92217 12.4205 7.0795C12.5778 7.23684 12.685 7.43729 12.7284 7.65552C12.7718 7.87375 12.7495 8.09995 12.6644 8.30552C12.5792 8.51109 12.435 8.68679 12.25 8.8104C12.065 8.93402 11.8475 9 11.625 9C11.3266 9 11.0405 8.88147 10.8295 8.6705C10.6185 8.45952 10.5 8.17337 10.5 7.875Z" fill="white" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h5 class="mb-0 ">Klik Untuk Melanjutkan</h5>
                            <p class="mb-0 text-sm">Pastikan makanan anda sudah benar semuanya</p>
                        </div>
                    </div>

                    <!-- Right Side (Price and Arrow) -->

                    <div class="ml-auto d-flex align-items-center">
                        <h5 class="mr-3 mb-0">Selanjutnya</h5>
                        <a href="<?php echo base_url('confirmation_order') ?>" class="btn">
                            <svg width="8" height="13" viewBox="0 0 8 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 0.5L7 6.5L1 12.5" stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

        </section>




    </main>

    <script>
        $(document).ready(function() {
            $('.custom_menu').on('click', function() {
                var packageId = $(this).attr('id');
                var $modal = $('#modal_' + packageId); // modal ID
                var $form = $modal.find('#order-form-' + packageId); // form ID inside modal

                $form.html(''); // Clear form before populating

                $.ajax({
                    url: '<?php echo base_url('menu_master/get-detail-package/') ?>' + packageId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        if (data.success) {
                            let htmlForm = '';

                            if (data.data.package) {
                                htmlForm += `<div class="form-group">`;
                                htmlForm += `<label><strong>Side Dish</strong></label>`;
                                htmlForm += `<input type="hidden" name="package_id" value="${data.data.package.package_id}">`;

                                htmlForm += `
                                    <input type="hidden" name="main_course_id" value="${data.data.package.menu_id}">
                                    <div class="form-control d-flex justify-content-between align-items-center" style="background-color:#f1f1f1;">
                                        <span>${data.data.package.package_name}</span>
                                    </div>
                                `;
                                htmlForm += `</div>`;
                            }

                            // Tampilkan grup lainnya
                            data.data.items.forEach(group => {
                                htmlForm += `<div class="form-group">`;
                                htmlForm += `<label><strong>${group.menu_group_name}</strong></label>`;
                                htmlForm += `<input type="hidden" name="package_id" value="${group.package_id}">`;

                                let count = group.items.length;
                               for (let i = 1; i <= count; i++) {
                                    let groupName = group.menu_group_name;
                                    let groupNameLower = groupName.toLowerCase().replace(/\s+/g, '_');
                                    let displayNumber = count > 1 ? i : '';

                                    let selectClass = "form-control bg-light text-dark mb-2"; // default

                                    if (groupName === 'Side Dishes') {
                                        selectClass += " custom-select-dish";
                                    } else if (groupName === 'Dessert') {
                                        selectClass += " custom-select-dessert";
                                    } else if (groupName === 'Base') {
                                        selectClass += " custom-select-base";
                                    } else if (groupName === 'Soup') {
                                        selectClass += " custom-select-soup";
                                    } else if (groupName === 'Sayuran') {
                                        selectClass += " custom-select-sayuran";
                                    }

                                    htmlForm += `<select class="${selectClass}" name="${groupNameLower}_${i}">`;
                                    htmlForm += `<option value="">Pilih ${groupName} ${displayNumber}</option>`;
                                    group.items.forEach(item => {
                                        htmlForm += `<option value="${item.menu_id}">${item.menu_name}</option>`;
                                    });
                                    htmlForm += `</select>`;
                                }

                                htmlForm += `</div>`;
                            });

                            // Tambahkan quantity dan tombol submit
                             htmlForm += `
                               
                                <div class="form-group">
                                    <button type="button" class="btn btn-primary btn-block rounded submit-btn">Simpan</button>
                                </div>
                         `;

                            $form.html(htmlForm); // Put content into the right form
                        }
                    }
                });
            });
        });
    </script>

    <script>
        $(document).on('click', '.btn-increase', function() {
          
            // cegah qty jadi 0

            let packageId = $(this).data('packageid');
            let qtySpan = $(`.orderQty[data-packageid="${packageId}"]`);
            let currentQty = parseInt(qtySpan.text());
            let newQty = currentQty + 1;

            
            qtySpan.text(newQty);
            updateCart(packageId, newQty);
        });

        $(document).on('click', '.btn-decrease', function() {
            let packageId = $(this).data('packageid');
            let qtySpan = $(`.orderQty[data-packageid="${packageId}"]`);
            let currentQty = parseInt(qtySpan.text());

            if (currentQty > 1) {
                let newQty = currentQty - 1;
                qtySpan.text(newQty);
                updateCart(packageId, newQty);
            } 

            if( newQty >= 1) {
                // button disable
                $(this).prop('disabled', true);
            }
            // else {
            //     qtySpan.text(0);
            //     updateCart(packageId, 0);
            // }
        });



        $(document).on('click', '.btn-remove-package', function() {
            const packageId = $(this).data('packageid');


            if (!confirm('Yakin ingin menghapus item ini dari keranjang?')) return;

            // sub-detail-package-id
            const subDetailPackageId = $(`#sub-detail-${packageId}`);
            $.ajax({
                url: '<?= base_url('cart/remove_cart_item') ?>', // sesuaikan dengan routing kamu
                type: 'POST',
                data: {
                    package_id: packageId
                },
                dataType: 'json',
                success: function(data) {
                    if (data.status === 'success') {
                        // Hapus satu card penuh dari DOM
                        $('.cart-card[data-packageid="' + packageId + '"]').remove();
                        subDetailPackageId.remove();
                        // Update total harga dan qty
                        const formatted = 'Rp. ' + data.total.toLocaleString('id-ID');
                        ['#total-pembelian', '#sub-total-pembelian', '#sub-total-pembelian-2', '#total-pembayaran', '#totalSub'].forEach(id => {
                            $(id).text(formatted);
                        });

                        $('#subQty').text(data.count);
                    } else {
                        alert(data.message || 'Gagal menghapus item.');
                    }
                },
                error: function() {
                    alert('Terjadi kesalahan saat menghapus item.');
                }
            });
        });



        function updateCart(packageId, qty) {
            $.ajax({
                url: '<?= base_url('cart/update_cart_qty') ?>',
                type: 'POST',
                data: {
                    package_id: packageId,
                    qty: qty
                },
                dataType: 'json',
                success: function(data) {
                    if (data.status === 'success') {
                        const formatted = 'Rp. ' + data.total.toLocaleString('id-ID');

                        // Update total-total
                        ['#total-pembelian', '#sub-total-pembelian', '#sub-total-pembelian-2', '#total-pembayaran', '#totalSub'].forEach(id => {
                            $(id).text(formatted);
                        });

                        $('#subQty').text(data.count);
                        // subqty update
                        $(`#sub-qty-${packageId}`).text(`(${qty} pax)`);
                        

                        // Update subtotal item
                        if (qty > 0) {
                            const subFormatted = 'Rp. ' + data.item_subtotal.toLocaleString('id-ID');
                            $('#subtotal-' + data.package_id).text(subFormatted);
                        } 
                        // else {
                        //     // Kalau qty = 0 (opsional), hapus item dari DOM
                        //     $('#subtotal-' + data.package_id).closest('.row').remove();
                        // }

                    } else {
                        alert('Gagal update jumlah: ' + data.message);
                    }
                },
                error: function() {
                    alert('Terjadi kesalahan server.');
                }
            });
        }
    </script>

</body>

</html>