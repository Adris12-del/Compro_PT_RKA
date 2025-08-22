<?
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SharedContact extends Model
{
    protected $fillable = ['user_id', 'nama_kontak', 'nomor_telepon', 'email', 'organisasi', 'catatan', 'shareable_type', 'shareable_id'];

    public function shareable()
    {
        return $this->morphTo();
    }
}
