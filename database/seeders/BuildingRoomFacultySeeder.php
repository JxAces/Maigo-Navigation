<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Building;
use App\Models\Room;
use App\Models\Faculty;

class BuildingRoomFacultySeeder extends Seeder
{
    public function run(): void
    {
        // 1) DHESS Building (all faculties under one "General" room)
        $dhess = Building::create([
            'name'           => 'DHESS Building',
            'description'    => null,
            'image'          => null,
            'coordinates_id' => null,
        ]);
        $genRoom = $dhess->rooms()->create([
            'name'        => 'General',
            'description' => null,
        ]);
        foreach ([
            'Paghasian, Margarita',
            'Abdulraof, Analyn G.',
            'Labastilla, Israel',
            'Dy, Karen Gay P.',
            'Togores, Emily C.',
            'Ozarraga, Lindsay M.',
            'Tomarong, Ana Liza T.',
            'Candidato, Nor-ain P',
            'Charlene G. Evangelista',
            'Benito, Jalil E.',
            'Emily G. Cabardo',
            'Coleen Claire H. Castilla',
            'Ampuan, Nashiva R.',
            'Amima M. Caiber',
            'Km Zenneia L. Ulboc',
            'Sabdula, Dhena V.',
            'Abbas, Fatima P.',
            'Abdullah Mira-ato, Faridah S.',
            'Maranda, Shahida S.',
        ] as $name) {
            $genRoom->faculties()->create(['name' => $name]);
        }

        // 2) Academic Bldg.
        $acad = Building::create([
            'name'           => 'Academic Bldg.',
            'description'    => null,
            'image'          => null,
            'coordinates_id' => null,
        ]);
        // Dept of Computer Science
        $cs = $acad->rooms()->create(['name'=>'Department of Computer Science','description'=>null]);
        foreach ([
            'Talorete Jr., Veldin A',
            'Glitz Wyn Victor T. Sobisol',
            'Naquila, Christian D.',
            'Javer C. Borngo',
            'Edolsa, Florentino G Jr',
            'Majorenos, John Doe S.',
        ] as $name) {
            $cs->faculties()->create(['name'=>$name]);
        }
        // Criminology Dept.
        $crim = $acad->rooms()->create(['name'=>'Criminology Dept.','description'=>null]);
        foreach (['Mangawan, Imran H.','Baculo, Rexier T.'] as $name) {
            $crim->faculties()->create(['name'=>$name]);
        }
        // Social Work Dept.
        $sw = $acad->rooms()->create(['name'=>'Social Work Dept.','description'=>null]);
        $sw->faculties()->create(['name'=>'Clarido, Dairylle']);

        // 3) ISL BUILDING
        $isl = Building::create([
            'name'=>'ISL Building','description'=>null,'image'=>null,'coordinates_id'=>null,
        ]);
        $ns = $isl->rooms()->create([
            'name'=>'Dep. Of Natural Science and Mathematics','description'=>null,
        ]);
        foreach ([
            'Cauntongan, Omar',
            'Riza G. Remollo',
            'Blezza Faith B. Licera',
            'Rahimah S. Mackno',
            'Orlando R. Cabug',
            'Saidanie, Ahmaddedhat M.',
            'Mangansan, Normia A.',
            'Paghasian, Maria Dafodelle C.',
        ] as $name) {
            $ns->faculties()->create(['name'=>$name]);
        }

        // 4) 16 Building (First Floor)
        $build16 = Building::create([
            'name'=>'16 Building (First Floor)','description'=>null,'image'=>null,'coordinates_id'=>null,
        ]);
        $eng = $build16->rooms()->create([
            'name'=>'DEPARTMENT OF ENGINEERING TECHNOLOGY','description'=>null,
        ]);
        foreach ([
            'Engr. Rodel C. Apao',
            'Elda Sofia U. Prudenciado',
            'Renante O. Sangel',
            'Anthonny V. Eboras',
            'Lumantas, Jeromiah C.',
        ] as $name) {
            $eng->faculties()->create(['name'=>$name]);
        }

        // 5) DHRMT/CAFETERIA BLDG
        $dhrmt = Building::create([
            'name'=>'DHRMT/CAFETERIA BLDG','description'=>null,'image'=>null,'coordinates_id'=>null,
        ]);
        $hr = $dhrmt->rooms()->create([
            'name'=>'DEPARTMENT OF HOTEL AND RESTAURANT MANAGEMENT AND TECHNOLOGY','description'=>null,
        ]);
        foreach ([
            'Bongcawil, June Floy C.',
            'Arumpac, Mae Fitz F.',
            'Venus, Fatima S.',
            'Cabug, Christine D.',
            'Montero, Cecilio A. Jr.',
        ] as $name) {
            $hr->faculties()->create(['name'=>$name]);
        }

        // 6) BIT New Technology Bldg.
        $bit = Building::create([
            'name'=>'BIT New Technology Bldg.','description'=>null,'image'=>null,'coordinates_id'=>null,
        ]);
        $ind = $bit->rooms()->create([
            'name'=>'DEPARTMENT OF INDUSTRIAL TECHNOLOGY','description'=>null,
        ]);
        foreach ([
            'Aileen A. Alad-ad',
            'Dr. Florita C. Lascuña',
            'Wilfredo D. Langomez',
            'Lanie M. Labadesos',
            'Mariam M. Lacoto',
            'Aboy, Ferlyn C.',
            'Pablo, Alvin Dominic L.',
            'Reggie H. Baguio',
            'Sultan, Jamalodin A.',
            'Tawantawan, Khyle Amyr M.',
            'Dimacaling, Alisah M.',
            'Taum, Ricky A.',
            'Marquez, Reyna Mae V.',
            'Embolode, Christian June L.',
        ] as $name) {
            $ind->faculties()->create(['name'=>$name]);
        }

        // 7) SECONDARY DEPARTMENT
        $sec = Building::create([
            'name'=>'SECONDARY DEPARTMENT','description'=>null,'image'=>null,'coordinates_id'=>null,
        ]);
        $gen2 = $sec->rooms()->create(['name'=>'General','description'=>null]);
        foreach ([
            'Paulo, Aisah M.',
            'Ampuan, Nashiva R.',
            'Racmah S. Mackno-Borngo',
            'Farhana G. Batua',
            'Rahima O. Isa',
            'Aisah A. Ati',
            'Macakiling, Hafsah M.',
            'Abing, Christine Honey S.',
            'Bulac, Girlly Mae G.',
            'Trozo, Meril Joy N.',
            'Calansingin, Grace Ann P.',
            'Ensugo, Jamalia S.',
        ] as $name) {
            $gen2->faculties()->create(['name'=>$name]);
        }
    }
}
