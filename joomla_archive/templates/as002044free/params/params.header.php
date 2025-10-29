<?php 

/*******************************************************************************************/
/*
/*		Designed by 'AS Designing'
/*		Web: http://www.asdesigning.com
/*		Web: http://www.astemplates.com
/*		License: GNU/GPL
/*
/*******************************************************************************************/


// ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
// ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
// Header parameters
// ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
// ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

// ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
// Header -Logo


$logo_type 			= $this->params->get('logo_type',0); 
$logo_img 			= $this->baseurl . '/templates/' . $this->template . '/images/companylogo.png';

if ($this->params->get('logo_img')) 
{ 
	$logo_img = $this->params->get('logo_img');

	if($logo_img == 'companylogo.png') 
	{
		$logo_img = $this->baseurl . '/templates/' . $this->template . '/images/companylogo.png';
	}
}


$logo_txt 					= htmlspecialchars($this->params->get('logo_txt')); 
$logo_txtfontsize 			= $this->params->get('logo_txtfontsize'); 
$logo_txtfontstyle 			= $this->params->get('logo_txtfontstyle'); 
$logo_txtfontweight 		= $this->params->get('logo_txtfontweight'); 
$logo_txtcolor 				= '';
if($this->params->get('logo_txtcolor'))
	$logo_txtcolor 				= 'color: #' . $this->params->get('logo_txtcolor') . ';';


// ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
// Header -Slogan


$slogan_txt 				= htmlspecialchars($this->params->get('slogan_txt')); 
$slogan_txtfontsize 		= $this->params->get('slogan_txtfontsize'); 
$slogan_txtfontstyle 		= $this->params->get('slogan_txtfontstyle'); 
$slogan_txtfontweight 		= $this->params->get('slogan_txtfontweight'); 
$slogan_txtcolor 			= '';
if($this->params->get('slogan_txtcolor'))
	$slogan_txtcolor 			= 'color: #' . $this->params->get('slogan_txtcolor') . ';';


// ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
// Main Menu


$mainmenu_fontweight 		= $this->params->get('mainmenu_fontweight'); 
$mainmenu_fontsize 			= $this->params->get('mainmenu_fontsize'); 
$submenu_fontweight 		= $this->params->get('submenu_fontweight'); 
$submenu_fontsize 			= $this->params->get('submenu_fontsize'); 
$submenu_width	 			= $this->params->get('submenu_width'); 

	
// ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
// ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
// Header - Row 3
// ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~


$row3col1_width = 'auto';


// ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
// ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
// Header - Custom modules
// ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~


$header_customrow_h1fontsize 	= $this->params->get('header_customrow_h1fontsize'); 
$header_customrow_h2fontsize 	= $this->params->get('header_customrow_h2fontsize'); 
$header_customrow_h3fontsize 	= $this->params->get('header_customrow_h3fontsize'); 
$header_customrow_h4fontsize 	= $this->params->get('header_customrow_h4fontsize'); 
$header_customrow_h5fontsize 	= $this->params->get('header_customrow_h5fontsize'); 
$header_customrow_hfontweight 	= $this->params->get('header_customrow_hfontweight'); 
$header_customrow_htransform 	= $this->params->get('header_customrow_htransform'); 
$header_customrow_fontsize 		= $this->params->get('header_customrow_fontsize'); 


// ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~


$header_customrow = 0;
$header_customrow += (bool) $this->countModules('position-12');
$header_customrow += (bool) $this->countModules('position-13'); 
$header_customrow += (bool) $this->countModules('position-14'); 
$header_customrow += (bool) $this->countModules('position-15'); 

$header_customrow_contwidth = $content_width;
$header_customrow_sepwidth = 30;

$header_customrow_width = $header_customrow_contwidth;

if($header_customrow == 2)
{
	$header_customrow_width = ($header_customrow_contwidth - 2 ) / 2;
}
else if($header_customrow == 3)
{
	$header_customrow_width = ($header_customrow_contwidth - 2) / 3;
}
else if($header_customrow == 4)
{
	$header_customrow_width = ($header_customrow_contwidth - 2) / 4;
}


// ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
// Header - Row 4 Separators


$header_customrow_separator1 = 0;
$header_customrow_separator2 = 0;
$header_customrow_separator3 = 0;

$header_customrow_separator1 += (bool)($this->countModules('position-12') && ($this->countModules('position-13') ||
                                           				    			 $this->countModules('position-14') ||
                                              				    		 $this->countModules('position-15')));

$header_customrow_separator2 += (bool)($this->countModules('position-13') && ($this->countModules('position-14') || 
                                                                		 $this->countModules('position-15')));
					
$header_customrow_separator3 += (bool)($this->countModules('position-14') && ($this->countModules('position-15')));



// ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
// ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
// Breadcrumbs


$breadrow_texttransform 	= $this->params->get('breadrow_texttransform');
$breadrow_textalign		 	= $this->params->get('breadrow_textalign');
$breadrow_fontsize 			= $this->params->get('breadrow_fontsize');
$breadrow_fontweight		= $this->params->get('breadrow_fontweight');


?>
