<?php

/**
 * This file is part of BraincraftedBootstrapBundle.
 *
 * (c) 2012-2013 by Florian Eckerstorfer
 */

namespace Braincrafted\Bundle\BootstrapBundle\Command;

use Braincrafted\Bundle\BootstrapBundle\Util\PathUtil;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Twig\Environment;

/**
 * GenerateCommand
 *
 * @package    BraincraftedBootstrapBundle
 * @subpackage Command
 * @author     Florian Eckerstorfer <florian@eckerstorfer.co>
 * @copyright  2012-2013 Florian Eckerstorfer
 * @license    http://opensource.org/licenses/MIT The MIT License
 * @link       http://bootstrap.braincrafted.com BraincraftedBootstrapBundle
 */
#[AsCommand(name: 'braincrafted:bootstrap:generate', description: 'Generates a custom bootstrap.less')]
class GenerateCommand extends Command
{
    private readonly PathUtil $pathUtil;

    /**
     * @param array<string, mixed> $customize Value of the "braincrafted_bootstrap.customize" parameter
     */
    public function __construct(
        private readonly Environment $twig,
        private readonly array $customize,
        private readonly string $cssPreprocessor,
        private readonly string $assetsDir,
    ) {
        $this->pathUtil = new PathUtil();

        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $config = $this->customize;

        if (!isset($config['variables_file'])) {
            $output->writeln('<error>Found no custom variables.less file.</error>');

            return Command::FAILURE;
        }

        if ('less' !== $this->cssPreprocessor && 'lessphp' !== $this->cssPreprocessor) {
            $output->writeln(
                '<error>Bundle must be configured with "less" or "lessphp" to generated bootstrap.less</error>'
            );

            return Command::FAILURE;
        }

        $output->writeln('<comment>Found custom variables file. Generating...</comment>');
        $this->executeGenerateBootstrap($config);
        $output->writeln(sprintf('Saved to <info>%s</info>', $config['bootstrap_output']));

        return Command::SUCCESS;
    }

    /**
     * @param array<string, mixed> $config
     */
    protected function executeGenerateBootstrap(array $config): void
    {
        // In the template for bootstrap.less we need the path where Bootstraps .less files are stored and the path
        // to the variables.less file.
        // Absolute path do not work in LESSs import statement, we have to calculate the relative ones

        $lessDir = $this->pathUtil->getRelativePath(
            dirname($config['bootstrap_output']),
            $this->assetsDir
        );
        $variablesDir = $this->pathUtil->getRelativePath(
            dirname($config['bootstrap_output']),
            dirname($config['variables_file'])
        );
        $variablesFile = sprintf(
            '%s%s%s',
            $variablesDir,
            strlen($variablesDir) > 0 ? '/' : '',
            basename($config['variables_file'])
        );

        // We can now use Twig to render the bootstrap.less file and save it
        $content = $this->twig->render(
            $config['bootstrap_template'],
            [
                'variables_file' => $variablesFile,
                'assets_dir'     => $lessDir,
            ]
        );
        file_put_contents($config['bootstrap_output'], $content);
    }
}
