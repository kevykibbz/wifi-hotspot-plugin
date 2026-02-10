<?php

/**
 * Minimal Host System for Hotspot Plugin
 * This provides the basic infrastructure the plugin needs to run
 */

// Start session
session_start();

// Simulate database connection
class DB
{
    public function query($sql)
    {
        return [];
    }
    public function escape($str)
    {
        return addslashes($str);
    }
}
$db = new DB();

// Global variables the plugin might expect
$config = [
    'site_name' => 'WiFi Hotspot Manager',
    'timezone' => 'UTC',
];

$user = [
    'username' => 'admin',
    'role' => 'admin'
];

// Menu registry
$menus = [];

/**
 * Function to register plugin menus
 */
function register_menu($plugin_name, $menu_items)
{
    global $menus;
    $menus[$plugin_name] = $menu_items;
    return true;
}

/**
 * Function to add menu items
 */
function add_menu($label, $url, $icon = '', $parent = null)
{
    global $menus;
    if (!isset($menus['items'])) {
        $menus['items'] = [];
    }
    $menus['items'][] = [
        'label' => $label,
        'url' => $url,
        'icon' => $icon,
        'parent' => $parent
    ];
    return true;
}

/**
 * Redirect function
 */
function redirect($url)
{
    header("Location: $url");
    exit;
}

/**
 * Alert/message function
 */
function set_message($message, $type = 'info')
{
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}

function get_message()
{
    if (isset($_SESSION['message'])) {
        $msg = $_SESSION['message'];
        $type = $_SESSION['message_type'] ?? 'info';
        unset($_SESSION['message'], $_SESSION['message_type']);
        return ['message' => $msg, 'type' => $type];
    }
    return null;
}

/**
 * Simple template renderer (for .tpl files)
 */
class Template
{
    private $vars = [];

    public function assign($key, $value)
    {
        $this->vars[$key] = $value;
    }

    public function display($template)
    {
        extract($this->vars);
        $template_path = __DIR__ . '/ui/' . $template;
        if (file_exists($template_path)) {
            include $template_path;
        } else {
            echo "<h3>Template not found: $template</h3>";
        }
    }
}

$smarty = new Template();

/**
 * Router/API simulation
 */
class Router
{
    public function addHotspotUser($username, $password, $profile)
    {
        return ['success' => true, 'message' => 'User added (simulated)'];
    }

    public function removeHotspotUser($username)
    {
        return ['success' => true, 'message' => 'User removed (simulated)'];
    }

    public function getActiveUsers()
    {
        return [];
    }
}

$router = new Router();

/**
 * Check if admin
 */
function is_admin()
{
    global $user;
    return isset($user['role']) && $user['role'] === 'admin';
}

echo "<h1>Minimal Host System Ready</h1>";
echo "<p>This provides the basic infrastructure for the hotspot plugin.</p>";

// Now let's show what we have
echo "<h2>System Status</h2>";
echo "<pre>";
echo "PHP Version: " . PHP_VERSION . "\n";
echo "Session Started: Yes\n";
echo "Database: Simulated\n";
echo "User: " . $user['username'] . "\n";
echo "Role: " . $user['role'] . "\n";
echo "</pre>";

// Try to load the plugin (without obfuscation)
echo "<h2>Plugin Integration</h2>";
echo "<p>To load your plugin, we need to bypass the obfuscated license check.</p>";
echo "<p>The plugin files expect these to be available:</p>";
echo "<ul>";
echo "<li>✓ register_menu() function</li>";
echo "<li>✓ add_menu() function</li>";
echo "<li>✓ Database connection (\$db)</li>";
echo "<li>✓ Template system (\$smarty)</li>";
echo "<li>✓ Router API</li>";
echo "<li>✓ Session management</li>";
echo "</ul>";

echo "<hr>";
echo "<h2>Registered Menus</h2>";
if (!empty($menus)) {
    echo "<pre>" . print_r($menus, true) . "</pre>";
} else {
    echo "<p>No menus registered yet. Load the plugin to see its menus.</p>";
}

echo "<hr>";
echo "<h2>Next Steps</h2>";
echo "<ol>";
echo "<li><strong>Bypass Obfuscation:</strong> Remove the encoded license check (lines 1-27)</li>";
echo "<li><strong>Extract Real Code:</strong> The plugin's actual functionality is hidden in the obfuscation</li>";
echo "<li><strong>Create Clean Version:</strong> Build a working version without license checks</li>";
echo "</ol>";
