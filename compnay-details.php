<?php
require_once './admin/DB.php';

/* ---------- CURRENT CID (company.id) ---------- */
$cid = $_GET['id'] ?? null;

/* ---------- IF NO CID → FIRST COMPANY ---------- */
if (!$cid) {
    $first = $conn->query("SELECT id FROM company ORDER BY id ASC LIMIT 1");
    $rowFirst = $first->fetch_assoc();
    $cid = $rowFirst['id'] ?? 0;
}

/* ---------- MAIN DATA (company + company_details by CID) ---------- */
$sql = "
SELECT 
    cd.*,
    c.heading
FROM company c
LEFT JOIN company_details cd ON cd.cid = c.id
WHERE c.id = ?
LIMIT 1
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $cid);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

/* ---------- IMAGES ---------- */
$image1 = $data['image1'] ?? '';
$image2 = $data['image2'] ?? '';
$image3 = $data['image3'] ?? '';
$image4 = $data['image4'] ?? '';
$image5 = $data['image5'] ?? '';
$image6 = $data['image6'] ?? '';
$image7 = $data['image7'] ?? '';
$image8 = $data['image8'] ?? '';

/* ---------- NEXT COMPANY (by CID) ---------- */
$nextStmt = $conn->prepare(
    "SELECT id FROM company WHERE id > ? ORDER BY id ASC LIMIT 1"
);
$nextStmt->bind_param("i", $cid);
$nextStmt->execute();
$nextRow = $nextStmt->get_result()->fetch_assoc();
$nextCid = $nextRow['id'] ?? null;

/* ---------- PREVIOUS COMPANY (by CID) ---------- */
$prevStmt = $conn->prepare(
    "SELECT id FROM company WHERE id < ? ORDER BY id DESC LIMIT 1"
);
$prevStmt->bind_param("i", $cid);
$prevStmt->execute();
$prevRow = $prevStmt->get_result()->fetch_assoc();
$prevCid = $prevRow['id'] ?? null;
?>



