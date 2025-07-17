<?php

namespace Devinosh\Logs\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class ModelLogs extends Model
{

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->table = config('logs.table_name') ?: parent::getTable();
    }

    protected $fillable = ['message','meta','type','tag','user_id'];

    protected $casts = [
        'meta' => 'array'
    ];

    /**
     * Merge new meta data with existing meta.
     *
     * @param  array  $value
     * @return void
     */
    public function setMetaAttribute($value)
    {
        $existingMeta = $this->meta ?? [];

        $mergedMeta = array_merge(Arr::wrap($existingMeta), Arr::wrap($value));

        $this->attributes['meta'] = json_encode($mergedMeta, JSON_UNESCAPED_UNICODE);
    }

    /**
     * Get the meta attribute as an array.
     *
     * @param  string|null  $value
     * @return array
     */
    public function getMetaAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }


    /** get changes
     * @return array|mixed
     */
    public function getChangesAttribute()
    {
        return @$this->meta['changes'] ?? [];
    }

    /**
     * search by tag
     * @param $query
     * @param $tag
     * @return mixed
     */
    public function scopeByTag($query,$tag=''){
        if($tag)
            return $query->where('tag',$tag);

        return  $query;
    }

    /**
     * search by type
     * @param $query
     * @param $type
     * @return mixed
     */
    public function scopeByType($query,$type=''){
        if($type)
            return $query->where('type',$type);

        return  $query;
    }

}
