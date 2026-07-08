<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>80G Tax Exemption Certificate</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; padding: 30px; font-size: 14px; line-height: 1.5; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #ea580c; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { color: #ea580c; margin: 0; font-size: 28px; }
        .header h2 { margin: 5px 0 0; font-size: 18px; color: #555; }
        .header p { margin: 5px 0 0; font-size: 12px; color: #777; }
        .receipt-info { display: table; width: 100%; margin-bottom: 30px; }
        .receipt-info > div { display: table-cell; width: 50%; }
        .receipt-info .right { text-align: right; }
        .content { margin-bottom: 40px; text-align: justify; }
        .amount { font-size: 18px; font-weight: bold; margin: 20px 0; text-align: center; padding: 15px; border: 1px dashed #ccc; background: #f9f9f9; }
        .footer { margin-top: 50px; display: table; width: 100%; }
        .footer > div { display: table-cell; width: 50%; }
        .footer .signature { text-align: right; }
        .signature-line { display: inline-block; width: 200px; border-bottom: 1px solid #333; margin-bottom: 5px; }
        .tax-note { margin-top: 40px; font-size: 10px; color: #777; text-align: center; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Helper Seva Trust</h1>
        <h2>80G Tax Exemption Receipt</h2>
        <p>Reg No: TRUST/12345/2026 | PAN: AABCD1234E | 80G URN: AAATC1234G21</p>
        <p>123 Seva Marg, New Delhi, India - 110001</p>
    </div>

    <div class="receipt-info">
        <div>
            <strong>Receipt No:</strong> {{ $receipt_no }}<br>
            <strong>Date:</strong> {{ $date }}
        </div>
        <div class="right">
            <strong>PAN of Donor:</strong> {{ $donor->pan_number ?? 'NOT PROVIDED' }}
        </div>
    </div>

    <div class="content">
        <p>Received with thanks from <strong>{{ $donor->name ?? $donor->first_name . ' ' . $donor->last_name }}</strong>,</p>
        
        <p>Residing at: {{ $donor->address ?? 'Address not provided' }}, {{ $donor->city ?? '' }}, {{ $donor->state ?? '' }} - {{ $donor->pincode ?? '' }}</p>
        
        <p>A sum of <strong>Rs. {{ number_format($donation->amount, 2) }}</strong> ({{ $amount_words }}) by {{ ucfirst($donation->payment_method) }} on {{ $date }} towards the corpus/general fund of Helper Seva Trust.</p>
        
        <div class="amount">
            ₹ {{ number_format($donation->amount, 2) }}
        </div>
        
        <p>Your contribution will help us continue our mission in the fields of Seva, Sahbaagita, and Sahyog. We deeply appreciate your generous support.</p>
    </div>

    <div class="footer">
        <div>
            <p><strong>For Helper Seva Trust</strong></p>
            <br><br>
            <span class="signature-line"></span><br>
            Authorized Signatory
        </div>
    </div>

    <div class="tax-note">
        Donations to Helper Seva Trust are exempt from Income Tax under Section 80G of the Income Tax Act, 1961.<br>
        This receipt is valid subject to realization of cheque/draft/online payment.
    </div>
</body>
</html>
