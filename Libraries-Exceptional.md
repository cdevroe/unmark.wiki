<table>
    <tr>
        <th>Library</th>
        <th>Extends</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>Exceptional</td>
        <td>N/A</td>
        <td>/application/libraries/Exceptional.php</td>
    </tr>
</table>


This library is used to log errors and exceptions. It will also allow you to add your own custom error tracking library if you wish. You can read more about that [here](Custom#wiki-error-tracking).

## Methods

### `__construct` - Public
Called automatically at object creation and does the following:

* Sets the handlers for all exceptions and errors for PHP

______

### `createTrace` - Public
Will attempt to create/correct the backtrace for you. If the `type` argument is not set below, the method will call `error_get_last` to obtain the error type, message, file and number line number for you. This is only helpful for PHP errors. If you already have the exception object from a valid exception please use the `logException` method. This method is also automatically called with PHP errors, notices and warnings. You can manually log items using the example below.

This method will automatically send the information compiled to Airbrake for you if it can.

#### Arguments
<table>
    <tr>
        <th>Variable</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>$type</td>
        <td>string</td>
        <td>null</td>
        <td>No</td>
        <td>The error type constant.</td>
    </tr>
    <tr>
        <td>$message</td>
        <td>string</td>
        <td>null</td>
        <td>No</td>
        <td>The message to set with the backtrace.</td>
    </tr>
    <tr>
        <td>$file</td>
        <td>string</td>
        <td>null</td>
        <td>No</td>
        <td>The file that errored.</td>
    </tr>
    <tr>
        <td>$line</td>
        <td>string</td>
        <td>null</td>
        <td>No</td>
        <td>The line number.</td>
    </tr>
    <tr>
        <td>$custom_data</td>
        <td>array</td>
        <td>array()</td>
        <td>No</td>
        <td>Any custom data (key/value) pairs to send with the request.</td>
    </tr>
</table>

#### Example
```php
$this->exceptional->createTrace(E_ERROR, 'Error Message', __FILE__, __LINE__, array(
    'info_1' => print_r($info, true),
    'info_2' => $token
));
```
______

### `logException` - Public
Will take the exception object passed, correct the trace object and send it to Airbrake to be processed. This method is also automatically called from PHP when it can be. You can also call it yourself using the example below.

#### Arguments
<table>
    <tr>
        <th>Variable</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>$e</td>
        <td>object</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The complete exception object provided by PHP.</td>
    </tr>
</table>

#### Example
```php
try {
    // do something
}
catch ($e) {
    $this->exceptional->logException($e);
}
```
______

### `sendToTracker` - Public
Sends the information to your custom error tracking class or simply logs to the default CodeIgniter error log.

#### Arguments
<table>
    <tr>
        <th>Variable</th>
        <th>Type</th>
        <th>Default</th>
        <th>Required</th>
        <th>Description</th>
    </tr>
    <tr>
        <td>$message</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The general message to send to airbrake about this exception.</td>
    </tr>
    <tr>
        <td>$type</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The type of exception (error, exception, notice, etc).</td>
    </tr>
    <tr>
        <td>$backtrace</td>
        <td>object or array</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The trace object from the request.</td>
    </tr>
    <tr>
        <td>$custom_data</td>
        <td>array</td>
        <td>array()</td>
        <td>No</td>
        <td>Any custom data to send wtih the request (key/values).</td>
    </tr>
    <tr>
        <td>$exception_object</td>
        <td>object</td>
        <td>false</td>
        <td>No</td>
        <td>The raw exception object. If passed it will be passed on to any custom tracking class.</td>
    </tr>
</table>

#### Example
```php
$this->sendToTracker('Exception: ' . $e->getMessage(), 'Exception', $trace);
```
______

### `setHandlers` - Public
Simply sets the exception handler for PHP and the register shutdown function for fatal errors. CodeIgniter already sets the error handler for us.


#### Example
```php
$this->setHandlers();

// The code
set_exception_handler(array($this, 'logException'));
register_shutdown_function(array($this, 'createTrace'));
```