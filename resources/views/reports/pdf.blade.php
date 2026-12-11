<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>LAPORAN-TRANSAKSI-SERVERONE</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1E293B;
            margin: 0;
            padding: 20px;
            font-size: 11px;
            line-height: 1.4;
        }
        .header {
            border-bottom: 2px solid #D90429;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        .title {
            font-size: 20px;
            font-weight: bold;
            color: #8D001B;
            margin: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        th {
            background-color: #FFF0F2;
            color: #8D001B;
            font-weight: bold;
            text-align: left;
            padding: 6px 8px;
            border: 1px solid #CBD5E1;
            font-size: 10px;
            text-transform: uppercase;
        }
        td {
            padding: 6px 8px;
            border: 1px solid #CBD5E1;
            font-size: 10px;
        }
        .summary-box {
            background-color: #F8FAFC;
            border: 1px solid #CBD5E1;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        .total-row {
            background-color: #DBEAFE;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <table style="border: none; margin-bottom: 10px;">
        <tr style="border: none;">
            <td style="border: none; width: 60%; padding: 0;">
                <h2 class="title">SERVER ONE TELEKOMUNIKASI</h2>
                <div style="font-size: 11px; color: #64748B;">LAPORAN TRANSAKSI & PENJUALAN RESMI</div>
            </td>
            <td style="border: none; width: 40%; text-align: right; padding: 0;">
                <div>Periode: <strong>{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</strong></div>
                <div style="color: #64748B;">Status Filter: {{ strtoupper($status) }} | Dicetak: {{ now()->format('d/m/Y H:i') }} WIB</div>
            </td>
        </tr>
    </table>

    <hr style="border: none; border-top: 2px solid #D90429; margin-bottom: 15px;">

    <!-- Summary Box -->
    <div class="summary-box">
        <table style="border: none; margin-bottom: 0;">
            <tr style="border: none;">
                <td style="border: none; width: 33%;">Total Transaksi: <strong>{{ $transactions->count() }} Transaksi</strong></td>
                <td style="border: none; width: 33%;">Transaksi Berhasil: <strong>{{ $transactions->where('transaction_status', 'success')->count() }}</strong></td>
                <td style="border: none; width: 34%; text-align: right;">Total Pendapatan (Paid): <strong style="color: #D90429; font-size: 13px;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong></td>
            </tr>
        </table>
    </div>

    <!-- Records Table -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Waktu</th>
                <th>Nama Pelanggan</th>
                <th>No. Tujuan</th>
                <th>Produk</th>
                <th style="text-align: right;">Harga</th>
                <th style="text-align: right;">Diskon</th>
                <th style="text-align: right;">Total Bayar</th>
                <th>Status Bayar</th>
                <th>Aktivasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $index => $trx)
                @php $detail = $trx->details->first(); @endphp
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td><strong>{{ $trx->transaction_code }}</strong></td>
                    <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $trx->user?->name ?? 'Guest' }}</td>
                    <td>{{ $detail?->phone_number ?? '-' }}</td>
                    <td>{{ $detail?->product_name ?? '-' }}</td>
                    <td style="text-align: right;">Rp {{ number_format($detail?->price ?? 0, 0, ',', '.') }}</td>
                    <td style="text-align: right;">Rp {{ number_format($trx->discount_amount, 0, ',', '.') }}</td>
                    <td style="text-align: right; font-weight: bold;">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                    <td>{{ strtoupper($trx->payment_status) }}</td>
                    <td>{{ strtoupper($trx->transaction_status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" style="text-align: center; padding: 20px;">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="8" style="text-align: right; font-weight: bold;">TOTAL PENDAPATAN DITERIMA</td>
                <td style="text-align: right; font-weight: bold; color: #1E3A8A;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>

    <table style="border: none; margin-top: 30px;">
        <tr style="border: none;">
            <td style="border: none; width: 70%;"></td>
            <td style="border: none; width: 30%; text-align: center;">
                <div>Jakarta, {{ now()->format('d F Y') }}</div>
                <div style="margin-top: 5px; font-weight: bold;">Administrator SERVER ONE</div>
                <div style="height: 50px;"></div>
                <div style="border-bottom: 1px solid #1E293B; width: 160px; margin: 0 auto;"></div>
                <div style="font-size: 10px; color: #64748B; margin-top: 3px;">Tanda Tangan & Cap Digital</div>
            </td>
        </tr>
    </table>

</body>
</html>
