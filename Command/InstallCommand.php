<?php

namespace Braincrafted\Bundle\BootstrapBundle\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Filesystem\Exception\IOException;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Finder\Finder;

/**
 * InstallCommand
 *
 * @package    BraincraftedBootstrapBundle
 * @subpackage Command
 * @author     Florian Eckerstorfer <florian@eckerstorfer.co>
 * @copyright  2012-2013 Florian Eckerstorfer
 * @license    http://opensource.org/licenses/MIT The MIT License
 * @link       http://bootstrap.braincrafted.com BraincraftedBootst
 */
#[AsCommand(name: 'braincrafted:bootstrap:install', description: 'Installs the icon font')]
class InstallCommand extends Command
{
    public function __construct(
        private readonly string $iconPrefix,
        private readonly string $fontawesomeDir,
        private readonly string $assetsDir,
        private readonly string $cssPreprocessor,
        private readonly string $fontsDir,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $destDir = $this->getDestDir();

        $finder = new Finder();
        $fs = new Filesystem();

        try {
            $fs->mkdir($destDir);
        } catch (IOException) {
            $output->writeln(sprintf('<error>Could not create directory %s.</error>', $destDir));

            return Command::FAILURE;
        }

        $srcDir = $this->getSrcDir();
        if (false === file_exists($srcDir)) {
            $output->writeln(sprintf(
                '<error>Fonts directory "%s" does not exist. Did you install twbs/bootstrap? '.
                'If you used something other than Composer you need to manually change the path in '.
                '"braincrafted_bootstrap.assets_dir". If you want to use Font Awesome you need to install the font and change the option "braincrafted_bootstrap.fontawesome_dir".</error>',
                $srcDir
            ));

            return Command::FAILURE;
        }
        $finder->files()->in($srcDir);

        foreach ($finder as $file) {
            $dest = sprintf('%s/%s', $destDir, $file->getBasename());
            try {
                $fs->copy($file->getPathname(), $dest);
            } catch (IOException) {
                $output->writeln(sprintf('<error>Could not copy %s</error>', $file->getBasename()));

                return Command::FAILURE;
            }
        }

        $output->writeln(sprintf('Copied icon fonts to <comment>%s</comment>.', $destDir));

        return Command::SUCCESS;
    }

    protected function getSrcDir(): string
    {
        if ('fa' === $this->iconPrefix) {
            return sprintf('%s/fonts', $this->fontawesomeDir);
        }

        return sprintf(
            '%s/%s',
            $this->assetsDir,
            // Sass version stores fonts in a different directory
            in_array($this->cssPreprocessor, ['sass', 'scssphp'], true) ? 'fonts/bootstrap' : 'fonts'
        );
    }

    protected function getDestDir(): string
    {
        return $this->fontsDir;
    }
}
