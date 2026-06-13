<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderTracking;
use App\Models\Order;
use Illuminate\Http\Request;

class TrackingAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    protected function ensureAdmin(Request $request)
    {
        $user = $request->user();
        if (! isset($user->role) || $user->role !== 'admin') {
            abort(403, 'Accès réservé aux administrateurs');
        }
    }

    public function index(Request $request)
    {
        $this->ensureAdmin($request);

        $query = OrderTracking::with('order.product', 'order.user')->latest();

        // Filters: q (order id or reference or transaction or client name), status, from, to
        if ($q = $request->input('q')) {
            $query->whereHas('order', function ($qOrder) use ($q) {
                $qOrder->where('id', $q)
                    ->orWhere('reference', 'like', "%$q%")
                    ->orWhere('transaction_id', 'like', "%$q%");
            })->orWhereHas('order.user', function ($qUser) use ($q) {
                $qUser->where('prenom', 'like', "%$q%")
                      ->orWhere('nom', 'like', "%$q%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($from = $request->input('from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->input('to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $statuses = ['Préparé', 'En livraison', 'Livré', 'Échoué'];
        $trackings = $query->paginate(25)->appends($request->all());

        $stats = [
            'total' => OrderTracking::count(),
            'prepares' => OrderTracking::where('status', 'Préparé')->count(),
            'en_livraison' => OrderTracking::where('status', 'En livraison')->count(),
            'livres' => OrderTracking::where('status', 'Livré')->count(),
            'echoues' => OrderTracking::where('status', 'Échoué')->count(),
        ];

        return view('admin.trackings.index', compact('trackings', 'statuses', 'stats'));
    }

    public function edit(Request $request, OrderTracking $tracking)
    {
        $this->ensureAdmin($request);
        return view('admin.trackings.edit', compact('tracking'));
    }

    public function update(Request $request, OrderTracking $tracking)
    {
        $this->ensureAdmin($request);

        $data = $request->validate([
            'status' => 'required|string',
            'note' => 'nullable|string',
            'location' => 'nullable|string',
        ]);

        $tracking->update($data);

        // update order status as well
        if ($tracking->order) {
            $tracking->order->status = $data['status'];
            $tracking->order->save();
        }

        return redirect()->route('admin.trackings.index')->with('success', 'Suivi mis à jour.');
    }

    public function destroy(Request $request, OrderTracking $tracking)
    {
        $this->ensureAdmin($request);
        $tracking->delete();
        return back()->with('success', 'Suivi supprimé.');
    }
}
