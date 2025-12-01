<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LessonSeeder extends Seeder
{
    public function run()
    {
        // First, create modules
        $modules = [
            [
                'course_id' => 1, // English
                'title' => 'Beginner A1 - Greetings & Introductions',
                'description' => 'Master basic greetings, introductions and essential phrases for daily conversation.',
                'order_number' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('modules')->insertBatch($modules);
        
        // Get the inserted module ID
        $moduleId = $this->db->insertID();

        // Create lessons for the module
        $lessons = [
            [
                'module_id' => $moduleId,
                'title' => 'Lesson 1: Basic Greetings',
                'content' => '<h2>Welcome to Your First Lesson!</h2>
                <p>In this lesson, you will learn basic greetings in English.</p>
                <h3>Common Greetings:</h3>
                <ul>
                    <li><strong>Hello</strong> - A general greeting</li>
                    <li><strong>Hi</strong> - An informal greeting</li>
                    <li><strong>Good morning</strong> - Used before noon</li>
                    <li><strong>Good afternoon</strong> - Used from noon to evening</li>
                    <li><strong>Good evening</strong> - Used in the evening</li>
                </ul>
                <h3>Practice:</h3>
                <p>Try using these greetings with your friends and family!</p>',
                'video_url' => '',
                'duration' => 15,
                'order_number' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'module_id' => $moduleId,
                'title' => 'Lesson 2: Introducing Yourself',
                'content' => '<h2>How to Introduce Yourself</h2>
                <p>Learn how to introduce yourself in English.</p>
                <h3>Key Phrases:</h3>
                <ul>
                    <li><strong>My name is...</strong> - To tell your name</li>
                    <li><strong>I am from...</strong> - To tell where you are from</li>
                    <li><strong>Nice to meet you</strong> - A polite response</li>
                    <li><strong>How are you?</strong> - To ask about someone\'s well-being</li>
                </ul>
                <h3>Example Conversation:</h3>
                <p><em>Person A:</em> Hello! My name is John. What\'s your name?</p>
                <p><em>Person B:</em> Hi John! I\'m Sarah. Nice to meet you!</p>',
                'video_url' => '',
                'duration' => 20,
                'order_number' => 2,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'module_id' => $moduleId,
                'title' => 'Lesson 3: Common Questions',
                'content' => '<h2>Asking Common Questions</h2>
                <p>Learn essential questions for everyday conversations.</p>
                <h3>Important Questions:</h3>
                <ul>
                    <li><strong>What is your name?</strong></li>
                    <li><strong>Where are you from?</strong></li>
                    <li><strong>How old are you?</strong></li>
                    <li><strong>What do you do?</strong> - Asking about occupation</li>
                </ul>
                <h3>Practice Exercise:</h3>
                <p>Try asking these questions to practice your English!</p>',
                'video_url' => '',
                'duration' => 18,
                'order_number' => 3,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('lessons')->insertBatch($lessons);
    }
}
