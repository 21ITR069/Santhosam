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

// getting information about template scheme option
	$schemeoption = $this->params->get("schemeoption");
	$sideBarsScheme = array (	
    //by default
    'default'=>      $schemeoption, 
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
if (!$this->countModules('position-7')) $currentScheme = str_replace('left','',$currentScheme);
if (!$this->countModules('rightload')) $currentScheme = str_replace('right','',$currentScheme);

$schemeOutput = '';
$currentScheme = explode("-",$currentScheme);

if (is_array ($currentScheme)) {
   foreach ($currentScheme as $item) {
   	   if ($item) $schemeOutput[] = $item;
   }
}

$currentScheme = "scheme_".count($schemeOutput);

//getting information template parameters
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
	$fontsize = ($this->params->get("fontsize", 14));
// getting information about global font name
	$fontname = ($this->params->get("fontname", "Droid Serif, serif"));
// getting information about module heading font name
	$fontname_module = ($this->params->get("fontname_module", "Lobster, cursive"));
//getting information about top page height
	$top_page_height = $this->params->get("top_page_height", "180px");
// getting information about basic template width
	$content_width = $this->params->get("content_width", "460px");
// getting information about basic template width
	$left_width = $this->params->get("left_width", "230px");
// getting information about basic template width
	$right_width = $this->params->get("right_width", "230px");

// getting information about content width depending on number of columns
if (($this->countModules('position-7') == 0) && ($this->countModules('rightload') == 0)) {
	$content_width2 = (($content_width + $right_width + $left_width) + 40).'px';
} else if (($this->countModules('position-7')) && ($this->countModules('rightload') == 0)) {
	$content_width2 = (($content_width + $right_width) + 20).'px';
} else if (($this->countModules('position-7') == 0) && ($this->countModules('rightload'))) {
    $content_width2 = (($content_width + $left_width) + 20).'px';
} else {
	$content_width2 = $content_width;
}
// getting information about content width
	$page_width = "960px";
	$page_width = (($content_width + $left_width + $right_width) + 40).'px';
	
// getting information about dj-menu-top position
	$nodjmenu = "";
	if(!$this->countModules('dj-menu-top')) {
		$nodjmenu = "nodjmenu";
	}
// getting information about content-top position
	$nocontenttop = "";
	if(!$this->countModules('content-top')) {
		$nocontenttop = "nocontenttop";
	}
	
// DJModuleHelper
jimport( 'joomla.application.module.helper' );
class DJModuleHelper extends JModuleHelper {
	function renderModules($position, $chrome = 'none', $modulesPerRow = 1) {
		if (!$position) return false;
		$html = '';
		if ($modules = parent::getModules( $position )) {
			$attribs['style'] = $chrome;
			$html .= '<div class="'.$position.' count_'.count($modules).'">';
			for ($i = 0, $k = 0; $i < count($modules); $i++) {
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
				$html .= '<div class="'.$position.'-bg'.'">';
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