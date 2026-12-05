<?php
declare(strict_types=1);

namespace App\Command;

use App\Console\DemoInstaller;
use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\Core\Configure;
use Cake\Database\Driver\Mysql;
use Cake\Datasource\ConnectionManager;
use Cake\Utility\Security;

final class DemoInstallCommand extends Command
{
    public static function defaultName(): string
    {
        return 'demo install';
    }

    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return parent::buildOptionParser($parser)
            ->setDescription('Initialize a fresh CakeStart demo application.')
            ->addOption('resume', ['boolean' => true, 'help' => 'Resume or repeat setup on the same demo database only.']);
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $salt = trim(Security::getSalt());
        if ($salt === '' || $salt === '__SALT__') {
            $io->error('Configure a unique Security.salt before installation.');
            return static::CODE_ERROR;
        }
        if (!DemoInstaller::isBaseUrl((string)Configure::read('App.fullBaseUrl'))) {
            $io->error('Configure App.fullBaseUrl with the actual HTTP(S) website URL first.');
            return static::CODE_ERROR;
        }
        if (!function_exists('proc_open')) {
            $io->error('proc_open is unavailable. Use the three manual installation commands.');
            return static::CODE_ERROR;
        }

        try {
            $db = ConnectionManager::get('default');
            if (!$db->getDriver() instanceof Mysql) {
                $io->error('Demo setup requires MySQL or MariaDB.');
                return static::CODE_ERROR;
            }
            $tables = $db->execute('SHOW FULL TABLES')->fetchAll('num');
        } catch (\Throwable) {
            $io->error('Database connection or inspection failed. Check config/app_local.php and permissions.');
            return static::CODE_ERROR;
        }

        if ($tables !== []) {
            if (!$args->getOption('resume')) {
                $io->error('The database is not empty. Use --resume only for the same demo installation.');
                return static::CODE_ERROR;
            }
            $allowed = [
                'cake_migrations', 'cake_seeds', 'cs_roles', 'cs_permissions', 'cs_users',
                'cs_roles_permissions', 'cs_users_permissions', 'cs_layouts', 'cs_sections',
                'cs_section_cells', 'cs_sessions', 'cs_login_attempts', 'products', 'news',
            ];
            if (array_diff(array_column($tables, 0), $allowed) !== []
                || !in_array('cake_migrations', array_column($tables, 0), true)
                || array_diff(array_column($tables, 1), ['BASE TABLE']) !== []
            ) {
                $io->error('Unexpected database objects. Inspect the database before resuming.');
                return static::CODE_ERROR;
            }
        }

        // Separate CLI processes preserve the already tested installation sequence.
        foreach ([
            ['cakestart', 'install'],
            ['migrations', 'migrate'],
            ['seeds', 'run', 'DemoSeed'],
        ] as $command) {
            $process = proc_open(
                [PHP_BINARY, ROOT . '/bin/cake.php', ...$command],
                [0 => STDIN, 1 => STDOUT, 2 => STDERR],
                $pipes,
                ROOT,
                null,
                ['bypass_shell' => true],
            );
            if (!is_resource($process) || proc_close($process) !== 0) {
                $io->error('Setup stopped at: ' . implode(' ', $command) . '. Review the error before resuming.');
                return static::CODE_ERROR;
            }
        }

        $io->success('CakeStart Demo installed.');
        $io->out('Website: ' . Configure::read('App.fullBaseUrl'));
        return static::CODE_SUCCESS;
    }
}
