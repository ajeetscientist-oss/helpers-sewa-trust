<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <title>दान रसीद — {{ $donation->receipt_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; color: #1e293b; font-size: 13px; line-height: 1.6; }
        .container { max-width: 700px; margin: 0 auto; padding: 40px; }

        /* Header */
        .header { text-align: center; border-bottom: 3px solid #f59e0b; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { font-size: 22px; color: #c2410c; font-weight: 800; letter-spacing: 1px; }
        .header .subtitle { font-size: 11px; color: #64748b; margin-top: 4px; }
        .header .reg-info { font-size: 10px; color: #94a3b8; margin-top: 8px; }

        /* Receipt Badge */
        .receipt-badge { text-align: center; margin-bottom: 30px; }
        .receipt-badge .badge { display: inline-block; background: linear-gradient(135deg, #fef3c7, #fde68a); border: 1px solid #f59e0b; border-radius: 8px; padding: 8px 24px; font-weight: 700; font-size: 14px; color: #92400e; }

        /* Info Table */
        .info-section { margin-bottom: 24px; }
        .info-section h3 { font-size: 13px; color: #f59e0b; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; border-bottom: 1px solid #fde68a; padding-bottom: 4px; }
        .info-table { width: 100%; }
        .info-table td { padding: 6px 0; vertical-align: top; }
        .info-table .label { font-weight: 600; color: #475569; width: 40%; }
        .info-table .value { color: #1e293b; }

        /* Amount Highlight */
        .amount-box { background: linear-gradient(135deg, #fff7ed, #ffedd5); border: 2px solid #fb923c; border-radius: 12px; padding: 20px; text-align: center; margin: 30px 0; }
        .amount-box .amount { font-size: 28px; font-weight: 800; color: #c2410c; }
        .amount-box .amount-words { font-size: 11px; color: #78716c; margin-top: 4px; font-style: italic; }

        /* Footer */
        .footer { margin-top: 40px; border-top: 2px solid #e2e8f0; padding-top: 20px; }
        .sig-section { display: flex; justify-content: space-between; margin-top: 40px; }
        .sig-block { text-align: center; width: 45%; }
        .sig-line { border-top: 1px solid #94a3b8; margin-top: 50px; padding-top: 6px; font-size: 11px; color: #64748b; }
        .thank-you { text-align: center; margin-top: 30px; padding: 16px; background: #f0fdf4; border-radius: 8px; color: #15803d; font-weight: 600; }
        .disclaimer { text-align: center; font-size: 9px; color: #94a3b8; margin-top: 16px; }
    </style>
</head>
<body>
<div class="container">
    <!-- Header -->
    <div class="header">
        <h1>🙏 हेल्पर सेवा ट्रस्ट</h1>
        <div class="subtitle">HELPER SEVA TRUST</div>
        <div class="reg-info">
            Reg. No: HST/2024/XXXX | PAN: XXXXX0000X<br>
            Address: Mumbai, Maharashtra, India
        </div>
    </div>

    <!-- Receipt Badge -->
    <div class="receipt-badge">
        <div class="badge">📄 दान रसीद (DONATION RECEIPT) — #{{ $donation->receipt_number }}</div>
    </div>

    <!-- Donor Information -->
    <div class="info-section">
        <h3>दानदाता विवरण (Donor Details)</h3>
        <table class="info-table">
            <tr>
                <td class="label">नाम (Name)</td>
                <td class="value">{{ $donation->donor_name ?? 'गुमनाम (Anonymous)' }}</td>
            </tr>
            <tr>
                <td class="label">ईमेल (Email)</td>
                <td class="value">{{ $donation->donor_email ?? '—' }}</td>
            </tr>
            <tr>
                <td class="label">फ़ोन (Phone)</td>
                <td class="value">{{ $donation->donor_phone ?? '—' }}</td>
            </tr>
            @if($donation->donor_pan)
            <tr>
                <td class="label">PAN</td>
                <td class="value">{{ $donation->donor_pan }}</td>
            </tr>
            @endif
        </table>
    </div>

    <!-- Donation Information -->
    <div class="info-section">
        <h3>दान विवरण (Donation Details)</h3>
        <table class="info-table">
            <tr>
                <td class="label">रसीद संख्या (Receipt No.)</td>
                <td class="value">{{ $donation->receipt_number }}</td>
            </tr>
            <tr>
                <td class="label">दान तिथि (Date)</td>
                <td class="value">{{ $donation->donated_at ? $donation->donated_at->format('d M, Y') : $donation->created_at->format('d M, Y') }}</td>
            </tr>
            <tr>
                <td class="label">भुगतान विधि (Payment Method)</td>
                <td class="value">{{ $donation->payment_method instanceof \BackedEnum ? $donation->payment_method->value : $donation->payment_method }}</td>
            </tr>
            <tr>
                <td class="label">लेन-देन ID (Transaction ID)</td>
                <td class="value">{{ $donation->transaction_id ?? '—' }}</td>
            </tr>
        </table>
    </div>

    <!-- Amount Box -->
    <div class="amount-box">
        <div class="amount">₹ {{ number_format($donation->amount, 2) }}</div>
        <div class="amount-words">(Rupees {{ $amountInWords }} Only)</div>
    </div>

    <!-- Footer & Signature -->
    <div class="footer">
        <table style="width: 100%;">
            <tr>
                <td style="text-align: left; width: 50%; vertical-align: bottom;">
                    <div class="sig-line">दानदाता हस्ताक्षर (Donor)</div>
                </td>
                <td style="text-align: right; width: 50%; vertical-align: bottom;">
                    <div class="sig-line">अधिकृत हस्ताक्षर (Authorized Signatory)</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="thank-you">
        🙏 आपके उदार दान के लिए हार्दिक धन्यवाद!<br>
        <span style="font-size: 11px; font-weight: 400;">Thank you for your generous contribution to Helper Seva Trust.</span>
    </div>

    <div class="disclaimer">
        This is a computer-generated receipt and does not require a physical signature.<br>
        Generated on {{ now()->format('d M, Y h:i A') }}
    </div>
</div>
</body>
</html>
