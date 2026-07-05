<?php

namespace frontend\models;

use Yii;

/**
 * This is the model class for table "loan_types".
 *
 * @property int $type_id
 * @property string $loan_name
 * @property float $interest_rate
 *
 * @property Loans[] $loans
 */
class LoanTypes extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'loan_types';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['loan_name', 'interest_rate'], 'required'],
            [['interest_rate'], 'number'],
            [['loan_name'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'type_id' => 'Type ID',
            'loan_name' => 'Loan Name',
            'interest_rate' => 'Interest Rate',
        ];
    }

    /**
     * Gets query for [[Loans]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLoans()
    {
        return $this->hasMany(Loans::class, ['type_id' => 'type_id']);
    }

}
