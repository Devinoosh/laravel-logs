<?php

namespace Devinosh\Logs\Libs;

use Devinosh\Logs\Models\ModelLogs;
use Illuminate\Database\Eloquent\Model;

class LogService
{
    private Model $model;
    public $message, $tag, $type, $changes = [], $meta = [];

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    /**
     * add message and params for new log
     * @param $message
     * @param $type
     * types is info - error - warning
     * @param $tag
     * @return $this
     */
    function message($message, $type = 'info', $tag = ''): static
    {
        $this->message = $message;
        $this->type = $type;
        $this->tag = $tag;
        return $this;
    }

    /**
     * Get an array of the fields that have changed
     * @return $this
     */
    public function withChanges($value): static
    {
        $this->changes = $value;
        return $this;
    }

    /**
     * save log
     * @return void
     */
    function save()
    {
        $this->model->logs()->save(new ModelLogs([
            'user_id' => auth()->check() ? auth()->user()->id : null,
            'type' => $this->type,
            'tag' => $this->tag,
            'message' => $this->message,
            'meta' => $this->generateMeta()
        ]));
    }

    /**
     * make meta for log
     * @return array
     */
    private function generateMeta(): array
    {
        $meta = [];

        if (count($this->changes) > 0) {
            $meta['changes'] = $this->changes;
        }

        return $meta;
    }

}
