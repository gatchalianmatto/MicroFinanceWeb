<?php
/**
 * MicroLend SaaS - Legacy Website Migration Service
 * Logic for parsing raw HTML into structured sections.
 */

namespace App\Services;

use DOMDocument;
use DOMXPath;

class MigrationParserService {
    /**
     * Parse raw HTML content into a structured list of components.
     * 
     * @param string $html Raw HTML to parse
     * @return array List of structured sections
     */
    public function parseHtml(string $html): array {
        $sections = [];
        $dom = new DOMDocument();
        @$dom->loadHTML($html);
        $xpath = new DOMXPath($dom);

        // 1. EXTRACT HEADINGS (H1, H2) -> Hero/Title Sections
        $headings = $xpath->query('//h1 | //h2');
        foreach ($headings as $index => $heading) {
            $sections[] = [
                'type' => 'title_section',
                'order_index' => $index,
                'content' => [
                    'text' => trim($heading->nodeValue),
                    'level' => $heading->nodeName
                ]
            ];
        }

        // 2. EXTRACT PARAGRAPHS -> Content Sections
        $paragraphs = $xpath->query('//p');
        foreach ($paragraphs as $index => $p) {
            if (strlen(trim($p->nodeValue)) > 20) {
                 $sections[] = [
                    'type' => 'content_section',
                    'order_index' => count($sections),
                    'content' => [
                        'text' => trim($p->nodeValue)
                    ]
                ];
            }
        }

        // 3. EXTRACT IMAGES -> Media Sections
        $images = $xpath->query('//img');
        foreach ($images as $index => $img) {
            $sections[] = [
                 'type' => 'media_block',
                 'order_index' => count($sections),
                 'content' => [
                     'src' => $img->getAttribute('src'),
                     'alt' => $img->getAttribute('alt')
                 ]
            ];
        }

        return $sections;
    }

    /**
     * Map old page URLs to new system slugs for 301 redirects.
     */
    public function generateRedirectMap(int $tenantId, array $urls): array {
        $map = [];
        foreach ($urls as $old => $new) {
             $map[] = [
                'tenant_id' => $tenantId,
                'old_path' => $old,
                'new_slug' => $new,
                'type' => 301
             ];
        }
        return $map;
    }
}
