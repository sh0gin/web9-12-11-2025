<?php

namespace app\controllers;

use app\models\Composition;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\User;
use yii\data\ActiveDataProvider;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    public function actionRegister()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new User();
        if ($model->load(Yii::$app->request->post())) {
            if ($model->validate()) {
                $model->password = Yii::$app->security->generatePasswordHash($model->password);
                $model->save(false);
                return $this->goBack();
            }
        }

        return $this->render('register', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {

        $user = User::findOne(Yii::$app->user->identity->id);
        $user->authKey = null;
        $user->save(false);

        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }

    public function actionQuery()
    {
        return $this->render('query');
    }

    public function actionFirst()
    {
        $query = Composition::find()
            ->select([
                'food.title as food_title',
                'product.title as product_title',
                'category_product.title as category_title',
                'before_work.title as before_work_title'
            ])
            ->innerJoin('food', 'composition.food_id = food.id')
            ->innerJoin('product', 'composition.product_id = product.id')
            ->innerJoin('before_work', 'composition.before_work_id = before_work.id')
            ->innerJoin('category_product', 'product.category_product_id = category_product.id')
            ->where('before_work.title = "требует обработки" AND category_product.title = "овощи"');
        // var_dump($query->createCommand()->getSql()); die;
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        return $this->render('first', [
            'dataProvider' => $dataProvider,
        ]);
    }
    public function actionFirstExport()
    {
        $query = Composition::find()
            ->select([
                'food.title as food_title',
                'product.title as product_title',
                'category_product.title as category_title',
                'before_work.title as before_work_title'
            ])
            ->innerJoin('food', 'composition.food_id = food.id')
            ->innerJoin('product', 'composition.product_id = product.id')
            ->innerJoin('before_work', 'composition.before_work_id = before_work.id')
            ->innerJoin('category_product', 'product.category_product_id = category_product.id')
            ->where('before_work.title = "требует обработки" AND category_product.title = "овощи"');
        // var_dump($query->createCommand()->getSql()); die;
        // add conditions that should always apply here

        $str = 'Блюдо;Продукт;Категория продукта;Обработка;' . "\r\n";
        $query = $query->asArray()->all();
        foreach($query as $e) {
            $str .= $e['food_title'] . ';' 
                . $e['product_title'] . ';'
                . $e['category_title'] . ';'
                . $e['before_work_title'] . "\r\n";
        }

        $str = iconv('UTF-8', 'windows-1251', $str);
        Yii::$app->response->sendContentAsFile($str, 'экспорт.csv')->send();

    }

    public function actionSecond()
    {
        $query = Composition::find()
            ->select([
                'food.title as food_title',
                'ROUND(sum(count_food * calories / count_portion), 0) as weight_one_portion'
            ])
            ->innerJoin('food', 'composition.food_id = food.id')
            ->innerJoin('product', 'composition.product_id = product.id')
            ->innerJoin('before_work', 'composition.before_work_id = before_work.id')
            ->innerJoin('category_product', 'product.category_product_id = category_product.id')
            ->groupBy('food.title');

        // var_dump($query->createCommand()->getSql()); die;
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        return $this->render('second', [
            'dataProvider' => $dataProvider,
        ]);
    }
    public function actionSecondExport()
    {
        $query = Composition::find()
            ->select([
                'food.title as food_title',
                'ROUND(sum(count_food * calories / count_portion), 0) as weight_one_portion'
            ])
            ->innerJoin('food', 'composition.food_id = food.id')
            ->innerJoin('product', 'composition.product_id = product.id')
            ->innerJoin('before_work', 'composition.before_work_id = before_work.id')
            ->innerJoin('category_product', 'product.category_product_id = category_product.id')
            ->groupBy('food.title');
        // var_dump($query->createCommand()->getSql()); die;
        // add conditions that should always apply here

        $str = 'Блюдо;Калории в одной порции;' . "\r\n";
        $query = $query->asArray()->all();
        foreach($query as $e) {
            $str .= $e['food_title'] . ';' 
                . $e['weight_one_portion']  . "\r\n";
        }

        $str = iconv('UTF-8', 'windows-1251', $str);
        Yii::$app->response->sendContentAsFile($str, 'экспорт.csv')->send();
    }
    public function actionThird()
    {
        $query = Composition::find()
            ->select([
                'food.title as food_title',
                'sum(composition.count_food) as product_pryn'
            ])
            ->innerJoin('food', 'composition.food_id = food.id')
            ->innerJoin('product', 'composition.product_id = product.id')
            ->innerJoin('before_work', 'composition.before_work_id = before_work.id')
            ->innerJoin('category_product', 'product.category_product_id = category_product.id')
            ->where('category_product.title = "пряность"')
            ->orderBy(['sum(composition.count_food)' => SORT_DESC])
            ->groupBy('food.title');

        // var_dump($query->createCommand()->getSql()); die;
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        return $this->render('third', [
            'dataProvider' => $dataProvider,
        ]);
    }
    public function actionThirdExport()
    {
        $query = Composition::find()
            ->select([
                'food.title as food_title',
                'sum(composition.count_food) as product_pryn'
            ])
            ->innerJoin('food', 'composition.food_id = food.id')
            ->innerJoin('product', 'composition.product_id = product.id')
            ->innerJoin('before_work', 'composition.before_work_id = before_work.id')
            ->innerJoin('category_product', 'product.category_product_id = category_product.id')
            ->where('category_product.title = "пряность"')
            ->orderBy(['sum(composition.count_food)' => SORT_DESC])
            ->groupBy('food.title');
        // var_dump($query->createCommand()->getSql()); die;
        // add conditions that should always apply here

        $str = 'Блюдо;Продуктов в блюде из категории пряность;' . "\r\n";
        $query = $query->asArray()->all();
        foreach($query as $e) {
            $str .= $e['food_title'] . ';' 
                . $e['product_pryn']  . "\r\n";
        }

        $str = iconv('UTF-8', 'windows-1251', $str);
        Yii::$app->response->sendContentAsFile($str, 'экспорт.csv')->send();
    }
    public function actionFourth()
    {
        $query = Composition::find()
            ->select([
                'food.title as food_title',
                'product.title as product_title',
                'sequence as s',
            ])
            ->innerJoin('food', 'composition.food_id = food.id')
            ->innerJoin('product', 'composition.product_id = product.id')
            ->innerJoin('before_work', 'composition.before_work_id = before_work.id')
            ->innerJoin('category_product', 'product.category_product_id = category_product.id')
            ->innerJoin('category_food', 'food.category_food_id = category_food.id')
            ->where('category_food.title = "первое блюдо"')
            ->orderBy(['food_title' => SORT_DESC, 's' => SORT_ASC]);

        // var_dump($query->createCommand()->getSql()); die;
        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        return $this->render('fourth', [
            'dataProvider' => $dataProvider,
        ]);
    }
    public function actionFourthExport()
    {
        $query = Composition::find()
            ->select([
                'food.title as food_title',
                'product.title as product_title',
                'sequence as s',
            ])
            ->innerJoin('food', 'composition.food_id = food.id')
            ->innerJoin('product', 'composition.product_id = product.id')
            ->innerJoin('before_work', 'composition.before_work_id = before_work.id')
            ->innerJoin('category_product', 'product.category_product_id = category_product.id')
            ->innerJoin('category_food', 'food.category_food_id = category_food.id')
            ->where('category_food.title = "первое блюдо"')
            ->orderBy(['food_title' => SORT_DESC, 's' => SORT_ASC]);
        // var_dump($query->createCommand()->getSql()); die;
        // add conditions that should always apply here

        $str = 'Блюдо;Продукт;Последовательность;' . "\r\n";
        $query = $query->asArray()->all();
        foreach($query as $e) {
            $str .= $e['food_title'] . ';' 
                . $e['product_title'] . ';'
                . $e['s']  . "\r\n";
        }

        $str = iconv('UTF-8', 'windows-1251', $str);
        Yii::$app->response->sendContentAsFile($str, 'экспорт.csv')->send();
    }
}
