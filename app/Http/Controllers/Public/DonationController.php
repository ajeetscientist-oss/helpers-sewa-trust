<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Donation;
use App\Http\Requests\Donation\StoreDonationRequest;
use App\Services\Donation\DonationService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DonationController extends Controller
{
    public function __construct(
        protected DonationService $donationService
    ) {}

    public function index()
    {
        $campaigns = Campaign::featured()->take(6)->get();

        return Inertia::render('Donation/Index', [
            'campaigns' => $campaigns,
        ]);
    }

    public function show(Campaign $campaign)
    {
        return Inertia::render('Donation/Show', [
            'campaign' => $campaign,
        ]);
    }

    public function checkout(Request $request)
    {
        $campaign = null;
        if ($request->has('campaign')) {
            $campaign = Campaign::findByUuid($request->campaign);
        }

        return Inertia::render('Donation/Checkout', [
            'campaign' => $campaign,
            'amount' => $request->amount ?? 1000,
        ]);
    }

    public function process(StoreDonationRequest $request)
    {
        $result = $this->donationService->initiateDonation($request->validated());

        if (config('services.payment.gateway') === 'razorpay') {
            return redirect()->route('donate.pay', ['donation' => $result['donation']->uuid]);
        }
        
        return redirect()->route('donate.simulate-payment', ['donation' => $result['donation']->uuid]);
    }

    public function simulatePayment(Donation $donation)
    {
        return Inertia::render('Donation/SimulatePayment', [
            'donation' => $donation,
        ]);
    }

    public function pay(Donation $donation)
    {
        if ($donation->status !== \App\Enums\DonationStatus::PENDING) {
            return redirect()->route('donate.index')->with('error', 'यह भुगतान पहले ही पूरा हो चुका है या लंबित नहीं है।');
        }

        if (config('services.payment.gateway') !== 'razorpay') {
            return redirect()->route('donate.simulate-payment', ['donation' => $donation->uuid]);
        }

        $orderId = null;
        if (is_array($donation->gateway_response) && isset($donation->gateway_response['order_id'])) {
            $orderId = $donation->gateway_response['order_id'];
        }

        if (!$orderId) {
            return redirect()->route('donate.index')->with('error', 'भुगतान आर्डर विवरण नहीं मिला।');
        }

        return Inertia::render('Donation/Pay', [
            'donation' => $donation->load('campaign'),
            'order_id' => $orderId,
            'razorpay_key' => config('services.razorpay.key_id'),
        ]);
    }

    public function callback(Request $request, Donation $donation)
    {
        if (config('services.payment.gateway') === 'razorpay') {
            $paymentData = [
                'razorpay_payment_id' => $request->input('razorpay_payment_id'),
                'razorpay_order_id' => $request->input('razorpay_order_id'),
                'razorpay_signature' => $request->input('razorpay_signature'),
                'transaction_id' => $request->input('razorpay_payment_id'),
            ];
        } else {
            $paymentData = [
                'status' => $request->input('status', 'success'),
                'transaction_id' => $request->input('transaction_id', 'tx_' . time()),
            ];
        }

        $verified = $this->donationService->verifyPayment($donation, $paymentData);

        if ($verified) {
            return redirect()->route('donate.success', ['donation' => $donation->uuid]);
        }

        return redirect()->route('donate.index')->with('error', 'भुगतान सत्यापन विफल रहा। (Payment verification failed)');
    }

    public function webhook(Request $request)
    {
        $signature = $request->header('X-Razorpay-Signature');
        $secret = config('services.razorpay.webhook_secret');
        $payload = $request->getContent();

        if (empty($signature) || empty($secret)) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized webhook.'], 400);
        }

        // Verify HMAC-SHA256 signature
        $expectedSignature = hash_hmac('sha256', $payload, $secret);
        if (!hash_equals($expectedSignature, $signature)) {
            return response()->json(['status' => 'error', 'message' => 'Invalid signature.'], 400);
        }

        $data = json_decode($payload, true);
        $event = $data['event'] ?? null;

        if ($event === 'payment.captured' || $event === 'order.paid') {
            $entity = $data['payload']['payment']['entity'] ?? null;
            if ($entity) {
                $orderId = $entity['order_id'];
                $paymentId = $entity['id'];

                $donation = Donation::where('status', \App\Enums\DonationStatus::PENDING)
                    ->where('gateway_response->order_id', $orderId)
                    ->first();

                if ($donation) {
                    $this->donationService->confirmPayment($donation, $paymentId, $entity);
                    return response()->json(['status' => 'success']);
                }
            }
        }

        return response()->json(['status' => 'ignored']);
    }

    public function success(Donation $donation)
    {
        return Inertia::render('Donation/Success', [
            'donation' => $donation->load('campaign'),
        ]);
    }

    public function downloadReceipt(Donation $donation, \App\Services\ReportService $reportService)
    {
        if ($donation->status !== \App\Enums\DonationStatus::COMPLETED->value) {
            return back()->with('error', 'Receipt is only available for completed donations.');
        }

        $pdf = $reportService->generate80GCertificate($donation);
        
        return $pdf->download('HST_80G_Receipt_' . $donation->id . '.pdf');
    }
}
