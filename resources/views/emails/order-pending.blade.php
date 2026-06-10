<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice CafeMeet</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f6f7fb;
            padding: 40px;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .header {
            background: #16a34a;
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 26px;
        }

        .content {
            padding: 30px;
        }

        .greeting {
            font-size: 16px;
            margin-bottom: 20px;
        }

        .box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 12px;
            padding: 15px 20px;
            margin-bottom: 20px;
        }

        .row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            font-size: 14px;
        }

        .label {
            color: #666;
        }

        .value {
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            background: #fef3c7;
            color: #92400e;
            font-size: 12px;
            font-weight: bold;
        }

        .footer {
            margin-top: 25px;
            font-size: 13px;
            color: #666;
            line-height: 1.6;
        }

        .note {
            margin-top: 20px;
            padding: 15px;
            background: #fff7ed;
            border-left: 4px solid #fb923c;
            border-radius: 8px;
            font-size: 13px;
        }

    </style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <h1>CafeMeet Invoice</h1>
        <p style="margin:5px 0 0;">Thank you for your order</p>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <p class="greeting">
            Halo <strong>{{ $order->customer_name }}</strong>,
        </p>

        <p>
            Terima kasih telah melakukan pemesanan di CafeMeet.
            Berikut detail invoice Anda:
        </p>

        <div class="box">

            <div class="row">
                <span class="label">Invoice Number</span>
                <span class="value">{{ $order->invoice_number }}</span>
            </div>

            <div class="row">
                <span class="label">Nomor Meja</span>
                <span class="value">{{ $order->table_number }}</span>
            </div>

            <div class="row">
                <span class="label">Total Pembayaran</span>
                <span class="value">Rp {{ number_format($order->total_price) }}</span>
            </div>

            <div class="row">
                <span class="label">Status</span>
                <span class="status">BELUM DIBAYAR</span>
            </div>

        </div>

        <div class="note">
            Silakan lakukan pembayaran sesuai total di atas.
            Invoice akan diperbarui menjadi <strong>LUNAS</strong> setelah konfirmasi dari admin.
        </div>

        <div class="footer">
            Jika ada pertanyaan, silakan hubungi staff CafeMeet di lokasi atau melalui customer service kami.
            <br><br>
            Terima kasih telah berkunjung ☕
        </div>

    </div>

</div>

</body>
</html>