# Redirect / Link Shortener Server

This server is designed to redirect users via clean, custom URLs. It utilizes configurable shortcuts (`config.php`) to dynamically generate beautiful, Apple-inspired redirect pages using PHP, CSS, and JavaScript.

## Requirements
* PHP 8.x
* Apache Web Server (with `mod_rewrite` enabled) or Nginx

---

## Configuration

The core of the redirect server is the `config.php` file. This file contains global variables and an associative array that defines the shortcut slugs, target URLs, display text, and countdown timers.

### `config.php`
```php
<?php
#include-only safety
if (!defined("AKASERVER")) {
    die("no web entry");
}
# enables the custom web endpoint. If you want to use it dynamicly, you can 
# choose that. However, you make your redirect server usable for everyone. 
# So, anyone who knows about you and your server can use it. 
# USAGE: /custom?link=https://google.com&text=Google&continuetimer=3
$enableCustom = true;
# defines the endpoint. if your website is available at www.mysite.com/aka, # your webentry is (domain)/(entry), 
# Sample: https://aka.mysite.com/g or https://mysite.com/aka/ddg
$akas = [
    #endpoint /g
    "g" => [
        "link" => "https://google.com",
        "text" => "Google",
        "continuetimer" => 3
    ],
    #endpoint /ddg
    "ddg" => [
        "link" => "https://duckduckgo.com",
        "text" => "Duck Duck Go",
        "continuetimer" => 5
    ]
];
```
## Setup
First, you need the files in this repository. Download them and paste them into your web folder. you can remove the .md, you don't need it, if you haven't already done that. Please make sure that .htaccess-files are enabled by your webserver. In these files is marked, that every file that in this directory is requested, is redirected to the index.php, which finds out what you looked for, and searches for a endpoint with that name. theorethicly, every file except for the index.php is secure, fun fact. No warranty to work! ;) Anyways, you can try it out. If it works, congratulations! it works! If not, please try to fix this problem for yourself or create an issue on github. 
## Maintenance
### Customizing the Display Page (index.php)

If you want to change the visual appearance, styling, or the core redirect behavior, you need to edit the `renderTemplate()` function inside `index.php`. 

The presentation layer is built directly into this file and uses the following variables passed from the router:
* `$link`: The destination URL.
* `$text`: The bold string describing the destination.
* `$timer`: The countdown duration in seconds.

Here is a guide to the key components you can modify:

#### 1. Design & Color Themes (CSS Variables)
The page supports automatic dark/light mode detection based on the user's `localStorage` or default settings. You can change the color palette by modifying the CSS variables inside the `<style>` block:

* **Dark Mode (Default):** Modify the values under `:root`.
* **Light Mode:** Modify the values under `body.light-mode`.

```css
--bg-color: #1c1c1e;        /* Page background */
--container-bg: #2c2c2e;    /* The redirect box background */
--text-color: #ffffff;      /* Main text color */
--accent-color: #0071e3;    /* Countdown circle & button color */
--border-color: rgba(255, 255, 255, 0.1);
```
### Customizing the Display Page (index.php)

If you want to change the visual appearance, styling, or the core redirect behavior, you need to edit the `renderTemplate()` function inside `index.php`. 

The presentation layer is built directly into this file and uses the following variables passed from the router:
* `$link`: The destination URL.
* `$text`: The bold string describing the destination.
* `$timer`: The countdown duration in seconds.

Here is a guide to the key components you can modify:

#### 1. Design & Color Themes (CSS Variables)
The page supports automatic dark/light mode detection based on the user's `localStorage` or default settings. You can change the color palette by modifying the CSS variables inside the `<style>` block:

* **Dark Mode (Default):** Modify the values under `:root`.
* **Light Mode:** Modify the values under `body.light-mode`.

```css
:root {
    --bg-color: #1c1c1e;        /* Page background (Dark) */
    --container-bg: #2c2c2e;    /* Inside the redirect box (Dark) */
    --text-color: #ffffff;      /* Typography color (Dark) */
    --accent-color: #0071e3;    /* Spinner element & button background */
    --border-color: rgba(255, 255, 255, 0.1);
}

body.light-mode {
    --bg-color: #f5f5f7;        /* Page background (Light) */
    --container-bg: #ffffff;    /* Inside the redirect box (Light) */
    --text-color: #1d1d1f;      /* Typography color (Light) */
    --accent-color: #0071e3;    
    --border-color: rgba(0, 0, 0, 0.1);
}
```
#### 2. Fonts

The interface uses a system font stack modeled after Apple’s design guidelines: <pre>-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif</pre>. To use a custom web font (like Google Fonts), inject the <link> tag inside the <head> section and update the font-family property in the body selector.
#### 3. Countdown Animation & Circle Size

The circular countdown is driven by an SVG path and an animated CSS stroke property:

* Duration: The CSS keyframe animation (@keyframes countdown) scales dynamically based on the PHP \$timer variable (animation: countdown <?php echo $timer; ?>s linear forwards;).

* Sizing: If you want to change the size of the loading circle, you must alter the r (radius), cx, and cy attributes of the <circle> tag inside the HTML, as well as the stroke-dasharray and stroke-dashoffset values in the CSS.

#### 4. Fallback Redirect (HTML Meta Refresh)

To handle clients that have JavaScript disabled, an HTML meta-refresh tag is included:
```HTML

<meta http-equiv="refresh" content="<?php echo $timer; ?>; URL=<?php echo $link; ?>">
```
This ensures the redirection executes safely even if the custom browser scripts fail to run.
