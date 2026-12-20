<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ShipmentStatus;
use App\Exceptions\CheckoutException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateShipmentRequest;
use App\Models\Order;
use App\Services\Admin\ShipmentManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShipmentController extends Controller
{
    public function __construct(private ShipmentManager $shipments) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = $request->query('status');

        $base = Order::query()
            ->where('payment_status', PaymentStatus::Paid)
            ->where('status', '!=', OrderStatus::Cancelled);

        $counts = collect(ShipmentStatus::cases())->mapWithKeys(function (ShipmentStatus $case) use ($base): array {
            return [$case->value => $this->applyStatus((clone $base), $case)->count()];
        });

        $shipments = (clone $base)
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($builder) use ($search): void {
                    $builder
                        ->where('reference', 'like', '%'.$search.'%')
                        ->orWhere('customer_name', 'like', '%'.$search.'%')
                        ->orWhere('customer_email', 'like', '%'.$search.'%')
                        ->orWhere('shipping_city', 'like', '%'.$search.'%')
                        ->orWhere('tracking_number', 'like', '%'.$search.'%');
                });
            })
            ->when(
                is_string($status) && ShipmentStatus::tryFrom($status) !== null,
                fn ($query) => $this->applyStatus($query, ShipmentStatus::from($status)),
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.shipments.index', [
            'shipments' => $shipments,
            'search' => $search,
            'statusFilter' => $status,
            'counts' => $counts,
            'statuses' => ShipmentStatus::cases(),
        ]);
    }

    public function show(Order $order): View
    {
        abort_unless($this->shipments->isEligible($order), 404);

        $order->load(['items', 'shipmentEvents.actor']);

        return view('admin.shipments.show', [
            'order' => $order,
            'current' => $this->shipments->current($order),
            'nextStatuses' => $this->shipments->allowedNext($order),
        ]);
    }

    public function update(UpdateShipmentRequest $request, Order $order): RedirectResponse
    {
        try {
            if ($request->validated('action') === 'advance') {
                $next = ShipmentStatus::from($request->validated('shipment_status'));
                $this->shipments->advance($order, $next, $request->user('admin'));
                $status = 'Shipment marked as '.$next->label().'.';
            } else {
                $this->shipments->updateDetails($order, [
                    'carrier' => $request->validated('shipping_carrier'),
                    'tracking_number' => $request->validated('tracking_number'),
                    'estimated_delivery_date' => $request->validated('estimated_delivery_date'),
                ]);
                $status = 'Shipment details saved. These values are recorded for the demonstration and are not sent to a carrier.';
            }
        } catch (CheckoutException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()->route('admin.shipments.show', $order)->with('status', $status);
    }

    private function applyStatus($query, ShipmentStatus $status)
    {
        if ($status === ShipmentStatus::AwaitingShipment) {
            return $query->where(function ($builder): void {
                $builder
                    ->whereNull('shipment_status')
                    ->orWhere('shipment_status', ShipmentStatus::AwaitingShipment);
            });
        }

        return $query->where('shipment_status', $status);
    }
}
