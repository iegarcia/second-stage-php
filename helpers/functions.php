<?php
function includeSweetAlert()
{
    static $included = false;

    if ($included) {
        return;
    }

    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
    $included = true;
}

function showMessage($text, $icon, $redirectUrl = BASE_URL, $delayMs = 1500)
{
    includeSweetAlert();

    $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    $icon = htmlspecialchars($icon, ENT_QUOTES, 'UTF-8');

    $redirectScript = '';
    if ($redirectUrl) {
        $redirectUrl = htmlspecialchars($redirectUrl, ENT_QUOTES, 'UTF-8');
        $redirectScript = "setTimeout(function() { window.location.href = '{$redirectUrl}'; }, {$delayMs});";
    }

    echo "<script>
        Swal.fire({
            title: '{$text}',
            icon: '{$icon}',
            showConfirmButton: false,
            timer: {$delayMs},
            timerProgressBar: true
        }).then(() => {
            {$redirectScript}
        });
    </script>";
}
