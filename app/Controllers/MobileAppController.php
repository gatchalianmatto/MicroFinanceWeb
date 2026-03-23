<?php
/**
 * MicroLend SaaS - Mobile App Dedicated Logic
 * Actions strictly allowed only within the Android app.
 */

namespace App\Controllers;

class MobileAppController {
    /**
     * @route /api/mobile/login
     * POST Authenticate customer and return JWT.
     */
    public function login(string $email, string $password) {
        // [Logic: Verify credentials]
        $token = \App\Core\Authenticator::generateToken(123, 'customer');

        return json_encode([
            'status' => 'success',
            'token' => $token,
            'customer' => ['name' => 'John Client', 'id' => 123]
        ]);
    }

    /**
     * @route /api/mobile/apply
     * POST Handle loan application from app.
     */
    public function submitLoanApp(int $customerId, int $productId, array $data) {
        // Authenticate via token first
        // INSERT INTO applications (tenant_id, customer_id, loan_product_id, status, form_data)
        
        return json_encode(['status' => 'success', 'application_id' => 99, 'message' => 'Under Review']);
    }

    /**
     * @route /api/mobile/upload
     * POST Secure document upload (ID, Proof of Income).
     */
    public function uploadDocuments(int $applicationId, array $files) {
        // 1. Save files to secure tenant/customer storage
        // 2. Update `applications`.`documents_path` (JSON)
        
        return json_encode(['status' => 'success', 'paths' => ['/docs/tenant_1/id_front.jpg']]);
    }

    /**
     * @route /api/mobile/dashboard
     * GET Fetch active loans and application history.
     */
    public function getCustomerDashboard(int $customerId) {
        // SELECT * FROM applications WHERE customer_id = :customerId
        $apps = [
            ['id' => 99, 'status' => 'review', 'product' => 'Small Biz Loan', 'date' => '2026-03-22']
        ];
        return json_encode(['applications' => $apps]);
    }
}
