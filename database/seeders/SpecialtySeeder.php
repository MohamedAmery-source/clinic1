<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Specialty;

class SpecialtySeeder extends Seeder
{
    public function run()
    {
        $specialties = [
            [
                'name' => 'الباطنية', 
                'description' => 'تشخيص وعلاج أمراض الجهاز الهضمي والقلب والغدد الصماء والأمراض الداخلية'
            ],
            [
              'name' => 'العظام', 
               'description' => 'علاج كسور العظام وإصابات المفاصل والعمود الفقري وجراحة العظام'
            ],
            [
                'name' => 'طب الأطفال', 
                'description' => 'رعاية صحية شاملة للأطفال من الولادة حتى سن المراهقة'
            ],
            [
               'name' => 'طب العيون', 
                'description' => 'فحص وعلاج أمراض العيون وفحص النظر والجراحات المتخصصة'
            ],
            [
                'name' => 'طب الأسنان', 
                'description' => 'علاج الأسنان واللثة وتركيبات الأسنان والعناية بصحة الفم'
            ],
            [
                'name' => 'الأعصاب', 
                'description' => 'تشخيص وعلاج أمراض الجهاز العصبي والدماغ والحبل الشوكي'
            ],
        ];

        foreach ($specialties as $specialty) {
            Specialty::updateOrCreate(
                ['name' => $specialty['name']], 
                $specialty
            );
        }
    }
}