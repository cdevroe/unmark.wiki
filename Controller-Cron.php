
<table>
    <tr>
        <th>Controller</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Cron</td>
        <td><a href="https://github.com/plainmade/nilai/wiki/Controller-Plain">Plain_Controller</a></td>
        <td>/application/controllers/cron.php</td>
    </tr>
</table>


This controller handles all the requests for cron jobs for the service.


## Methods

### `__construct` - Public
Called automatically which in turn calls the parent constructor. It also does the following:

* Checks if request is coming from command line, redirect out if not


### `index` - Protected
Default route. Simply prints out a statement.


#### Example
```shell
$ php index.php cron
```
______



### `processEmbeds` - Protected
Used to run through all the marks in the `marks` table and look for embeds. If an embed is found, it saves it; else marks the record as processed.

#### Example
```shell
$ php index.php cron processEmbeds
```