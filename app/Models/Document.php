<?php
// app/Models/Document.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'title', 'path', 'original_name', 'mime_type', 'size',
    ];

    public function documentable()
    {
        return $this->morphTo();
    }
}
