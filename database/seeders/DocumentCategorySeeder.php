<?php

namespace Database\Seeders;

use App\Models\DocumentCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DocumentCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $categories = [
            [
                'title'=>'Policy', 
                'description'=>'Official rules, regulations, and compliance guidelines for the organization.',
            ],
            [
                'title'=>'Report',
                'description'=>'Data-driven documents, research findings, and periodic performance summaries.',
            ], 
            [
                'title'=>'Template',
                'description'=>'Pre-formatted documents used as a starting point for creating new files.',
            ],
            [
                'title'=>'Guide',
                'description'=>'Step-by-step instructions and "how-to" documentation for internal processes.',
            ],
            [
                'title'=>'Form',
                'description'=>'Standardized documents designed for data collection or formal requests.',
            ],
            [
                'title'=>'Other',
                'description'=>'Miscellaneous documents that do not fit into the standard categories.',
            ],
        ];
        
        foreach ($categories as $category){
            DocumentCategory::create($category);
        }
    }
}
