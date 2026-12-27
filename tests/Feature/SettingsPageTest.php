<?php

namespace Tests\Feature;

use hexa_core\Models\ActivityLog;
use hexa_core\Models\Setting;
use hexa_core\Models\User;
use hexa_core\Services\CredentialService;
use hexa_package_gptzero\Services\GptZeroService;
use Tests\TestCase;

/** The settings page that Core's shared part gives GPTZero, and that the check reads what is saved there. */
final class SettingsPageTest extends TestCase
{
    /** An administrator sees how to get the key, the two switches and the link to the test page; nobody else gets in. */
    public function test_the_page_is_gptzeros_and_never_shows_the_key(): void
    {
        $this->artisan('migrate', ['--force' => true])->assertExitCode(0);
        $this->get('/gptzero/settings')->assertRedirect();
        $this->actingAs($this->user('user'))->get('/gptzero/settings')->assertForbidden();

        app(CredentialService::class)->store('gptzero', 'api_key', 'example-key-123456');
        $this->actingAs($this->user('admin'))->get('/gptzero/settings')->assertOk()->assertDontSee('example-key-123456')
            ->assertSeeInOrder(['GPTZero Settings', 'How to set up GPTZero API Key', 'href="https://app.gptzero.me/api"', '3456', 'Change', 'Enable GPTZero', 'Debug Mode', route('gptzero.raw')], false);
    }

    /** What is switched on the page is what the check reads, and the log says which switch changed. */
    public function test_the_switches_are_what_the_check_reads(): void
    {
        $this->artisan('migrate', ['--force' => true])->assertExitCode(0);
        $this->actingAs($this->user('admin'));
        $check = app(GptZeroService::class);
        $this->assertSame([true, false], [$check->isEnabled(), $check->isDebugMode()]);

        $this->postJson('/gptzero/settings', ['enabled' => '1', 'debug_mode' => '1'])->assertOk();
        $this->assertSame([true, true, '1'], [$check->isEnabled(), $check->isDebugMode(), Setting::getValue('gptzero_debug_mode')]);
        $this->postJson('/gptzero/settings', ['enabled' => '0', 'debug_mode' => '1'])->assertOk();
        $this->assertSame([false, true], [$check->isEnabled(), $check->isDebugMode()]);
        $this->assertSame(['Debug Mode', 'the main switch'], ActivityLog::query()->where('category', 'gptzero')->orderBy('id')->pluck('description')->map(fn (string $line): string => rtrim(explode('Changed: ', $line)[1], '.'))->all());
    }

    /** The test button gives the check's own answer; without a key nothing is sent. */
    public function test_the_test_button_gives_the_checks_answer(): void
    {
        $this->artisan('migrate', ['--force' => true])->assertExitCode(0);
        $this->actingAs($this->user('admin'))->postJson('/gptzero/settings/test')->assertOk()->assertExactJson(['success' => false, 'message' => 'GPTZero API key not configured.']);
    }

    /** A made-up person with this role. */
    private function user(string $role): User
    {
        return User::create(['name' => 'Example '.$role, 'email' => $role.'@example.com', 'password' => bcrypt('example-password'), 'role' => $role]);
    }
}
