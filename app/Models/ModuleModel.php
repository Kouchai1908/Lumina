<?php

namespace App\Models;

use CodeIgniter\Model;

class ModuleModel extends Model
{
    protected $table = 'modules';
    protected $primaryKey = 'id';
    protected $allowedFields = ['course_id', 'title', 'description', 'order_number'];

    public function getModulesWithLessons($courseId = null)
    {
        $builder = $this->db->table('modules m');
        $builder->select('m.*, l.id as lesson_id, l.title as lesson_title, l.content as lesson_content, l.video_url, l.duration, l.order_number as lesson_order');
        $builder->join('lessons l', 'l.module_id = m.id', 'left');
        
        if ($courseId) {
            $builder->where('m.course_id', $courseId);
        }
        
        $builder->orderBy('m.order_number, l.order_number');
        
        return $builder->get()->getResultArray();
    }
}
