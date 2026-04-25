<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Premium - {{ $pendaftaran->order_id }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f0f4f4;
            padding: 50px 20px;
            color: #1e2e30;
        }
        .invoice-box {
            max-width: 900px;
            margin: auto;
            background: #fff;
            box-shadow: 0 20px 50px rgba(30,46,48,0.1);
            border-radius: 20px;
            overflow: hidden;
            position: relative;
        }
        
        /* Premium Accent Line */
        .accent-bar {
            height: 10px;
            background: linear-gradient(90deg, #6b8a91, #2e4547);
            width: 100%;
        }

        .header {
            padding: 40px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            background: linear-gradient(to bottom, #fdfdfd, #ffffff);
        }
        .clinic-info h1 {
            font-size: 2rem;
            font-weight: 800;
            color: #2e4547;
            letter-spacing: -0.5px;
            margin-bottom: 5px;
        }
        .clinic-info p {
            font-size: 0.85rem;
            color: #6b8a91;
            max-width: 300px;
            line-height: 1.5;
        }
        
        .invoice-status {
            text-align: right;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            background: #e8f5e9;
            color: #2e7d32;
            border-radius: 50px;
            font-weight: 800;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }
        .order-meta {
            font-size: 0.85rem;
            color: #6b8a91;
        }
        .order-meta strong {
            color: #2e4547;
            display: block;
            font-size: 1.1rem;
            margin-top: 5px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            padding: 0 40px 40px;
            gap: 40px;
        }

        .section-title {
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            color: #6b8a91;
            letter-spacing: 1.5px;
            margin-bottom: 15px;
            border-bottom: 2px solid #f0f4f4;
            padding-bottom: 8px;
        }

        .info-card {
            background: #fdfdfd;
            border: 1px solid #f0f4f4;
            border-radius: 15px;
            padding: 20px;
        }
        .info-row {
            display: flex;
            margin-bottom: 12px;
        }
        .info-label {
            width: 140px;
            font-size: 0.85rem;
            color: #6b8a91;
            font-weight: 600;
        }
        .info-value {
            flex: 1;
            font-size: 0.85rem;
            color: #1e2e30;
            font-weight: 700;
        }

        .queue-card {
            background: #2e4547;
            color: #fff;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: 0 10px 20px rgba(46,69,71,0.2);
        }
        .queue-card p {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            opacity: 0.8;
            margin-bottom: 10px;
        }
        .queue-number {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1;
        }

        .table-section {
            padding: 0 40px 40px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            text-align: left;
            font-size: 0.75rem;
            text-transform: uppercase;
            color: #6b8a91;
            padding: 15px 0;
            border-bottom: 2px solid #f0f4f4;
        }
        td {
            padding: 20px 0;
            font-size: 0.9rem;
            border-bottom: 1px solid #f8fafa;
        }
        .item-name {
            font-weight: 700;
            color: #2e4547;
        }
        .item-desc {
            font-size: 0.75rem;
            color: #6b8a91;
            margin-top: 4px;
        }
        
        .total-box {
            background: #f8fafa;
            border-radius: 15px;
            padding: 30px;
            margin-top: 20px;
            display: flex;
            justify-content: flex-end;
        }
        .total-content {
            width: 300px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .total-row.grand-total {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #e0e8e8;
            font-size: 1.2rem;
            color: #2e4547;
            font-weight: 800;
        }

        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 8rem;
            font-weight: 900;
            color: rgba(46, 125, 50, 0.03);
            pointer-events: none;
            z-index: 0;
            text-transform: uppercase;
        }

        .footer {
            padding: 40px;
            background: #fdfdfd;
            border-top: 1px solid #f0f4f4;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .qr-code {
            width: 80px;
            height: 80px;
            background: #fff;
            border: 1px solid #e0e8e8;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.5rem;
            text-align: center;
            color: #6b8a91;
        }
        .signature {
            text-align: right;
        }
        .signature p {
            font-size: 0.85rem;
            color: #6b8a91;
            margin-bottom: 50px;
        }
        .signature strong {
            font-size: 0.9rem;
            color: #2e4547;
        }

        .no-print {
            text-align: center;
            margin-top: 40px;
        }
        .btn-action {
            padding: 14px 35px;
            border-radius: 12px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: 0.3s;
            display: inline-block;
            margin: 0 10px;
        }
        .btn-print { background: #2e4547; color: #fff; }
        .btn-back { background: #fff; color: #6b8a91; border: 2px solid #e0e8e8; }
        
        @media print {
            body { background: #fff; padding: 0; }
            .invoice-box { box-shadow: none; border: none; border-radius: 0; }
            .no-print { display: none; }
            .accent-bar { -webkit-print-color-adjust: exact; }
            .queue-card { -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>

    <div class="invoice-box">
        <div class="accent-bar"></div>
        <div class="watermark">PAID</div>
        
        <div class="header">
            <div class="clinic-info">
                <h1>MUTIARA MEDIKA</h1>
                <p>Klinik Pratama Mutiara Medika. Melayani Homevisit & Konsultasi Dokter Umum/Spesialis.</p>
                <div style="margin-top: 15px; font-size: 0.75rem; color: #6b8a91;">
                    📍 Purwokerto Utara, Banyumas<br>
                    📞 (0281) 641973 | 💬 085225522131
                </div>
            </div>
            <div class="invoice-status">
                <div class="status-badge">Transaction Successful</div>
                <div class="order-meta">
                    Invoice Number
                    <strong>{{ $pendaftaran->order_id }}</strong>
                </div>
            </div>
        </div>

        <div class="content-grid">
            <div>
                <div class="section-title">Patient & Consultation Details</div>
                <div class="info-card">
                    <div class="info-row">
                        <div class="info-label">Patient Name</div>
                        <div class="info-value">{{ $pendaftaran->nama }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Doctor</div>
                        <div class="info-value">{{ $pendaftaran->dokter }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Location</div>
                        <div class="info-value">{{ $pendaftaran->alamat }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Schedule</div>
                        <div class="info-value">{{ \Carbon\Carbon::parse($pendaftaran->tanggal_konsultasi)->format('d M Y') }} at {{ $pendaftaran->waktu_konsultasi }}</div>
                    </div>
                </div>
            </div>
            
            <div class="queue-card">
                <p>Queue Number</p>
                <div class="queue-number">
                    #{{ substr(str_replace('-', '', $pendaftaran->order_id), -4) }}
                </div>
            </div>
        </div>

        <div class="table-section">
            <div class="section-title">Payment Summary</div>
            <table>
                <thead>
                    <tr>
                        <th style="width: 70%;">Description</th>
                        <th style="text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="item-name">Layanan Home Visit</div>
                            <div class="item-desc">Kunjungan dokter ke lokasi ({{ $pendaftaran->pembayaran }})</div>
                        </td>
                        <td style="text-align: right; font-weight: 700;">Rp {{ number_format($pendaftaran->total_harga, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="total-box">
                <div class="total-content">
                    <div class="total-row">
                        <div style="color: #6b8a91;">Subtotal</div>
                        <div style="font-weight: 700;">Rp {{ number_format($pendaftaran->total_harga, 0, ',', '.') }}</div>
                    </div>
                    <div class="total-row">
                        <div style="color: #6b8a91;">Payment Method</div>
                        <div style="font-weight: 700;">{{ ucwords(str_replace('_', ' ', $pendaftaran->payment_type ?? 'Transfer')) }}</div>
                    </div>
                    <div class="total-row grand-total">
                        <div>Total Paid</div>
                        <div>Rp {{ number_format($pendaftaran->total_harga, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer">
            <div class="qr-code">
                [QR VERIFIED]<br>
                {{ $pendaftaran->order_id }}
            </div>
            <div class="signature">
                <p>Purwokerto, {{ now()->format('d M Y') }}</p>
                <strong>Admin Mutiara Medika</strong>
            </div>
        </div>
    </div>

    <div class="no-print">
        <button onclick="window.print()" class="btn-action btn-print">Print Receipt</button>
        <a href="{{ url('/') }}" class="btn-action btn-back">Back to Home</a>
    </div>

</body>
</html>
