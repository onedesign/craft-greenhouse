<?php
/**
 * greenhouse-jobs plugin for Craft CMS 3.x
 *
 * API integration with greenhouse.io
 *
 * @link      https://github.com/onedesign
 * @copyright Copyright (c) 2021 One Design
 */

namespace onedesign\greenhousejobstests\unit;

use Codeception\Test\Unit;
use UnitTester;
use Craft;
use onedesign\greenhousejobs\Greenhousejobs;

/**
 * ExampleUnitTest
 *
 *
 * @author    One Design
 * @package   Greenhousejobs
 * @since     1.0.0
 */
class ExampleUnitTest extends Unit
{
    // Properties
    // =========================================================================

    /**
     * @var UnitTester
     */
    protected $tester;

    // Public methods
    // =========================================================================

    // Tests
    // =========================================================================

    /**
     *
     */
    public function testPluginInstance()
    {
        $this->assertInstanceOf(
            Greenhousejobs::class,
            Greenhousejobs::$plugin
        );
    }

    /**
     *
     */
    public function testCraftEdition()
    {
        Craft::$app->setEdition(Craft::Pro);

        $this->assertSame(
            Craft::Pro,
            Craft::$app->getEdition()
        );
    }
}
