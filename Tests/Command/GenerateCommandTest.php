<?php

/**
 * This file is part of BraincraftedBootstrapBundle.
 *
 * (c) 2012-2013 by Florian Eckerstorfer
 */

namespace Braincrafted\Bundle\BootstrapBundle\Tests\Command;

use Braincrafted\Bundle\BootstrapBundle\Command\GenerateCommand;
use Mockery as m;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;
use Twig\Environment;

#[Group('unit')]
class GenerateCommandTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    /** @var m\MockInterface&Environment */
    private Environment $twig;

    protected function setUp(): void
    {
        $this->twig = m::mock(Environment::class);
    }

    protected function tearDown(): void
    {
        if (true === file_exists(sprintf('%s/bootstrap.less', __DIR__))) {
            unlink(sprintf('%s/bootstrap.less', __DIR__));
        }
    }

    public function testExecute(): void
    {
        $this->twig
            ->shouldReceive('render')
            ->with(__DIR__.'/bootstrap.html.twig', [
                'variables_file' => './x/variables.less',
                'assets_dir'     => '',
            ])
            ->once()
            ->andReturn('// generated');

        $commandTester = new CommandTester(new GenerateCommand(
            $this->twig,
            [
                'variables_file'     => __DIR__.'/x/variables.less',
                'bootstrap_output'   => __DIR__.'/bootstrap.less',
                'bootstrap_template' => __DIR__.'/bootstrap.html.twig',
            ],
            'less',
            __DIR__
        ));
        $commandTester->execute([]);

        $this->assertSame(Command::SUCCESS, $commandTester->getStatusCode());
        $this->assertMatchesRegularExpression('/Found custom variables file/', $commandTester->getDisplay());
        $this->assertMatchesRegularExpression('/bootstrap\.less/', $commandTester->getDisplay());
        $this->assertStringEqualsFile(__DIR__.'/bootstrap.less', '// generated');
    }

    public function testExecuteNoVariablesFile(): void
    {
        $commandTester = new CommandTester(new GenerateCommand($this->twig, ['variables_file' => null], 'less', __DIR__));
        $commandTester->execute([]);

        $this->assertSame(Command::FAILURE, $commandTester->getStatusCode());
        $this->assertMatchesRegularExpression('/Found no custom variables\.less file/', $commandTester->getDisplay());
    }

    public function testExecuteNoLessFilter(): void
    {
        $commandTester = new CommandTester(new GenerateCommand(
            $this->twig,
            ['variables_file' => __DIR__.'/x/variables.less'],
            'none',
            __DIR__
        ));
        $commandTester->execute([]);

        $this->assertSame(Command::FAILURE, $commandTester->getStatusCode());
        $this->assertMatchesRegularExpression('/configured with "less" or "lessphp"/', $commandTester->getDisplay());
    }

    public function testCommandName(): void
    {
        $command = new GenerateCommand($this->twig, [], 'less', __DIR__);

        $this->assertSame('braincrafted:bootstrap:generate', $command->getName());
    }
}
