<?php

namespace App\Models;

use CodeIgniter\Model;

class LessonModel extends Model
{
    protected $table = 'lessons';
    protected $primaryKey = 'id';
    protected $allowedFields = ['module_id', 'title', 'content', 'video_url', 'duration', 'order_number'];

    public function getLessonsByModule($moduleId)
    {
        return $this->where('module_id', $moduleId)->orderBy('order_number')->findAll();
    }
}
