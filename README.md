# PHP Student Portal — Login App

A simple PHP login system with multiple **themes** and **demo users**.

### use the page on
`http://localhost:8080`

## How to use 

```bash
# start the container with db and seed data
Docker compose up --build -d

# to stop the containers
docker compose down
```


## Demo Login Users
See password of demo user from `seed.sql` in `db` dir and use any of those to login

## 🎛 Change Default Theme

You can change the **default theme color** in  
`themes.php` → around **line 162**:

change the variable  `$default = 'your desired theme from above'`

```php
function select_theme(string $default = 'red'): array {
    global $THEMES;
    $key = $_GET['theme'] ?? ($_SESSION['theme'] ?? $default);
    if (!isset($THEMES[$key])) {
         $key = $default;
    }
    $_SESSION['theme'] = $key;
    return ['key' => $key, 'data' => $THEMES[$key]];
}

```
