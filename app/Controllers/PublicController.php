<?php
/**
 * MicroLend SaaS - Public Website Controller
 * Front-facing logic for landing pages.
 */

namespace App\Controllers;

class PublicController {
    /**
     * @route /api/public/register
     * POST Handle registration from web and provide secure APK link.
     */
    public function registerCustomer(array $data) {
        // [Logic: Hash pass, Save in `customers` table with registered_via = 'web']
        $tenantId = (int)$data['tenant_id'];
        
        // SECURE REDIRECT WITH DOWNLOAD TOKEN
        $downloadToken = bin2hex(random_bytes(16));
        // [Save downloadToken to settings or cache for verification]
        $apkLink = "/api/v1/download/apk?tenant=" . $tenantId . "&token=" . $downloadToken;

        return json_encode([
            'status' => 'success',
            'message' => 'Registration complete! Welcome to MicroLend.',
            'redirect' => $apkLink,
            'customer_id' => 123
        ]);
    }

    /**
     * @route /api/public/loan-products
     * GET List available products for public marketing.
     */
    public function getMarketingProducts(int $tenantId) {
        $products = [
            ['name' => 'Start-Up Loan', 'max' => 50000, 'cta' => 'Register to Apply'],
            ['name' => 'Emergency Cash', 'max' => 5000, 'cta' => 'Register to Apply']
        ];
        return json_encode($products);
    }
}
