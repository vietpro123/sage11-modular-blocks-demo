<?php

declare(strict_types=1);

namespace App\Fields\Partials;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Partial;

/**
 * Class Button
 *
 * Defines a reusable button field configuration using ACF Composer.
 *
 * @package App\Fields\Partials
 */
class Button extends Partial
{
    /**
     * The partial field group.
     *
     * @return Builder
     */
    public function fields(): Builder
    {
        $button = Builder::make('button');

        $button
            ->addText('button_label', [
                'label' => __('Button Label', 'vietwebdev'),
                'instructions' => __('Enter the text to display on the button.', 'vietwebdev'),
                'required' => 1,
                'wrapper' => [
                    'width' => '40%',
                ],
            ])
            ->addUrl('button_url', [
                'label' => __('Button URL', 'vietwebdev'),
                'instructions' => __('Enter the link destination URL.', 'vietwebdev'),
                'required' => 1,
                'wrapper' => [
                    'width' => '40%',
                ],
            ])
            ->addTrueFalse('open_in_new_tab', [
                'label' => __('Open In New Tab', 'vietwebdev'),
                'instructions' => __('Should the link open in a new browser tab?', 'vietwebdev'),
                'default_value' => 0,
                'ui' => 1,
                'wrapper' => [
                    'width' => '20%',
                ],
            ]);

        return $button;
    }
}
