<table>
    <tr>
        <th>Name</th>
        <th>Path</th>
    </tr>
    <tr>
        <td>oEmbed Helper</td>
        <td>/application/helpers/oembed_helper.php</td>
    </tr>
</table>


These methods pull data in for the saved URL to present content about the mark.

For this we use the service [Embed.ly](http://embed.ly) to handle the processing of the URL.

In order to use this you need to signup for a free account and then add you API key.

You can find the API config setting under `/application/config/all/app.php` towards the bottom.

Replace `$config['embedly_api_key'] = '';` with `$config['embedly_api_key'] = 'YOUR_API_KEY';`.


## Load the helper
```php
$this->load->helper('oembed');
```

## Methods

### `oembed`
Processes the URL and returns content.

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
        <td>$url</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The URL to process</td>
    </tr>
    <tr>
        <td>$key</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The API key for Embed.ly (see above)</td>
    </tr>
</table>

______

### `checkOEmbedUrl`
A method containing a list of whitelisted URl's so the service is not checking every URL. Feel free to add your own.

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
        <td>$url</td>
        <td>string</td>
        <td>N/A</td>
        <td>Yes</td>
        <td>The URL to check against</td>
    </tr>
</table>