<?php
namespace frontend\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{

    public static function tableName()
    {
        return 'user';
    }


    public function rules()
    {
        return [
            [['username', 'email'], 'required'],
            [['username', 'email'], 'string', 'max' => 255],
            [['email'], 'email'],
            [['status'], 'integer'],
            [['created_at', 'updated_at'], 'integer'],
            [['auth_key', 'password_hash', 'password_reset_token'], 'safe'], 
        ];
    }

    public static function autenticar($usuario, $contrasena)
    {
        $modelo = self::findOne(['username' => $usuario]);
        if ($modelo && password_verify($contrasena, $modelo->password_hash)) {
            return $modelo;
        }
        return false;
    }

    public static function crearAdminPorDefecto()
    {
        if (self::find()->count() === 0) {
            $admin = new self();
            $admin->username = 'admin';
            $admin->password_hash = password_hash('admin123', PASSWORD_DEFAULT);
            $admin->auth_key = Yii::$app->security->generateRandomString();
            $admin->email = 'admin@sistema.com';
            $admin->status = 10;
            $admin->created_at = time();
            $admin->updated_at = time();
            if (!$admin->save()) {
                Yii::error('Error al crear el usuario administrador: ' . json_encode($admin->getErrors()));
            }
        }
    }

    public static function findIdentity($id)
    {
        return self::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return self::findOne(['access_token' => $token]); 
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return $this->auth_key === $authKey;
    }
}