<!DOCTYPE html>
<html lang="en-US">

    <?php
    include './headerLink.php';
    ?>
    <link href="assets/css/grid.min.css" rel="stylesheet" type="text/css"/>
    <link href="assets/css/main2.min.css" rel="stylesheet" type="text/css"/>


    <style id='elementor-frontend-inline-css' type='text/css'>
        .elementor-kit-5{
            --e-global-color-primary:#6EC1E4;
            --e-global-color-secondary:#54595F;
            --e-global-color-text:#7A7A7A;
            --e-global-color-accent:#61CE70;
            --e-global-typography-primary-font-family:"Roboto";
            --e-global-typography-primary-font-weight:600;
            --e-global-typography-secondary-font-family:"Roboto Slab";
            --e-global-typography-secondary-font-weight:400;
            --e-global-typography-text-font-family:"Roboto";
            --e-global-typography-text-font-weight:400;
            --e-global-typography-accent-font-family:"Roboto";
            --e-global-typography-accent-font-weight:500;
        }
        .elementor-section.elementor-section-boxed > .elementor-container{
            max-width:1140px;
        }
        .elementor-widget:not(:last-child){
            margin-bottom:20px;
        }

        h1.entry-title{
            display:var(--page-title-display);
        }
        @media(max-width:1024px){
            .elementor-section.elementor-section-boxed > .elementor-container{
                max-width:1024px;
            }
        }
        @media(max-width:767px){
            .elementor-section.elementor-section-boxed > .elementor-container{
                max-width:767px;
            }
        }
        .elementor-585 .elementor-element.elementor-element-bd04f3f{
            margin-top:90px;
            margin-bottom:0px;
            padding:0% 0% 0% 0%;
        }
        .elementor-585 .elementor-element.elementor-element-ea94c26 > .elementor-widget-wrap > .elementor-widget:not(.elementor-widget__width-auto):not(.elementor-widget__width-initial):not(:last-child):not(.elementor-absolute){
            margin-bottom:0px;
        }
        .elementor-585 .elementor-element.elementor-element-ea94c26 > .elementor-element-populated{
            margin:0px 0px 0px 0px;
            --e-column-margin-right:0px;
            --e-column-margin-left:0px;
            padding:0px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-4cb9163 .qodef-qi-section-title{
            text-align:left;
        }
        .elementor-585 .elementor-element.elementor-element-4cb9163 .qodef-qi-section-title .qodef-m-title{
            font-size:77px;
            text-transform:uppercase;
            line-height:85px;
        }
        .elementor-585 .elementor-element.elementor-element-4cb9163 .qodef-qi-section-title .qodef-e-colored{
            color:#bababa;
        }
        .elementor-585 .elementor-element.elementor-element-4cb9163 .qodef-m-subtitle{
            align-items:baseline;
        }
        .elementor-585 .elementor-element.elementor-element-c12b599{
            transition:background 0.3s, border 0.3s, border-radius 0.3s, box-shadow 0.3s;
            margin-top:48px;
            margin-bottom:0px;
            padding:0% 0% 0% 0%;
        }
        .elementor-585 .elementor-element.elementor-element-c12b599 > .elementor-background-overlay{
            transition:background 0.3s, border-radius 0.3s, opacity 0.3s;
        }
        .elementor-585 .elementor-element.elementor-element-ef93b64 > .elementor-widget-wrap > .elementor-widget:not(.elementor-widget__width-auto):not(.elementor-widget__width-initial):not(:last-child):not(.elementor-absolute){
            margin-bottom:0px;
        }
        .elementor-585 .elementor-element.elementor-element-ef93b64:not(.elementor-motion-effects-element-type-background) > .elementor-widget-wrap, .elementor-585 .elementor-element.elementor-element-ef93b64 > .elementor-widget-wrap > .elementor-motion-effects-container > .elementor-motion-effects-layer{
            background-image: url("./admin/uploads/details/<?= $image1 ?>") !important;
            background-position:center center;
            background-repeat:no-repeat;
            background-size:cover;
        }
        .elementor-585 .elementor-element.elementor-element-ef93b64 > .elementor-element-populated{
            transition:background 0.3s, border 0.3s, border-radius 0.3s, box-shadow 0.3s;
            margin:0px 0px 0px 0px;
            --e-column-margin-right:0px;
            --e-column-margin-left:0px;
            padding:0px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-ef93b64 > .elementor-element-populated > .elementor-background-overlay{
            transition:background 0.3s, border-radius 0.3s, opacity 0.3s;
        }
        .elementor-585 .elementor-element.elementor-element-afd7850 .elementor-spacer-inner{
            height:45vh;
        }
        .elementor-585 .elementor-element.elementor-element-4dcc9c4, .elementor-585 .elementor-element.elementor-element-4dcc9c4 > .elementor-background-overlay{
            border-radius:0px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-4dcc9c4{
            margin-top:110px;
            margin-bottom:0px;
            padding:0% 0% 0% 0%;
        }
        .elementor-585 .elementor-element.elementor-element-da03a2a > .elementor-widget-wrap > .elementor-widget:not(.elementor-widget__width-auto):not(.elementor-widget__width-initial):not(:last-child):not(.elementor-absolute){
            margin-bottom:0px;
        }
        .elementor-585 .elementor-element.elementor-element-da03a2a > .elementor-element-populated{
            border-style:solid;
            border-width:1px 0px 0px 0px;
            border-color:#1B1B1B;
            transition:background 0.3s, border 0.3s, border-radius 0.3s, box-shadow 0.3s;
            margin:0px 0px 0px 0px;
            --e-column-margin-right:0px;
            --e-column-margin-left:0px;
            padding:41px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-da03a2a > .elementor-element-populated > .elementor-background-overlay{
            transition:background 0.3s, border-radius 0.3s, opacity 0.3s;
        }
        .elementor-585 .elementor-element.elementor-element-337e594 .qodef-qi-section-title{
            text-align:left;
        }
        .elementor-585 .elementor-element.elementor-element-337e594 .qodef-qi-section-title .qodef-m-title{
            text-transform:uppercase;
        }
        .elementor-585 .elementor-element.elementor-element-337e594 .qodef-qi-section-title .qodef-e-colored{
            color:#bababa;
        }
        .elementor-585 .elementor-element.elementor-element-337e594 .qodef-m-subtitle{
            align-items:baseline;
        }
        .elementor-585 .elementor-element.elementor-element-fdec6c2 > .elementor-widget-wrap > .elementor-widget:not(.elementor-widget__width-auto):not(.elementor-widget__width-initial):not(:last-child):not(.elementor-absolute){
            margin-bottom:0px;
        }
        .elementor-585 .elementor-element.elementor-element-fdec6c2 > .elementor-element-populated{
            border-style:solid;
            border-width:1px 0px 0px 0px;
            border-color:#1B1B1B;
            transition:background 0.3s, border 0.3s, border-radius 0.3s, box-shadow 0.3s;
            margin:0% 0% 0% 0%;
            --e-column-margin-right:0%;
            --e-column-margin-left:0%;
            padding:36px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-fdec6c2 > .elementor-element-populated, .elementor-585 .elementor-element.elementor-element-fdec6c2 > .elementor-element-populated > .elementor-background-overlay, .elementor-585 .elementor-element.elementor-element-fdec6c2 > .elementor-background-slideshow{
            border-radius:0px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-fdec6c2 > .elementor-element-populated > .elementor-background-overlay{
            transition:background 0.3s, border-radius 0.3s, opacity 0.3s;
        }
        .elementor-585 .elementor-element.elementor-element-42fa951 .qodef-qi-section-title{
            text-align:left;
        }
        .elementor-585 .elementor-element.elementor-element-42fa951 .qodef-qi-section-title .qodef-e-colored{
            color:#bababa;
        }
        .elementor-585 .elementor-element.elementor-element-42fa951 .qodef-qi-section-title .qodef-m-subtitle{
            color:#1B1B1B;
            font-family:"Arimo", Sans-serif;
            font-size:14px;
            font-weight:500;
            text-transform:uppercase;
        }
        .elementor-585 .elementor-element.elementor-element-42fa951 .qodef-m-subtitle{
            align-items:baseline;
        }
        .elementor-585 .elementor-element.elementor-element-42fa951 .qodef-qi-section-title .qodef-m-title{
            margin:0px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-42fa951 > .elementor-widget-container{
            margin:0px 0px 0px 0px;
            padding:0% 0% 0% 0%;
        }
        .elementor-585 .elementor-element.elementor-element-226d2f4{
            margin-top:110px;
            margin-bottom:130px;
            padding:0% 0% 0% 0%;
        }
        .elementor-bc-flex-widget .elementor-585 .elementor-element.elementor-element-20dcd38.elementor-column .elementor-widget-wrap{
            align-items:flex-end;
        }
        .elementor-585 .elementor-element.elementor-element-20dcd38.elementor-column.elementor-element[data-element_type="column"] > .elementor-widget-wrap.elementor-element-populated{
            align-content:flex-end;
            align-items:flex-end;
        }
        .elementor-585 .elementor-element.elementor-element-20dcd38.elementor-column > .elementor-widget-wrap{
            justify-content:flex-start;
        }
        .elementor-585 .elementor-element.elementor-element-20dcd38 > .elementor-widget-wrap > .elementor-widget:not(.elementor-widget__width-auto):not(.elementor-widget__width-initial):not(:last-child):not(.elementor-absolute){
            margin-bottom:0px;
        }
        .elementor-585 .elementor-element.elementor-element-20dcd38:not(.elementor-motion-effects-element-type-background) > .elementor-widget-wrap, .elementor-585 .elementor-element.elementor-element-20dcd38 > .elementor-widget-wrap > .elementor-motion-effects-container > .elementor-motion-effects-layer{
             background-image: url("./admin/uploads/details/<?= $image2 ?>") !important;
            background-position:top left;
            background-repeat:no-repeat;
            background-size:80% auto;
        }
        .elementor-585 .elementor-element.elementor-element-20dcd38 > .elementor-element-populated{
            transition:background 0.3s, border 0.3s, border-radius 0.3s, box-shadow 0.3s;
            margin:0px 0px 0px 0px;
            --e-column-margin-right:0px;
            --e-column-margin-left:0px;
            padding:0px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-20dcd38 > .elementor-element-populated > .elementor-background-overlay{
            transition:background 0.3s, border-radius 0.3s, opacity 0.3s;
        }
        .elementor-585 .elementor-element.elementor-element-1609b42 .qodef-qi-section-title{
            text-align:left;
        }
        .elementor-585 .elementor-element.elementor-element-1609b42 .qodef-qi-section-title .qodef-e-colored{
            color:#bababa;
        }
        .elementor-585 .elementor-element.elementor-element-1609b42 .qodef-m-subtitle{
            align-items:baseline;
        }
        .elementor-585 .elementor-element.elementor-element-1609b42 > .elementor-widget-container{
            margin:0px 0px -32px 0px;
            padding:0px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-2cf5043 .qodef-qi-section-title{
            text-align:left;
        }
        .elementor-585 .elementor-element.elementor-element-2cf5043 .qodef-qi-section-title .qodef-e-colored{
            color:#bababa;
        }
        .elementor-585 .elementor-element.elementor-element-2cf5043 .qodef-m-subtitle{
            align-items:baseline;
        }
        .elementor-585 .elementor-element.elementor-element-2cf5043 > .elementor-widget-container{
            margin:0px 0px -32px 0px;
            padding:0px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-62d226b .qodef-qi-section-title{
            text-align:left;
        }
        .elementor-585 .elementor-element.elementor-element-62d226b .qodef-qi-section-title .qodef-e-colored{
            color:#bababa;
        }
        .elementor-585 .elementor-element.elementor-element-62d226b .qodef-m-subtitle{
            align-items:baseline;
        }
        .elementor-585 .elementor-element.elementor-element-62d226b > .elementor-widget-container{
            margin:0px 0px -23px 0px;
            padding:0px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-910e11b > .elementor-widget-wrap > .elementor-widget:not(.elementor-widget__width-auto):not(.elementor-widget__width-initial):not(:last-child):not(.elementor-absolute){
            margin-bottom:0px;
        }
        .elementor-585 .elementor-element.elementor-element-910e11b:not(.elementor-motion-effects-element-type-background) > .elementor-widget-wrap, .elementor-585 .elementor-element.elementor-element-910e11b > .elementor-widget-wrap > .elementor-motion-effects-container > .elementor-motion-effects-layer{
             background-image: url("./admin/uploads/details/<?= $image3 ?>") !important;
            background-position:center center;
            background-repeat:no-repeat;
            background-size:cover;
        }
        .elementor-585 .elementor-element.elementor-element-910e11b > .elementor-element-populated{
            transition:background 0.3s, border 0.3s, border-radius 0.3s, box-shadow 0.3s;
            margin:0px 0px 0px 0px;
            --e-column-margin-right:0px;
            --e-column-margin-left:0px;
            padding:0px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-910e11b > .elementor-element-populated > .elementor-background-overlay{
            transition:background 0.3s, border-radius 0.3s, opacity 0.3s;
        }
        .elementor-585 .elementor-element.elementor-element-f3c8220 .elementor-spacer-inner{
            height:60vh;
        }
        .elementor-585 .elementor-element.elementor-element-393e4f6{
            transition:background 0.3s, border 0.3s, border-radius 0.3s, box-shadow 0.3s;
            margin-top:0px;
            margin-bottom:0px;
            padding:0% 0% 0% 0%;
        }
        .elementor-585 .elementor-element.elementor-element-393e4f6 > .elementor-background-overlay{
            transition:background 0.3s, border-radius 0.3s, opacity 0.3s;
        }
        .elementor-585 .elementor-element.elementor-element-8bba4f9 > .elementor-widget-wrap > .elementor-widget:not(.elementor-widget__width-auto):not(.elementor-widget__width-initial):not(:last-child):not(.elementor-absolute){
            margin-bottom:0px;
        }
        .elementor-585 .elementor-element.elementor-element-8bba4f9:not(.elementor-motion-effects-element-type-background) > .elementor-widget-wrap, .elementor-585 .elementor-element.elementor-element-8bba4f9 > .elementor-widget-wrap > .elementor-motion-effects-container > .elementor-motion-effects-layer{
             background-image: url("./admin/uploads/details/<?= $image4 ?>") !important;
            background-position:center center;
            background-repeat:no-repeat;
            background-size:cover;
        }
        .elementor-585 .elementor-element.elementor-element-8bba4f9 > .elementor-element-populated{
            transition:background 0.3s, border 0.3s, border-radius 0.3s, box-shadow 0.3s;
            margin:0px 0px 0px 0px;
            --e-column-margin-right:0px;
            --e-column-margin-left:0px;
            padding:0px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-8bba4f9 > .elementor-element-populated > .elementor-background-overlay{
            transition:background 0.3s, border-radius 0.3s, opacity 0.3s;
        }
        .elementor-585 .elementor-element.elementor-element-f9973c9 .elementor-spacer-inner{
            height:660px;
        }
        .elementor-585 .elementor-element.elementor-element-39f1c57, .elementor-585 .elementor-element.elementor-element-39f1c57 > .elementor-background-overlay{
            border-radius:0px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-39f1c57{
            margin-top:110px;
            margin-bottom:0px;
            padding:0% 0% 0% 0%;
        }
        .elementor-585 .elementor-element.elementor-element-b77821e > .elementor-widget-wrap > .elementor-widget:not(.elementor-widget__width-auto):not(.elementor-widget__width-initial):not(:last-child):not(.elementor-absolute){
            margin-bottom:0px;
        }
        .elementor-585 .elementor-element.elementor-element-b77821e > .elementor-element-populated{
            border-style:solid;
            border-width:1px 0px 0px 0px;
            border-color:#1B1B1B;
            transition:background 0.3s, border 0.3s, border-radius 0.3s, box-shadow 0.3s;
            margin:0px 0px 0px 0px;
            --e-column-margin-right:0px;
            --e-column-margin-left:0px;
            padding:41px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-b77821e > .elementor-element-populated > .elementor-background-overlay{
            transition:background 0.3s, border-radius 0.3s, opacity 0.3s;
        }
        .elementor-585 .elementor-element.elementor-element-5e69a7a .qodef-qi-section-title{
            text-align:left;
        }
        .elementor-585 .elementor-element.elementor-element-5e69a7a .qodef-qi-section-title .qodef-m-title{
            text-transform:uppercase;
        }
        .elementor-585 .elementor-element.elementor-element-5e69a7a .qodef-qi-section-title .qodef-e-colored{
            color:#bababa;
        }
        .elementor-585 .elementor-element.elementor-element-5e69a7a .qodef-m-subtitle{
            align-items:baseline;
        }
        .elementor-585 .elementor-element.elementor-element-99c816e > .elementor-widget-wrap > .elementor-widget:not(.elementor-widget__width-auto):not(.elementor-widget__width-initial):not(:last-child):not(.elementor-absolute){
            margin-bottom:0px;
        }
        .elementor-585 .elementor-element.elementor-element-99c816e > .elementor-element-populated{
            border-style:solid;
            border-width:1px 0px 0px 0px;
            border-color:#1B1B1B;
            transition:background 0.3s, border 0.3s, border-radius 0.3s, box-shadow 0.3s;
            margin:0% 0% 0% 0%;
            --e-column-margin-right:0%;
            --e-column-margin-left:0%;
            padding:36px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-99c816e > .elementor-element-populated, .elementor-585 .elementor-element.elementor-element-99c816e > .elementor-element-populated > .elementor-background-overlay, .elementor-585 .elementor-element.elementor-element-99c816e > .elementor-background-slideshow{
            border-radius:0px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-99c816e > .elementor-element-populated > .elementor-background-overlay{
            transition:background 0.3s, border-radius 0.3s, opacity 0.3s;
        }
        .elementor-585 .elementor-element.elementor-element-1e2e1db .qodef-qi-section-title{
            text-align:left;
        }
        .elementor-585 .elementor-element.elementor-element-1e2e1db .qodef-qi-section-title .qodef-e-colored{
            color:#bababa;
        }
        .elementor-585 .elementor-element.elementor-element-1e2e1db .qodef-qi-section-title .qodef-m-subtitle{
            color:#1B1B1B;
            font-family:"Arimo", Sans-serif;
            font-size:14px;
            font-weight:500;
            text-transform:uppercase;
        }
        .elementor-585 .elementor-element.elementor-element-1e2e1db .qodef-m-subtitle{
            align-items:baseline;
        }
        .elementor-585 .elementor-element.elementor-element-1e2e1db > .elementor-widget-container{
            margin:0px 0px 0px 0px;
            padding:0% 0% 0% 0%;
        }
        .elementor-585 .elementor-element.elementor-element-562649a .qodef-qi-section-title{
            text-align:left;
        }
        .elementor-585 .elementor-element.elementor-element-562649a .qodef-qi-section-title .qodef-e-colored{
            color:#bababa;
        }
        .elementor-585 .elementor-element.elementor-element-562649a .qodef-qi-section-title .qodef-m-subtitle{
            color:#1B1B1B;
            font-family:"Arimo", Sans-serif;
            font-size:13px;
        }
        .elementor-585 .elementor-element.elementor-element-562649a .qodef-m-subtitle{
            align-items:baseline;
        }
        .elementor-585 .elementor-element.elementor-element-562649a > .elementor-widget-container{
            margin:0% 0% 0% 0%;
            padding:10px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-747561a{
            margin-top:110px;
            margin-bottom:130px;
            padding:0% 0% 0% 0%;
        }
        .elementor-bc-flex-widget .elementor-585 .elementor-element.elementor-element-db3c24b.elementor-column .elementor-widget-wrap{
            align-items:flex-end;
        }
        .elementor-585 .elementor-element.elementor-element-db3c24b.elementor-column.elementor-element[data-element_type="column"] > .elementor-widget-wrap.elementor-element-populated{
            align-content:flex-end;
            align-items:flex-end;
        }
        .elementor-585 .elementor-element.elementor-element-db3c24b.elementor-column > .elementor-widget-wrap{
            justify-content:flex-start;
        }
        .elementor-585 .elementor-element.elementor-element-db3c24b > .elementor-widget-wrap > .elementor-widget:not(.elementor-widget__width-auto):not(.elementor-widget__width-initial):not(:last-child):not(.elementor-absolute){
            margin-bottom:0px;
        }
        .elementor-585 .elementor-element.elementor-element-db3c24b:not(.elementor-motion-effects-element-type-background) > .elementor-widget-wrap, .elementor-585 .elementor-element.elementor-element-db3c24b > .elementor-widget-wrap > .elementor-motion-effects-container > .elementor-motion-effects-layer{
             background-image: url("./admin/uploads/details/<?= $image5 ?>") !important;
            background-position:top left;
            background-repeat:no-repeat;
            background-size:80% auto;
        }
        .elementor-585 .elementor-element.elementor-element-db3c24b > .elementor-element-populated{
            transition:background 0.3s, border 0.3s, border-radius 0.3s, box-shadow 0.3s;
            margin:0px 0px 0px 0px;
            --e-column-margin-right:0px;
            --e-column-margin-left:0px;
            padding:0px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-db3c24b > .elementor-element-populated > .elementor-background-overlay{
            transition:background 0.3s, border-radius 0.3s, opacity 0.3s;
        }
        .elementor-585 .elementor-element.elementor-element-af9b952 .elementor-spacer-inner{
            height:50px;
        }
        .elementor-585 .elementor-element.elementor-element-a35ac81 > .elementor-widget-wrap > .elementor-widget:not(.elementor-widget__width-auto):not(.elementor-widget__width-initial):not(:last-child):not(.elementor-absolute){
            margin-bottom:0px;
        }
        .elementor-585 .elementor-element.elementor-element-a35ac81:not(.elementor-motion-effects-element-type-background) > .elementor-widget-wrap, .elementor-585 .elementor-element.elementor-element-a35ac81 > .elementor-widget-wrap > .elementor-motion-effects-container > .elementor-motion-effects-layer{
            background-image: url("./admin/uploads/details/<?= $image6 ?>") !important;
            background-position:center center;
            background-repeat:no-repeat;
            background-size:cover;
        }
        .elementor-585 .elementor-element.elementor-element-a35ac81 > .elementor-element-populated{
            transition:background 0.3s, border 0.3s, border-radius 0.3s, box-shadow 0.3s;
            margin:0px 0px 0px 0px;
            --e-column-margin-right:0px;
            --e-column-margin-left:0px;
            padding:0px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-a35ac81 > .elementor-element-populated > .elementor-background-overlay{
            transition:background 0.3s, border-radius 0.3s, opacity 0.3s;
        }
        .elementor-585 .elementor-element.elementor-element-36a2ace .elementor-spacer-inner{
            height:60vh;
        }
        .elementor-585 .elementor-element.elementor-element-911bff3{
            margin-top:0px;
            margin-bottom:130px;
            padding:0% 0% 0% 0%;
        }
        .elementor-585 .elementor-element.elementor-element-30329d8 > .elementor-widget-wrap > .elementor-widget:not(.elementor-widget__width-auto):not(.elementor-widget__width-initial):not(:last-child):not(.elementor-absolute){
            margin-bottom:0px;
        }
        .elementor-585 .elementor-element.elementor-element-30329d8:not(.elementor-motion-effects-element-type-background) > .elementor-widget-wrap, .elementor-585 .elementor-element.elementor-element-30329d8 > .elementor-widget-wrap > .elementor-motion-effects-container > .elementor-motion-effects-layer{
           background-image: url("./admin/uploads/details/<?= $image7 ?>") !important;
            background-position:center center;
            background-repeat:no-repeat;
            background-size:cover;
        }
        .elementor-585 .elementor-element.elementor-element-30329d8 > .elementor-element-populated{
            transition:background 0.3s, border 0.3s, border-radius 0.3s, box-shadow 0.3s;
            margin:0px 0px 0px 0px;
            --e-column-margin-right:0px;
            --e-column-margin-left:0px;
            padding:0px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-30329d8 > .elementor-element-populated > .elementor-background-overlay{
            transition:background 0.3s, border-radius 0.3s, opacity 0.3s;
        }
        .elementor-585 .elementor-element.elementor-element-a14df26 .elementor-spacer-inner{
            height:60vh;
        }
        .elementor-bc-flex-widget .elementor-585 .elementor-element.elementor-element-f3d6ea7.elementor-column .elementor-widget-wrap{
            align-items:flex-end;
        }
        .elementor-585 .elementor-element.elementor-element-f3d6ea7.elementor-column.elementor-element[data-element_type="column"] > .elementor-widget-wrap.elementor-element-populated{
            align-content:flex-end;
            align-items:flex-end;
        }
        .elementor-585 .elementor-element.elementor-element-f3d6ea7.elementor-column > .elementor-widget-wrap{
            justify-content:flex-start;
        }
        .elementor-585 .elementor-element.elementor-element-f3d6ea7 > .elementor-widget-wrap > .elementor-widget:not(.elementor-widget__width-auto):not(.elementor-widget__width-initial):not(:last-child):not(.elementor-absolute){
            margin-bottom:0px;
        }
        .elementor-585 .elementor-element.elementor-element-f3d6ea7:not(.elementor-motion-effects-element-type-background) > .elementor-widget-wrap, .elementor-585 .elementor-element.elementor-element-f3d6ea7 > .elementor-widget-wrap > .elementor-motion-effects-container > .elementor-motion-effects-layer{
            background-image: url("./admin/uploads/details/<?= $image8 ?>") !important;
            background-position:bottom right;
            background-repeat:no-repeat;
            background-size:80% auto;
        }
        .elementor-585 .elementor-element.elementor-element-f3d6ea7 > .elementor-element-populated{
            transition:background 0.3s, border 0.3s, border-radius 0.3s, box-shadow 0.3s;
            margin:0px 0px 0px 0px;
            --e-column-margin-right:0px;
            --e-column-margin-left:0px;
            padding:0px 0px 0px 0px;
        }
        .elementor-585 .elementor-element.elementor-element-f3d6ea7 > .elementor-element-populated > .elementor-background-overlay{
            transition:background 0.3s, border-radius 0.3s, opacity 0.3s;
        }
        .elementor-585 .elementor-element.elementor-element-50a600a .elementor-spacer-inner{
            height:50px;
        }
        @media(max-width:1024px){
            .elementor-585 .elementor-element.elementor-element-bd04f3f{
                margin-top:86px;
                margin-bottom:0px;
                padding:0% 0% 0% 0%;
            }
            .elementor-585 .elementor-element.elementor-element-c12b599{
                margin-top:44px;
                margin-bottom:0px;
                padding:0% 0% 0% 0%;
            }
            .elementor-585 .elementor-element.elementor-element-4dcc9c4{
                margin-top:110px;
                margin-bottom:0px;
                padding:0% 0% 0% 0%;
            }
            .elementor-585 .elementor-element.elementor-element-fdec6c2 > .elementor-element-populated{
                border-width:0px 0px 0px 0px;
            }
            .elementor-585 .elementor-element.elementor-element-42fa951 > .elementor-widget-container{
                padding:0px 0px 40px 0px;
            }
            .elementor-585 .elementor-element.elementor-element-226d2f4{
                margin-top:0px;
                margin-bottom:85px;
                padding:0% 0% 0% 0%;
            }
            .elementor-585 .elementor-element.elementor-element-393e4f6{
                margin-top:44px;
                margin-bottom:0px;
                padding:0% 0% 0% 0%;
            }
            .elementor-585 .elementor-element.elementor-element-39f1c57{
                margin-top:110px;
                margin-bottom:0px;
                padding:0% 0% 0% 0%;
            }
            .elementor-585 .elementor-element.elementor-element-99c816e > .elementor-element-populated{
                border-width:0px 0px 0px 0px;
            }
            .elementor-585 .elementor-element.elementor-element-1e2e1db > .elementor-widget-container{
                padding:0px 0px 0px 0px;
            }
            .elementor-585 .elementor-element.elementor-element-562649a > .elementor-widget-container{
                padding:0px 0px 40px 0px;
            }
            .elementor-585 .elementor-element.elementor-element-747561a{
                margin-top:0px;
                margin-bottom:130px;
                padding:0% 0% 0% 0%;
            }
            .elementor-585 .elementor-element.elementor-element-911bff3{
                margin-top:0px;
                margin-bottom:130px;
                padding:0% 0% 0% 0%;
            }
        }
        @media(max-width:767px){
            .elementor-585 .elementor-element.elementor-element-bd04f3f{
                margin-top:86px;
                margin-bottom:0px;
                padding:0% 0% 0% 0%;
            }
            .elementor-585 .elementor-element.elementor-element-4cb9163 .qodef-qi-section-title .qodef-m-title{
                font-size:47px;
                line-height:47px;
            }
            .elementor-585 .elementor-element.elementor-element-c12b599{
                margin-top:30px;
                margin-bottom:0px;
                padding:0% 0% 0% 0%;
            }
            .elementor-585 .elementor-element.elementor-element-4dcc9c4{
                margin-top:110px;
                margin-bottom:0px;
                padding:0% 0% 0% 0%;
            }
            .elementor-585 .elementor-element.elementor-element-226d2f4{
                margin-top:0px;
                margin-bottom:0px;
                padding:0% 0% 0% 0%;
            }
            .elementor-585 .elementor-element.elementor-element-20dcd38:not(.elementor-motion-effects-element-type-background) > .elementor-widget-wrap, .elementor-585 .elementor-element.elementor-element-20dcd38 > .elementor-widget-wrap > .elementor-motion-effects-container > .elementor-motion-effects-layer{
                background-size:contain;
            }
            .elementor-585 .elementor-element.elementor-element-20dcd38 > .elementor-element-populated{
                margin:0px 0px 90px 0px;
                --e-column-margin-right:0px;
                --e-column-margin-left:0px;
                padding:240px 0px 0px 0px;
            }
            .elementor-585 .elementor-element.elementor-element-1609b42 > .elementor-widget-container{
                padding:20px 0px 0px 0px;
            }
            .elementor-585 .elementor-element.elementor-element-393e4f6{
                margin-top:44px;
                margin-bottom:0px;
                padding:0% 0% 0% 0%;
            }
            .elementor-585 .elementor-element.elementor-element-39f1c57{
                margin-top:110px;
                margin-bottom:0px;
                padding:0% 0% 0% 0%;
            }
            .elementor-585 .elementor-element.elementor-element-747561a{
                margin-top:0px;
                margin-bottom:0px;
                padding:0% 0% 0% 0%;
            }
            .elementor-585 .elementor-element.elementor-element-db3c24b:not(.elementor-motion-effects-element-type-background) > .elementor-widget-wrap, .elementor-585 .elementor-element.elementor-element-db3c24b > .elementor-widget-wrap > .elementor-motion-effects-container > .elementor-motion-effects-layer{
                background-size:contain;
            }
            .elementor-585 .elementor-element.elementor-element-db3c24b > .elementor-element-populated{
                padding:0px 0px 33px 0px;
            }
            .elementor-585 .elementor-element.elementor-element-af9b952 .elementor-spacer-inner{
                height:38vh;
            }
            .elementor-585 .elementor-element.elementor-element-a35ac81 > .elementor-element-populated{
                padding:0px 0px 0px 0px;
            }
            .elementor-585 .elementor-element.elementor-element-911bff3{
                margin-top:45px;
                margin-bottom:130px;
                padding:0% 0% 0% 0%;
            }
            .elementor-585 .elementor-element.elementor-element-30329d8 > .elementor-element-populated{
                padding:0px 0px 0px 0px;
            }
            .elementor-585 .elementor-element.elementor-element-f3d6ea7:not(.elementor-motion-effects-element-type-background) > .elementor-widget-wrap, .elementor-585 .elementor-element.elementor-element-f3d6ea7 > .elementor-widget-wrap > .elementor-motion-effects-container > .elementor-motion-effects-layer{
                background-size:contain;
            }
            .elementor-585 .elementor-element.elementor-element-f3d6ea7 > .elementor-element-populated{
                padding:33px 0px 0px 0px;
            }
            .elementor-585 .elementor-element.elementor-element-50a600a .elementor-spacer-inner{
                height:38vh;
            }
        }
        @media(min-width:768px){
            .elementor-585 .elementor-element.elementor-element-da03a2a{
                width:37.824%;
            }
            .elementor-585 .elementor-element.elementor-element-fdec6c2{
                width:62.176%;
            }
            .elementor-585 .elementor-element.elementor-element-20dcd38{
                width:37.824%;
            }
            .elementor-585 .elementor-element.elementor-element-910e11b{
                width:62.176%;
            }
            .elementor-585 .elementor-element.elementor-element-b77821e{
                width:37.824%;
            }
            .elementor-585 .elementor-element.elementor-element-99c816e{
                width:62.176%;
            }
            .elementor-585 .elementor-element.elementor-element-db3c24b{
                width:37.824%;
            }
            .elementor-585 .elementor-element.elementor-element-a35ac81{
                width:62.176%;
            }
            .elementor-585 .elementor-element.elementor-element-30329d8{
                width:62.176%;
            }
            .elementor-585 .elementor-element.elementor-element-f3d6ea7{
                width:37.824%;
            }
        }
        @media(max-width:1024px) and (min-width:768px){
            .elementor-585 .elementor-element.elementor-element-da03a2a{
                width:100%;
            }
            .elementor-585 .elementor-element.elementor-element-fdec6c2{
                width:100%;
            }
            .elementor-585 .elementor-element.elementor-element-b77821e{
                width:100%;
            }
            .elementor-585 .elementor-element.elementor-element-99c816e{
                width:100%;
            }
        }
        #qodef-page-inner {
            padding: 0px 5.2% 0px 5.2%;
        }
        /*# sourceURL=elementor-frontend-inline-css */
    </style>
    <body class="wp-singular portfolio-item-template-default single single-portfolio-item postid-585 wp-embed-responsive wp-theme-qi qi-addons-for-elementor-premium-1.0 qodef-qi--no-touch qi-addons-for-elementor-1.5.4  qodef-content-grid-1300 qodef-header--standard qodef-header-appearance--none qodef-mobile-header--standard qodef-layout--custom-full-width qode-essential-addons-1.4.6 qodef-custom-cursor-images qode-essential-addons-premium-1.0 theme-qi qi-1.0.10 qode-export-1.0 qodef-header-standard--center qodef-search--covers-header elementor-default elementor-kit-5 elementor-page elementor-page-585" itemscope itemtype="https://schema.org/WebPage">

        <div id="qodef-page-wrapper" class="">
            <?php
            include './header.php';
            ?>
            <div id="qodef-page-outer">
                <div id="qodef-page-inner" class="qodef-content-full-width">
                    <main id="qodef-page-content" class="qodef-grid qodef-layout--columns qodef-gutter--huge">
                        <div class="qodef-grid-inner">
                            <div class="qodef-grid-item">
                                <div class="qodef-portfolio qodef-m qodef-portfolio-single qodef-layout--custom-full-width qodef-content-order--media-first qodef-info-text-position--below">
                                    <article class="qodef-portfolio-single-item qodef-e post-585 portfolio-item type-portfolio-item status-publish has-post-thumbnail hentry portfolio-category-modern">
                                        <div class="qodef-e-inner">
                                            <div class="qodef-e-content">
                                                <div class="qodef-grid-inner">
                                                    <div class="qodef-grid-itemqodef-portfolio-info">
                                                        <div class="qodef-e qodef-portfolio-content">
                                                            <div data-elementor-type="wp-post" data-elementor-id="585" class="elementor elementor-585">
                                                                <section class="elementor-section elementor-top-section elementor-element elementor-element-bd04f3f elementor-section-full_width elementor-section-height-default elementor-section-height-default qodef-elementor-content-no" data-id="bd04f3f" data-element_type="section">
                                                                    <div class="elementor-container elementor-column-gap-default">
                                                                        <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-ea94c26 qodef-sticky-column--no" data-id="ea94c26" data-element_type="column">
                                                                            <div class="elementor-widget-wrap elementor-element-populated">
                                                                                <div class="elementor-element elementor-element-4cb9163 elementor-widget elementor-widget-qi_addons_for_elementor_section_title" data-id="4cb9163" data-element_type="widget" data-widget_type="qi_addons_for_elementor_section_title.default">
                                                                                    <div class="elementor-widget-container">
                                                                                        <div class="qodef-shortcode qodef-m  qodef-qi-section-title  qodef-decoration--italic  qodef-link--underline-draw qodef-subtitle-icon--left">
                                                                                            <h1 class="qodef-m-title">
                                                                                                <?= htmlspecialchars($data['heading'] ?? '') ?>
                                                                                            </h1>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </section>
                                                                <section class="elementor-section elementor-top-section elementor-element elementor-element-c12b599 elementor-section-full_width elementor-section-height-default elementor-section-height-default qodef-elementor-content-no" data-id="c12b599" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                                                                    <div class="elementor-container elementor-column-gap-default">
                                                                        <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-ef93b64 qodef-sticky-column--no" data-id="ef93b64" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                                                                            <div class="elementor-widget-wrap elementor-element-populated">
                                                                                <div class="elementor-element elementor-element-afd7850 elementor-widget elementor-widget-spacer" data-id="afd7850" data-element_type="widget" data-widget_type="spacer.default">
                                                                                    <div class="elementor-widget-container">
                                                                                        <style>/*! elementor - v3.7.8 - 02-10-2022 */
                                                                                            .elementor-column .elementor-spacer-inner{
                                                                                                height:var(--spacer-size)
                                                                                            }
                                                                                            .e-container{
                                                                                                --container-widget-width:100%
                                                                                            }
                                                                                            .e-container>.elementor-widget-spacer{
                                                                                                width:var(--container-widget-width,var(--spacer-size));
                                                                                                -ms-flex-item-align:stretch;
                                                                                                align-self:stretch;
                                                                                                -ms-flex-negative:0;
                                                                                                flex-shrink:0
                                                                                            }
                                                                                            .e-container>.elementor-widget-spacer>.elementor-widget-container,.e-container>.elementor-widget-spacer>.elementor-widget-container>.elementor-spacer{
                                                                                                height:100%
                                                                                            }
                                                                                            .e-container>.elementor-widget-spacer>.elementor-widget-container>.elementor-spacer>.elementor-spacer-inner{
                                                                                                height:var(--container-widget-height,var(--spacer-size))
                                                                                            }</style>		<div class="elementor-spacer">
                                                                                            <div class="elementor-spacer-inner"></div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </section>
                                                                <section class="elementor-section elementor-top-section elementor-element elementor-element-4dcc9c4 elementor-section-full_width elementor-section-height-default elementor-section-height-default qodef-elementor-content-no" data-id="4dcc9c4" data-element_type="section">
                                                                    <div class="elementor-container elementor-column-gap-default">
                                                                        <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-da03a2a qodef-sticky-column--no" data-id="da03a2a" data-element_type="column">
                                                                            <div class="elementor-widget-wrap elementor-element-populated">
                                                                                <div class="elementor-element elementor-element-337e594 elementor-widget elementor-widget-qi_addons_for_elementor_section_title" data-id="337e594" data-element_type="widget" data-widget_type="qi_addons_for_elementor_section_title.default">
                                                                                    <div class="elementor-widget-container">
                                                                                        <div class="qodef-shortcode qodef-m  qodef-qi-section-title  qodef-decoration--italic  qodef-link--underline-draw qodef-subtitle-icon--left">
                                                                                            <h4 class="qodef-m-title">
                                                                                                About	</h4>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-fdec6c2 qodef-sticky-column--no" data-id="fdec6c2" data-element_type="column">
                                                                            <div class="elementor-widget-wrap elementor-element-populated">
                                                                                <div class="elementor-element elementor-element-42fa951 elementor-widget elementor-widget-qi_addons_for_elementor_section_title" data-id="42fa951" data-element_type="widget" data-widget_type="qi_addons_for_elementor_section_title.default">
                                                                                    <div class="elementor-widget-container">
                                                                                        <div class="qodef-shortcode qodef-m  qodef-qi-section-title  qodef-decoration--italic  qodef-link--underline-draw qodef-subtitle-icon--left">
                                                                                            <!--                                                                                            <h6 class="qodef-m-subtitle">
                                                                                                                                                                                            About			</h6>-->
                                                                                            <div class="qodef-m-text">
                                                                                                <?= $data['content'] ?? '' ?>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </section>
                                                                <section class="elementor-section elementor-top-section elementor-element elementor-element-226d2f4 elementor-section-full_width elementor-section-height-default elementor-section-height-default qodef-elementor-content-no" data-id="226d2f4" data-element_type="section">
                                                                    <div class="elementor-container elementor-column-gap-default">
                                                                        <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-20dcd38 qodef-sticky-column--no" data-id="20dcd38" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                                                                            <div class="elementor-widget-wrap elementor-element-populated">
                                                                                <div class="elementor-element elementor-element-1609b42 elementor-widget elementor-widget-qi_addons_for_elementor_section_title" data-id="1609b42" data-element_type="widget" data-widget_type="qi_addons_for_elementor_section_title.default">
                                                                                    <div class="elementor-widget-container">
                                                                                        <div class="qodef-shortcode qodef-m  qodef-qi-section-title  qodef-decoration--italic  qodef-link--underline-draw qodef-subtitle-icon--left">
                                                                                            <div class="qodef-m-text"><h6 <?= $data['short_text'] ?? '' ?>>Surface: 420 m2</h6></div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="elementor-element elementor-element-2cf5043 elementor-widget elementor-widget-qi_addons_for_elementor_section_title" data-id="2cf5043" data-element_type="widget" data-widget_type="qi_addons_for_elementor_section_title.default">
                                                                                    <div class="elementor-widget-container">
                                                                                        <div class="qodef-shortcode qodef-m  qodef-qi-section-title  qodef-decoration--italic  qodef-link--underline-draw qodef-subtitle-icon--left">
                                                                                            <div class="qodef-m-text"><h6>Location: Barcelona</h6></div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="elementor-element elementor-element-62d226b elementor-widget elementor-widget-qi_addons_for_elementor_section_title" data-id="62d226b" data-element_type="widget" data-widget_type="qi_addons_for_elementor_section_title.default">
                                                                                    <div class="elementor-widget-container">
                                                                                        <div class="qodef-shortcode qodef-m  qodef-qi-section-title  qodef-decoration--italic  qodef-link--underline-draw qodef-subtitle-icon--left">
                                                                                            <div class="qodef-m-text"><h6>January 26, 2021</h6></div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-910e11b qodef-sticky-column--no" data-id="910e11b" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                                                                            <div class="elementor-widget-wrap elementor-element-populated">
                                                                                <div class="elementor-element elementor-element-f3c8220 elementor-widget elementor-widget-spacer" data-id="f3c8220" data-element_type="widget" data-widget_type="spacer.default">
                                                                                    <div class="elementor-widget-container">
                                                                                        <div class="elementor-spacer">
                                                                                            <div class="elementor-spacer-inner"></div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </section>
                                                                <section class="elementor-section elementor-top-section elementor-element elementor-element-393e4f6 elementor-section-full_width elementor-section-height-default elementor-section-height-default qodef-elementor-content-no" data-id="393e4f6" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                                                                    <div class="elementor-container elementor-column-gap-default">
                                                                        <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-8bba4f9 qodef-sticky-column--no" data-id="8bba4f9" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                                                                            <div class="elementor-widget-wrap elementor-element-populated">
                                                                                <div class="elementor-element elementor-element-f9973c9 elementor-widget elementor-widget-spacer" data-id="f9973c9" data-element_type="widget" data-widget_type="spacer.default">
                                                                                    <div class="elementor-widget-container">
                                                                                        <div class="elementor-spacer">
                                                                                            <div class="elementor-spacer-inner"></div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </section>
                                                                <section class="elementor-section elementor-top-section elementor-element elementor-element-39f1c57 elementor-section-full_width elementor-section-height-default elementor-section-height-default qodef-elementor-content-no" data-id="39f1c57" data-element_type="section">
                                                                    <div class="elementor-container elementor-column-gap-default">
                                                                        <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-b77821e qodef-sticky-column--no" data-id="b77821e" data-element_type="column">
                                                                            <div class="elementor-widget-wrap elementor-element-populated">
                                                                                <div class="elementor-element elementor-element-5e69a7a elementor-widget elementor-widget-qi_addons_for_elementor_section_title" data-id="5e69a7a" data-element_type="widget" data-widget_type="qi_addons_for_elementor_section_title.default">
                                                                                    <div class="elementor-widget-container">
                                                                                        <div class="qodef-shortcode qodef-m  qodef-qi-section-title  qodef-decoration--italic  qodef-link--underline-draw qodef-subtitle-icon--left">
                                                                                            <h4 class="qodef-m-title">
                                                                                              Decoration</h4>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-99c816e qodef-sticky-column--no" data-id="99c816e" data-element_type="column">
                                                                            <div class="elementor-widget-wrap elementor-element-populated">
                                                                                <div class="elementor-element elementor-element-1e2e1db elementor-widget elementor-widget-qi_addons_for_elementor_section_title" data-id="1e2e1db" data-element_type="widget" data-widget_type="qi_addons_for_elementor_section_title.default">
                                                                                    <div class="elementor-widget-container">
                                                                                        <div class="qodef-shortcode qodef-m  qodef-qi-section-title  qodef-decoration--italic  qodef-link--underline-draw qodef-subtitle-icon--left">
                                                                                            <h6 class="qodef-m-subtitle">
                                                                                                Ideas			</h6>
                                                                                            <div class="qodef-m-text"><p><?= $data['bottom_text']; ?></p></div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="elementor-element elementor-element-562649a elementor-widget elementor-widget-qi_addons_for_elementor_section_title" data-id="562649a" data-element_type="widget" data-widget_type="qi_addons_for_elementor_section_title.default">
                                                                                    <div class="elementor-widget-container">
                                                                                        <div class="qodef-shortcode qodef-m  qodef-qi-section-title  qodef-decoration--italic  qodef-link--underline-draw qodef-subtitle-icon--left">
                                                                                            <div class="qodef-m-text"><p>Consectetur adipiscing elit, sed do eiusmod tempor the incididunt utine labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco labor nisi ut aliquip ex ea commodo entere fugiat nulla tempor.</p></div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </section>
                                                                <section class="elementor-section elementor-top-section elementor-element elementor-element-747561a elementor-section-full_width elementor-section-height-default elementor-section-height-default qodef-elementor-content-no" data-id="747561a" data-element_type="section">
                                                                    <div class="elementor-container elementor-column-gap-default">
                                                                        <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-db3c24b qodef-sticky-column--no" data-id="db3c24b" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                                                                            <div class="elementor-widget-wrap elementor-element-populated">
                                                                                <div class="elementor-element elementor-element-af9b952 elementor-hidden-desktop elementor-hidden-tablet elementor-widget elementor-widget-spacer" data-id="af9b952" data-element_type="widget" data-widget_type="spacer.default">
                                                                                    <div class="elementor-widget-container">
                                                                                        <div class="elementor-spacer">
                                                                                            <div class="elementor-spacer-inner"></div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-a35ac81 qodef-sticky-column--no" data-id="a35ac81" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                                                                            <div class="elementor-widget-wrap elementor-element-populated">
                                                                                <div class="elementor-element elementor-element-36a2ace elementor-widget elementor-widget-spacer" data-id="36a2ace" data-element_type="widget" data-widget_type="spacer.default">
                                                                                    <div class="elementor-widget-container">
                                                                                        <div class="elementor-spacer">
                                                                                            <div class="elementor-spacer-inner"></div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </section>
                                                                <section class="elementor-section elementor-top-section elementor-element elementor-element-911bff3 elementor-section-full_width elementor-section-height-default elementor-section-height-default qodef-elementor-content-no" data-id="911bff3" data-element_type="section">
                                                                    <div class="elementor-container elementor-column-gap-default">
                                                                        <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-30329d8 qodef-sticky-column--no" data-id="30329d8" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                                                                            <div class="elementor-widget-wrap elementor-element-populated">
                                                                                <div class="elementor-element elementor-element-a14df26 elementor-widget elementor-widget-spacer" data-id="a14df26" data-element_type="widget" data-widget_type="spacer.default">
                                                                                    <div class="elementor-widget-container">
                                                                                        <div class="elementor-spacer">
                                                                                            <div class="elementor-spacer-inner"></div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-f3d6ea7 qodef-sticky-column--no" data-id="f3d6ea7" data-element_type="column" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
                                                                            <div class="elementor-widget-wrap elementor-element-populated">
                                                                                <div class="elementor-element elementor-element-50a600a elementor-widget elementor-widget-spacer" data-id="50a600a" data-element_type="widget" data-widget_type="spacer.default">
                                                                                    <div class="elementor-widget-container">
                                                                                        <div class="elementor-spacer">
                                                                                            <div class="elementor-spacer-inner"></div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </section>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                    <div id="qodef-single-portfolio-navigation" class="qodef-m qodef-single-navigation">

                                        <div class="qodef-m-holder">
                                            <div class="qodef-m-inner">

                                                <!-- 🔙 PREVIOUS -->
                                                <?php if ($prevCid): ?>
                                                    <a itemprop="url" class="qodef-m-nav qodef--prev" href="?id=<?= $prevCid ?>">
                                                        <svg version="1.1" width="47.125px" height="35.125px" viewBox="-364.5 156 47.125 35.125">
                                                        <line fill="none" stroke="#000" stroke-width="2" stroke-linecap="round"
                                                              x1="-319.003" y1="173.614" x2="-363.003" y2="173.614"/>
                                                        <polyline fill="none" stroke="#000" stroke-width="2" stroke-linecap="round"
                                                                  points="-347.827,157.439 -363.003,173.614 -347.827,189.789"/>
                                                        </svg>
                                                        <span class="qodef-m-nav-label">Previous</span>
                                                    </a>
                                                <?php endif; ?>

                                                <!-- ➡ NEXT -->
                                                <?php if ($nextCid): ?>
                                                    <a itemprop="url" class="qodef-m-nav qodef--next" href="?id=<?= $nextCid ?>">
                                                        <svg version="1.1" width="47.125px" height="35.125px" viewBox="-364.5 156 47.125 35.125">
                                                        <line fill="none" stroke="#000" stroke-width="2" stroke-linecap="round"
                                                              x1="-363.003" y1="173.614" x2="-319.003" y2="173.614"/>
                                                        <polyline fill="none" stroke="#000" stroke-width="2" stroke-linecap="round"
                                                                  points="-335.179,157.439 -319.003,173.614 -335.179,189.789"/>
                                                        </svg>
                                                        <span class="qodef-m-nav-label">Next</span>
                                                    </a>
                                                <?php endif; ?>

                                            </div>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </main>
                </div><!-- close #qodef-page-inner div from header.php -->
            </div><!-- close #qodef-page-outer div from header.php -->
            <?php
            include './footer.php';
            ?>
        </div><!-- close #qodef-page-wrapper div from header.php -->
        <?php
        include './footerLink.php';
        ?>
    </body>

</html>
