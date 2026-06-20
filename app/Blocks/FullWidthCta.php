<?php

declare(strict_types=1);

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use Log1x\AcfComposer\Builder;
use App\Fields\Partials\Button;

/**
 * Class FullWidthCta
 *
 * Gutenberg Full Width CTA Block registration and field group configuration.
 *
 * @package App\Blocks
 */
class FullWidthCta extends Block
{
    /**
     * The block name.
     *
     * @var string
     */
    public $name = 'Full Width CTA';

    /**
     * The block slug.
     *
     * @var string
     */
    public $slug = 'full-width-cta';

    /**
     * The block description.
     *
     * @var string
     */
    public $description = 'A clean and professional call-to-action block designed with responsive container layouts.';

    /**
     * The block category.
     *
     * @var string
     */
    public $category = 'formatting';

    /**
     * The block icon.
     *
     * @var string
     */
    public $icon = 'megaphone';

    /**
     * The block keywords.
     *
     * @var array<string>
     */
    public $keywords = ['cta', 'call-to-action', 'button', 'banner'];

    /**
     * The block field group.
     *
     * @return array<string, mixed>
     */
    public function fields(): array
    {
        $fields = Builder::make('full_width_cta');

        $fields
            ->addText('title', [
                'label' => __('Title', 'vietwebdev'),
                'instructions' => __('Enter the heading for the call to action.', 'vietwebdev'),
                'required' => 1,
            ])
            ->addTextarea('text', [
                'label' => __('Text', 'vietwebdev'),
                'instructions' => __('Enter the body text for the call to action.', 'vietwebdev'),
                'rows' => 3,
            ])
            ->addPartial(Button::class);

        return $fields->build();
    }

    /**
     * View Composer is used to pass data to the view template.
     * Returning an empty array here ensures separation of concerns.
     *
     * @return array<string, mixed>
     */
    public function with(): array
    {
        return [];
    }
}
