<?php

namespace App\Services\Donation;

use App\Models\Donation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class PdfService
{
    public function generateReceipt(Donation $donation): Response
    {
        $data = [
            'donation' => $donation,
            'amountInWords' => $this->numberToWords($donation->amount),
        ];

        $pdf = Pdf::loadView('pdf.donation-receipt', $data);
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download("receipt-{$donation->receipt_number}.pdf");
    }

    public function generate80GCertificate(Donation $donation): Response
    {
        if (empty($donation->donor_pan)) {
            abort(422, 'PAN number is required for 80G certificate generation.');
        }

        $data = [
            'donation' => $donation,
            'amountInWords' => $this->numberToWords($donation->amount),
        ];

        $pdf = Pdf::loadView('pdf.tax-certificate-80g', $data);
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download("80G-certificate-{$donation->receipt_number}.pdf");
    }

    private function numberToWords(float $number): string
    {
        $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
                 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen',
                 'Seventeen', 'Eighteen', 'Nineteen'];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

        $num = (int) $number;
        if ($num === 0) return 'Zero';

        $result = '';

        if ($num >= 10000000) {
            $result .= $this->twoDigitWords((int)($num / 10000000), $ones, $tens) . ' Crore ';
            $num %= 10000000;
        }
        if ($num >= 100000) {
            $result .= $this->twoDigitWords((int)($num / 100000), $ones, $tens) . ' Lakh ';
            $num %= 100000;
        }
        if ($num >= 1000) {
            $result .= $this->twoDigitWords((int)($num / 1000), $ones, $tens) . ' Thousand ';
            $num %= 1000;
        }
        if ($num >= 100) {
            $result .= $ones[(int)($num / 100)] . ' Hundred ';
            $num %= 100;
        }
        if ($num > 0) {
            if ($result !== '') $result .= 'and ';
            if ($num < 20) {
                $result .= $ones[$num];
            } else {
                $result .= $tens[(int)($num / 10)];
                if ($num % 10 > 0) {
                    $result .= ' ' . $ones[$num % 10];
                }
            }
        }

        return trim($result);
    }

    private function twoDigitWords(int $num, array $ones, array $tens): string
    {
        if ($num < 20) return $ones[$num];
        $result = $tens[(int)($num / 10)];
        if ($num % 10 > 0) $result .= ' ' . $ones[$num % 10];
        return $result;
    }
}
