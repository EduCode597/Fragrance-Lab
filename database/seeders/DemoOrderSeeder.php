<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Perfume;
use App\Support\CatalogData;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DemoOrderSeeder extends Seeder
{
    public function run(): void
    {
        $perfumes = Perfume::with('variants')->active()->get();
        if ($perfumes->isEmpty()) {
            return;
        }

        $regions = CatalogData::regions();
        $regionNames = array_keys($regions);
        $statuses = ['delivered', 'delivered', 'delivered', 'shipped', 'processing', 'paid', 'pending', 'cancelled'];
        $payments = Order::PAYMENT_METHODS;

        $sampleCustomers = [
            ['maria.santos@example.ph', 'Maria', 'Santos', '09171001001'],
            ['juan.delacruz@example.ph', 'Juan', 'Dela Cruz', '09181001002'],
            ['ana.reyes@example.ph', 'Ana', 'Reyes', '09191001003'],
            ['carlo.mendoza@example.ph', 'Carlo', 'Mendoza', '09201001004'],
            ['sofia.garcia@example.ph', 'Sofia', 'Garcia', '09211001005'],
            ['miguel.torres@example.ph', 'Miguel', 'Torres', '09221001006'],
            ['camille.bautista@example.ph', 'Camille', 'Bautista', '09231001007'],
            ['paolo.villanueva@example.ph', 'Paolo', 'Villanueva', '09241001008'],
            ['bea.aquino@example.ph', 'Bea', 'Aquino', '09251001009'],
            ['rafael.castillo@example.ph', 'Rafael', 'Castillo', '09261001010'],
            ['trisha.navarro@example.ph', 'Trisha', 'Navarro', '09271001011'],
            ['daniel.ramos@example.ph', 'Daniel', 'Ramos', '09281001012'],
        ];

        $customers = [];
        foreach ($sampleCustomers as $idx => [$email, $first, $last, $phone]) {
            $region = $regionNames[$idx % count($regionNames)];
            $city = $regions[$region][0];
            $customers[] = Customer::updateOrCreate(
                ['email' => $email],
                [
                    'first_name' => $first,
                    'last_name' => $last,
                    'phone' => $phone,
                    'newsletter_opt_in' => $idx % 2 === 0,
                    'default_region' => $region,
                    'default_city' => $city,
                ]
            );
        }

        for ($i = 1; $i <= 30; $i++) {
            $orderNumber = sprintf('FLPH-DEMO-%04d', $i);
            if (Order::where('order_number', $orderNumber)->exists()) {
                continue;
            }

            $customer = $customers[($i - 1) % count($customers)];
            $region = $regionNames[($i * 3) % count($regionNames)];
            $cities = $regions[$region];
            $city = $cities[$i % count($cities)];
            $status = $statuses[$i % count($statuses)];
            $payment = $payments[$i % count($payments)];
            $placedAt = Carbon::now()->subDays(180 - ($i * 5))->setTime(9 + ($i % 10), ($i * 7) % 60);

            $lineCount = ($i % 3) + 1;
            $subtotal = 0.0;
            $linePayloads = [];

            for ($j = 0; $j < $lineCount; $j++) {
                $perfume = $perfumes[($i * 5 + $j * 7) % $perfumes->count()];
                $variant = $perfume->variants[($i + $j) % $perfume->variants->count()];
                $qty = (($i + $j) % 3) + 1;
                $lineTotal = round((float) $variant->price * $qty, 2);
                $subtotal += $lineTotal;

                $linePayloads[] = [
                    'perfume_id' => $perfume->id,
                    'perfume_variant_id' => $variant->id,
                    'perfume_name' => $perfume->name,
                    'gender' => $perfume->gender,
                    'size_label' => $variant->size_label,
                    'quantity' => $qty,
                    'unit_price' => $variant->price,
                    'unit_cost' => $variant->unit_cost,
                    'line_total' => $lineTotal,
                ];
            }

            $applyDiscount = ($i % 4 === 0);
            $discountCode = $applyDiscount ? 'FLPH10' : null;
            $discountAmount = $applyDiscount ? round($subtotal * 0.10, 2) : 0.00;
            $shippingFee = $subtotal >= 1500.00 ? 0.00 : 99.00;
            $total = round($subtotal - $discountAmount + $shippingFee, 2);

            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_id' => $customer->id,
                'status' => $status,
                'payment_method' => $payment,
                'discount_code' => $discountCode,
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'shipping_fee' => $shippingFee,
                'total' => $total,
                'shipping_address' => ($i * 12).' Rizal Street, Brgy. Poblacion',
                'shipping_apt' => $i % 3 === 0 ? 'Unit '.($i + 100) : null,
                'shipping_region' => $region,
                'shipping_city' => $city,
                'shipping_postal_code' => sprintf('%04d', 1000 + ($i * 111) % 8000),
                'billing_same_as_shipping' => true,
                'placed_at' => $placedAt,
            ]);

            foreach ($linePayloads as $payload) {
                OrderItem::create([...$payload, 'order_id' => $order->id]);
            }
        }
    }
}
