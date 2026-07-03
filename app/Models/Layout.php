<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layout extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'status',
    ];

    public function header()
    {
        return $this->hasOne(Header::class);
    }

    public function sidebar()
    {
        return $this->hasOne(Sidebar::class);
    }

    public function body()
    {
        return $this->hasOne(Body::class);
    }

    public function footer()
    {
        return $this->hasOne(Footer::class);
    }

    // activeLayoutsQueryScope
    public function scopeActiveLayouts($query)
    {
        return $query->where('status', 1);
    }

    // draftsFetchLocalQueryScope
    public function scopeDraftLayouts($query)
    {
        return $query->where('status', 0);
    }
}
