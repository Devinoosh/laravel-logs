<?php

namespace Devinosh\Logs\Models;

use Devinosh\Logs\Libs\LogService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

trait HasLog
{
    /**
     * logs relations
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function logs(){
        return $this->morphMany(config('logs.model') , 'logable');
    }

    /**
     * get last log model
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphOne
     */
    public function latestLog()
    {
        return $this->morphOne(config('logs.model'), 'logable')->latestOfMany();
    }

    /**
     * log message
     * @param $message
     * @param $type
     * @param $tag
     * @return void
     */
    function log($message='',$type='info',$tag='')
    {
        (new LogService($this))->message($message,$type,$tag)->save();
    }

    /**
     * boot trait
     * @return void
     */
    public static function bootHasLog()
    {
        static::updating(function (Model $model) {
            if (property_exists($model, 'activityLogs') && $model->activityLogs === true) {
                try{
                    $changedAttributes = $model->getDirty();

                    if (! empty($changedAttributes)) {
                        $changes=[];

                        $before = array_intersect_key($model->getOriginal(), $changedAttributes);

                        foreach ($changedAttributes as $key => $newValue) {
                            $oldValue = @$before[$key];
                            $changes[] = [
                                'key' => $key,
                                'old_value' => $oldValue,
                                'new_value' => $newValue,
                            ];
                        }

                        (new LogService($model))->message(__('Logs::messages.update-model',[
                            'user'=>auth()->check()?__('Logs::messages.by')." ".auth()->user()->name:""
                        ]))->withChanges($changes)->save();
                    }
                }catch (\Exception $e){
                    Log::error($e->getMessage().'| '.$e->getTraceAsString());
                }
            }
        });
    }

}
