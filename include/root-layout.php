<!DOCTYPE html>

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="en-US">

<head>
    <meta charset="utf-8">
    <title><?php echo $pageTitle ?? 'CRM'; ?></title>

    <meta name="author" content="themesflat.com">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . $webRoot . '/include/general-css.php'); ?>


</head>

<body>

    <div class="app-shell">
        <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . $webRoot . '/include/left-menu.php'); ?>

        <div class="app-content-col" style="flex: 1; min-width: 0; display: flex; flex-direction: column;">
            <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . $webRoot . '/include/header.php'); ?>

            <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                <div class="d-flex flex-column flex-column-fluid">
                    <?php require_once $content; ?>
                </div>
            </div>
        </div>
    </div>

    <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . $webRoot . '/include/components/view-image.php'); ?>
    <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . $webRoot . '/include/components/stock-alert.php'); ?>
    <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . $webRoot . '/include/general-js.php'); ?>

</body>

</html>