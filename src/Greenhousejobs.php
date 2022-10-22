<?php

/**
 * greenhouse-jobs plugin for Craft CMS 3.x
 *
 * API integration with greenhouse.io
 *
 * @link      https://github.com/onedesign
 * @copyright Copyright (c) 2021 One Design
 */

namespace onedesign\greenhousejobs;

use craft\events\RegisterComponentTypesEvent;
use craft\events\RegisterUrlRulesEvent;
use craft\helpers\UrlHelper;
use craft\services\Elements;
use craft\services\Utilities;
use craft\web\UrlManager;
use onedesign\greenhousejobs\behaviors\CraftVariableBehavior;
use onedesign\greenhousejobs\elements\Job;
use onedesign\greenhousejobs\services\Api;
use onedesign\greenhousejobs\services\Greenhouse as GreenhouseService;
use onedesign\greenhousejobs\utilities\SyncUtility;
use onedesign\greenhousejobs\variables\GreenhousejobsVariable;
use onedesign\greenhousejobs\models\Settings;

use Craft;
use craft\base\Plugin;
use craft\web\twig\variables\CraftVariable;
use onedesign\greenhousejobs\variables\GreenhouseVariable;
use yii\base\Event;

/**
 * Craft plugins are very much like little applications in and of themselves. We’ve made
 * it as simple as we can, but the training wheels are off. A little prior knowledge is
 * going to be required to write a plugin.
 *
 * For the purposes of the plugin docs, we’re going to assume that you know PHP and SQL,
 * as well as some semi-advanced concepts like object-oriented programming and PHP namespaces.
 *
 * https://docs.craftcms.com/v3/extend/
 *
 * @author    One Design
 * @package   Greenhousejobs
 * @since     1.0.0
 *
 * @property  GreenhouseService $greenhouse
 * @property  Settings $settings
 * @property Api $api
 * @method    Settings getSettings()
 */
class Greenhousejobs extends Plugin
{
    // Static Properties
    // =========================================================================

    /**
     * Static property that is an instance of this plugin class so that it can be accessed via
     * Greenhousejobs::$plugin
     *
     * @var Greenhousejobs
     */
    public static $plugin;

    // Public Properties
    // =========================================================================

    /**
     * To execute your plugin’s migrations, you’ll need to increase its schema version.
     *
     * @var string
     */
    public $schemaVersion = '1.1.0';

    /**
     * Set to `true` if the plugin should have a settings view in the control panel.
     *
     * @var bool
     */
    public $hasCpSettings = true;

    /**
     * Set to `true` if the plugin should have its own section (main nav item) in the control panel.
     *
     * @var bool
     */
    public $hasCpSection = true;

    // Public Methods
    // =========================================================================

    /**
     * Set our $plugin static property to this class so that it can be accessed via
     * Greenhousejobs::$plugin
     *
     * Called after the plugin class is instantiated; do any one-time initialization
     * here such as hooks and events.
     *
     * If you have a '/vendor/autoload.php' file, it will be loaded for you automatically;
     * you do not need to load it in your init() method.
     *
     */
    public function init()
    {
        parent::init();
        self::$plugin = $this;

        $this->setComponents([
            'api' => Api::class,
            'greenhouse' => GreenhouseService::class
        ]);

        // Register our variables
        Event::on(
            CraftVariable::class,
            CraftVariable::EVENT_INIT,
            function(Event $event) {
                /** @var CraftVariable $variable */
                $variable = $event->sender;
                $variable->set('greenhouse', GreenhouseVariable::class);
            }
        );

        Event::on(
            Utilities::class,
            Utilities::EVENT_REGISTER_UTILITY_TYPES,
            function(RegisterComponentTypesEvent $event) {
                $event->types[] = SyncUtility::class;
            }
        );

        // Register CP URL Rules
        Event::on(
            UrlManager::class,
            UrlManager::EVENT_REGISTER_CP_URL_RULES,
            function(RegisterUrlRulesEvent $event) {
                $event->rules = array_merge($event->rules, [
                    'jobs' => 'greenhouse-jobs/jobs/index',
                ]);
            }
        );


        // Register custom element
        Event::on(
            Elements::class,
            Elements::EVENT_REGISTER_ELEMENT_TYPES,
            function(RegisterComponentTypesEvent $event) {
                $event->types[] = Job::class;
            }
        );

        Event::on(
            CraftVariable::class,
            CraftVariable::EVENT_INIT,
            function(Event $e) {
                /** @var CraftVariable $variable */
                $variable = $e->sender;

                // Attach a behavior:
                $variable->attachBehaviors([
                    CraftVariableBehavior::class,
                ]);
            }
        );


        /**
         * Logging in Craft involves using one of the following methods:
         *
         * Craft::trace(): record a message to trace how a piece of code runs. This is mainly for development use.
         * Craft::info(): record a message that conveys some useful information.
         * Craft::warning(): record a warning message that indicates something unexpected has happened.
         * Craft::error(): record a fatal error that should be investigated as soon as possible.
         *
         * Unless `devMode` is on, only Craft::warning() & Craft::error() will log to `craft/storage/logs/web.log`
         *
         * It's recommended that you pass in the magic constant `__METHOD__` as the second parameter, which sets
         * the category to the method (prefixed with the fully qualified class name) where the constant appears.
         *
         * To enable the Yii debug toolbar, go to your user account in the AdminCP and check the
         * [] Show the debug toolbar on the front end & [] Show the debug toolbar on the Control Panel
         *
         * http://www.yiiframework.com/doc-2.0/guide-runtime-logging.html
         */
        Craft::info(
            Craft::t(
                'greenhouse-jobs',
                '{name} plugin loaded',
                ['name' => $this->name]
            ),
            __METHOD__
        );
    }

    /**
     * @inheritdoc
     */
    public function getCpNavItem()
    {
        $item = parent::getCpNavItem();
        $item['subnav'] = [
            'jobs' => [
                'label' => 'Jobs',
                'url' => 'greenhouse-jobs/jobs'
            ],
            'departments' => [
                'label' => 'Departments',
                'url' => 'greenhouse-jobs/departments'
            ],
            'utilities' => [
                'label' => 'Utilities',
                'url' => UrlHelper::cpUrl('utilities/greenhouse-jobs')
            ],
        ];

        if (Craft::$app->config->general->allowAdminChanges) {
            $item['subnav']['settings'] = [
                'label' => 'Settings',
                'url' => 'settings/plugins/greenhouse-jobs'
            ];
        }

        return $item;
    }

    /**
     * @inheritdoc
     */
    protected function createSettingsModel()
    {
        return new Settings();
    }

    /**
     * @return string|null
     * @throws \Twig\Error\LoaderError
     * @throws \Twig\Error\RuntimeError
     * @throws \Twig\Error\SyntaxError
     * @throws \yii\base\Exception
     */
    protected function settingsHtml()
    {
        return \Craft::$app->getView()->renderTemplate(
            'greenhouse-jobs/settings',
            ['settings' => $this->getSettings()]
        );
    }
}
