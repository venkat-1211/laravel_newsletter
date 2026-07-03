<?php

namespace App\Repositories;

use App\Models\Body;
use App\Repositories\Interfaces\CommonRepositoryInterface;
use DOMDocument;
use DOMXPath;

class CommonRepository implements CommonRepositoryInterface
{
    public function extractHeaderSidebarBodyFooter($htmlContent)
    {
        // Load HTML into DOMDocument
        $dom = new DOMDocument;
        libxml_use_internal_errors(true);  // Suppress warnings for malformed HTML
        $dom->loadHTML($htmlContent);
        libxml_clear_errors();

        // Create XPath object
        $xpath = new DOMXPath($dom);

        // ✅ Extract Header (Only <h5> tag content)
        $headerNode = $xpath->query("//div[contains(@class, 'border-bottom')]//h5[contains(@class, 'fw-bold')]")->item(0);
        $header = $headerNode ? $dom->saveHTML($headerNode) : '';

        // ✅ Extract Sidebar (Only <li> items)
        $sidebarNodes = $xpath->query("//div[contains(@class, 'col-md-4')]//ul[@class='list-group']/li");
        $sidebar = '';
        foreach ($sidebarNodes as $node) {
            $sidebar .= $dom->saveHTML($node)."\n";
        }

        // ✅ Extract Body (Only <li> items)
        $bodyNodes = $xpath->query("//div[contains(@class, 'col-md-8')]//ul[@class='list-group']/li");
        $body = '';
        foreach ($bodyNodes as $node) {
            $body .= $dom->saveHTML($node)."\n";
        }

        // ✅ Extract Footer (Only <h5> tag content)
        $footerNode = $xpath->query("//div[contains(@class, 'border-top')]//h5[contains(@class, 'text-muted')]")->item(0);
        $footer = $footerNode ? $dom->saveHTML($footerNode) : '';

        return [
            'header' => $header,
            'sidebar' => $sidebar,
            'body' => $body,
            'footer' => $footer,
        ];
    }
}
