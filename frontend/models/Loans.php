<?php

namespace frontend\models;

use Yii;
use frontend\models\Customer;


class Loans extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'loans';
    }

    public function rules()
    {
        return [
            [['customer_id', 'type_id', 'amount', 'duration_months'], 'required'],
            [['customer_id', 'type_id', 'duration_months'], 'integer'],
            [['amount', 'interest_amount', 'total_repayment'], 'number'],
            [['application_date'], 'safe'],
            [['status'], 'string', 'max' => 20],

            [['customer_id'], 'exist', 'skipOnError' => true,
                'targetClass' => Customer::class,
                'targetAttribute' => ['customer_id' => 'customer_id']
            ],

            [['type_id'], 'exist', 'skipOnError' => true,
                'targetClass' => LoanTypes::class,
                'targetAttribute' => ['type_id' => 'type_id']
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'loan_id' => 'Loan ID',
            'customer_id' => 'Customer',
            'type_id' => 'Loan Type',
            'amount' => 'Amount',
            'duration_months' => 'Duration (Months)',
            'interest_amount' => 'Interest',
            'total_repayment' => 'Total Repayment',
            'status' => 'Status',
            'application_date' => 'Application Date',
        ];
    }

    /**
     * Calculate loan before saving
     * ONLY for initial loan setup
     */
    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        $this->calculateLoan();

        if ($insert) {
            $this->status = 'Pending';
            $this->application_date = date('Y-m-d');

            // IMPORTANT:
            // Do NOT store repayment tracking here anymore
        }

        return true;
    }

    /**
     * Loan calculation (simple interest)
     */
    public function calculateLoan()
    {
        $loanType = LoanTypes::findOne($this->type_id);

        if (!$loanType) {
            return;
        }

        $rate = (float)$loanType->interest_rate;

        $this->interest_amount =
            ($this->amount * $rate * $this->duration_months) / 100;

        $this->total_repayment =
            $this->amount + $this->interest_amount;
    }

    /**
     * Relationships
     */

    public function getCustomer()
    {
    return $this->hasOne(Customer::class, ['customer_id' => 'customer_id']);
    }

    public function getType()
    {
        return $this->hasOne(LoanTypes::class, ['type_id' => 'type_id']);
    }

    public function getRepayments()
    {
        return $this->hasMany(Repayments::class, ['loan_id' => 'loan_id']);
    }

    /**
     * Helper: get total paid (optional use in views)
     */
    public function getTotalPaid()
    {
        return Repayments::find()
            ->where(['loan_id' => $this->loan_id])
            ->sum('amount_paid') ?? 0;
    }

    /**
     * Helper: get remaining balance (computed, not stored)
     */
    public function getBalance()
    {
        return $this->total_repayment - $this->getTotalPaid();
    }

    public function getUser()
{
    return $this->hasOne(\frontend\models\Users::class, ['id' => 'user_id']);
}
}