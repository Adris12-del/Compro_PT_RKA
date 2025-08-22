<?
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SharedLocation extends Model
{
    protected $fillable = ['user_id', 'nama_lokasi', 'alamat', 'latitude', 'longitude', 'shareable_type', 'shareable_id'];

    public function shareable()
    {
        return $this->morphTo();
    }
}
