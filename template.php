<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
?>
<div class="d-none d-xl-block">
    <div class="row mb-5 news-list">
                <?foreach($arResult["ITEMS"] as $arItem):?>
                    <?
                    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
                    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
                    ?>
                    <div class="col-lg-4 news-item">
                        <div class="wrap h-100"  id="<?=$this->GetEditAreaId($arItem['ID']);?>">
                            <a href="<?=$arItem["PREVIEW_PICTURE"]["SRC"]?>" data-fancybox="lightbox" data-caption="<?echo $arItem["NAME"]?>">
                                <img src="<?=$arItem["PICTURE"]?>" alt="<?echo $arItem["NAME"]?>">
                            </a>
                            <div class="item">
                                <div class="tag"><?=$arItem["PROPERTIES"]["PLACE"]["VALUE"]?> место</div>
                                <div class="subtitle"><?echo $arItem["NAME"]?></div>
                                <div class="year"><?=$arItem["PROPERTIES"]["YEAR"]["VALUE"]?></div>
                            </div>
                        </div>
                    </div>


                <?endforeach;?>
        <?=$arResult['NAV_STRING']?>
    </div>
</div>

