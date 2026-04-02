<?php
session_start();

// Nếu không có flash thì quay về trang trước hoặc trang đăng nhập
if (empty($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'dang_nhap.php'));
    exit;
}

$flash = $_SESSION['flash'];
unset($_SESSION['flash']);

// Chuẩn bị dữ liệu an toàn
$title = htmlspecialchars($flash['title'] ?? 'Thông báo');
$message = htmlspecialchars($flash['message'] ?? '');
$color1 = $flash['color1'] ?? '#1abc9c';
$color2 = $flash['color2'] ?? '#16a085';
$link_raw = $flash['link'] ?? 'javascript:history.back()';
$link_text = htmlspecialchars($flash['link_text'] ?? '← Quay lại');
$auto_redirect = !empty($flash['auto_redirect']); // boolean
$auto_url_raw = $flash['auto_url'] ?? $link_raw;
$auto_seconds = intval($flash['auto_seconds'] ?? 2);

// Đảm bảo URL an toàn cho meta refresh (không dùng htmlspecialchars cho meta vì cần raw URL)
$meta_refresh = '';
if ($auto_redirect) {
    $meta_refresh = '<meta http-equiv="refresh" content="' . $auto_seconds . ';url=' . htmlspecialchars($auto_url_raw) . '">';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?></title>
    <?= $meta_refresh ?>
    <style>
        :root{
            --radius:16px;
            --maxw:880px;
            --font: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        *{box-sizing:border-box}
        html,body{height:100%;margin:0;font-family:var(--font);background:linear-gradient(180deg,#0f1727,#0b2540);display:flex;align-items:center;justify-content:center;padding:20px}
        .card{
            width:100%;
            max-width:var(--maxw);
            border-radius:var(--radius);
            overflow:hidden;
            box-shadow:0 20px 50px rgba(2,6,23,0.6);
            color:#fff;
            background:linear-gradient(135deg, <?= htmlspecialchars($color1) ?>, <?= htmlspecialchars($color2) ?>);
            position:relative;
        }
        .card .head{
            display:flex;
            align-items:center;
            gap:18px;
            padding:28px 28px 18px 28px;
        }
        .badge{
            width:68px;height:68px;border-radius:14px;background:rgba(255,255,255,0.08);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:22px;
            box-shadow:inset 0 -6px 18px rgba(0,0,0,0.2);
        }
        .title{
            font-size:22px;font-weight:700;line-height:1.1;
            text-shadow: 0 2px 6px rgba(0,0,0,0.25);
        }
        .body{
            padding:18px 28px 28px 28px;background:rgba(255,255,255,0.06);
            color:#fff;
        }
        .message{
            font-size:16px;line-height:1.6;white-space:pre-wrap;margin-bottom:18px;
        }
        .actions{
            display:flex;gap:12px;flex-wrap:wrap;align-items:center;
        }
        .btn{
            padding:10px 18px;border-radius:12px;text-decoration:none;color:inherit;font-weight:700;border:2px solid rgba(255,255,255,0.14);backdrop-filter: blur(2px);
            transition:transform .12s ease,opacity .12s;
        }
        .btn:hover{transform:translateY(-4px);opacity:.98}
        .btn-primary{background:rgba(0,0,0,0.18);color:#fff}
        .btn-muted{background:transparent;color:#fff;opacity:.95}
        .small{font-size:13px;opacity:0.95;margin-top:12px}
        /* responsive */
        @media (max-width:600px){
            .head{gap:12px;padding:18px}
            .body{padding:16px}
            .title{font-size:18px}
            .message{font-size:15px}
        }
    </style>
</head>
<body>
    <div class="card" role="alert" aria-live="polite">
        <div class="head">
            <div class="badge">!</div>
            <div>
                <div class="title"><?= $title ?></div>
                <div class="small"><?= htmlentities($_SERVER['HTTP_HOST'] ?? '') ?></div>
            </div>
        </div>
        <div class="body">
            <div class="message"><?= $message ?></div>
            <div class="actions">
                <a class="btn btn-primary" href="<?= htmlspecialchars($link_raw) ?>"><?= $link_text ?></a>
                <?php if ($auto_redirect): ?>
                    <a class="btn btn-muted" href="<?= htmlspecialchars($auto_url_raw) ?>">Đi đến ngay</a>
                <?php endif; ?>
            </div>
            <?php if ($auto_redirect): ?>
                <div class="small">Tự động chuyển trong <?= $auto_seconds ?> giây...</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
