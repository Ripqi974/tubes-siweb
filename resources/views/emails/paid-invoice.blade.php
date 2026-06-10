<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice Paid - CafeMeet</title>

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
            margin-bottom: 15px;
        }

        .box {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 12px;
            padding: 18px 20px;
            margin-top: 20px;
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
            padding: 6px 14px;
            border-radius: 999px;
            background: #16a34a;
            color: white;
            font-size: 12px;
            font-weight: bold;
        }

        .footer {
            margin-top: 25px;
            font-size: 13px;
            color: #666;
            line-height: 1.6;
        }

        .success-note {
            margin-top: 20px;
            padding: 15px;
            background: #f0fdf4;
            border-left: 4px solid #16a34a;
            border-radius: 8px;
            font-size: 13px;
        }

        .brand {
            font-weight: bold;
            font-size: 20px;
        }

    </style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <h1>CafeMeet Invoice</h1>
        <p style="margin:5px 0 0;">Payment Successful</p>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <p class="greeting">
            Halo <strong>{{ $order->customer_name }}</strong>,
        </p>

        <p>
            Pembayaran Anda telah berhasil dikonfirmasi oleh sistem CafeMeet.
            Terima kasih telah berkunjung ☕
        </p>

        <div class="box">

            <div class="row">
                <span class="label">Invoice Number</span>
                <span class="value">{{ $order->invoice_number }}</span>
            </div>

            <div class="row">
                <span class="label">Email</span>
                <span class="value">{{ $order->customer_email }}</span>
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
                <span class="status">LUNAS</span>
            </div>

        </div>

        <div class="success-note">
            Pembayaran telah selesai dan transaksi Anda telah berhasil diproses.
            Silakan menikmati pesanan Anda di CafeMeet.
        </div>

        <div class="footer">
            Kami berharap Anda menikmati pengalaman terbaik di CafeMeet.
            <br><br>
            Sampai jumpa kembali ☕
        </div>

    </div>

</div>

</body>
</html>