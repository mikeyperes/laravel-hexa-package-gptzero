<?php

declare(strict_types=1);

namespace hexa_package_gptzero\Http\Controllers;

use hexa_core\Library\ServiceSettings\ServiceSettingsController;
use hexa_package_gptzero\Services\SettingsService;

/** GPTZero's settings page, saving and test button: Core's shared ones, with GPTZero's settings. */
final class SettingsController extends ServiceSettingsController
{
    /** Gives Core's page GPTZero's settings. */
    public function __construct(SettingsService $settings)
    {
        parent::__construct($settings);
    }
}
