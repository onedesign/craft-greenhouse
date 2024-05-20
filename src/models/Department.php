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
 * Department Model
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
class Department extends Model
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
    public $name = '';

    /**
     * @var array
     */
    public $jobs = [];

    /**
     * @var string
     */
    public $parent_id = null;

    /**
     * @var array
     */
    public $child_ids = [];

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
    public function rules(): array
    {
        return [
            ['name', 'string'],
            [['id', 'parent_id'], 'integer'],
            ['jobs', function ($attribute, $params, $validator, $jobs) {
                if(!is_array($jobs)){
                    $this->addError('jobs', 'Jobs must be an array');
                }
            }],
            [['id', 'name'], 'required']
        ];
    }
}
