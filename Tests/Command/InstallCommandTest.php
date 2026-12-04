<?php

/**
 * This file is part of BraincraftedBootstrapBundle.
 *
 * (c) 2012-2013 by Florian Eckerstorfer
 */

namespace Braincrafted\Bundle\BootstrapBundle\Tests\Command;

use Braincrafted\Bundle\BootstrapBundle\Command\InstallCommand;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;

#[Group('unit')]
class InstallCommandTest extends TestCase
{
    protected function tearDown(): void
    {
        $file = sprintf('%s/fixtures/web/fonts/font1.txt', __DIR__);
        if (true === file_exists($file)) {
            unlink($file);
        }
    }

    public function testExecute(): void
    {
        $commandTester = $this->createCommandTester(
            iconPrefix: 'glyphicon',
            assetsDir: __DIR__.'/fixtures/vendor/twbs/bootstrap',
        );
        $commandTester->execute([]);

        $this->assertSame(Command::SUCCESS, $commandTester->getStatusCode());
        $this->assertMatchesRegularExpression('/Copied icon fonts/', $commandTester->getDisplay());
        $this->assertFileExists(__DIR__.'/fixtures/web/fonts/font1.txt');
    }

    public function testExecuteFontAwesome(): void
    {
        $commandTester = $this->createCommandTester(
            iconPrefix: 'fa',
            fontawesomeDir: __DIR__.'/fixtures/vendor/twbs/bootstrap',
        );
        $commandTester->execute([]);

        $this->assertSame(Command::SUCCESS, $commandTester->getStatusCode());
        $this->assertMatchesRegularExpression('/Copied icon fonts/', $commandTester->getDisplay());
    }

    public function testExecuteSrcNotExists(): void
    {
        $commandTester = $this->createCommandTester(
            iconPrefix: 'glyphicon',
            assetsDir: __DIR__.'/invalid',
        );
        $commandTester->execute([]);

        $this->assertSame(Command::FAILURE, $commandTester->getStatusCode());
        $this->assertMatchesRegularExpression('/does not exist/', $commandTester->getDisplay());
    }

    public function testExecuteInvalidDestDirectory(): void
    {
        $commandTester = $this->createCommandTester(
            iconPrefix: 'glyphicon',
            fontsDir: '/../fonts',
        );
        $commandTester->execute([]);

        $this->assertSame(Command::FAILURE, $commandTester->getStatusCode());
        $this->assertMatchesRegularExpression('/Could not create directory/', $commandTester->getDisplay());
    }

    public function testCommandName(): void
    {
        $this->assertSame('braincrafted:bootstrap:install', (new InstallCommand('glyphicon', '', '', '', ''))->getName());
    }

    private function createCommandTester(
        string $iconPrefix,
        string $fontawesomeDir = '',
        string $assetsDir = '',
        string $cssPreprocessor = '',
        ?string $fontsDir = null,
    ): CommandTester {
        return new CommandTester(new InstallCommand(
            $iconPrefix,
            $fontawesomeDir,
            $assetsDir,
            $cssPreprocessor,
            $fontsDir ?? __DIR__.'/fixtures/web/fonts',
        ));
    }
}
