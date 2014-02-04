Tools
===============






* Class name: Tools
* Namespace: 
* Parent class: [Plain_Controller](Plain_Controller.md)





Properties
----------


### $clean

```
public mixed $clean = null
```





* Visibility: **public**
* This property is defined by [Plain_Controller](Plain_Controller.md)


### $csrf_valid

```
public mixed $csrf_valid = false
```





* Visibility: **public**
* This property is defined by [Plain_Controller](Plain_Controller.md)


### $data

```
public mixed $data = array()
```





* Visibility: **public**
* This property is defined by [Plain_Controller](Plain_Controller.md)


### $db_clean

```
public mixed $db_clean = null
```





* Visibility: **public**
* This property is defined by [Plain_Controller](Plain_Controller.md)


### $flash_message

```
public mixed $flash_message = array()
```





* Visibility: **public**
* This property is defined by [Plain_Controller](Plain_Controller.md)


### $footer

```
public mixed $footer = 'footer'
```





* Visibility: **public**
* This property is defined by [Plain_Controller](Plain_Controller.md)


### $header

```
public mixed $header = 'header'
```





* Visibility: **public**
* This property is defined by [Plain_Controller](Plain_Controller.md)


### $html_clean

```
public mixed $html_clean = null
```





* Visibility: **public**
* This property is defined by [Plain_Controller](Plain_Controller.md)


### $is_api

```
public mixed $is_api = false
```





* Visibility: **public**
* This property is defined by [Plain_Controller](Plain_Controller.md)


### $limit

```
public mixed $limit = 30
```





* Visibility: **public**
* This property is defined by [Plain_Controller](Plain_Controller.md)


### $logged_in

```
public mixed $logged_in = false
```





* Visibility: **public**
* This property is defined by [Plain_Controller](Plain_Controller.md)


### $original

```
public mixed $original = null
```





* Visibility: **public**
* This property is defined by [Plain_Controller](Plain_Controller.md)


### $user_admin

```
public mixed $user_admin = false
```





* Visibility: **public**
* This property is defined by [Plain_Controller](Plain_Controller.md)


### $user_id

```
public mixed $user_id
```





* Visibility: **public**
* This property is defined by [Plain_Controller](Plain_Controller.md)


### $user_token

```
public mixed $user_token
```





* Visibility: **public**
* This property is defined by [Plain_Controller](Plain_Controller.md)


Methods
-------


### \Tools::__construct()

```
mixed Tools::\Tools::__construct()()
```





* Visibility: **public**



### \Tools::forgotPassword()

```
mixed Tools::\Tools::forgotPassword()()
```

Generate password recovery token and send it via email
AJAX action



* Visibility: **public**



### \Tools::verifyToken()

```
mixed Tools::\Tools::verifyToken()()
```

Verify if given token is valid
AJAX action



* Visibility: **public**



### \Tools::resetPassword()

```
mixed Tools::\Tools::resetPassword()()
```

Reset users password



* Visibility: **public**



### \Plain_Controller::__construct()

```
mixed Plain_Controller::\Plain_Controller::__construct()()
```





* Visibility: **public**
* This method is defined by [Plain_Controller](Plain_Controller.md)



### \Plain_Controller::addMark()

```
mixed Plain_Controller::\Plain_Controller::addMark()($data)
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)

#### Arguments

* $data **mixed**



### \Plain_Controller::clean()

```
mixed Plain_Controller::\Plain_Controller::clean()()
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)



### \Plain_Controller::figureView()

```
mixed Plain_Controller::\Plain_Controller::figureView()($view, $redirect)
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)

#### Arguments

* $view **mixed**
* $redirect **mixed**



### \Plain_Controller::generateCSRF()

```
mixed Plain_Controller::\Plain_Controller::generateCSRF()()
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)



### \Plain_Controller::getFlashMessages()

```
mixed Plain_Controller::\Plain_Controller::getFlashMessages()()
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)



### \Plain_Controller::getUserInfo()

```
mixed Plain_Controller::\Plain_Controller::getUserInfo()()
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)



### \Plain_Controller::isAdmin()

```
mixed Plain_Controller::\Plain_Controller::isAdmin()()
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)



### \Plain_Controller::isAJAX()

```
mixed Plain_Controller::\Plain_Controller::isAJAX()()
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)



### \Plain_Controller::isAPI()

```
mixed Plain_Controller::\Plain_Controller::isAPI()()
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)



### \Plain_Controller::isCommandLine()

```
mixed Plain_Controller::\Plain_Controller::isCommandLine()()
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)



### \Plain_Controller::isInternalAJAX()

```
mixed Plain_Controller::\Plain_Controller::isInternalAJAX()()
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)



### \Plain_Controller::isSameHost()

```
mixed Plain_Controller::\Plain_Controller::isSameHost()()
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)



### \Plain_Controller::isWebView()

```
mixed Plain_Controller::\Plain_Controller::isWebView()()
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)



### \Plain_Controller::redirectIfInvalidCSRF()

```
mixed Plain_Controller::\Plain_Controller::redirectIfInvalidCSRF()($url)
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)

#### Arguments

* $url **mixed**



### \Plain_Controller::redirectIfLoggedIn()

```
mixed Plain_Controller::\Plain_Controller::redirectIfLoggedIn()($url)
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)

#### Arguments

* $url **mixed**



### \Plain_Controller::redirectIfLoggedOut()

```
mixed Plain_Controller::\Plain_Controller::redirectIfLoggedOut()($url)
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)

#### Arguments

* $url **mixed**



### \Plain_Controller::redirectIfNotAdmin()

```
mixed Plain_Controller::\Plain_Controller::redirectIfNotAdmin()($url)
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)

#### Arguments

* $url **mixed**



### \Plain_Controller::redirectIfNotAPI()

```
mixed Plain_Controller::\Plain_Controller::redirectIfNotAPI()($url)
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)

#### Arguments

* $url **mixed**



### \Plain_Controller::redirectIfNotCommandLine()

```
mixed Plain_Controller::\Plain_Controller::redirectIfNotCommandLine()()
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)



### \Plain_Controller::redirectIfWebView()

```
mixed Plain_Controller::\Plain_Controller::redirectIfWebView()()
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)



### \Plain_Controller::redirectIfNotAJAX()

```
mixed Plain_Controller::\Plain_Controller::redirectIfNotAJAX()($url)
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)

#### Arguments

* $url **mixed**



### \Plain_Controller::renderJSON()

```
mixed Plain_Controller::\Plain_Controller::renderJSON()()
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)



### \Plain_Controller::sessionAddUser()

```
mixed Plain_Controller::\Plain_Controller::sessionAddUser()($user)
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)

#### Arguments

* $user **mixed**



### \Plain_Controller::sessionClear()

```
mixed Plain_Controller::\Plain_Controller::sessionClear()()
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)



### \Plain_Controller::sessionStart()

```
mixed Plain_Controller::\Plain_Controller::sessionStart()()
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)



### \Plain_Controller::setFlashMessage()

```
mixed Plain_Controller::\Plain_Controller::setFlashMessage()($message, $type)
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)

#### Arguments

* $message **mixed**
* $type **mixed**



### \Plain_Controller::view()

```
mixed Plain_Controller::\Plain_Controller::view()($view, $data)
```





* Visibility: **protected**
* This method is defined by [Plain_Controller](Plain_Controller.md)

#### Arguments

* $view **mixed**
* $data **mixed**


