<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>INVOICE-{{ $transaction->transaction_code }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1E293B;
            margin: 0;
            padding: 24px;
            font-size: 13px;
            line-height: 1.5;
        }
        .header {
            border-bottom: 2px solid #D90429;
            padding-bottom: 16px;
            margin-bottom: 24px;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #8D001B;
            margin: 0;
        }
        .company-sub {
            font-size: 11px;
            color: #64748B;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .invoice-title {
            text-align: right;
        }
        .invoice-number {
            font-size: 16px;
            font-weight: bold;
            color: #D90429;
        }
        .section-box {
            background-color: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #EFF6FF;
            color: #1E3A8A;
            font-weight: bold;
            text-align: left;
            padding: 8px 10px;
            border: 1px solid #E2E8F0;
            font-size: 11px;
            text-transform: uppercase;
        }
        td {
            padding: 8px 10px;
            border: 1px solid #E2E8F0;
            font-size: 12px;
        }
        .total-row td {
            font-weight: bold;
            background-color: #F1F5F9;
        }
        .grand-total td {
            font-size: 14px;
            font-weight: bold;
            color: #D90429;
            background-color: #FFF0F2;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-success { background-color: #D1FAE5; color: #059669; }
        .badge-pending { background-color: #FEF3C7; color: #D97706; }
        .footer {
            margin-top: 40px;
            border-top: 1px solid #E2E8F0;
            padding-top: 12px;
            text-align: center;
            font-size: 10px;
            color: #94A3B8;
        }
    </style>
</head>
<body>

    <table style="border: none; margin-bottom: 15px;">
        <tr style="border: none;">
            <td style="border: none; width: 60%; vertical-align: top; padding: 0;">
                <h1 class="company-name">SERVER ONE</h1>
                <div class="company-sub">Layanan Telekomunikasi & Pembayaran Digital</div>
                <div style="font-size: 11px; color: #64748B; margin-top: 4px;">
                    Portal Pengisian Pulsa & Paket Internet Terpercaya
                </div>
            </td>
            <td style="border: none; width: 40%; text-align: right; vertical-align: top; padding: 0;">
                <div style="font-size: 18px; font-weight: bold; color: #1E293B;">BUKTI PEMBAYARAN</div>
                <div class="invoice-number">{{ $transaction->transaction_code }}</div>
                <div style="font-size: 11px; color: #64748B; margin-top: 4px;">
                    Tanggal: {{ $transaction->created_at->format('d/m/Y H:i') }} WIB
                </div>
            </td>
        </tr>
    </table>

    <hr style="border: none; border-top: 2px solid #D90429; margin-bottom: 20px;">

    <!-- Information Grid -->
    <table style="border: none; margin-bottom: 20px;">
        <tr style="border: none;">
            <td style="border: none; width: 50%; vertical-align: top; padding-right: 10px; padding-left: 0;">
                <div class="section-box">
                    <strong style="color: #8D001B; font-size: 11px; text-transform: uppercase;">Informasi Pelanggan</strong><br>
                    <strong>{{ $transaction->user->name }}</strong><br>
                    Email: {{ $transaction->user->email }}<br>
                    No. HP Akun: {{ $transaction->user->phone }}
                </div>
            </td>
            <td style="border: none; width: 50%; vertical-align: top; padding-left: 10px; padding-right: 0;">
                <div class="section-box">
                    <strong style="color: #1E3A8A; font-size: 11px; text-transform: uppercase;">Rincian Pembayaran</strong><br>
                    Metode: {{ $transaction->payment?->payment_method ?? 'QRIS' }}<br>
                    Ref Payment: {{ $transaction->payment?->payment_reference ?? '-' }}<br>
                    Status Bayar: 
                    @if($transaction->payment_status === 'paid')
                        <span class="badge badge-success">LUNAS</span>
                    @else
                        <span class="badge badge-pending">{{ strtoupper($transaction->payment_status) }}</span>
                    @endif
                </div>
            </td>
        </tr>
    </table>

    <!-- Items Table -->
    <table>
        <thead>
            <tr>
                <th>Produk Telekomunikasi</th>
                <th>Nomor Tujuan</th>
                <th style="text-align: center;">Jumlah</th>
                <th style="text-align: right;">Harga Satuan</th>
                <th style="text-align: right;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->details as $d)
                <tr>
                    <td>
                        <strong>{{ $d->product_name }}</strong><br>
                        <small style="color: #64748B;">{{ $d->product?->operator?->operator_name ?? '' }} - {{ $d->product?->validity_period ?? '' }}</small>
                    </td>
                    <td><strong>{{ $d->phone_number }}</strong></td>
                    <td style="text-align: center;">{{ $d->quantity }}</td>
                    <td style="text-align: right;">Rp {{ number_format($d->price, 0, ',', '.') }}</td>
                    <td style="text-align: right;">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="4" style="text-align: right;">Subtotal</td>
                <td style="text-align: right;">Rp {{ number_format($transaction->details->sum('subtotal'), 0, ',', '.') }}</td>
            </tr>
            @if($transaction->discount_amount > 0)
                <tr style="color: #059669;">
                    <td colspan="4" style="text-align: right;">Potongan Diskon ({{ $transaction->promo_code }})</td>
                    <td style="text-align: right;">- Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</td>
                </tr>
            @endif
            <tr>
                <td colspan="4" style="text-align: right; color: #64748B;">Biaya Admin QRIS</td>
                <td style="text-align: right; color: #059669; font-weight: bold;">GRATIS</td>
            </tr>
            <tr class="grand-total">
                <td colspan="4" style="text-align: right;">TOTAL PEMBAYARAN</td>
                <td style="text-align: right;">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Provider Activation Details -->
    @if($transaction->provider_reference)
        <div class="section-box" style="margin-top: 15px;">
            <strong style="color: #1E3A8A; font-size: 11px; text-transform: uppercase;">Data Aktivasi Provider Distributor</strong><br>
            Referensi Provider: <strong>{{ $transaction->provider_reference }}</strong><br>
            @if($transaction->provider_response)
                @php $res = json_decode($transaction->provider_response, true); @endphp
                @if(isset($res['serial_number']))
                    Serial Number (SN): <strong style="color: #059669;">{{ $res['serial_number'] }}</strong><br>
                @endif
                Keterangan: {{ $res['message'] ?? $transaction->notes }}
            @endif
        </div>
    @endif

    <div class="footer">
        Invoice ini sah dan diterbitkan secara digital oleh sistem SERVER ONE.<br>
        Simpan bukti pembayaran ini sebagai tanda bukti transaksi yang sah.
    </div>

</body>
</html>
