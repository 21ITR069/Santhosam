<?php

defined('_JEXEC') or die;

$caption         = $this->params->get ('caption');
$menu            = $this->params->get ('menu');
$headHeigh	     = $this->params->get('headHeigh');
$sliders_thumb1 	= $this->params->get('sliders_thumb1', '' );
$sliders_thumb2 	= $this->params->get('sliders_thumb2', '' );
$sliders_thumb3 	= $this->params->get('sliders_thumb3', '' );
$sliders_thumb4 	= $this->params->get('sliders_thumb4', '' );
$sliders_thumb5 	= $this->params->get('sliders_thumb5', '' );
$sliders_thumb6 	= $this->params->get('sliders_thumb6', '' );
$sliders_thumb7 	= $this->params->get('sliders_thumb7', '' );
$sliders_texts1 	= $this->params->get('sliders_texts1', '' );
$sliders_texts2 	= $this->params->get('sliders_texts2', '' );
$sliders_texts3 	= $this->params->get('sliders_texts3', '' );
$sliders_texts4 	= $this->params->get('sliders_texts4', '' );
$sliders_texts5 	= $this->params->get('sliders_texts5', '' );
$sliders_texts6 	= $this->params->get('sliders_texts6', '' );
$sliders_texts7 	= $this->params->get('sliders_texts7', '' );
$sliders_text1 	= $this->params->get('sliders_text1', '' );
$sliders_text2 	= $this->params->get('sliders_text2', '' );
$sliders_text3 	= $this->params->get('sliders_text3', '' );
$sliders_text4 	= $this->params->get('sliders_text4', '' );
$sliders_text5 	= $this->params->get('sliders_text5', '' );
$sliders_text6 	= $this->params->get('sliders_text6', '' );
$sliders_text7 	= $this->params->get('sliders_text7', '' );

if ($sliders_thumb1 || $sliders_thumb2 || $sliders_thumb3 || $sliders_thumb4 || $sliders_thumb5) {
// use images from template manager
} else {
// use default images
$sliders_thumb1 = $this->baseurl . '/templates/' . $this->template . '/slider/header1.png';
$sliders_thumb2 = $this->baseurl . '/templates/' . $this->template . '/slider/header2.png';
}

?>

<section id="slider" >
<?php if (($this->countModules('header') && $slides == 2) || ($slides == 1)): ?>

<div class="slider-content">	
<div class="container">
<div id="wowslider-container" class="">
<div class="ws_images">
<ul>
<?php if ($sliders_thumb1): ?>
<li >
<img src="<?php echo $sliders_thumb1; ?>"  alt="" id="wows1_0" />
</li>
<?php endif;?>
<?php if ($sliders_thumb2): ?>
<li >
<img src="<?php echo $sliders_thumb2; ?>"  alt="" id="wows1_1" />
</li>
<?php endif;?>
<?php if ($sliders_thumb3): ?>
<li >
<img src="<?php echo $sliders_thumb3; ?>"  alt="" id="wows1_2" />
</li>
<?php endif;?>
<?php if ($sliders_thumb4): ?>
<li >
<img src="<?php echo $sliders_thumb4; ?>"  alt="" id="wows1_3" />
</li>
<?php endif;?>
<?php if ($sliders_thumb5): ?>
<li >
<img src="<?php echo $sliders_thumb5; ?>" alt="" id="wows1_4" />
</li>
<?php endif;?>
<?php if ($sliders_thumb6): ?>
<li >
<img src="<?php echo $sliders_thumb6; ?>" alt="" id="wows1_5" />
</li>
<?php endif;?>
<?php if ($sliders_thumb7): ?>
<li >
<img src="<?php echo $sliders_thumb7; ?>" alt="" id="wows1_6" />
</li>
<?php endif;?>
</ul>
</div>

</div>
<script type = "text/javascript" src = "<?php echo $this->baseurl ?>/templates/<?php echo $this->template; ?>/slider/js/wowslider.js"></script>
<script type = "text/javascript" src = "<?php echo $this->baseurl ?>/templates/<?php echo $this->template; ?>/slider/js/blur.js"></script>	

<script type="text/javascript">
(function($) {
$(window).load(function(){
$("#wowslider-container").wowSlider({
effect:"blur",
duration:900,
delay:5000,
width:960,
height:400,
cols:6,
autoPlay:true,
stopOnHover:true,
loop:true,
bullets:false,
caption:true,
controls:true,
captionEffect:"slide",
logo:"/templates/mx_joofree12/slider/images/loading_light.gif",
images:0
});
});
})(jQuery);
</script>
</div>
</div>   

<?php endif; ?>	
<!-- No Slides -->
<?php if ($this->countModules('header') && $slides == 0): ?>
<div class="container">
<div class="slider-content">	
<jdoc:include type="modules" name="header" style="none" />
</div> 
</div>     
<?php endif; ?>	
</section>	
<div class="clear"></div>       

