<?php

namespace App\Http\Controllers\Public;

use App\Events\OrderStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Services\InfinitePayService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function store(Request $request, string $slug): RedirectResponse
    {
        $store = Store::where('slug', $slug)->where('active', true)->firstOrFail();

        abort_unless($store->hasDelivery(), 404);

        if (!$store->isOpenNow()) {
            return back()->withErrors(['closed' => 'Desculpe, a loja está fechada no momento e não está aceitando pedidos.']);
        }

        $isGateway = $store->payment_gateway === 'infinitepay';

        // Formas de pagamento permitidas (o servidor bloqueia o dinheiro se o lojista desativar)
        if ($isGateway) {
            $paymentMethods = $store->accept_cash_on_delivery
                ? ['infinitepay', 'dinheiro']
                : ['infinitepay'];
        } else {
            $paymentMethods = ['pix', 'dinheiro', 'credito', 'debito'];
        }

        // Decodifica o campo "items" (enviado como JSON string pelo formulário) em array de verdade
        $request->merge([
            'items' => json_decode($request->input('items'), true) ?? [],
        ]);

        $needsAddress = fn () => $request->input('order_type') === 'delivery';

        $validated = $request->validate([
            'order_type' => ['required', Rule::in(['delivery', 'pickup'])],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_whatsapp' => ['required', 'string', 'max:20'],
            'address' => [Rule::requiredIf($needsAddress), 'nullable', 'string', 'max:255'],
            'address_number' => [Rule::requiredIf($needsAddress), 'nullable', 'string', 'max:20'],
            'neighborhood' => [Rule::requiredIf($needsAddress), 'nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:9'],
            'complement' => ['nullable', 'string', 'max:255'],
            'delivery_latitude' => [Rule::requiredIf($needsAddress), 'nullable', 'numeric', 'between:-90,90'],
            'delivery_longitude' => [Rule::requiredIf($needsAddress), 'nullable', 'numeric', 'between:-180,180'],
            'payment_method' => ['required', Rule::in($paymentMethods)],
            'change_for' => ['nullable', 'numeric', 'min:0'],
            'payment_proof' => [
                (!$isGateway && $store->require_pix_proof) ? 'required_if:payment_method,pix' : 'nullable',
                'nullable',
                'image',
                'max:5120',
            ],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.notes' => ['nullable', 'string', 'max:255'],
            'items.*.addon_ids' => ['nullable', 'array'],
            'items.*.addon_ids.*' => ['exists:product_addons,id'],
            'submission_token' => ['nullable', 'string', 'max:64'],
        ], [], [
            'delivery_latitude' => 'endereço',
            'payment_method' => 'forma de pagamento',
            'payment_proof' => 'comprovante do Pix',
        ]);

        $isPickup = $validated['order_type'] === 'pickup';

        // Trava contra pedido duplicado (cliques repetidos / internet lenta)
        $token = $validated['submission_token'] ?? null;

        if ($token) {
            $existing = Order::withTrashed()
                ->where('store_id', $store->id)
                ->where('submission_token', $token)
                ->first();

            if ($existing) {
                if (!$existing->trashed()) {
                    return redirect()->route('public.order.track', $existing->id);
                }

                // O pedido antigo foi excluído: libera o código para o novo pedido
                $existing->forceFill(['submission_token' => null])->saveQuietly();
            }
        }

        // Taxa de entrega: só existe na entrega. Recalculada no servidor, nunca confia no front.
        $deliveryFee = 0.0;

        if (!$isPickup) {
            $zone = $store->deliveryZoneForPoint($validated['delivery_latitude'], $validated['delivery_longitude']);

            if (!$zone) {
                return back()
                    ->withErrors(['delivery_latitude' => 'Desculpe, esse endereço está fora da nossa área de entrega.'])
                    ->withInput();
            }

            $deliveryFee = (float) $zone->fee;
        }

        $isPix = $validated['payment_method'] === 'pix';
        $isGatewayPayment = $validated['payment_method'] === 'infinitepay';

        // Cada tipo de pedido tem a sua opção de auto-aceitar
        $autoAccept = $isPickup ? $store->auto_accept_pickup : $store->auto_accept_delivery;

        $initialStatus = 'recebido';
        // Na retirada, "pagamento_na_entrega" significa "pagar na retirada"
        $initialPaymentStatus = ($isPix || $isGatewayPayment) ? null : 'pagamento_na_entrega';

        if ($isPix) {
            if ($store->auto_accept_pix) {
                $initialStatus = 'em_preparo';
                $initialPaymentStatus = 'confirmado';
            }
        } elseif ($isGatewayPayment) {
            // Fica pendente até o webhook do InfinityPay confirmar - nunca auto-aceita aqui
        } elseif ($autoAccept) {
            $initialStatus = 'em_preparo';
        }

        // Salva o comprovante do Pix (se enviado) antes de abrir a transaction
        $paymentProofPath = null;

        if ($request->hasFile('payment_proof')) {
            $paymentProofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        try {
            $order = DB::transaction(function () use ($store, $validated, $isPickup, $deliveryFee, $paymentProofPath, $initialStatus, $initialPaymentStatus, $token) {
                $total = 0;

                $order = $store->orders()->create([
                    'type' => $isPickup ? 'pickup' : 'delivery',
                    'status' => $initialStatus,
                    'customer_name' => $validated['customer_name'],
                    'customer_whatsapp' => $validated['customer_whatsapp'],
                    'address' => $isPickup ? null : $validated['address'],
                    'address_number' => $isPickup ? null : $validated['address_number'],
                    'neighborhood' => $isPickup ? null : $validated['neighborhood'],
                    'postal_code' => $isPickup ? null : ($validated['postal_code'] ?? null),
                    'complement' => $isPickup ? null : ($validated['complement'] ?? null),
                    'payment_method' => $validated['payment_method'],
                    'payment_status' => $initialPaymentStatus,
                    'payment_proof' => $paymentProofPath,
                    'change_for' => $validated['change_for'] ?? null,
                    'delivery_fee' => $deliveryFee,
                    'delivery_latitude' => $isPickup ? null : $validated['delivery_latitude'],
                    'delivery_longitude' => $isPickup ? null : $validated['delivery_longitude'],
                    // Guarda uma cópia do tempo de retirada no momento do pedido
                    'pickup_time_min' => $isPickup ? $store->pickup_time_min : null,
                    'pickup_time_max' => $isPickup ? $store->pickup_time_max : null,
                    'total' => 0,
                    'submission_token' => $token,
                ]);

                foreach ($validated['items'] as $item) {
                    $product = Product::where('store_id', $store->id)->findOrFail($item['product_id']);

                    $orderItem = $order->items()->create([
                        'product_id' => $product->id,
                        'quantity' => $item['quantity'],
                        'price' => $product->price,
                        'notes' => $item['notes'] ?? null,
                    ]);

                    $itemTotal = $product->price * $item['quantity'];

                    foreach ($item['addon_ids'] ?? [] as $addonId) {
                        $addon = $product->addons()->findOrFail($addonId);

                        $orderItem->addons()->create([
                            'product_addon_id' => $addon->id,
                            'price' => $addon->price,
                        ]);

                        $itemTotal += $addon->price * $item['quantity'];
                    }

                    $total += $itemTotal;
                }

                // Pagamento online tem valor mínimo. O erro desfaz a transação: nada é salvo.
                if ($validated['payment_method'] === 'infinitepay' && round($total + $deliveryFee, 2) < 1) {
                    throw ValidationException::withMessages([
                        'payment_method' => 'Para pagar online, o pedido precisa ser de no mínimo R$ 1,00.',
                    ]);
                }

                $order->update(['total' => $total + $order->delivery_fee]);

                return $order;
            });
        } catch (QueryException $e) {
            // Duas requisições com o mesmo token chegaram juntas: o banco barrou a segunda.
            // Código 23000 = violação de chave única.
            if ($token && (string) $e->getCode() === '23000') {
                $existing = Order::where('store_id', $store->id)
                    ->where('submission_token', $token)
                    ->first();

                if ($existing) {
                    return redirect()->route('public.order.track', $existing->id);
                }
            }

            throw $e;
        }

        // Só avisa a cozinha na criação se NÃO for InfinityPay.
        // Pedidos via InfinityPay só são avisados quando o webhook confirmar o pagamento.
        if (!$isGatewayPayment) {
            event(new OrderStatusUpdated($order->load('items.product', 'items.addons.productAddon', 'table')));
        }

        if ($isGatewayPayment) {
            $paymentUrl = app(InfinitePayService::class)->createPaymentLink($order);

            if ($paymentUrl) {
                return redirect()->away($paymentUrl);
            }

            // Sem link de pagamento, o pedido não vale: cancela e devolve o cliente ao cardápio
            $order->update([
                'status' => 'cancelado',
                'cancellation_reason' => 'Falha ao gerar o link de pagamento',
            ]);

            return back()
                ->withInput()
                ->withErrors(['payment_method' => 'Não foi possível gerar o pagamento. Seu pedido não foi concluído, tente novamente.']);
        }

        return redirect()->route('public.order.track', $order->id);
    }

    public function track(Order $order): View
    {
        $order->load('items.product', 'items.addons.productAddon', 'store');

        $deliveryZone = null;

        if ($order->type === 'delivery' && $order->delivery_latitude && $order->delivery_longitude) {
            $deliveryZone = $order->store->deliveryZoneForPoint(
                (float) $order->delivery_latitude,
                (float) $order->delivery_longitude
            );
        }

        return view('public.track', compact('order', 'deliveryZone'));
    }
}