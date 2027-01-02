<?php

namespace Tests;

use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Illuminate\Support\Collection;
use Laravel\Dusk\TestCase as BaseTestCase;
use PHPUnit\Framework\Attributes\BeforeClass;

abstract class DuskTestCase extends BaseTestCase
{
    /**
     * Tables DatabaseTruncation must leave alone between tests: their rows ship with a MIGRATION, so neither the
     * truncation nor DatabaseSeeder puts them back. Emptying navigation_items left every browser test after the
     * first one with no primary nav, which only showed once the served app's 60s nav cache
     * (NavigationManager::CACHE_KEY) expired. A test that edits these rows must restore them itself.
     *
     * @var list<string>
     */
    protected $exceptTables = ['navigation_items'];

    /**
     * Prepare for Dusk test execution.
     */
    #[BeforeClass]
    public static function prepare(): void
    {
        // When DUSK_DRIVER_URL points at an already-running ChromeDriver (our Chrome-enabled CI /
        // docker/dusk image starts the system chromedriver), don't auto-start Dusk's bundled one.
        if (! static::runningInSail() && ! env('DUSK_DRIVER_URL') && ! isset($_ENV['DUSK_DRIVER_URL'])) {
            static::startChromeDriver(['--port=9515']);
        }
    }

    /**
     * Create the RemoteWebDriver instance.
     */
    protected function driver(): RemoteWebDriver
    {
        $options = (new ChromeOptions)->addArguments(collect([
            $this->shouldStartMaximized() ? '--start-maximized' : '--window-size=1920,1080',
            '--disable-search-engine-choice-screen',
            '--disable-smooth-scrolling',
        ])->unless($this->hasHeadlessDisabled(), function (Collection $items) {
            return $items->merge([
                '--disable-gpu',
                '--headless=new',
                '--no-sandbox',            // required to run Chromium as root in a CI/Docker container
                '--disable-dev-shm-usage', // containers ship a tiny /dev/shm; use /tmp instead
            ]);
        })->all());

        // Branded Chrome sends submitted credentials to Google's breach lookup. When the answer is "breached"
        // (the installer journey's disposable root/secret database login is), Chrome opens a native dialog that
        // swallows every later keystroke and click. The answer lands while step 3 is being filled in, so the wait
        // for step 4 times out (NOV-183). Turn off only that lookup, and only in this throwaway test profile.
        $options->setExperimentalOption('prefs', ['profile.password_manager_leak_detection' => false]);

        // Point at a specific Chrome/Chromium binary when provided (the CI image uses system Chromium).
        if ($binary = env('DUSK_CHROME_BINARY')) {
            $options->setBinary($binary);
        }

        return RemoteWebDriver::create(
            $_ENV['DUSK_DRIVER_URL'] ?? env('DUSK_DRIVER_URL') ?? 'http://localhost:9515',
            DesiredCapabilities::chrome()->setCapability(
                ChromeOptions::CAPABILITY, $options
            )
        );
    }
}
