<?php

/**
 * greenhouse-jobs plugin for Craft CMS 3.x
 *
 * API integration with greenhouse.io
 *
 * @link      https://github.com/onedesign
 * @copyright Copyright (c) 2021 One Design
 */

namespace onedesign\greenhousejobs\models;

use onedesign\greenhousejobs\Greenhousejobs;

use Craft;
use craft\base\Model;
use DateTime;

/**
 * Job Model
 *
 * Models are containers for data. Just about every time information is passed
 * between services, controllers, and templates in Craft, it’s passed via a model.
 *
 * https://craftcms.com/docs/plugins/models
 *
 * @author    One Design
 * @package   Greenhousejobs
 * @since     1.0.0
 */
class JobResponse extends Model
{
    // Public Properties
    // =========================================================================

    /**
     * @var string
     */
    public $id = '';

    /**
     * @var string
     */
    public $title = '';

    /**
     * @var string
     */
    public $applicationUrl = '';

    /**
     * @var string
     */
    public $locationName = '';

    /**
     * @var string
     */
    public $content = '';

    /**
     * @var string|null
     */
    public $updatedAt = null;

    // Public Methods
    // =========================================================================

    /**
     * Returns the validation rules for attributes.
     *
     * Validation rules are used by [[validate()]] to check if attribute values are valid.
     * Child classes may override this method to declare different validation rules.
     *
     * More info: http://www.yiiframework.com/doc-2.0/guide-input-validation.html
     *
     * @return array
     */
    public function rules()
    {
        return [
            [
                'updatedAt', function($attribute, $params, $validator, $current) {
                if (!$current instanceof DateTime && !is_null($current)) {
                    $this->addError('updatedAt', 'Updated At must be an instance of DateTime or null');
                }
            }
            ],
            ['applicationUrl', 'url'],
            [['title', 'content', 'locationName'], 'string'],
            ['id', 'integer'],
            [['applicationUrl', 'title', 'id', 'updatedAt'], 'required']
        ];
    }
}
