<?php 
function getAction($id){
	if($id == null){
        $act = "Add";
    } else {
        $act = "updat";
    }

    return $act;
}

function showValidationMessage($errors, $field){
	if($errors->has($field))
		echo '<span class ="help-block">'.$errors->first($field).'</span>';
}