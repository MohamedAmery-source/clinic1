<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;
use App\Models\Specialty;

class DoctorSeeder extends Seeder
{
    public function run()
    {
        $doctors = [
            [
                'name' => 'د. أحمد محمد', 
                'title' => 'استشاري الباطنية', 
                'specialty' => 'الباطنية', 
                'rating' => 4.5,
                'bio' => 'استشاري أمراض الباطنة مع خبرة تزيد عن 15 عاماً في تشخيص وعلاج الأمراض الداخلية'
            ],
            [ 
                'name' => 'د. سارة خالد', 
               'title' => 'استشاري العظام', 
                'specialty' => 'العظام', 
                'rating' => 5.0,
                'bio' => 'استشاري جراحة العظام مع خبرة تزيد عن 12 عاماً في علاج الإصابات والكسور'
                
            ],
            [
                'name' => 'د. محمد علي', 
                'title' => 'استشاري طب الأطفال', 
                'specialty' => 'طب الأطفال', 
                'rating' => 4.0,
                'bio' => 'استشاري طب الأطفال مع خبرة تزيد عن 10 أعوام في رعاية صحة الأطفال'
            ],
            [
                'name' => 'د. فاطمة ناصر', 
                'title' => 'استشاري طب العيون', 
                'specialty' => 'طب العيون', 
                'rating' => 4.8,
                'bio' => 'استشاري طب العيون مع خبرة في تشخيص وعلاج أمراض العيون المختلفة'
            ],
            [
                'name' => 'د. خالد عبدالله', 
                'title' => 'استشاري طب الأسنان', 
                'specialty' => 'طب الأسنان', 
                'rating' => 4.2,
                'bio' => 'استشاري طب الأسنان مع خبرة في علاج مشاكل الأسنان واللثة'
            ],
            [
                'name' => 'د. نورة سعيد', 
                'title' => 'استشاري الأعصاب', 
                'specialty' => 'الأعصاب', 
                'rating' => 4.7,
                'bio' => 'استشاري أمراض الأعصاب مع خبرة في تشخيص وعلاج اضطرابات الجهاز العصبي'
            ],
        ];

        foreach ($doctors as $doctor) {
            $specialty = Specialty::where('name', $doctor['specialty'])->first();
            if ($specialty) {
                Doctor::updateOrCreate(
                    ['name' => $doctor['name']],
                    [
                        'title' => $doctor['title'],
                        'specialty_id' => $specialty->id,
                        'bio' => $doctor['bio'],
                        'rating' => $doctor['rating'],
                    ]
                );
            }
        }
    }
}