<?php

/*--------------------------------------------------------------
# Copyright (C) joomla-monster.com
# License: http://www.gnu.org/licenses/gpl-2.0.html GNU/GPLv2 only
# Website: http://www.joomla-monster.com
# Support: info@joomla-monster.com
---------------------------------------------------------------*/

if(JRequest::getVar('direction')=='rtl'){
    setcookie("djdirection", "rtl");
    $direction='rtl';
} else if(JRequest::getVar('direction')=='ltr'){
    setcookie("djdirection", "ltr");
    $direction='ltr';
} else {
    if(isset($_COOKIE['djdirection'])){
        $direction=$_COOKIE['djdirection'];
    }else{
        $direction=JRequest::getVar('djdirection',$this->direction);   
    }   
}
	
$mosConfig_live_site = JURI::base();
$app = JFactory::getApplication();

// setting variable for template base url
$jm_name = $app->getTemplate();
$jm_path = $mosConfig_live_site . 'templates/' . $jm_name . '/';

// Use the folowing option for quick off LEFT and RIGHT positions displaying
	$sideBarsScheme = array (	
    //by default
    'default'=>      'left-content-right', 
);

/***
DO NOT MODIFY THIS IF YOU DONT KNOW WHAT YOU DOING!
***/
$option = 'default';

if ($option && isset($sideBarsScheme[$option]) && trim($sideBarsScheme[$option]) && stristr($sideBarsScheme[$option],'content')!= false){
	$currentScheme = trim($sideBarsScheme[$option]);
} else {
	$currentScheme = $sideBarsScheme['default'];
}
if ((!$this->countModules('position-7'))) $currentScheme = str_replace('left','',$currentScheme);
if (!$this->countModules('rightload')) $currentScheme = str_replace('right','',$currentScheme);

$schemeOutput = '';
$currentScheme = explode("-",$currentScheme);

if (is_array ($currentScheme)) {
   foreach ($currentScheme as $item) {
   	   if ($item) $schemeOutput[] = $item;
   }
}

$currentScheme = "scheme_".count($schemeOutput);

//getting information about template parameters
$templateparams	= $app->getTemplate(true)->params;
//getting information about logo
$logo = $this->params->get('logo');
//getting information about sitedescription
$sitedescription = $this->params->get('sitedescription');
// getting information about style switcher
	$stylearea = ($this->params->get("stylearea", 1) == 0) ? false : true;
// getting information about basic template color
	$template_color = $this->params->get("template_color", 1);
// getting information about font switcher
	$fontswitcher = ($this->params->get("fontswitcher", 1) == 0) ? false : true;
// getting information about font size
	$fontsize = ($this->params->get("fontsize", 12));

if ((!$fontswitcher) && (!$this->countModules('top'))) {
	$topheight = ' notopfont';
} else if (($fontswitcher) && (!$this->countModules('top'))){
	$topheight = ' notop';
} else if ((!$fontswitcher) && ($this->countModules('top'))){
	$topheight = ' nofont';
} else {
	$topheight = '';
}

if (($logo == null) && (!$templateparams->get('sitetitle')) && ($sitedescription == null)) {
	$toplogo = ' class="nologo"';
} else {
	$toplogo = '';
}

if (($logo == null) && (!$templateparams->get('sitetitle')) && ($sitedescription == null) && (!$this->countModules('top')))  {
	$top = 'class="notoparea"';
} else {
	$top = '';
}

if ((!$this->countModules('header')) || (!$this->countModules('header-mod'))) {
	$header = ' wide';
} else {
	$header = '';
}

if (!$this->countModules('dj-menu-top')) {
	$nomenu = ' nomenu';
} else {
	$nomenu = '';
}

if (!$this->countModules('position-7')) {
	$noleft = ' noleft';
} else {
	$noleft = '';
}

if (!$this->countModules('rightload')) {
	$noright = ' noright';
} else {
	$noright = '';
}
	
/*
* How to use in a template code:
* echo DJModuleHelper::renderModules('position_name','[none|rounded|xhtml|table|horz]');
* etc.: echo DJModuleHelper::renderModules('footer','none');
*/

jimport( 'joomla.application.module.helper' );

class DJModuleHelper extends JModuleHelper {
	
	public static function renderModules($position, $chrome = 'none', $modulesPerRow = 1) {
		if (!$position) return false;
		$html = '';
		if ($modules = parent::getModules( $position )) {
			$attribs['style'] = $chrome;

			$html .= '<div class="'.$position.' count_'.count($modules).'">';
			
			for ($i = 0, $k = 0; $i < count($modules); $i++) {

				// position name-in
				$className = $position.'-in';
				
				if ($i % $modulesPerRow == 0) {
					$className .= ' '.$position.'-row-first';
					$rowClass = 'rowcount_';
					$scheme = $modulesPerRow;
					if ($i + $modulesPerRow > count($modules)) {
						$scheme = count($modules) % $modulesPerRow;
					}
					$html .= '<div class="'.$rowClass.$scheme.' clearfix">';
				}
				
				if (($i+1) % $modulesPerRow == 0 || $i == count($modules)-1) {
					$className .= ' '.$position.'-row-last';
				}
				
				$html .= '<div class="'.$className.'">';
				$html .= '<div class="clearfix '.$position.'-bg'.'">';
				$html .= parent::renderModule($modules[$i], $attribs);
				$html .= '</div>';
				$html .= '</div>';
				
				if (($i+1) % $modulesPerRow == 0 || $i == count($modules)-1) {
					$html .= '</div>';
				}
				
				$k = 1 - $k;
			}
			
			$html .= '</div>';
			
		}
		return $html;
	}
}


?> 


