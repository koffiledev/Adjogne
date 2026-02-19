<?php

namespace App\Http\Controllers;

use App\Models\PaymentTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    /** Montants en FCFA par plan. */
    private const PLAN_AMOUNTS = [
        'beginner' => 15000,
        'standard' => 20000,
        'premium' => 45000,
    ];

    private function paygateHeaders(): array
    {
        $apiKey = config('paygate.api_key');
        $appId = config('paygate.app_id') ?: $apiKey;
        return [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . $apiKey,
            'app_id' => $appId,
        ];
    }

    /**
     * Initialiser un paiement Mobile Money (PayGateGlobal / PayGate.Africa).
     * POST /api/payments/init
     */
    public function init(Request $request)
    {
        $validated = $request->validate([
            'plan' => ['required', 'string', 'in:beginner,standard,premium'],
        ], [
            'plan.required' => 'Le plan est requis.',
            'plan.in' => 'Plan invalide.',
        ]);

        $plan = $validated['plan'];
        $amount = self::PLAN_AMOUNTS[$plan] ?? null;
        if (!$amount || $amount < 1) {
            return response()->json(['message' => 'Montant invalide pour ce plan.'], 422);
        }

        if (empty(config('paygate.api_key'))) {
            return response()->json(['message' => 'Paiement non configuré (PayGate).'], 503);
        }

        $user = $request->user();
        $orderRef = 'PG-' . strtoupper(Str::random(8)) . '-' . time();

        $transaction = PaymentTransaction::create([
            'user_id' => $user->id,
            'transaction_id' => $orderRef,
            'plan' => $plan,
            'amount_cfa' => $amount,
            'currency' => config('paygate.currency', 'XOF'),
            'status' => 'pending',
        ]);

        $payload = [
            'amount' => (string) $amount,
            'currency' => config('paygate.currency', 'XOF'),
            'payment_options' => 'instant',
            'order_ref' => $orderRef,
        ];

        $response = Http::withHeaders($this->paygateHeaders())
            ->withOptions(['timeout' => 15])
            ->post(config('paygate.base_url') . '/transactions', $payload);

        $body = $response->json();

        if ($response->successful() && !empty($body['capture_url'])) {
            $transaction->update([
                'paygate_transaction_id' => $body['transaction_id'] ?? null,
            ]);
            return response()->json([
                'payment_url' => $body['capture_url'],
                'transaction_id' => $orderRef,
            ]);
        }

        \Log::warning('PayGate init failed', ['response' => $body, 'status' => $response->status()]);
        return response()->json([
            'message' => $body['message'] ?? $body['error'] ?? 'Impossible de créer le paiement.',
        ], $response->status() ?: 502);
    }

    /**
     * Vérifier le statut d'un paiement (appelé au retour du client ou par le frontend).
     * GET /api/payments/check?transaction_id=OUR_REF
     */
    public function check(Request $request)
    {
        $transactionId = $request->query('transaction_id');
        if (empty($transactionId)) {
            return response()->json(['message' => 'transaction_id requis.'], 422);
        }

        $transaction = PaymentTransaction::where('transaction_id', $transactionId)->first();
        if (!$transaction) {
            return response()->json(['message' => 'Transaction introuvable.'], 404);
        }

        // Seul le propriétaire de la transaction peut en consulter le statut
        if ((int) $transaction->user_id !== (int) $request->user()->id) {
            return response()->json(['message' => 'Non autorisé.'], 403);
        }

        if ($transaction->status === 'completed') {
            return response()->json(['status' => 'completed', 'transaction_id' => $transactionId]);
        }

        $paygateId = $transaction->paygate_transaction_id;
        if (empty($paygateId) || empty(config('paygate.api_key'))) {
            return response()->json(['status' => $transaction->status, 'transaction_id' => $transactionId]);
        }

        $response = Http::withHeaders($this->paygateHeaders())
            ->withOptions(['timeout' => 10])
            ->get(config('paygate.base_url') . '/transactions/' . $paygateId . '/payment');

        $body = $response->json();
        $status = $body['status'] ?? $body['payment_status'] ?? null;

        if ($status === 'SUCCESS' || $status === 'success' || ($body['result'] ?? null) === 'success') {
            $transaction->update(['status' => 'completed', 'paid_at' => now()]);
            $transaction->user->update(['subscription_paid_at' => now()]);
            return response()->json(['status' => 'completed', 'transaction_id' => $transactionId]);
        }

        return response()->json(['status' => $transaction->status, 'transaction_id' => $transactionId]);
    }

    /**
     * Vérifie que la requête webhook provient bien de PayGate (si webhook_secret est configuré).
     */
    private function verifyWebhookSignature(Request $request): bool
    {
        $secret = config('paygate.webhook_secret');
        if (empty($secret)) {
            return true;
        }
        $signature = $request->header('X-PayGate-Signature') ?? $request->header('X-Webhook-Signature');
        if (empty($signature)) {
            return false;
        }
        $payload = $request->getContent();
        $expected = 'sha256=' . hash_hmac('sha256', $payload, $secret);
        return hash_equals($expected, $signature);
    }

    /**
     * Webhook / IPN PayGate (si configuré côté PayGate).
     * GET : 200 pour ping. POST : traiter la notification.
     * Si PAYGATE_WEBHOOK_SECRET est défini, la signature est vérifiée.
     */
    public function notify(Request $request)
    {
        if ($request->isMethod('get')) {
            return response('', 200);
        }

        if (!$this->verifyWebhookSignature($request)) {
            \Log::warning('PayGate webhook: signature invalide ou absente');
            return response('', 401);
        }

        $transactionId = $request->input('transaction_id') ?? $request->input('order_ref');
        if (empty($transactionId)) {
            return response('', 200);
        }

        $transaction = PaymentTransaction::where('transaction_id', $transactionId)->first();
        if (!$transaction || $transaction->status === 'completed') {
            return response('', 200);
        }

        $paygateId = $transaction->paygate_transaction_id;
        if (!empty($paygateId) && config('paygate.api_key')) {
            $response = Http::withHeaders($this->paygateHeaders())
                ->get(config('paygate.base_url') . '/transactions/' . $paygateId . '/payment');
            $body = $response->json();
            $status = $body['status'] ?? $body['payment_status'] ?? $body['result'] ?? null;
            if ($status === 'SUCCESS' || $status === 'success' || ($body['result'] ?? null) === 'success') {
                $transaction->update(['status' => 'completed', 'paid_at' => now()]);
                $transaction->user->update(['subscription_paid_at' => now()]);
            }
        }

        return response('', 200);
    }
}
