<?
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PollRelation extends Model
{
    protected $fillable = ['poll_id', 'pollable_type', 'pollable_id'];

    public function poll()
    {
        return $this->belongsTo(Poll::class);
    }

    public function pollable()
    {
        return $this->morphTo();
    }
}
