<?php

namespace app\models;

use yii\db\ActiveRecord;

class ContactMessage extends ActiveRecord
{
    public static function tableName()
    {
        return 'contact_message';
    }

    public function rules()
    {
        return [
            [['name', 'email', 'message'], 'required'],
            [['message'], 'string'],
            [['created_at'], 'safe'],
            [['name'], 'string', 'max' => 120],
            [['email', 'subject'], 'string', 'max' => 255],
            ['email', 'email'],
        ];
    }

    public function fields()
    {
        return [
            'id',
            'name',
            'email',
            'subject',
            'message',
            'created_at',
        ];
    }
}
