<?php

declare(strict_types=1);

namespace App\View\Composers;

use Roots\Acorn\View\Composer;
use App\Services\ButtonService;

/**
 * Class FullWidthCtaComposer
 *
 * Prepares data variables for the blocks.full-width-cta Blade template.
 *
 * @package App\View\Composers
 */
class FullWidthCtaComposer extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array<string>
     */
    protected static $views = [
        'blocks.full-width-cta',
    ];

    /**
     * The button normalization service.
     *
     * @var ButtonService
     */
    protected ButtonService $buttonService;

    /**
     * Create a new composer instance.
     *
     * @param ButtonService $buttonService Dependency-injected service.
     */
    public function __construct(ButtonService $buttonService)
    {
        $this->buttonService = $buttonService;
    }

    /**
     * Data to be passed to the view template.
     *
     * @return array{
     *     title: string,
     *     text: string,
     *     button: array{
     *         label: string,
     *         url: string,
     *         target: string,
     *         rel: string,
     *         is_valid: bool
     *     }
     * }
     */
    public function with(): array
    {
        $title = get_field('title');
        $text = get_field('text');
        
        $buttonData = [
            'label' => get_field('button_label'),
            'url' => get_field('button_url'),
            'open_in_new_tab' => get_field('open_in_new_tab'),
        ];

        return [
            'title' => is_string($title) ? trim($title) : '',
            'text' => is_string($text) ? trim($text) : '',
            'button' => $this->buttonService->normalize($buttonData),
        ];
    }
}
