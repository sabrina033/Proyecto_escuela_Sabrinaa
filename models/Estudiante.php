<?php

namespace app\models;

use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "estudiante".
 *
 * @property int $idestudiante
 * @property string|null $nombre
 * @property string|null $correo
 * @property string|null $Imagen
 *
 * @property Materia[] $idmaterias
 * @property Matricula[] $matriculas
 */
class Estudiante extends \yii\db\ActiveRecord
{
    public $imageFile;


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'estudiante';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre', 'correo', 'Imagen'], 'default', 'value' => null],
            [['nombre', 'correo'], 'string', 'max' => 100],
            [['Imagen'], 'string', 'max' => 255],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg'],

        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idestudiante' => Yii::t('app', 'Idestudiante'),
            'nombre' => Yii::t('app', 'Nombre'),
            'correo' => Yii::t('app', 'Correo'),
            'Imagen' => Yii::t('app', 'Imagen'),
        ];
    }

    public function upload()
{
    if ($this->validate()) {
        // Guardar primero si es un nuevo registro (para obtener id)
        if ($this->isNewRecord) {
            if (!$this->save(false)) {
                return false;
            }
        }

        if ($this->imageFile instanceof \yii\web\UploadedFile) {
            // Nombre único del archivo
            $filename = $this->idestudiante . '_estudiante_' . date('Ymd_His') . '.' . $this->imageFile->extension;

            // Ruta completa donde se guardará (carpeta: imagen)
            $path = Yii::getAlias('@webroot/imagen/') . $filename;

            // Crear carpeta si no existe
            if (!file_exists(dirname($path))) {
                mkdir(dirname($path), 0777, true);
            }

            // Guardar el archivo físico
            if ($this->imageFile->saveAs($path)) {
                // Eliminar imagen anterior si existe y es diferente
                if ($this->Imagen && $this->Imagen !== 'imagen/' . $filename) {
                    $this->deleteImagen();
                }

                // Guardar ruta en la base de datos
                $this->Imagen = 'imagen/' . $filename;
            }
        }

        // Guardar los cambios en la base de datos
        return $this->save(false);
    }

    return false;
}
public function deleteImagen()
{
    $file = Yii::getAlias('@webroot/') . $this->Imagen;
    if (file_exists($file)) {
        unlink($file);
    }
}



    /**
     * Gets query for [[Idmaterias]].
     *
     * @return \yii\db\ActiveQuery|MateriaQuery
     */
    public function getIdmaterias()
    {
        return $this->hasMany(Materia::class, ['idmateria' => 'idmateria'])->viaTable('matricula', ['idestudiante' => 'idestudiante']);
    }

    /**
     * Gets query for [[Matriculas]].
     *
     * @return \yii\db\ActiveQuery|MatriculaQuery
     */
    public function getMatriculas()
    {
        return $this->hasMany(Matricula::class, ['idestudiante' => 'idestudiante']);
    }

    /**
     * {@inheritdoc}
     * @return EstudianteQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new EstudianteQuery(get_called_class());
    }

}
