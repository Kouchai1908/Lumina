<?php

namespace App\Controllers;

use App\Models\ModuleModel;
use App\Models\LessonModel;

class ModuleController extends BaseController
{
    protected $moduleModel;
    protected $lessonModel;

    public function __construct()
    {
        $this->moduleModel = new ModuleModel();
        $this->lessonModel = new LessonModel();
    }

    //english
    public function index($courseId = null)
    {
        $data['modules'] = $this->moduleModel->getModulesWithLessons($courseId);
        return view('course_eng/modules', $data);
    }

    public function lesson($moduleId, $lessonId)
    {
        $data['lesson'] = $this->lessonModel->find($lessonId);
        $data['moduleId'] = $moduleId;
        
        // Get all lessons in this module
        $allLessons = $this->lessonModel->where('module_id', $moduleId)
                                        ->orderBy('order_number', 'ASC')
                                        ->findAll();
        
        // Find current lesson index
        $currentIndex = array_search($lessonId, array_column($allLessons, 'id'));
        
        // Get previous and next lessons
        $data['previousLesson'] = ($currentIndex > 0) ? $allLessons[$currentIndex - 1] : null;
        $data['nextLesson'] = ($currentIndex < count($allLessons) - 1) ? $allLessons[$currentIndex + 1] : null;
        
        // Calculate progress
        $data['progress'] = count($allLessons) > 0 ? (($currentIndex + 1) / count($allLessons)) * 100 : 0;
        
        return view('course_eng/lesson', $data);
    }

    //indonesian
    public function index_idn($courseId = null)
    {
        $data['modules'] = $this->moduleModel->getModulesWithLessons($courseId);
        return view('course_idn/modules', $data);
    }

    public function lesson_idn($moduleId, $lessonId)
    {
        $data['lesson'] = $this->lessonModel->find($lessonId);
        $data['moduleId'] = $moduleId;
        
        // Get all lessons in this module
        $allLessons = $this->lessonModel->where('module_id', $moduleId)
                                        ->orderBy('order_number', 'ASC')
                                        ->findAll();
        
        // Find current lesson index
        $currentIndex = array_search($lessonId, array_column($allLessons, 'id'));
        
        // Get previous and next lessons
        $data['previousLesson'] = ($currentIndex > 0) ? $allLessons[$currentIndex - 1] : null;
        $data['nextLesson'] = ($currentIndex < count($allLessons) - 1) ? $allLessons[$currentIndex + 1] : null;
        
        // Calculate progress
        $data['progress'] = count($allLessons) > 0 ? (($currentIndex + 1) / count($allLessons)) * 100 : 0;
        
        return view('course_idn/lesson', $data);
    }


    //tetum
    public function index_tetum($courseId = null)
    {
        $data['modules'] = $this->moduleModel->getModulesWithLessons($courseId);
        return view('course_tetum/modules', $data);
    }

    public function lesson_tetum($moduleId, $lessonId)
    {
        $data['lesson'] = $this->lessonModel->find($lessonId);
        $data['moduleId'] = $moduleId;
        
        // Get all lessons in this module
        $allLessons = $this->lessonModel->where('module_id', $moduleId)
                                        ->orderBy('order_number', 'ASC')
                                        ->findAll();
        
        // Find current lesson index
        $currentIndex = array_search($lessonId, array_column($allLessons, 'id'));
        
        // Get previous and next lessons
        $data['previousLesson'] = ($currentIndex > 0) ? $allLessons[$currentIndex - 1] : null;
        $data['nextLesson'] = ($currentIndex < count($allLessons) - 1) ? $allLessons[$currentIndex + 1] : null;
        
        // Calculate progress
        $data['progress'] = count($allLessons) > 0 ? (($currentIndex + 1) / count($allLessons)) * 100 : 0;
        
        return view('course_tetum/lesson', $data);
    }


    //portuguese
    public function index_pt($courseId = null)
    {
        $data['modules'] = $this->moduleModel->getModulesWithLessons($courseId);
        return view('course_pt/modules', $data);
    }

    public function lesson_pt($moduleId, $lessonId)
    {
        $data['lesson'] = $this->lessonModel->find($lessonId);
        $data['moduleId'] = $moduleId;
        
        // Get all lessons in this module
        $allLessons = $this->lessonModel->where('module_id', $moduleId)
                                        ->orderBy('order_number', 'ASC')
                                        ->findAll();
        
        // Find current lesson index
        $currentIndex = array_search($lessonId, array_column($allLessons, 'id'));
        
        // Get previous and next lessons
        $data['previousLesson'] = ($currentIndex > 0) ? $allLessons[$currentIndex - 1] : null;
        $data['nextLesson'] = ($currentIndex < count($allLessons) - 1) ? $allLessons[$currentIndex + 1] : null;
        
        // Calculate progress
        $data['progress'] = count($allLessons) > 0 ? (($currentIndex + 1) / count($allLessons)) * 100 : 0;
        
        return view('course_pt/lesson', $data);
    }
}
