# Redirect / Link Shortener Server

This server allows you to redirect users through clean, custom URLs. It uses configurable shortcuts (`config.php`) to dynamically generate beautiful, Apple-inspired redirect pages powered by PHP, CSS, and JavaScript.

## Requirements

- PHP 8.x
- Apache Web Server with `mod_rewrite` enabled, or Nginx with an equivalent rewrite configuration.

---

## Configuration

The core of the redirect server is the `config.php` file. It contains global settings and an associative array defining the available shortcuts, target URLs, display text, and countdown timers.

### `config.php`

```php
<?php

// Prevent direct access to this configuration file.
if (!defined("AKASERVER")) {
    die("No direct access allowed.");
}

// Enable the custom redirect endpoint.
// If enabled, anyone can use your server to redirect to arbitrary URLs.
//
// Usage:
// /custom?link=https://google.com&text=Google&continuetimer=3

$enableCustom = true;

// Define your shortcuts.
//
// Example:
// If your website is available at www.mysite.com/aka,
// the endpoint would be:
// https://www.mysite.com/aka/ddg

$akas = [
    // /g -> https://google.com
    "g" => [
        "link" => "https://google.com",
        "text" => "Google",
        "continuetimer" => 3
    ],

    // /ddg -> https://duckduckgo.com
    "ddg" => [
        "link" => "https://duckduckgo.com",
        "text" => "DuckDuckGo",
        "continuetimer" => 5
    ]
];
```

**Security note:** Enabling `$enableCustom` allows visitors to specify their own redirect destinations. This effectively turns your server into a public URL redirect service. Make sure you understand the security implications before enabling this feature.

---

## Setup

First, download the files from this repository and place them in your web server's document root or a dedicated subdirectory.

You can remove the `.md` files if you don't need the documentation on your server.

Make sure that your web server allows `.htaccess` files and that Apache's `mod_rewrite` module is enabled.

The `.htaccess` configuration ensures that incoming requests are forwarded to `index.php`, where the requested endpoint is identified and matched against the configured shortcuts.

This allows you to use clean URLs without having to create a separate file for every redirect.

Theoretically, all files except `index.php` can be protected against direct web access, provided that your server configuration is set up correctly.

**No warranty is provided.** This project is provided as-is. If something doesn't work, feel free to troubleshoot it yourself or open an issue on GitHub.

---

## Maintenance

### Customizing the Display Page (`index.php`)

If you want to customize the appearance, styling, or redirect behavior, edit the `renderTemplate()` function inside `index.php`.

The presentation layer is implemented directly in this function.

The following variables are passed to the template:

- `$link`: The destination URL.
- `$text`: The text displayed to describe the destination.
- `$timer`: The countdown duration in seconds.

The following sections explain the most important customization options.

#### 1. Design & Color Themes

The page supports automatic dark and light mode detection based on the user's saved preferences or system settings.

You can customize the color palette by modifying the CSS variables inside the `<style>` block.

**Dark Mode (Default):** Modify the values under `:root`.

**Light Mode:** Modify the values under `body.light-mode`.

```css
:root {
    --bg-color: #1c1c1e;
    --container-bg: #2c2c2e;
    --text-color: #ffffff;
    --accent-color: #0071e3;
    --border-color: rgba(255, 255, 255, 0.1);
}

body.light-mode {
    --bg-color: #f5f5f7;
    --container-bg: #ffffff;
    --text-color: #1d1d1f;
    --accent-color: #0071e3;
    --border-color: rgba(0, 0, 0, 0.1);
}
```

#### 2. Fonts

The interface uses a system font stack inspired by Apple's design guidelines:

```css
font-family:
    -apple-system,
    BlinkMacSystemFont,
    "Segoe UI",
    Roboto,
    Helvetica,
    Arial,
    sans-serif;
```

To use a custom web font, such as one from Google Fonts, add the corresponding `<link>` element inside the `<head>` section and update the `font-family` property in your CSS.

#### 3. Countdown Animation & Circle Size

The circular countdown indicator is implemented using SVG and CSS animations.

**Duration:**

The animation duration is dynamically determined by the PHP `$timer` variable:

```css
animation: countdown <?php echo $timer; ?>s linear forwards;
```

**Sizing:**

To change the size of the countdown circle, adjust the following SVG attributes:

- `r`: Circle radius.
- `cx`: Horizontal center position.
- `cy`: Vertical center position.

You must also adjust the corresponding `stroke-dasharray` and `stroke-dashoffset` CSS properties to match the new circumference.

#### 4. Fallback Redirect (HTML Meta Refresh)

An HTML meta-refresh tag is included to support visitors who have JavaScript disabled.

```html
<meta http-equiv="refresh" content="<?php echo $timer; ?>; URL=<?php echo htmlspecialchars($link, ENT_QUOTES, 'UTF-8'); ?>">
```

This provides an alternative redirect mechanism if JavaScript is unavailable.

**Note:** Make sure that `$timer` is validated and `$link` is restricted to permitted URL schemes before using them in the generated HTML.
