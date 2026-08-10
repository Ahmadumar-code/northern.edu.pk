<?php
$autoloadPaths = [
    __DIR__ . '/googleclient/vendor/autoload.php',
    __DIR__ . '/vendor/autoload.php',
];
$autoload = null;
foreach ($autoloadPaths as $path) {
    if (file_exists($path)) {
        $autoload = $path;
        break;
    }
}
if (!$autoload) {
    die('Error: Google API PHP client not found. Install the library and ensure googleclient/vendor/autoload.php exists.');
}
require $autoload;




use Google\Client;
use Google\Service\Sheets;

function getClient()
{
    $client = new Client();
    $client->setAuthConfig('123.json');
    $client->setScopes([Sheets::SPREADSHEETS]);
    return $client;
}

function getSheetData($spreadsheetId, $range)
{
    $client = getClient();
    $service = new Sheets($client);
    $response = $service->spreadsheets_values->get($spreadsheetId, $range);
    return $response->getValues();
}

$spreadsheetId = '13xa8oy6G5J8q31QLvxYNLN8EbF41oMBdJwjUol7hhFw';
$range = 'Sheet1';
$originalData = getSheetData($spreadsheetId, $range);
$data = $originalData;
$header = array_shift($data);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="Join us to experience academic excellence and innovation at Northern University." />
    <title>Northern University</title>
    <link rel="icon" href="assets/img/about/Whitelogo.webp" sizes="30x30" type="image/png" />
    <link rel="apple-touch-icon" href="assets/img/all-img/logo.webp" />
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/facultystyle.css">
    <link rel="stylesheet" href="assets/css/flowchart.min.css">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/css/magnific.min.css">
    <link rel="stylesheet" href="assets/css/nice-select.min.css">
    <link rel="stylesheet" href="assets/css/owl.min.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/css/rtl-style.min.css">
    <link rel="stylesheet" href="assets/css/slick.min.css">
    <link rel="stylesheet" href="assets/css/style1.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="assets/css/inpage-style.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script>
        ! function(f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function() {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n;
            n.push = n;
            n.loaded = !0;
            n.version = '2.0';
            n.queue = [];
            t = b.createElement(e);
            t.async = !0;
            t.src = v;
            s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '2389046301230263');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=2389046301230263&ev=PageView&noscript=1" /></noscript>



    <style>
        body {
            background-color: white !important;
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: black;
        }

        .search-container {
            margin-top: 200px;
            text-align: center;
        }

        h1 {
            color: #3e4095;
        }

        .search-box {
            margin-top: 20px;
        }

        .search-input {
            width: 80%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 18px;
        }

        #submitButton {
            background-color: #3e4095;
            color: white;
            padding: 10px 20px;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color .3s;
        }

        #submitButton:disabled {
            background-color: #b0b2e1;
            cursor: not-allowed;
        }

        .whatsapp-icon {
            position: fixed;
            right: 20px;
            bottom: 20px;
            border-radius: 50%;
            padding: 10px;
            z-index: 1000;
            animation: float 3s ease-in-out infinite;
        }

        .whatsapp-icon img {
            width: 60px;
            transition: transform .3s;
        }

        .whatsapp-icon:hover {
            transform: scale(1.2);
        }

        .message-box {
            background-color: #f0f0f0;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }

        .fixed-navbar {
            border-bottom: 2px solid #3e4095;
            margin-top: -30px;
            position: fixed;
            top: 0;
            left: 0;
            background: white;
            width: 109%;
            padding: 10px 20px;
            z-index: 1000;
        }

        .result-container {
            margin-top: 30px;
        }

        #resultTable {
            margin: 0 auto;
            border-collapse: collapse;
            width: 90%;
            max-width: 1000px;
            font-size: 16px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .1);
            background: #fff;
        }

        #resultTable thead {
            background: #3e4095;
            color: white;
        }

        #resultTable th,
        #resultTable td {
            padding: 12px 15px;
            text-align: center;
            border: 1px solid #ddd;
        }

        #resultTable tbody tr:hover {
            background: #f1f1f1;
            transition: background .3s;
        }


        @media (max-width: 1200px) {
            .search-input {
                width: 70%;
            }

            #submitButton {
                width: 100%;
            }

            #resultTable {
                width: 95%;
            }
        }

        @media (max-width: 992px) {
            .search-input {
                width: 80%;
            }

            .whatsapp-icon img {
                width: 50px;
            }

            #resultTable {
                width: 100%;
            }
        }

        @media (max-width: 768px) {
            .search-input {
                width: 90%;
            }

            .fixed-navbar {
                width: 100%;
                padding: 15px;
            }

            .whatsapp-icon img {
                width: 40px;
            }

            #submitButton {
                width: 100%;
                margin-top: 20px;
            }
        }

        @media (max-width: 480px) {
            .search-input {
                width: 100%;
            }

            .whatsapp-icon {
                right: 10px;
                bottom: 10px;
            }

            .whatsapp-icon img {
                width: 40px;
            }

            #submitButton {
                font-size: 16px;
                margin-top: 20px;
            }

            #resultTable th,
            #resultTable td {
                padding: 10px;
            }
        }
    </style>

</head>

