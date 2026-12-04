<?php

namespace Braincrafted\Bundle\BootstrapBundle\Tests\Util;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use Braincrafted\Bundle\BootstrapBundle\Util\PathUtil;

/**
 * PathUtilTest
 */
#[Group('unit')]
class PathUtilTest extends TestCase
{
    /** @var PathUtil */
    private $util;

    protected function setUp(): void
    {
        $this->util = new PathUtil;
    }

    /**
     * @param $expected string
     * @param $from     string
     * @param $to       string
     *
     */
    #[DataProvider('relativePathProvider')]
    public function testGetRelativePath($expected, $from, $to)
    {
        $this->assertEquals($expected, $this->util->getRelativePath($from, $to));
    }

    /**
     * @return array
     */
    public static function relativePathProvider(): array
    {
        return array(
            array('', '/var/user', '/var/user'),
            array('./foo/a.php', '/var/user/a.php', '/var/user/foo/a.php'),
            array('../bar/a.php', '/var/user/foo/a.php', '/var/user/bar/a.php')
        );
    }
}
