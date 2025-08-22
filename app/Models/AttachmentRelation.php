<?

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttachmentRelation extends Model
{
    protected $fillable = ['attachment_id', 'attachable_type', 'attachable_id'];

    public function attachment()
    {
        return $this->belongsTo(Attachment::class);
    }

    public function attachable()
    {
        return $this->morphTo();
    }
}
