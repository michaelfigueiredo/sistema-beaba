<?php

namespace Source\Models\System\TrackingLog;

use Source\Core\Model;

/**
 * ModelTrackingLog class
 */
class ModelTrackingLog extends Model
{
    /**
     * __construct function
     */
    public function __construct()
    {
        parent::__construct("sys_tracking_log", ["id"], ["description", "model", "model_id", "user_id"]);
    }


    /**
     * log function
     *
     * @param string $description
     * @param string $model
     * @param integer $model_id
     * @param integer $user_id
     * @return boolean
     */
    public function log(string $description, string $model, int $model_id, int $user_id): bool
    {
        if (empty($description) || empty($model) || empty($user_id)) {
            throw new \Exception("O registro nulo não pode ser salvo");
            return false;
        }

        $this->description = $description;
        $this->model = $model;
        $this->model_id = $model_id ?? null;
        $this->user_id = $user_id;
        
        return $this->save();
    }
}
