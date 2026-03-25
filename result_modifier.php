<?php
foreach($arResult["ITEMS"] as $key => $arItem){

    $renderImage = CFile::ResizeImageGet(
        $arItem["PREVIEW_PICTURE"],
        Array("width" => 365, "height" => 515),
        BX_RESIZE_IMAGE_PROPORTIONAL, false
    );

    $arResult["ITEMS"][$key]["PICTURE"]= $renderImage["src"];
}
//echo "<pre>";print_r($arResult);echo "</pre>";