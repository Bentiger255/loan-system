<?php

namespace frontend\models;

use Yii;

class Repayments extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'repayments';
    }

    public function rules()
    {
        return [
            [['loan_id', 'amount_paid', 'payment_date'], 'required'],
            [['loan_id'], 'integer'],
            [['amount_paid'], 'number'],
            [['payment_date'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'repayment_id' => 'Repayment ID',
            'loan_id' => 'Loan',
            'amount_paid' => 'Amount Paid',
            'payment_date' => 'Payment Date',
        ];
    }

    /**
     * Relationship: each repayment belongs to one loan
     */
    public function getLoan()
    {
        return $this->hasOne(Loans::class, ['loan_id' => 'loan_id']);
    }

    /**
     * After saving a repayment:
     * - Recalculate total paid
     * - Update loan status
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        $loan = Loans::findOne($this->loan_id);

        if (!$loan) {
            return;
        }

        // total paid for this loan
        $totalPaid = self::find()
            ->where(['loan_id' => $this->loan_id])
            ->sum('amount_paid');

        // calculate remaining balance
        $balance = $loan->total_repayment - $totalPaid;

        // update loan status
        if ($balance <= 0) {
            $loan->status = 'Paid';
        } else {
            $loan->status = 'Active';
        }

        // save loan WITHOUT validation
        $loan->save(false);
    }
}