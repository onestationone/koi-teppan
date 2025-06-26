<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Invoice KOI Teppanyaki</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 20px;
            border: 1px solid #000;
            font-size: 12px;
        }

        .header {
            text-align: center;
        }

        .header img {
            width: 80px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        th,
        td {
            padding: 5px;
            text-align: center;
        }

        .info-table td {
            border: none;
            text-align: left;
        }

        .no-border {
            border: none !important;
        }

        .note {
            font-size: 10px;
            margin-top: 10px;
        }

        .footer-table td {
            font-size: 10px;
            vertical-align: top;
            border: none;
        }

        .right-align {
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="invoice-box">
        <div class="header">
            <img class="img-circle img-fluid w-25 d-block mx-auto" src="<?= base_url('assets/dist/img/home_service_logo.webp') ?>" />
            <h3>KOI TEPPANYAKI HOME SERVICE</h3>
            <p>Telp. 0812-8881-6061</p>
        </div>

        <table class="info-table">
            <tr>
                <td><strong>Invoice Number:</strong> <?php echo $order['order_no'] ?></td>
                <td><strong>Chef:</strong></td>
            </tr>
            <tr>
                <td><strong>To:</strong> <?php echo $order['full_name'] ?></td>
                <td><strong>Date & Time:</strong> <?php echo formatIndoDate($order['order_date']) ?></td>
            </tr>
            <tr>
                <td><strong>Telp:</strong> <?php echo $order['no_telp'] ?></td>
                <td><strong><?= date('H:i', strtotime($order['order_time'])); ?></strong></td>

            </tr>
            <tr>
                <td colspan="2"><strong>Address:</strong> <?php echo $order['address'] ?></td>
            </tr>
        </table>

        <br>

        <table>
            <tr>
                <th>No</th>
                <th>Menu</th>
                <th>QTY</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
            <?php
            $no = 1;

            function formatIndoDate($dateString)
            {
                if ($dateString === '0000-00-00' || empty($dateString)) return '-';

                $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                $months = [
                    1 => 'Januari',
                    'Februari',
                    'Maret',
                    'April',
                    'Mei',
                    'Juni',
                    'Juli',
                    'Agustus',
                    'September',
                    'Oktober',
                    'November',
                    'Desember'
                ];

                $timestamp = strtotime($dateString);
                $dayName = $days[date('w', $timestamp)];
                $day = date('j', $timestamp);
                $month = $months[(int)date('n', $timestamp)];
                $year = date('Y', $timestamp);

                return "$dayName, $day $month $year";
            }

            foreach ($orderDetails as $detail):
                $qty = (int)$detail['qty'];

                if ($detail['item_type'] === 'main') {
                    $price = (float)$detail['package_price'];
                    $total = $qty * $price;
                    $priceDisplay = 'Rp' . number_format($price, 0, ',', '.');
                    $totalDisplay = 'Rp' . number_format($total, 0, ',', '.');
                } else {
                    $priceDisplay = '';
                    $totalDisplay = '';
                }
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $detail['menu_name']; ?></td>
                    <td><?= $qty; ?></td>
                    <td><?= $priceDisplay; ?></td>
                    <td><?= $totalDisplay; ?></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="4" style="text-align:right;"><strong>Total:</strong></td>
                <td><strong>Rp<?= number_format($order['order_total'], 0, ',', '.'); ?></strong></td>
            </tr>
        </table>



        <br>

        <table class="no-border">
            <tr>
                <td class="right-align" colspan="4"><strong>Total:</strong></td>
                <td>Rp<?= number_format($order['order_total'], 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td class="right-align" colspan="4"><strong>DP:</strong></td>
                <td>Rp<?= number_format($order['total_payment'], 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td class="right-align" colspan="4"><strong>Pelunasan:</strong></td>
                <td>Rp<?= number_format($order['order_total'] - $order['total_payment'], 0, ',', '.'); ?></td>
            </tr>
        </table>


        <div class="note">
            * Mohon di pastikan untuk Serah terima alat makan dengan team yang bertugas<br>
            * Jika terdapat kehilangan alat makan maka akan ditanggung oleh Customer<br>
            * Harga = Piring 20.000, Mangkok 10.000, Gelas 10.000
        </div>

        <br>

        <table class="footer-table">
            <tr>
                <td><strong>Terms of Payment:</strong><br>Minimal DP 50% dari Harga Total<br>Pelunasan dibayarkan H-1 Sebelum Acara</td>
                <td><strong>Transfer Account:</strong><br>Bank BCA (IDR)<br>A/c: 0699212000<br>A/N: Aristo Darian Wong</td>
                <td class="header">
                    <strong>Best Regards:</strong><br>
                    <img src="logo-placeholder.webp" width="60"><br>
                    KOI TEPPANYAKI
                </td>
            </tr>
        </table>
    </div>
</body>

</html>