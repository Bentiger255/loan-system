<?php

namespace frontend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use frontend\models\Repayments;

/**
 * RepaymentsSearch represents the model behind the search form of `frontend\models\Repayments`.
 */
class RepaymentsSearch extends Repayments
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['repayment_id', 'loan_id'], 'integer'],
            [['amount_paid', 'balance'], 'number'],
            [['payment_date'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @param string|null $formName Form name to be used into `->load()` method.
     *
     * @return ActiveDataProvider
     */
    public function search($params, $formName = null)
    {
        $query = Repayments::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'repayment_id' => $this->repayment_id,
            'loan_id' => $this->loan_id,
            'amount_paid' => $this->amount_paid,
            'payment_date' => $this->payment_date,
            'balance' => $this->balance,
        ]);

        return $dataProvider;
    }
}
