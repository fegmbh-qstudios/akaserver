<?php
define("AKASERVER", true);

require_html_response();

function require_html_response() {
    require_once 'config.php';

    $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    
    $slug = basename(trim($requestUri, '/'));

    $targetLink = "";
    $targetText = "Weiterleitung";
    $countdown = 3;

    if ($slug === 'custom' && $enableCustom) {
        $targetLink = isset($_GET['link']) ? filter_var($_GET['link'], FILTER_VALIDATE_URL) : '';
        $targetText = isset($_GET['text']) ? htmlspecialchars($_GET['text'], ENT_QUOTES, 'UTF-8') : 'Externe Webseite';
        $countdown = isset($_GET['continuetimer']) ? (int)$_GET['continuetimer'] : 3;
    } elseif (array_key_exists($slug, $akas)) {
        $targetLink = $akas[$slug]['link'];
        $targetText = $akas[$slug]['text'];
        $countdown = isset($akas[$slug]['continuetimer']) ? $akas[$slug]['continuetimer'] : 3;
    }

    if (empty($targetLink)) {
        header("HTTP/1.1 404 Not Found");
        echo "Endpoint nicht gefunden.";
        exit;
    }

    renderTemplate($targetLink, $targetText, $countdown);
}

function renderTemplate($link, $text, $timer) {
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="<?php echo $timer; ?>; URL=<?php echo $link; ?>">
    <title>Weiterleitung...</title>
    <style>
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

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            transition: background-color 0.3s, color 0.3s;
        }

        .redirect-box {
            background-color: var(--container-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.2);
            max-width: 400px;
            width: 100%;
            box-sizing: border-box;
        }

        body.light-mode .redirect-box {
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.05);
        }

        h2 {
            margin: 0 0 10px 0;
            font-size: 22px;
            font-weight: 600;
        }

        p {
            opacity: 0.7;
            font-size: 15px;
            margin: 0 0 25px 0;
            line-height: 1.4;
        }

        .countdown-container {
            position: relative;
            width: 80px;
            height: 80px;
            margin: 0 auto 25px auto;
        }

        .countdown-number {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
            font-weight: bold;
            color: var(--accent-color);
        }

        svg {
            position: absolute;
            top: 0;
            left: 0;
            width: 80px;
            height: 80px;
            transform: rotate(-90deg);
        }

        circle {
            stroke-dasharray: 220;
            stroke-dashoffset: 0;
            stroke-linecap: round;
            stroke-width: 4;
            stroke: var(--accent-color);
            fill: transparent;
            animation: countdown <?php echo $timer; ?>s linear forwards;
        }

        @keyframes countdown {
            from { stroke-dashoffset: 0; }
            to { stroke-dashoffset: 220; }
        }

        .btn-manual {
            display: inline-block;
            background: var(--accent-color);
            color: white;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            transition: opacity 0.2s, transform 0.1s;
        }

        .btn-manual:hover {
            opacity: 0.9;
        }

        .btn-manual:active {
            transform: scale(0.98);
        }
    </style>
</head>
<body>

    <div class="redirect-box">
        <div class="countdown-container">
            <svg>
                <circle r="35" cx="40" cy="40"></circle>
            </svg>
            <div class="countdown-number" id="countdown"><?php echo $timer; ?></div>
        </div>
        <h2>Einen Moment bitte...</h2>
        <p>Du wirst in Kürze zu <br><strong><?php echo $text; ?></strong><br> weitergeleitet.</p>
        
        <a href="<?php echo $link; ?>" class="btn-manual">Sofort beitreten</a>
    </div>

    <script>
        const savedTheme = localStorage.getItem('theme') || 'dark';
        if (savedTheme === 'light') {
            document.body.classList.add('light-mode');
        }

        let timeLeft = <?php echo $timer; ?>;
        const countdownEl = document.getElementById('countdown');
        
        const timer = setInterval(() => {
            timeLeft--;
            if (timeLeft >= 0) {
                countdownEl.innerText = timeLeft;
            }
            if (timeLeft <= 0) {
                clearInterval(timer);
                window.location.href = "<?php echo $link; ?>";
            }
        }, 1000);
    </script>

</body>
</html>
<?php
}
?>