<body class="container-fluid">
    <div class="fixed-navbar1">
        <?php include 'navbar.php'; ?>
    </div>

    <div class="search-container">
        <h2>Degree Verification</h2>
        <h5>Enter your details below to verify the status of your degree.</h5>

        <form id="degreeVerificationForm">
            <div class="search-box">
                <input type="text" class="search-input" placeholder="Enter your Registration Number..." id="registration_number" required />
                <button type="submit" id="submitButton" disabled>Search</button>
            </div>
            <div class="recaptcha-container" style="margin-top:20px; display:flex; justify-content:center;">
                <div class="g-recaptcha"
                    data-sitekey="6LeSXg4rAAAAAHjEdJRJ3dPxHBt8jzI1oJ3ezFbJ"
                    data-callback="enableSubmit"
                    data-expired-callback="disableSubmit"
                    data-error-callback="disableSubmit">
                </div>
            </div>
        </form>

        <div class="result-container" id="resultContainer">

        </div>
    </div>

    <?php include 'footer.php'; ?>

    <a href="https://wa.me/+923115373846" class="whatsapp-icon" target="_blank" title="Chat with us on WhatsApp">
        <img src="assets1/icons/whatsapp1.png" alt="WhatsApp">
    </a>
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/circle-progress.js"></script>
    <script src="assets/js/counter-up.min.js"></script>
    <script src="assets/js/fontawesome.min.js"></script>
    <script src="assets/js/jQuery.rProgressbar.min.js"></script>
    <script src="assets/js/magnific.min.js"></script>
    <script src="assets/js/nice-select.min.js"></script>
    <script src="assets/js/owl.carousel.min.js"></script>
    <script src="assets/js/owl.carousel.min2.js"></script>
    <script src="assets/js/aos.js"></script>
    <script src="assets/js/owl.min.js"></script>
    <script src="assets/js/owl.min2.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/slick.min.js"></script>
    <script src="assets/js/slick.min2.js"></script>
    <script src="assets/js/waypoint.min.js"></script>
    <script src="assets/js/wow.min.js"></script>

    <!--<script>-->
    <!--    const header = <?php echo json_encode($header); ?>;-->
    <!--    const sheetData = <?php echo json_encode($data); ?>;-->

    <!--    function enableSubmit() {-->
    <!--        document.getElementById('submitButton').disabled = false;-->
    <!--    }-->

    <!--    function disableSubmit() {-->
    <!--        document.getElementById('submitButton').disabled = true;-->
    <!--    }-->

    <!--    document.getElementById('degreeVerificationForm').addEventListener('submit', function(e) {-->
    <!--        e.preventDefault();-->
    <!--        const reg = document.getElementById('registration_number').value.trim();-->
    <!--        const resultDiv = document.getElementById('resultContainer');-->
    <!--        resultDiv.innerHTML = '';-->


    <!--        const row = sheetData.find(r => r[1] === reg);-->
    <!--        if (row) {-->

    <!--            const table = document.createElement('table');-->
    <!--            table.id = 'resultTable';-->
    <!--            const thead = document.createElement('thead');-->
    <!--            const trh = document.createElement('tr');-->
    <!--            header.forEach(col => {-->
    <!--                const th = document.createElement('th');-->
    <!--                th.textContent = col;-->
    <!--                trh.appendChild(th);-->
    <!--            });-->
    <!--            thead.appendChild(trh);-->
    <!--            table.appendChild(thead);-->
    <!--            const tbody = document.createElement('tbody');-->
    <!--            const trb = document.createElement('tr');-->
    <!--            row.forEach(cell => {-->
    <!--                const td = document.createElement('td');-->
    <!--                td.textContent = cell;-->
    <!--                trb.appendChild(td);-->
    <!--            });-->
    <!--            tbody.appendChild(trb);-->
    <!--            table.appendChild(tbody);-->


    <!--            const h3 = document.createElement('h3');-->
    <!--            h3.textContent = 'Details of Registration Number: ' + reg;-->
    <!--            resultDiv.appendChild(h3);-->
    <!--            resultDiv.appendChild(table);-->
    <!--        } else {-->

    <!--            const box = document.createElement('div');-->
    <!--            box.className = 'message-box';-->
    <!--            const msg = document.createElement('h3');-->
    <!--            msg.textContent = 'No matching registration number found.';-->
    <!--            box.appendChild(msg);-->
    <!--            resultDiv.appendChild(box);-->
    <!--        }-->
    <!--    });-->
    <!--</script>-->

    <script>
        const header = <?php echo json_encode($header); ?>;
        const sheetData = <?php echo json_encode($data); ?>;

        function enableSubmit() {
            document.getElementById('submitButton').disabled = false;
        }

        function disableSubmit() {
            document.getElementById('submitButton').disabled = true;
        }

        document.getElementById('degreeVerificationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const reg = document.getElementById('registration_number').value.trim();
            const resultDiv = document.getElementById('resultContainer');
            resultDiv.innerHTML = '';

            const row = sheetData.find(r => r[1] === reg);

            const box = document.createElement('div');
            box.className = 'message-box';
            const msg = document.createElement('h3');

            if (row) {
                msg.textContent = 'The status of this Degree is VERIFIED';
                msg.style.color = '#3e4095';
            } else {
                msg.textContent = 'Degree does not exist';
                msg.style.color = 'red';
            }

            box.appendChild(msg);
            resultDiv.appendChild(box);
        });
    </script>
</body>

</html>