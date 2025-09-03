<?php


function isAllowed($recipe)
{
    if (array_key_exists("is_enabled", $recipe)) {
        $isEnabled = $recipe['is_enabled'];
    } else {
        $isEnabled = false;
    }
    return $isEnabled;
};

function listAllowedRecipes($recettes)
{
    $list = [];
    foreach ($recettes as $recette) {
        if (isAllowed($recette)) {
            array_push($list, [$recette['title'], $recette['author']]);
        }
    }



    return $list;
}
