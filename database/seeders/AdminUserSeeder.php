<?

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure roles exist
        $adminRole = Role::where('nama', 'admin')->first();

        if (!$adminRole) {
            throw new \Exception('Role admin not found. Please run migration first.');
        }

        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin@ptrka.com'],
            [
                'nama_lengkap' => 'Administrator PT RKA',
                'username' => 'admin',
                'password' => Hash::make('password123'),
                'role_id' => $adminRole->id,
                'email_verified' => true,
                'email_verified_at' => now(),
                'status' => 'aktif',
                'provider' => 'local',
            ]
        );

        echo "Admin user created:\n";
        echo "Email: admin@ptrka.com\n";
        echo "Password: password123\n";
    }
}