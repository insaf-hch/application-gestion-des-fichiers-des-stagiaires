
<?php
// database/seeders/PosteSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Poste;

class PosteSeeder extends Seeder
{
    public function run(): void
    {
        $postes = ['Informatique', 'Mécanique', 'Électrique', 'Électromécanique', 'Chimique', 'Civil', 'HSE'];
        foreach ($postes as $nom) {
            Poste::create(['nom' => $nom]);
        }
    }
}
