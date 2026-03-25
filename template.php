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

<div class="achiev-slider-wrap">
    <div class="owl-carousel achiev-slider-achievement">
        <?foreach($arResult["ITEMS"] as $arItem):?>
            <?
            $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
            $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
            ?>
            <div class="news-item" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
                <a href="<?=$arItem["PREVIEW_PICTURE"]["SRC"]?>" data-fancybox="lightbox" data-caption="<?echo $arItem["NAME"]?>">
                    <img src="<?=$arItem["PICTURE"]?>" alt="<?echo $arItem["NAME"]?>">
                </a>
                <div class="item">
                    <div class="tag"><?=$arItem["PROPERTIES"]["PLACE"]["VALUE"]?> место</div>
                    <div class="subtitle"><?echo $arItem["NAME"]?></div>
                    <div class="year"><?=$arItem["PROPERTIES"]["YEAR"]["VALUE"]?></div>
                </div>
            </div>
        <?endforeach;?>
    </div>
</div>

<script>
(function () {
    function initAchievSlider() {
        if (typeof jQuery === 'undefined' || typeof jQuery.fn.owlCarousel === 'undefined') {
            setTimeout(initAchievSlider, 300);
            return;
        }

        jQuery('.achiev-slider-achievement').owlCarousel({
            loop: false,
            margin: 20,
            nav: true,
            dots: true,
            navText: [
                '<div class="achievement-prev"></div>',
                '<div class="achievement-next"></div>'
            ],
            responsive: {
                0: {
                    items: 1,
                    margin: 20
                },
                576: {
                    items: 2,
                    margin: 20
                },
                768: {
                    items: 2,
                    margin: 20
                },
                992: {
                    items: 3,
                    margin: 20
                },
                1200: {
                    items: 3,
                    margin: 20
                }
            }
        });
    }

    initAchievSlider();
})();
</script>