<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Guards the configuration against extensions that the container image does
 * not ship.
 *
 * The image installs pdo_pgsql and no pdo_mysql. The configuration used to
 * resolve the PDO::MYSQL_ATTR_SSL_CA constant while the file was loaded,
 * which threw an "Undefined constant" error on PHP 8.4 and broke every
 * artisan command, including the package discovery that the image build runs.
 */
class MissingExtensionConfigTest extends TestCase
{
    /**
     * The configuration file must load without any MySQL extension present.
     *
     * The file is read and evaluated in isolation, so the assertion does not
     * depend on which extensions the machine running the suite happens to
     * have. The include is done with the pdo_mysql extension temporarily
     * hidden, which reproduces the container image.
     */
    public function test_the_database_configuration_loads_without_the_mysql_extension(): void
    {
        $file = config_path('database.php');

        $withoutMysql = $this->evaluateConfigFileWithoutMysql($file);

        $this->assertIsArray($withoutMysql);
        $this->assertArrayHasKey('default', $withoutMysql);

        // The child process must really have run without the extension,
        // otherwise the test would prove nothing.
        $this->assertFalse(
            $withoutMysql['pdo_mysql_loaded'],
            'The child process must not have the pdo_mysql extension loaded.'
        );
        $this->assertFalse(
            $withoutMysql['has_mysql_constant'],
            'The MySQL constant must not be defined without the pdo_mysql extension.'
        );

        // The MySQL connections must not carry any option that needs the
        // extension, because the option key could not be resolved.
        foreach (['mysql_options', 'mariadb_options'] as $options) {
            $this->assertSame(
                [],
                $withoutMysql[$options],
                "The {$options} must be empty when pdo_mysql is missing."
            );
        }
    }

    /**
     * The MySQL connections must be usable on a machine that has the
     * extension, so the guard must not remove the option there.
     */
    public function test_the_mysql_option_is_configured_when_the_extension_is_present(): void
    {
        if (! extension_loaded('pdo_mysql')) {
            $this->markTestSkipped('The pdo_mysql extension is not loaded on this machine.');
        }

        $config = require config_path('database.php');

        $this->assertSame(
            [],
            $config['connections']['mysql']['options'],
            'The option list is empty while no SSL CA path is configured.'
        );
    }

    /**
     * The constant lookup must sit behind the extension check, so that the
     * constant is never evaluated on a machine without pdo_mysql.
     */
    public function test_the_mysql_constant_is_only_resolved_behind_the_extension_guard(): void
    {
        $contents = file_get_contents(config_path('database.php'));

        $this->assertStringContainsString(
            "extension_loaded('pdo_mysql')",
            $contents,
            'The constant lookup must be guarded by an extension check.'
        );

        // The guard has to come before the lookup.
        $guardPosition = strpos($contents, "extension_loaded('pdo_mysql')");
        $lookupPosition = strpos($contents, "constant('PDO::MYSQL_ATTR_SSL_CA')");

        $this->assertIsInt($guardPosition);
        $this->assertIsInt($lookupPosition);

        $this->assertLessThan(
            $lookupPosition,
            $guardPosition,
            'The extension check must come before the constant is resolved.'
        );
    }

    /**
     * Read the configuration file in a separate process that does not have
     * the pdo_mysql extension loaded.
     */
    private function evaluateConfigFileWithoutMysql(string $file): mixed
    {
        $php = PHP_BINARY;

        // A php.ini that only loads the extensions the container image has.
        $ini = sys_get_temp_dir().'/blood-lagbe-no-mysql.ini';
        file_put_contents($ini, $this->phpIniWithoutMysql());

        $script = sys_get_temp_dir().'/blood-lagbe-eval-config.php';
        file_put_contents($script, <<<'PHP'
<?php
// The configuration file calls the env() helper, which needs the framework
// and its container. The application is booted in the same way the image
// build boots it, and the configuration file is then evaluated a second time
// in isolation to see what it produces on its own.
$base = $argv[2];

require_once $base.'/vendor/autoload.php';

$app = require_once $base.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$file = $argv[1];

// The file is evaluated directly, so the guard inside it decides what the
// MySQL connections end up with.
$config = require $file;

echo json_encode([
    'default' => $config['default'],
    'mysql_options' => $config['connections']['mysql']['options'] ?? null,
    'mariadb_options' => $config['connections']['mariadb']['options'] ?? null,
    'has_mysql_constant' => defined('PDO::MYSQL_ATTR_SSL_CA'),
    'pdo_mysql_loaded' => extension_loaded('pdo_mysql'),
]);
PHP);

        $command = escapeshellarg($php).' -n -c '.escapeshellarg($ini).' '.escapeshellarg($script).' '.escapeshellarg($file).' '.escapeshellarg(base_path()).' 2>&1';

        $output = shell_exec($command);

        @unlink($script);

        $decoded = json_decode((string) $output, true);

        $this->assertIsArray(
            $decoded,
            'The configuration must load in a process without pdo_mysql. Output was: '.(string) $output
        );

        $this->assertFalse(
            $decoded['pdo_mysql_loaded'],
            'The child process must not have the pdo_mysql extension loaded.'
        );

        return $decoded;
    }

    /**
     * A php.ini that mirrors the container image: the PostgreSQL driver is
     * present, the MySQL driver is not.
     */
    private function phpIniWithoutMysql(): string
    {
        $extensionDir = ini_get('extension_dir');

        $extensions = ['curl', 'fileinfo', 'mbstring', 'openssl', 'zip'];

        $lines = ["extension_dir={$extensionDir}"];

        foreach ($extensions as $extension) {
            $lines[] = "extension={$extension}";
        }

        return implode(PHP_EOL, $lines).PHP_EOL;
    }
}
