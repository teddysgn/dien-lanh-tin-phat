
    <link rel="shortcut icon" href="<?= option('upload_folder'); ?>settings/<?= $settings['logo'];?>">
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="/public/assets/frontend/themify.css" rel="stylesheet" type="text/css"/>
    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,400i|Montserrat:400,700" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#13b1cd',
                        secondary: '#13b1cd',
                        dark: '#121212',
                        darkgray: '#1e1e1e',
                    }
                }
            }
        }
    </script>
   
    <?= \System\Libraries\Render::renderAsset('head', 'frontend') ?>
    <style>
        @media (max-width: 768px) {
            .bg-fix {
                background-attachment: scroll !important;
            }
        }
    </style>
