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
     * Soumettre un paiement avec référence Mobile Money et capture d'écran.
     * POST /api/payments/submit
     */
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'plan' => ['required', 'string', 'in:beginner,standard,premium'],
            'mobile_money_reference' => ['required', 'string', 'max:100'],
            'payment_screenshot' => ['required', 'image', 'max:5120'], // max 5MB
        ], [
            'plan.required' => 'Le plan est requis.',
            'plan.in' => 'Plan invalide.',
            'mobile_money_reference.required' => 'La référence Mobile Money est requise.',
            'payment_screenshot.required' => 'La capture d\'écran du paiement est requise.',
            'payment_screenshot.image' => 'Le fichier doit être une image.',
            'payment_screenshot.max' => 'L\'image ne doit pas dépasser 5MB.',
        ]);

        $plan = $validated['plan'];
        $amount = self::PLAN_AMOUNTS[$plan] ?? null;
        if (!$amount || $amount < 1) {
            return response()->json(['message' => 'Montant invalide pour ce plan.'], 422);
        }

        $user = $request->user();
        $orderRef = 'MM-' . strtoupper(Str::random(8)) . '-' . time();

        // Stocker l'image
        $screenshotPath = $request->file('payment_screenshot')->store('payment_screenshots', 'public');

        $transaction = PaymentTransaction::create([
            'user_id' => $user->id,
            'transaction_id' => $orderRef,
            'plan' => $plan,
            'amount_cfa' => $amount,
            'currency' => 'XOF',
            'status' => 'submitted', // Statut: soumis, en attente de confirmation admin
            'mobile_money_reference' => $validated['mobile_money_reference'],
            'payment_screenshot' => $screenshotPath,
        ]);

        // Activer immédiatement l'abonnement pour que l'utilisateur ait accès aux fonctionnalités
        // L'abonnement expire après 30 jours
        $user->update([
            'subscription_plan' => $plan,
            'subscription_paid_at' => now(),
            'subscription_expires_at' => now()->addDays(30),
        ]);

        return response()->json([
            'message' => 'Paiement soumis avec succès. Votre abonnement est activé.',
            'transaction_id' => $orderRef,
            'status' => 'submitted', // Pour indiquer que la confirmation admin est en attente
        ], 201);
    }

    /**
     * Confirmer un paiement soumis (pour les admins).
     * POST /api/payments/{transactionId}/confirm
     */
    public function confirm(Request $request, string $transactionId)
    {
        $transaction = PaymentTransaction::where('transaction_id', $transactionId)->first();
        if (!$transaction) {
            return response()->json(['message' => 'Transaction introuvable.'], 404);
        }

        if ($transaction->status === 'completed') {
            return response()->json(['message' => 'Cette transaction est déjà confirmée.'], 400);
        }

        // Mettre à jour le statut de la transaction
        $transaction->update([
            'status' => 'completed',
            'paid_at' => now(),
        ]);

        // Activer l'abonnement pour l'utilisateur (30 jours)
        $transaction->user->update([
            'subscription_plan' => $transaction->plan,
            'subscription_paid_at' => now(),
            'subscription_expires_at' => now()->addDays(30),
        ]);

        return response()->json([
            'message' => 'Paiement confirmé avec succès. L\'abonnement a été activé.',
            'transaction_id' => $transactionId,
        ]);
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
     * Récupérer toutes les facturations (paiements) de l'utilisateur connecté.
     * GET /api/payments
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $transactions = PaymentTransaction::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'invoices' => $transactions->map(function ($transaction) {
                return [
                    'id' => $transaction->id,
                    'transaction_id' => $transaction->transaction_id,
                    'plan' => $transaction->plan,
                    'amount_cfa' => $transaction->amount_cfa,
                    'currency' => $transaction->currency,
                    'status' => $transaction->status,
                    'mobile_money_reference' => $transaction->mobile_money_reference,
                    'payment_screenshot' => $transaction->payment_screenshot,
                    'created_at' => $transaction->created_at,
                    'paid_at' => $transaction->paid_at,
                ];
            }),
        ]);
    }

    /**
     * Récupérer les paiements en attente de confirmation pour l'utilisateur connecté.
     * GET /api/payments/pending
     */
    public function pending(Request $request)
    {
        $user = $request->user();
        $pendingPayments = PaymentTransaction::where('user_id', $user->id)
            ->where('status', 'submitted')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'has_pending' => $pendingPayments->count() > 0,
            'payments' => $pendingPayments->map(function ($payment) {
                return [
                    'transaction_id' => $payment->transaction_id,
                    'plan' => $payment->plan,
                    'amount_cfa' => $payment->amount_cfa,
                    'created_at' => $payment->created_at,
                ];
            }),
        ]);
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
            $transaction->user->update([
                'subscription_paid_at' => now(),
                'subscription_expires_at' => now()->addDays(30),
            ]);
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
                $transaction->user->update([
                    'subscription_paid_at' => now(),
                    'subscription_expires_at' => now()->addDays(30),
                ]);
            }
        }

        return response('', 200);
    }
}
