<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderTracking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\TrackingUpdateMail;

class TrackingController extends Controller
{
    public function showForm()
    {
        return view('suivi');
    }

    public function show(Request $request)
    {
        $ref = $request->input('ref');
        $order = null;
        if ($ref) {
            $order = Order::with(['orderTrackings' => fn($q) => $q->latest(), 'product', 'user'])
                ->where('reference', $ref)
                ->orWhere('transaction_id', $ref)
                ->first();
        }

        return view('suivi', ['order' => $order, 'ref' => $ref]);
    }

    public function apiShow(Request $request)
    {
        $ref = $request->input('ref');
        if (! $ref) {
            return response()->json(['message' => 'Référence ou numéro de transaction requis'], 422);
        }

        $order = Order::with(['orderTrackings' => fn($q) => $q->latest(), 'product', 'user'])
            ->where('reference', $ref)
            ->orWhere('transaction_id', $ref)
            ->first();

        if (! $order) {
            return response()->json(['message' => 'Aucune commande trouvée pour cette référence'], 404);
        }

        return response()->json([
            'order' => [
                'id' => $order->id,
                'reference' => $order->reference,
                'transaction_id' => $order->transaction_id,
                'status' => $order->status,
                'payment_method' => $order->payment_method,
                'payment_provider' => $order->payment_provider,
                'quantity' => $order->quantity,
                'total' => $order->total,
                'product' => [
                    'id' => optional($order->product)->id,
                    'title' => optional($order->product)->title,
                    'description' => optional($order->product)->description,
                ],
                'client' => [
                    'id' => optional($order->user)->id,
                    'prenom' => optional($order->user)->prenom,
                    'nom' => optional($order->user)->nom,
                    'email' => optional($order->user)->email,
                ],
                'trackings' => $order->orderTrackings->map(fn($tracking) => [
                    'id' => $tracking->id,
                    'status' => $tracking->status,
                    'note' => $tracking->note,
                    'location' => $tracking->location,
                    'created_at' => $tracking->created_at->toDateTimeString(),
                ]),
            ],
        ]);
    }

    // Admin/vendor: add tracking update for an order
    public function store(Request $request, Order $order)
    {
        // Authorization: only the vendor who owns the product or admin may add tracking
        $user = $request->user();
        $isVendorOwner = $order->product && $order->product->vendor_id === $user->id;
        $isAdmin = isset($user->role) && $user->role === 'admin';
        if (! $isVendorOwner && ! $isAdmin) {
            abort(403, 'Non autorisé');
        }

        $data = $request->validate([
            'status' => 'required|string',
            'note' => 'nullable|string',
            'location' => 'nullable|string',
        ]);

        $tracking = OrderTracking::create(array_merge($data, ['order_id' => $order->id]));

        // Update order's main status as well
        $order->status = $data['status'];
        $order->save();

        // Send notification email to the client if email exists
        if ($order->user && filter_var($order->user->email ?? '', FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::to($order->user->email)->send(new TrackingUpdateMail($order, $tracking));
            } catch (\Exception $e) {
                // Log but don't break the flow
                \Log::error('Failed to send tracking email: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Mise à jour de suivi ajoutée.');
    }

    public function apiStore(Request $request, Order $order)
    {
        $user = $request->user();
        $isVendorOwner = $order->product && $order->product->vendor_id === $user->id;
        $isAdmin = isset($user->role) && $user->role === 'admin';
        if (! $isVendorOwner && ! $isAdmin) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $data = $request->validate([
            'status' => 'required|string',
            'note' => 'nullable|string',
            'location' => 'nullable|string',
        ]);

        $tracking = OrderTracking::create(array_merge($data, ['order_id' => $order->id]));

        $order->status = $data['status'];
        $order->save();

        if ($order->user && filter_var($order->user->email ?? '', FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::to($order->user->email)->send(new TrackingUpdateMail($order, $tracking));
            } catch (\Exception $e) {
                \Log::error('Failed to send tracking email: ' . $e->getMessage());
            }
        }

        return response()->json([
            'message' => 'Mise à jour de suivi ajoutée.',
            'tracking' => [
                'id' => $tracking->id,
                'status' => $tracking->status,
                'note' => $tracking->note,
                'location' => $tracking->location,
                'created_at' => $tracking->created_at->toDateTimeString(),
            ],
        ], 201);
    }
}
