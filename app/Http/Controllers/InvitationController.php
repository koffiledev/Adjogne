<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class InvitationController extends Controller
{
    /**
     * Display a listing of invitations.
     */
    public function index()
    {
        $invitations = Invitation::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($invitations);
    }

    /**
     * Store a newly created invitation.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:email,phone',
            'email' => 'required_if:type,email|nullable|email|max:255',
            'phone' => 'required_if:type,phone|nullable|string|max:20',
            'shop_name' => 'nullable|string|max:255',
            'role' => 'nullable|string|in:facturier,manager',
        ], [
            'type.required' => 'Le type d\'invitation est requis.',
            'type.in' => 'Le type doit être email ou phone.',
            'email.required_if' => 'L\'adresse email est requise pour une invitation par email.',
            'email.email' => 'L\'adresse email doit être valide.',
            'email.max' => 'L\'adresse email ne peut pas dépasser 255 caractères.',
            'phone.required_if' => 'Le numéro de téléphone est requis pour une invitation par téléphone.',
            'phone.max' => 'Le numéro de téléphone ne peut pas dépasser 20 caractères.',
            'shop_name.max' => 'Le nom de la boutique ne peut pas dépasser 255 caractères.',
            'role.in' => 'Le rôle doit être facturier ou manager.',
        ]);

        // Nettoyer le numéro de téléphone si fourni
        if ($validated['type'] === 'phone' && isset($validated['phone'])) {
            $validated['phone'] = preg_replace('/\s+/', '', $validated['phone']);
        }

        // Vérifier si une invitation existe déjà pour cet email/téléphone et n'est pas acceptée
        $query = Invitation::where('accepted', false)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            });

        if ($validated['type'] === 'email') {
            $query->where('email', $validated['email']);
        } else {
            $query->where('phone', $validated['phone']);
        }

        $existingInvitation = $query->first();

        if ($existingInvitation) {
            $message = $validated['type'] === 'email'
                ? 'Une invitation en attente existe déjà pour cet email.'
                : 'Une invitation en attente existe déjà pour ce numéro de téléphone.';
            return response()->json([
                'message' => $message,
            ], 422);
        }

        // Générer un token unique
        $token = Invitation::generateToken();

        // Créer l'invitation (expire dans 7 jours)
        $invitation = Invitation::create([
            'user_id' => Auth::id(),
            'type' => $validated['type'],
            'email' => $validated['type'] === 'email' ? $validated['email'] : null,
            'phone' => $validated['type'] === 'phone' ? $validated['phone'] : null,
            'token' => $token,
            'shop_name' => $validated['shop_name'] ?? Auth::user()->shop_name,
            'role' => $validated['role'] ?? 'facturier',
            'expires_at' => Carbon::now()->addDays(7),
        ]);

        // Générer le lien d'invitation
        $invitationLink = url('/register?token=' . $token);

        // Générer le lien WhatsApp si c'est une invitation par téléphone
        $whatsappLink = null;
        if ($validated['type'] === 'phone') {
            $phoneNumber = $validated['phone'];
            // Formater le numéro pour WhatsApp (enlever le + si présent)
            $phoneFormatted = ltrim($phoneNumber, '+');
            $message = urlencode("Bonjour ! Vous avez été invité à rejoindre l'équipe de {$invitation->shop_name}. Cliquez sur ce lien pour vous inscrire : {$invitationLink}");
            $whatsappLink = "https://wa.me/{$phoneFormatted}?text={$message}";
        }

        // TODO: Envoyer l'email d'invitation si type email
        // if ($validated['type'] === 'email') {
        //     Mail::to($validated['email'])->send(new InvitationMail($invitationLink, $invitation->shop_name));
        // }

        return response()->json([
            'message' => 'Invitation envoyée avec succès',
            'invitation' => $invitation,
            'invitation_link' => $invitationLink,
            'whatsapp_link' => $whatsappLink,
        ], 201);
    }

    /**
     * Verify an invitation token.
     */
    public function verify($token)
    {
        $invitation = Invitation::where('token', $token)->first();

        if (!$invitation) {
            return response()->json([
                'message' => 'Invitation invalide',
            ], 404);
        }

        if (!$invitation->isValid()) {
            return response()->json([
                'message' => 'Cette invitation a expiré ou a déjà été utilisée',
            ], 422);
        }

        return response()->json([
            'message' => 'Invitation valide',
            'invitation' => [
                'id' => $invitation->id,
                'type' => $invitation->type,
                'email' => $invitation->email,
                'phone' => $invitation->phone,
                'shop_name' => $invitation->shop_name,
                'role' => $invitation->role ?? 'facturier',
            ],
        ]);
    }

    /**
     * Remove the specified invitation.
     */
    public function destroy($id)
    {
        $invitation = Invitation::where('user_id', Auth::id())
            ->findOrFail($id);

        $invitation->delete();

        return response()->json([
            'message' => 'Invitation supprimée avec succès',
        ]);
    }
}
