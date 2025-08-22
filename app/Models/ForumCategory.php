<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumCategory extends Model
{
    protected $table = 'forum_categories';
    protected $fillable = ['nama', 'deskripsi', 'icon', 'warna', 'status'];

    public function topics()
    {
        return $this->hasMany(ForumTopic::class, 'kategori_id');
    }
}