<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <title>80G प्रमाणपत्र — {{ $donation->receipt_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; color: #1e293b; font-size: 12px; line-height: 1.6; }
        .container { max-width: 700px; margin: 0 auto; padding: 40px; }

        .border-frame { border: 3px double #b45309; padding: 30px; border-radius: 4px; }

        .header { text-align: center; margin-bottom: 24px; }
        .header h1 { font-size: 20px; color: #92400e; font-weight: 800; }
        .header .subtitle { font-size: 10px; color: #78716c; margin-top: 2px; letter-spacing: 2px; text-transform: uppercase; }
        .header .reg { font-size: 10px; color: #94a3b8; margin-top: 8px; }

        .certificate-title { text-align: center; margin: 20px 0; padding: 12px; background: linear-gradient(135deg, #fef3c7, #fde68a); border-radius: 6px; }
        .certificate-title h2 { font-size: 16px; color: #78350f; font-weight: 700; }
        .certificate-title p { font-size: 10px; color: #92400e; margin-top: 2px; }

        .section { margin: 20px 0; }
        .section h4 { font-size: 11px; color: #b45309; text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid #fde68a; padding-bottom: 4px; margin-bottom: 8px; }
        .detail-table { width: 100%; }
        .detail-table td { padding: 5px 0; vertical-align: top; }
        .detail-table .lbl { font-weight: 600; color: #475569; width: 45%; }
        .detail-table .val { color: #0f172a; }

        .amount-highlight { text-align: center; margin: 24px 0; padding: 16px; border: 2px solid #16a34a; border-radius: 10px; background: #f0fdf4; }
        .amount-highlight .amt { font-size: 24px; font-weight: 800; color: #15803d; }
        .amount-highlight .words { font-size: 10px; color: #4ade80; font-style: italic; }

        .declaration { font-size: 10px; color: #475569; text-align: justify; margin: 20px 0; padding: 12px; background: #f8fafc; border-left: 3px solid #f59e0b; border-radius: 4px; }

        .sig-area { margin-top: 40px; }
        .sig-area table { width: 100%; }
        .sig-area td { vertical-align: bottom; }
        .sig-line { border-top: 1px solid #64748b; padding-top: 4px; font-size: 10px; color: #64748b; text-align: center; margin-top: 40px; }

        .footer-note { text-align: center; font-size: 9px; color: #94a3b8; margin-top: 20px; }
    </style>
</head>
<body>
<div class="container">
    <div class="border-frame">
        <!-- Header -->
        <div class="header">
            <h1>🙏 हेल्पर सेवा ट्रस्ट</h1>
            <div class="subtitle">Helper Seva Trust</div>
            <div class="reg">
                Trust Registration No: HST/2024/XXXX<br>
                PAN: XXXXX0000X | 80G Reg. No: DIT(E)/80G/XXXXX/2024-25<br>
                Address: Mumbai, Maharashtra, India
            </div>
        </div>

        <!-- Certificate Title -->
        <div class="certificate-title">
            <h2>📜 धारा 80G प्रमाणपत्र</h2>
            <p>Certificate under Section 80G of the Income Tax Act, 1961</p>
        </div>

        <!-- Certificate Number -->
        <div style="text-align: center; margin-bottom: 16px;">
            <span style="background: #fef3c7; padding: 4px 16px; border-radius: 20px; font-size: 11px; font-weight: 600; color: #92400e;">
                Certificate No: 80G/{{ $donation->receipt_number }}/{{ now()->format('Y') }}
            </span>
        </div>

        <!-- Donor Details -->
        <div class="section">
            <h4>दानदाता विवरण (Donor Information)</h4>
            <table class="detail-table">
                <tr>
                    <td class="lbl">नाम (Name)</td>
                    <td class="val">{{ $donation->donor_name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="lbl">PAN नंबर (PAN Number)</td>
                    <td class="val">{{ $donation->donor_pan ?? 'Not Provided' }}</td>
                </tr>
                <tr>
                    <td class="lbl">ईमेल (Email)</td>
                    <td class="val">{{ $donation->donor_email ?? '—' }}</td>
                </tr>
            </table>
        </div>

        <!-- Donation Details -->
        <div class="section">
            <h4>दान विवरण (Donation Details)</h4>
            <table class="detail-table">
                <tr>
                    <td class="lbl">रसीद संख्या (Receipt No.)</td>
                    <td class="val">{{ $donation->receipt_number }}</td>
                </tr>
                <tr>
                    <td class="lbl">दान तिथि (Date of Donation)</td>
                    <td class="val">{{ $donation->donated_at ? $donation->donated_at->format('d M, Y') : $donation->created_at->format('d M, Y') }}</td>
                </tr>
                <tr>
                    <td class="lbl">भुगतान विधि (Mode of Payment)</td>
                    <td class="val">{{ $donation->payment_method instanceof \BackedEnum ? $donation->payment_method->value : $donation->payment_method }}</td>
                </tr>
            </table>
        </div>

        <!-- Amount -->
        <div class="amount-highlight">
            <div class="amt">₹ {{ number_format($donation->amount, 2) }}</div>
            <div class="words">(Rupees {{ $amountInWords }} Only)</div>
        </div>

        <!-- Declaration -->
        <div class="declaration">
            <strong>घोषणा (Declaration):</strong> यह प्रमाणित किया जाता है कि हेल्पर सेवा ट्रस्ट, पंजीकरण संख्या HST/2024/XXXX, 
            को आयकर अधिनियम, 1961 की धारा 80G के तहत मान्यता प्राप्त है (80G Reg. No: DIT(E)/80G/XXXXX/2024-25)। 
            उपरोक्त दानदाता द्वारा दी गई राशि इस ट्रस्ट के सामाजिक सेवा उद्देश्यों के लिए प्राप्त की गई है और यह 
            आयकर अधिनियम की धारा 80G(5) के तहत कर छूट के योग्य है।
            <br><br>
            <em>This is to certify that Helper Seva Trust is approved u/s 80G of the Income Tax Act, 1961. 
            The above donation is eligible for deduction as per the provisions of Section 80G(5).</em>
        </div>

        <!-- Signatures -->
        <div class="sig-area">
            <table>
                <tr>
                    <td style="width: 50%; text-align: left;">
                        <div class="sig-line">दिनांक (Date): {{ now()->format('d/m/Y') }}</div>
                    </td>
                    <td style="width: 50%; text-align: right;">
                        <div class="sig-line">अधिकृत हस्ताक्षर एवं मुहर<br>(Authorized Signatory & Seal)</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="footer-note">
        This is a computer-generated certificate. For verification, contact: admin@helpersevatrust.org<br>
        Generated on {{ now()->format('d M, Y h:i A') }}
    </div>
</div>
</body>
</html>
