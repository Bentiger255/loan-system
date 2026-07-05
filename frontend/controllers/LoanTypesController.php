<?php

namespace frontend\controllers;

use frontend\models\LoanTypes;
use frontend\models\LoanTypesSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * LoanTypesController implements the CRUD actions for LoanTypes model.
 */
class LoanTypesController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all LoanTypes models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new LoanTypesSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single LoanTypes model.
     * @param int $type_id Type ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($type_id)
    {
        return $this->render('view', [
            'model' => $this->findModel($type_id),
        ]);
    }

    /**
     * Creates a new LoanTypes model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new LoanTypes();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'type_id' => $model->type_id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing LoanTypes model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $type_id Type ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($type_id)
    {
        $model = $this->findModel($type_id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'type_id' => $model->type_id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing LoanTypes model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $type_id Type ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($type_id)
    {
        $this->findModel($type_id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the LoanTypes model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $type_id Type ID
     * @return LoanTypes the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($type_id)
    {
        if (($model = LoanTypes::findOne(['type_id' => $type_id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
