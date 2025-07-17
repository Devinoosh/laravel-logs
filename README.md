# Laravel Logs

With this package, you can easily log messages and track attribute changes for any Eloquent model.


| Laravel Version | Package Version |
|:---------------:|:---------------:|
|       12        |       1.x       |
|       11        |       1.x       |
|       10        |       1.0       |


## Installation

Install the package with composer:

```bash
composer require devinosh/laravel-logs
```

## Publish configs

Publish the migrations, config, and langs :

```bash
php artisan vendor:publish --provider="Devinosh\Logs\LogsServiceProvider" --tag=logs
```

## Basic Usage
You can enable logging functionality by adding the HasLog trait to any Eloquent model.


```bash
use Devinosh\Logs\Models\HasLog;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasLog;
}
```

Once added, you can log messages and track attribute changes like this:

```bash
$post = Post::find(1);

$post->log('Custom log message')->save();

// with type => info - warning - error
$post->log('Custom log message','info')->save();

// with tag
$post->log('Custom log message','info','tag1')->save();

```
## Automatically Logging Model Updates with Attribute Changes

By enabling this option, a log entry will automatically be created after each update, including the message and the changed attribute values.

```php
use Devinosh\Logs\Models\HasLog;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasLog;
    
    public bool $activityLogs = true;
}
```

```php
$post = Post::find(1);
$post->title = 'Updated title';
$post->save(); // Changes will be automatically logged
```

## Get logs

```php
/** All logs **/
$logs = $post->logs;
//or
$logs = $post->logs()->paginate();


//logs by tag
$logs = $post->logs()->byTag('tag1')->get(); // or paginate;

//logs by type => info - warning - error
$logs = $post->logs()->byType('info')->get(); // or paginate;

//logs by type and tag
$logs = $post->logs()->byTag('tag1')->byType('info')->get(); // or paginate;


/** Last log record */
$log = $post->latestLog


```

## log attributes

```php
  $logs = $post->logs;
  
  foreach($logs as $log){
      echo $log->message;
      echo $log->changes;
      echo $log->created_at;
      echo $log->type;
      echo $log->tag;
  }

```

## Credits

- [Saeed Hooshyar](https://github.com/laravelcity)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
