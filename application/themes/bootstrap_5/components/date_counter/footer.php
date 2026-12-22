<?php 
if (!empty($content_component_setup['DATE_COUNTER_DATE']->component_setup_value)) 
{
$component_setup_date_counter_value = json_decode($content_component_setup['DATE_COUNTER_DATE']->component_setup_value,true);
$currunt_date_value = date('Y-m-d H:i:s');
if ($currunt_date_value <= $component_setup_date_counter_value) 
{
?>
<script type="text/javascript">
	//[timer contact Javascript]

//Project:	Fab Admin - Responsive Admin Template

$(function () {
    "use strict";

    
		// set the date we're counting down to
		var target_date = new Date('<?php 
		if ($currunt_date_value <= $component_setup_date_counter_value) 
		{
			echo date("M, d, Y, G:i:s", strtotime(json_decode($content_component_setup['DATE_COUNTER_DATE']->component_setup_value,true)));
		}
		?>').getTime();

		// variables for time units
		var days, hours, minutes, seconds;

		// get tag element
		var countdown = document.getElementById('date_countdown');

		// update the tag with id "countdown" every 1 second
		setInterval(function () {

			// find the amount of "seconds" between now and target
			var current_date = new Date().getTime();
			var seconds_left = (target_date - current_date) / 1000;

			// do some time calculations
			days = parseInt(seconds_left / 86400);
			if (isNaN(days)) {
				days = 0;
			}
			seconds_left = seconds_left % 86400;

			hours = parseInt(seconds_left / 3600);
			if (isNaN(hours)) {
				hours = 0;
			}
			seconds_left = seconds_left % 3600;

			minutes = parseInt(seconds_left / 60);
			if (isNaN(minutes)) {
				minutes = 0;
			}
			seconds = parseInt(seconds_left % 60);
			if (isNaN(seconds)) {
				seconds = 0;
			}
			// format countdown string + set tag value
			countdown.innerHTML = '<div class="days timer col"><span class="display-1">' +  days +  '</span><div class="text"><span class="display-6">Days</span></div></div> <div class="hours timer col"><span class="display-1">' + hours + ' </span><div class="text"><span class="display-6">Hours</span></div></div> <div class="minutes timer col"><span class="display-1">' + minutes + '</span> <div class="text"><span class="display-6">Minutes</span></div></div> <div class="seconds timer col"><span class="display-1">' + seconds + ' </span><div class="text"><span class="display-6">Seconds</span></div></div>';  

		}, 1000);
	
  }); // End of use strict
</script>
<?php
} 
}
?>
