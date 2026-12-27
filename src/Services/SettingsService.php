<?php

declare(strict_types=1);

namespace hexa_package_gptzero\Services;

use hexa_core\Library\ServiceSettings\ServiceSettings;

/** GPTZero's settings: how to get its key, its two switches and its connection test, kept by Core's shared settings. */
final class SettingsService extends ServiceSettings
{
    /** Names the service, what it needs and its test. */
    public function __construct(GptZeroService $gptzero)
    {
        parent::__construct(
            slug: 'gptzero',
            title: 'GPTZero',
            intro: 'Says how likely it is that AI wrote a text. While it is on, it is included in pipeline AI detection scans.',
            test: $gptzero->testConnection(...),
            credential: ['key' => 'api_key', 'label' => 'GPTZero API Key', 'help' => 'Get your API key from app.gptzero.me/api after creating an account.'],
            extraView: 'gptzero::settings.links',
            steps: [
                'Create an account at [app.gptzero.me](https://app.gptzero.me).',
                'Go to the [API dashboard](https://app.gptzero.me/api) and generate your API key. Docs: [gptzero.stoplight.io](https://gptzero.stoplight.io/).',
            ],
            switches: ['debug_mode' => ['label' => 'Debug Mode', 'help' => 'Sends only first 3 sentences to save API credits.']],
        );
    }
}
