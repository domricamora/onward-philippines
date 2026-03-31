<!DOCTYPE html>
<html lang="en"> 
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Onward Philippines  | Login Page</title><!--begin::Primary Meta Tags-->
    <link rel="icon" type="image/x-icon" href="images/favicon.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="Onward Philippines | Login Page">
    <meta name="author" content="We.Connect">
    <meta name="description" content="Gate of Heaven System Login Page.">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous"><!--end::Fonts--><!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.3.0/styles/overlayscrollbars.min.css" integrity="sha256-dSokZseQNT08wYEWiz5iLI8QPlKxG+TswNRD8k35cpg=" crossorigin="anonymous"><!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css" integrity="sha256-Qsx5lrStHZyR9REqhUF8iQt73X06c8LGIUPzpOhwRrI=" crossorigin="anonymous"><!--end::Third Party Plugin(Bootstrap Icons)--><!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="../admin/dist/css/adminlte.css"><!--end::Required Plugin(AdminLTE)-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
    <style>
        body{
            background:#eee url("images/bg.png") no-repeat fixed center;
        }
        a{
            text-decoration:none;
            color:#ffffff;
            font-size:14px;
            text-transform:uppercase;
            border:3px solid #0091ed;
            padding:5px 8px;
            background:#0065a5;        }
        .branding{
            width:80%;
            margin:10%;
            text-transform:capitalize;            
            text-align:right;
            color:#003e66;
        }
        h2{
            font-size:28px;
            font-family: "Roboto", sans-serif;
            font-weight: 900;
            font-style: normal;
            margin:0px;
        }
        h4{
            font-size:18px;
            color:#006aad;
            margin:0px;
            font-family: "Roboto", sans-serif;
  font-weight: 500;
  font-style: normal;
        }
        .roboto-thin {
  `      font-family: "Roboto", sans-serif;
        font-weight: 100;
        font-style: normal;
        }

        .roboto-light {
        font-family: "Roboto", sans-serif;
        font-weight: 300;
        font-style: normal;
        }

        .roboto-regular {
        font-family: "Roboto", sans-serif;
        font-weight: 400;
        font-style: normal;
        }

        .roboto-medium {
        font-family: "Roboto", sans-serif;
        font-weight: 500;
        font-style: normal;
        }

        .roboto-bold {
        font-family: "Roboto", sans-serif;
        font-weight: 700;
        font-style: normal;
        }

        .roboto-black {
        font-family: "Roboto", sans-serif;
        font-weight: 900;
        font-style: normal;
        }

        .roboto-thin-italic {
        font-family: "Roboto", sans-serif;
        font-weight: 100;
        font-style: italic;
        }

        .roboto-light-italic {
        font-family: "Roboto", sans-serif;
        font-weight: 300;
        font-style: italic;
        }

        .roboto-regular-italic {
        font-family: "Roboto", sans-serif;
        font-weight: 400;
        font-style: italic;
        }

        .roboto-medium-italic {
        font-family: "Roboto", sans-serif;
        font-weight: 500;
        font-style: italic;
        }

        .roboto-bold-italic {
        font-family: "Roboto", sans-serif;
        font-weight: 700;
        font-style: italic;
        }

        .roboto-black-italic {
        font-family: "Roboto", sans-serif;
        font-weight: 900;
        font-style: italic;
        }
`
    </style>
</head>
<body  class="login-page bg-body-secondary">
<?php 
if(isset($_SESSION)){
session_destroy();}
//echo gethostbyaddr($_SERVER['REMOTE_ADDR']);

?>
    <div class="branding roboto-regular">
        <img width="200px" src="images/op-logo-small.png" />
        <h2>ONWARDS PHILIPPINES</h2><h4>BAYANIHAN DAMAYAN PEOPLE’S NATIONAL MOVEMENT</h4>
        <p style="margin-top:50px;" class="roboto-medium"><a href="login.php">Login Now</a></p>
       
    </div>



</body>
</html>