<?php

namespace Modules\Auction\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Auction\Models\Auction;
use Modules\Auction\Models\AuctionItem;
use Modules\Auction\Models\AuctionOffer;
use Modules\Auction\Enums\AuctionStatus;
use Modules\Organiztion\App\Models\Organization;
use Modules\Supplier\App\Models\Supplier;
use Modules\Product\Models\Product;
use Modules\Product\Models\Variant;
use Modules\Dashboard\Models\PaymentMethod;
use Modules\Address\Models\Address;
use Illuminate\Support\Facades\Hash;

class AuctionDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ensure Organization
        $organization = Organization::first();
        if (!$organization) {
            $organization = Organization::create([
                'full_name' => 'Demo Organization',
                'email' => 'org@demo.com',
                'mobile_number' => '0500000001',
                'password' => Hash::make('password'),
                'account_type' => 'individual',
                'is_active' => true,
                'otp_verified' => true,
            ]);
            $this->command->info('Created Demo Organization.');
        }

        // 2. Ensure Supplier
        $supplier = Supplier::first();
        if (!$supplier) {
            $supplier = Supplier::create([
                'name' => 'Demo Supplier',
                'email' => 'supplier@demo.com',
                'phone' => '0500000002',
                'password' => Hash::make('password'),
                'account_type' => 'individual',
                'is_active' => true,
                'review_status' => 'approved',
            ]);
            $this->command->info('Created Demo Supplier.');
        }

        // 3. Ensure Product & Variant
        $product = Product::first();
        if (!$product) {
            $product = Product::create([
                'name' => 'Fresh Eggs',
                'description' => 'High quality fresh eggs',
                'product_type' => 'egg',
                'is_active' => true,
            ]);
            $this->command->info('Created Demo Product.');
        }
        
        $variant = Variant::first(); 
        if (!$variant) {
             $variant = Variant::create([
                 'name' => 'Large Tray',
                 'type' => 'tray',
                 'is_active' => true,
             ]);
             $this->command->info('Created Demo Variant.');
        }

        // 4. Ensure Payment Method
        $paymentMethod = PaymentMethod::firstOrCreate(['name' => 'Cash'], ['is_active' => true]);
        
        // 5. Ensure Address
        $address = Address::where('addressable_id', $organization->id)->where('addressable_type', get_class($organization))->first();
        if (!$address) {
            $address = Address::create([
                'addressable_id' => $organization->id,
                'addressable_type' => get_class($organization),
                'name' => 'Main Warehouse',
                'receiver_name' => $organization->full_name ?? 'Admin',
                'phone' => $organization->mobile_number ?? '0500000000',
                'lat' => 24.7136,
                'lang' => 46.6753,
                'description' => 'Riyadh, Saudi Arabia',
                'is_default' => true,
            ]);
        }

        // Create Auctions for each status
        $this->command->info('Creating auctions for all statuses...');
        
        foreach (AuctionStatus::cases() as $index => $status) {
            $auction = Auction::create([
                'organization_id' => $organization->id,
                'organization_type' => get_class($organization),
                'product_type' => 'egg',
                'payment_method_id' => $paymentMethod->id,
                'address_id' => $address->id,
                'delivery_duration' => 3 + $index,
                'notes' => 'Demo Auction for status: ' . $status->label(),
                'status' => $status,
                'created_at' => now()->subDays($index),
            ]);

            AuctionItem::create([
                'auction_id' => $auction->id,
                'product_id' => $product->id,
                'variant_id' => $variant ? $variant->id : null,
                'quantity' => 100 * ($index + 1),
            ]);

            // Determine offer status
            // If status is WAITING_FOR_OFFERS, we might have pending offers or no offers.
            // If status is > WAITING_FOR_OFFER_ACCEPTANCE, the offer is likely accepted (conceptually).
            // But let's simplify: 
            // - WAITING_FOR_OFFERS: Pending offer
            // - WAITING_FOR_OFFER_ACCEPTANCE: Pending offer (waiting for org to accept)
            // - Others: Accepted offer (because the process moved forward)

            if ($status !== AuctionStatus::WAITING_FOR_OFFERS || $index % 2 == 0) {
                 $offerStatus = 'pending';
                 // If the auction has moved past acceptance, the offer should be accepted.
                 if ($status !== AuctionStatus::WAITING_FOR_OFFERS && $status !== AuctionStatus::WAITING_FOR_OFFER_ACCEPTANCE) {
                     $offerStatus = 'accepted';
                 }

                 AuctionOffer::create([
                    'auction_id' => $auction->id,
                    'supplier_id' => $supplier->id,
                    'supplier_type' => get_class($supplier),
                    'price' => 1000.00 * ($index + 1),
                    'notes' => 'Offer for ' . $status->value,
                    'status' => $offerStatus,
                ]);
            }
        }
        
        // Create one extra WAITING_FOR_OFFERS with NO offers
        $emptyAuction = Auction::create([
            'organization_id' => $organization->id,
            'organization_type' => get_class($organization),
            'product_type' => 'egg',
            'payment_method_id' => $paymentMethod->id,
            'address_id' => $address->id,
            'delivery_duration' => 3,
            'notes' => 'Fresh Auction - No Offers Yet',
            'status' => AuctionStatus::WAITING_FOR_OFFERS,
            'created_at' => now(),
        ]);
        
        AuctionItem::create([
            'auction_id' => $emptyAuction->id,
            'product_id' => $product->id,
            'variant_id' => $variant ? $variant->id : null,
            'quantity' => 50,
        ]);

        $this->command->info('Auction Demo Data Seeded Successfully!');
    }
}
