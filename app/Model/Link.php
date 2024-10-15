<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Vinkla\Hashids\Facades\Hashids;

class Link extends Model
{
    protected $fillable = ['original_url', 'short_url'];
    protected $table = 'admin.links';

    public static function shortenLink($original_url)
    {
        $link = self::create(['original_url' => $original_url]);
        $link->short_url = Hashids::encode($link->id);
        $link->save();
        return $link;
    }

    public static function getOriginalUrl($shortUrl)
    {
        $linkId = Hashids::decode($shortUrl);
        $link = self::find($linkId)->first();
        return $link ? $link->original_url : null;
    }
}
