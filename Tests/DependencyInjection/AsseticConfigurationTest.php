<?php

namespace Braincrafted\Bundle\BootstrapBundle\Tests\DependencyInjection;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

use Braincrafted\Bundle\BootstrapBundle\DependencyInjection\AsseticConfiguration;

/**
 * AsseticConfigurationTest
 */
#[Group('unit')]
class AsseticConfigurationTest extends TestCase
{
    private AsseticConfiguration $asseticConfig;

    protected function setUp(): void
    {
        $this->asseticConfig = new AsseticConfiguration;
    }

    public function testBuild(): void
    {
        $output = $this->asseticConfig->build(array(
            'css_preprocessor'   => 'less',
            'assets_dir'    => './assets',
            'output_dir'    => './web',
            'jquery_path'   => './assets/jquery.js',
            'customize' => array(
                'variables_file'    => './assets/variables.less',
                'bootstrap_output'  => './assets/bootstrap.less'
            ),
            'icon_prefix'   => 'glyphicon'
        ));

        $this->assertSame(['./assets/bootstrap.less', dirname(__DIR__, 2).'/DependencyInjection/../Resources/less/form.less'], $output['bootstrap_css']['inputs']);
        $this->assertSame(['less'], $output['bootstrap_css']['filters']);
        $this->assertSame('./web/css/bootstrap.css', $output['bootstrap_css']['output']);
        $this->assertSame('./web/js/bootstrap.js', $output['bootstrap_js']['output']);
        $this->assertSame(['./assets/jquery.js'], $output['jquery']['inputs']);
    }

    public function testBuildWithoutLess(): void
    {
        $output = $this->asseticConfig->build(array(
            'css_preprocessor'   => 'none',
            'assets_dir'    => './assets',
            'output_dir'    => './web',
            'jquery_path'   => './assets/jquery.js',
            'icon_prefix'   => 'glyphicon'
        ));

        $this->assertSame(['./assets/dist/css/bootstrap.css'], $output['bootstrap_css']['inputs']);
        $this->assertSame(['cssrewrite'], $output['bootstrap_css']['filters']);
    }
}
