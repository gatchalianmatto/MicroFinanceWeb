<?php
/**
 * MicroLend SaaS - Core API Controller
 * Handling RESTful endpoints for the Multi-tenant Builder.
 */

namespace App\Controllers;

use App\Services\CalculatorService;
use App\Services\MigrationParserService;

class ApiController {
    /**
     * @route /api/tenant/:id
     * GET Retrieve tenant branding and settings.
     */
    public function getTenant(int $tenantId) {
        $tenant = ['id' => $tenantId, 'name' => 'Agri-Green Rural Coop', 'colors' => ['primary' => '#059669']];
        return json_encode($tenant);
    }

    /**
     * @route /api/pages/:tenant_id
     * GET Retrieve all pages for a tenant.
     */
    public function getPages(int $tenantId) {
        $pages = [['id' => 1, 'title' => 'Home', 'slug' => 'index', 'status' => 'published']];
        return json_encode($pages);
    }

    /**
     * @route /api/applications/submit
     * POST Handle a new loan application submission.
     */
    public function submitApplication(array $data) {
        // Validation: Verify if the requested loan product exists for this tenant
        // INSERT INTO applications (tenant_id, loan_product_id, name, phone, status)
        return json_encode(['status' => 'success', 'message' => 'Application submitted successfully. Reference ID: ' . uniqid('MA-')]);
    }

    /**
     * @route /api/loan-products/calculate
     * GET Calculate expected repayment for a potential loan.
     */
    public function calculateRepayment(float $amount, float $rate, int $months) {
        $calc = new CalculatorService();
        return json_encode($calc->calculate($amount, $rate, $months));
    }

    /**
     * @route /api/migration/ingest
     * POST Capture legacy HTML and start parsing process.
     */
    public function ingestLegacySite(int $tenantId, string $html) {
        $parser = new MigrationParserService();
        $sections = $parser->parseHtml($html);
        
        // Save raw_html and parsed sections to legacy_migrations table.
        return json_encode([
            'tenant_id' => $tenantId,
            'status' => 'parsed',
            'sections_detected' => count($sections),
            'preview_sections' => array_slice($sections, 0, 3) 
        ]);
    }

    /**
     * @route /api/preview/:page_id
     * GET Render the page content in draft mode.
     */
    public function getPreview(int $pageId) {
        // Fetch sections where status = 'draft' or the most recent version.
        $previewData = [
             'page_id' => $pageId,
             'sections' => [
                 ['type' => 'hero', 'content' => ['tagline' => 'Fresh Draft Content']]
             ]
        ];
        return json_encode($previewData);
    }
}
