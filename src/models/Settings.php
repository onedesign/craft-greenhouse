<?php

namespace onedesign\greenhousejobs\models;

class Settings extends \craft\base\Model
{
    /**
     * Token for the job board you'd like to display
     *
     * @var string
     */
    public $jobBoardToken = '';

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['jobBoardToken'], 'required'],
        ];
    }

}
