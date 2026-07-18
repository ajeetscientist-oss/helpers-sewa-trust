<?php

namespace App\Services;

use App\Models\Donation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class ReportService
{
    /**
     * Generate an 80G Tax Certificate for a specific donation.
     */
    public function generate80GCertificate(Donation $donation)
    {
        // For 80G, the donation must be successful
        if ($donation->status !== \App\Enums\DonationStatus::SUCCESS) {
            throw new \Exception("Cannot generate 80G certificate for incomplete donations.");
        }

        $donor = $donation->donor; // From polymorphic relation
        
        $data = [
            'donation' => $donation,
            'donor' => $donor,
            'receipt_no' => 'HST-80G-' . str_pad($donation->id, 6, '0', STR_PAD_LEFT),
            'date' => $donation->created_at->format('d/m/Y'),
            'amount_words' => $this->convertNumberToWords($donation->amount),
        ];

        // Generate PDF from Blade view
        $pdf = Pdf::loadView('pdf.80g_certificate', $data);
        
        return $pdf;
    }

    /**
     * Helper to convert numbers to words (Basic implementation for rupees)
     */
    private function convertNumberToWords(float $number): string
    {
        if (class_exists(\NumberFormatter::class)) {
            $f = new \NumberFormatter("en", \NumberFormatter::SPELLOUT);
            return Str::title($f->format($number)) . ' Rupees Only';
        }

        return number_format($number, 2) . ' Rupees Only';
    }
}
