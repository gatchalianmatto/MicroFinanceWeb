<?php
/**
 * MicroLend SaaS - Mobile App Dedicated API Controller
 * Optimized for Android App consumption.
 */

namespace App\Controllers;

class MobileApiController {
    /**
     * @route /api/mobile/home
     * GET Fetch dynamic home content for the app.
     */
    public function getHome(int $tenantId) {
        $homeData = [
            'tenant' => ['id' => $tenantId, 'name' => 'Agri-Green Rural Coop'],
            'banner' => 'https://via.placeholder.com/600x300?text=Farm+Loans+Now',
            'sections' => [
                ['id' => 1, 'type' => 'grid', 'title' => 'Our Fast Loans'],
                ['id' => 2, 'type' => 'cta', 'title' => 'Apply In 5 Minutes']
            ]
        ];
        return json_encode($homeData);
    }

    /**
     * @route /api/mobile/loan-products
     * GET List all available micro-credit products.
     */
    public function getLoanProducts(int $tenantId) {
        // SELECT * FROM loan_products WHERE tenant_id = :tenantId
        $products = [
            ['id' => 1, 'name' => 'Swift Crop Loan', 'max_amount' => 50000, 'interest' => '2%'],
            ['id' => 2, 'name' => 'Livestock Advance', 'max_amount' => 30000, 'interest' => '2.5%']
        ];
        return json_encode($products);
    }

    /**
     * @route /api/mobile/apply
     * POST Receive loan application from Mobile App.
     */
    public function submitApplication(array $data) {
        // Validation: Verify auth_token and tenant_id match.
        // INSERT INTO applications (tenant_id, loan_product_id, name, phone, email, source) 
        // SOURCE = 'mobile_app'
        return json_encode(['status' => 'success', 'ref_no' => 'APP-' . date('Ymd-His')]);
    }

    /**
     * @route /api/mobile/branches
     * GET Nearest branch directory for Google Maps integration.
     */
    public function getBranches(int $tenantId) {
        // SELECT * FROM branches WHERE tenant_id = :tenantId
        $branches = [
            ['id' => 101, 'name' => 'Cebu South Branch', 'lat' => 10.29, 'lng' => 123.89, 'phone' => '+63 912 345 6789']
        ];
        return json_encode($branches);
    }
}
