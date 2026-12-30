<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/receipt-branding.php';

/**
 * Puts the church letterhead on a complete report document, for PDFs (Dompdf) and for pages printed from the browser:
 * logo, church name and subtitle at the top, a faint logo behind every page, and in PDFs the church name and page
 * number at the bottom of every page. The standard purple and gold become the theme colours chosen in Settings.
 */
function report_brand_html(string $html): string
{
    global $conn;
    $brand = receipt_brand($conn);
    $theme = site_brand();
    $colour = static fn(string $key, string $default): string => preg_match('/^#[0-9a-fA-F]{6}$/', $theme[$key]) ? $theme[$key] : $default;
    $primary = $colour('primary', '#4a1e8f');
    $secondary = $colour('secondary', '#d4a017');
    $html = str_ireplace(['#4a1e8f', '#d4a017'], [$primary, $secondary], $html);

    $e = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    $logo = $brand['logo'] !== '' ? '<td class="report-brand-logo"><img src="' . $brand['logo'] . '" alt=""></td>' : '';
    $subtitle = $brand['subtitle'] !== '' ? '<div class="report-brand-subtitle">' . $e($brand['subtitle']) . '</div>' : '';
    // A table, because Dompdf has no flexbox. The fixed parts repeat on every page.
    $letterhead = receipt_watermark_html($conn)
        . '<div class="report-brand-footer">' . $e($brand['name']) . ' &nbsp;|&nbsp; Page <span class="report-brand-page"></span></div>'
        . '<table class="report-brand-header"><tr>' . $logo . '<td><div class="report-brand-name">' . $e($brand['name']) . '</div>' . $subtitle . '</td></tr></table>';
    $styles = '<style>' . receipt_brand_css()
        . 'table.report-brand-header{width:100%;table-layout:auto;border-collapse:collapse;margin:0 0 14px;border:0;border-bottom:3px solid ' . $primary . '}'
        . 'table.report-brand-header td{border:0;padding:0 0 9px;background:none;text-align:left;vertical-align:middle}'
        . 'table.report-brand-header td.report-brand-logo{width:78px}'
        . '.report-brand-logo img{height:58px;width:auto;max-width:none}'
        . '.report-brand-name{font-size:19px;line-height:1.2;font-weight:bold;color:' . $primary . '}'
        . '.report-brand-subtitle{font-size:11px;color:#555;margin-top:3px}'
        . '.report-brand-footer{display:none}'
        . '@media dompdf{@page{margin-bottom:46px}'
        . '.report-brand-footer{display:block;position:fixed;bottom:-26px;left:0;right:0;text-align:center;font-size:8px;color:#666}'
        . '.report-brand-page:after{content:counter(page)}}</style>';

    if (stripos($html, '</head>') !== false) $html = substr_replace($html, $styles, stripos($html, '</head>'), 0);
    if (preg_match('~<body[^>]*>~i', $html, $body, PREG_OFFSET_CAPTURE)) {
        $html = substr_replace($html, $letterhead, $body[0][1] + strlen($body[0][0]), 0);
    }
    return $html;
}
