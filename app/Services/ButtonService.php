<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Class ButtonService
 *
 * Normalizes button fields and generates accessibility-compliant HTML attributes.
 *
 * @package App\Services
 */
class ButtonService
{
    /**
     * Normalize the button fields into a structured, safe array format.
     *
     * @param array{
     *     label?: string|null,
     *     url?: string|null,
     *     open_in_new_tab?: bool|null
     * } $data Raw ACF field data.
     * @return array{
     *     label: string,
     *     url: string,
     *     target: string,
     *     rel: string,
     *     is_valid: bool
     * } Normalized button data.
     */
    public function normalize(array $data): array
    {
        $label = trim($data['label'] ?? '');
        $url = trim($data['url'] ?? '');
        $openInNewTab = (bool) ($data['open_in_new_tab'] ?? false);

        // A button is valid if it has at least a URL and label
        $isValid = !empty($url) && !empty($label);

        // Safe fallbacks
        $url = $isValid ? esc_url($url) : '#';
        $label = esc_html($label ?: __('Learn More', 'vietwebdev'));

        $target = $openInNewTab ? '_blank' : '_self';
        $rel = $openInNewTab ? 'noopener noreferrer' : '';

        return [
            'label' => $label,
            'url' => $url,
            'target' => $target,
            'rel' => $rel,
            'is_valid' => $isValid,
        ];
    }
}
