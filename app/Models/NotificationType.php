<?

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NotificationType extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'deskripsi',
        'template',
        'icon',
        'warna',
        'is_realtime',
    ];

    protected $casts = [
        'is_realtime' => 'boolean',
    ];

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'type_id');
    }

    public function scopeRealtime($query)
    {
        return $query->where('is_realtime', true);
    }
}
