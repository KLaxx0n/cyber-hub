<?php
declare(strict_types=1);

if (!function_exists('render_prep_guide_button')) {
    function render_prep_guide_button(
        ?array $guide,
        ?array $video = null,
        string $btnClass = '',
        string $labelText = '',
        string $iconClass = 'fa-solid fa-book-open text-red-400 shrink-0',
        bool $showSliders = false
    ): string {
        $attrs = '';
        if ($guide) {
            $gParts = explode('/', (string)$guide['filename']);
            $gName = end($gParts);
            $attrs .= ' data-pdf-url="' . e(url_for('static', ['filename' => $guide['filename']])) . '"';
            $attrs .= ' data-pdf-title="' . e((string)($guide['label'] ?? '')) . '"';
            $attrs .= ' data-pdf-filename="' . e((string)$gName) . '"';
        }
        if ($video) {
            $vParts = explode('/', (string)$video['filename']);
            $vName = end($vParts);
            $posterUrl = !empty($video['poster']) ? url_for('static', ['filename' => $video['poster']]) : '';
            $attrs .= ' data-video-url="' . e(url_for('static', ['filename' => $video['filename']])) . '"';
            $attrs .= ' data-video-poster="' . e($posterUrl) . '"';
            $attrs .= ' data-video-title="' . e((string)($video['label'] ?? '')) . '"';
            $attrs .= ' data-video-filename="' . e((string)$vName) . '"';
            $attrs .= ' data-video-duration="' . e((string)($video['duration'] ?? '')) . '"';
            $attrs .= ' data-video-desc="' . e((string)($video['desc'] ?? '')) . '"';
            $attrs .= ' data-video-chapters="' . json_attr($video['chapters'] ?? []) . '"';
        }

        $sliders = $showSliders ? '<i class="fa-solid fa-sliders text-[10px] text-slate-400 shrink-0"></i>' : '';

        return '<button type="button"' . $attrs . ' onclick="openPdfGuideFromBtn(this)" class="min-w-0 ' . e($btnClass) . '">'
            . '<i class="' . e($iconClass) . '"></i>'
            . '<span>' . e($labelText) . '</span>'
            . $sliders
            . '</button>';
    }
}
