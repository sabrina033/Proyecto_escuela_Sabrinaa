<?php

namespace app\controllers;
use Yii;
use app\models\Estudiante;
use app\models\EstudianteSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;

/**
 * EstudianteController implements the CRUD actions for Estudiante model.
 */
class EstudianteController extends Controller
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
     * Lists all Estudiante models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new EstudianteSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Estudiante model.
     * @param int $idestudiante Idestudiante
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($idestudiante)
    {
        return $this->render('view', [
            'model' => $this->findModel($idestudiante),
        ]);
    }

    /**
     * Creates a new Estudiante model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Estudiante();
        $message = '';

        if($this->request->isPost){
        $transaction = Yii::$app->db->beginTransaction();
        try{
            if($model->load($this->request->post())){
                $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
                if($model->save() && (!$model->imageFile || $model->upload())){
                    $transaction->commit();
                    return $this->redirect(['view', 'idestudiante' => $model->idestudiante]);
                }else{
                    $message = 'Error al guardar  al estudiante ';
                    $transaction->rollBack();
                }
            }
        }catch(\Exception $e){
            $transaction->rollBack();
            $message = 'Error al guardar  al estudiante';
        }
    }else{
        $model->loadDefaultValues();
    }

    return $this->render('create', [
        'model' => $model,
        'message' => $message,
    ]);

 }

    /**
     * Updates an existing Estudiante model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $idestudiante Idestudiante
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($idestudiante)
    {
        $model = $this->findModel($idestudiante);
        $message = '';
    
     if($this->request->isPost && $model->load($this->request->post())){
        $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
        
        if($model->save() && (!$model->imageFile || $model->upload())){
            return $this->redirect(['view', 'idestudiante' => $model->idestudiante]);
        }else{
            $message = 'Error al guardar  al estudiante';
        }
     }

        return $this->render('update', [
            'model' => $model,
            'message' => $message,
        ]);
    }

    /**
     * Deletes an existing Estudiante model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $idestudiante Idestudiante
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($idestudiante)
    {
        $this->findModel($idestudiante)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Estudiante model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $idestudiante Idestudiante
     * @return Estudiante the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($idestudiante)
    {
        if (($model = Estudiante::findOne(['idestudiante' => $idestudiante])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
