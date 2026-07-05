<?php

namespace frontend\models;

use yii\db\ActiveRecord;

class ActivityLog extends ActiveRecord
{
    public static function tableName()
    {
        return 'activity_log';
    }
}